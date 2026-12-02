<?php

namespace App\Http\Controllers;

use App\Models\HomeSection;
use App\Services\HomePageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Admin: edit the public home page content.
 * The form, the validation and the saving are all driven by config/home_page.php.
 */
class HomeContentController extends Controller
{
    public function __construct(private HomePageService $service) {}

    public function index()
    {
        $sections = $this->service->schema();
        $saved = HomeSection::with('updatedBy')->get()->keyBy('section_key');

        return view('backend.home-content.index', compact('sections', 'saved'));
    }

    public function edit(string $section)
    {
        $definition = $this->definition($section);
        $content = $this->service->section($section)['content'];

        return view('backend.home-content.edit', compact('section', 'definition', 'content'));
    }

    public function update(Request $request, string $section)
    {
        $definition = $this->definition($section);
        $fields = $definition['fields'];

        $validated = $request->validate($this->rules($fields));

        // Images that already belong to this section (current content, defaults included)
        $current = $this->service->section($section)['content'];
        $allowedExisting = $this->imagePaths($fields, $current);

        $content = $this->collect($fields, $validated, $request, $allowedExisting);

        $row = HomeSection::firstOrNew(['section_key' => $section]);
        $row->content = $content;
        $row->updated_by = auth()->id();
        if (! $row->exists) {
            $row->is_visible = true;
        }
        $row->save();

        // Remove uploaded files that are no longer used
        $this->deleteUnused($this->imagePaths($fields, $current), $this->imagePaths($fields, $content));

        return redirect()
            ->route('home-content.edit', $section)
            ->with('success', $definition['title'] . ' updated. Changes are live on the website.');
    }

    public function toggle(string $section)
    {
        $definition = $this->definition($section);

        $row = HomeSection::firstOrNew(['section_key' => $section]);
        $row->is_visible = $row->exists ? ! $row->is_visible : false;
        $row->updated_by = auth()->id();
        $row->save();

        return back()->with(
            'success',
            $definition['title'] . ($row->is_visible ? ' is now visible.' : ' is now hidden from the website.')
        );
    }

    /**
     * Throw away the saved content and go back to the built-in defaults.
     */
    public function reset(string $section)
    {
        $definition = $this->definition($section);
        $row = HomeSection::where('section_key', $section)->first();

        if ($row) {
            $current = $this->service->section($section)['content'];
            $row->delete();
            $this->deleteUnused($this->imagePaths($definition['fields'], $current), []);
        }

        return redirect()
            ->route('home-content.edit', $section)
            ->with('success', $definition['title'] . ' was reset to the default content.');
    }

    // ------------------------------------------------------------------

    private function definition(string $section): array
    {
        $schema = $this->service->schema();

        abort_unless(array_key_exists($section, $schema), 404);

        return $schema[$section];
    }

    /**
     * Build Laravel validation rules from the field definitions.
     */
    private function rules(array $fields, string $prefix = ''): array
    {
        $rules = [];

        foreach ($fields as $field) {
            if (in_array($field['type'], ['heading', 'note'], true)) {
                continue;
            }

            $key = $prefix . $field['name'];
            $presence = ($field['required'] ?? false) ? 'required' : 'nullable';

            switch ($field['type']) {
                case 'text':
                    $rules[$key] = [$presence, 'string', 'max:' . ($field['max'] ?? 255)];
                    break;

                case 'textarea':
                    $rules[$key] = [$presence, 'string', 'max:' . ($field['max'] ?? 2000)];
                    break;

                case 'link':
                    // relative paths and https links are fine; script / data links are not
                    $rules[$key] = [$presence, 'string', 'max:500', 'not_regex:/^\s*(javascript|data|vbscript):/i'];
                    break;

                case 'icon':
                    $rules[$key] = [$presence, 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'];
                    break;

                case 'number':
                    $rules[$key] = [$presence, 'numeric', 'min:' . ($field['min'] ?? 0), 'max:' . ($field['max'] ?? 1000000)];
                    break;

                case 'image':
                    $rules[$key] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'];
                    $rules[$key . '__existing'] = ['nullable', 'string', 'max:255'];
                    break;

                case 'repeater':
                    $min = (int) ($field['min'] ?? 0);
                    $rules[$key] = [$min > 0 ? 'required' : 'nullable', 'array', 'min:' . $min, 'max:' . ($field['max'] ?? 20)];
                    $rules += $this->rules($field['fields'], $key . '.*.');
                    break;
            }
        }

        return $rules;
    }

    /**
     * Turn the validated request into the array that is saved as JSON.
     * Uploaded images are stored here.
     */
    private function collect(array $fields, array $values, Request $request, array $allowedExisting, string $filePrefix = ''): array
    {
        $out = [];

        foreach ($fields as $field) {
            if (in_array($field['type'], ['heading', 'note'], true)) {
                continue;
            }

            $name = $field['name'];

            if ($field['type'] === 'repeater') {
                $rows = [];

                foreach (($values[$name] ?? []) as $index => $row) {
                    $rows[] = $this->collect($field['fields'], (array) $row, $request, $allowedExisting, $filePrefix . $name . '.' . $index . '.');
                }

                $out[$name] = $rows;
                continue;
            }

            if ($field['type'] === 'image') {
                $file = $request->file($filePrefix . $name);

                if ($file) {
                    $out[$name] = $file->store('site/home', 'public');
                } else {
                    // Keep the old image, but only if it really belongs to this section
                    $existing = (string) ($values[$name . '__existing'] ?? '');
                    $out[$name] = in_array($existing, $allowedExisting, true) ? $existing : '';
                }

                if (($field['required'] ?? false) && $out[$name] === '') {
                    throw ValidationException::withMessages([
                        $filePrefix . $name => 'Please upload an image.',
                    ]);
                }

                continue;
            }

            $out[$name] = $values[$name] ?? '';
        }

        return $out;
    }

    /**
     * All image paths inside a content array.
     */
    private function imagePaths(array $fields, array $content): array
    {
        $paths = [];

        foreach ($fields as $field) {
            if (in_array($field['type'], ['heading', 'note'], true)) {
                continue;
            }

            $name = $field['name'];

            if ($field['type'] === 'image' && ! empty($content[$name])) {
                $paths[] = $content[$name];
            }

            if ($field['type'] === 'repeater') {
                foreach (($content[$name] ?? []) as $row) {
                    $paths = array_merge($paths, $this->imagePaths($field['fields'], (array) $row));
                }
            }
        }

        return array_values(array_unique($paths));
    }

    /**
     * Delete uploaded files (site/home/...) that were used before but are not used now.
     * Template images in /public are never touched.
     */
    private function deleteUnused(array $before, array $after): void
    {
        foreach (array_diff($before, $after) as $path) {
            if (str_starts_with($path, 'site/home/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}

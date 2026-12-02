<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WebsiteContentController extends Controller
{
    /** @var array<string, string> */
    private const TYPES = [
        'home_hero' => 'Homepage: Hero content',
        'home_hero_slide' => 'Homepage: Hero slide',
        'home_hero_metric' => 'Homepage: Hero metric',
        'home_about' => 'Homepage: About content',
        'home_about_stat' => 'Homepage: About statistic',
        'home_capability' => 'Homepage: Care capability',
        'home_department_spotlight' => 'Homepage: Department spotlight',
        'departments' => 'Homepage: Department',
        'home_department_banner' => 'Homepage: Department banner',
        'services' => 'Homepage: Service',
        'home_doctor_intro' => 'Homepage: Doctor section introduction',
        'doctors' => 'Homepage: Doctor',
        'home_cta' => 'Homepage: Call to action',
        'home_cta_metric' => 'Homepage: Call-to-action metric',
        'home_support' => 'Homepage: Support banner',
    ];

    public function index(Request $request)
    {
        $type = $this->type($request->query('type', 'home_hero'));

        return view('backend.content.index', [
            'type' => $type,
            'types' => self::TYPES,
            'items' => WebsiteContent::where('type', $type)->orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $type = $this->type($request->query('type', 'home_hero'));

        return view('backend.content.form', ['item' => new WebsiteContent(['type' => $type, 'is_active' => true]), 'type' => $type, 'types' => self::TYPES]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeImage($request);

        WebsiteContent::create($data);

        return redirect()->route('admin.content.index', ['type' => $data['type']])->with('success', 'Homepage content created.');
    }

    public function edit(WebsiteContent $item)
    {
        $type = $this->type($item->type);

        return view('backend.content.form', compact('item', 'type') + ['types' => self::TYPES]);
    }

    public function update(Request $request, WebsiteContent $item)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $this->storeImage($request);
        }

        $item->update($data);

        return redirect()->route('admin.content.index', ['type' => $data['type']])->with('success', 'Homepage content updated.');
    }

    public function destroy(WebsiteContent $item)
    {
        $type = $item->type;
        $this->deleteImage($item->image);
        $item->delete();

        return redirect()->route('admin.content.index', ['type' => $type])->with('success', 'Homepage content deleted.');
    }

    public function toggle(WebsiteContent $item)
    {
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', $item->is_active ? 'Content published.' : 'Content unpublished.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(self::TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'body' => ['nullable', 'string', 'max:20000'],
            'meta' => ['nullable', 'json'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['meta'] = filled($data['meta'] ?? null)
            ? $this->sanitizeMeta(json_decode($data['meta'], true, 512, JSON_THROW_ON_ERROR))
            : [];
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);

        return $data;
    }

    private function type(string $type): string
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);

        return $type;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $directory = public_path('uploads/content');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file('image');
        $name = Str::uuid().'.'.$file->extension();
        $file->move($directory, $name);

        return 'uploads/content/'.$name;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && Str::startsWith($image, 'uploads/content/')) {
            File::delete(public_path($image));
        }
    }

    /** @param array<string|int, mixed> $meta */
    private function sanitizeMeta(array $meta): array
    {
        foreach ($meta as $key => $value) {
            if ($key === 'secondary_images' && is_array($value)) {
                $meta[$key] = array_map(fn ($image) => is_string($image) ? $this->safeAssetPath($image) : '', $value);
                continue;
            }

            if (is_array($value)) {
                $meta[$key] = $this->sanitizeMeta($value);
                continue;
            }

            if (! is_string($value)) {
                continue;
            }

            if (in_array($key, ['href', 'link', 'video_url'], true)) {
                $meta[$key] = $this->safeUrl($value);
            }

            if (in_array($key, ['review_image'], true)) {
                $meta[$key] = $this->safeAssetPath($value);
            }
        }

        return $meta;
    }

    private function safeUrl(string $value): string
    {
        if (Str::startsWith($value, ['/', '#'])) {
            return $value;
        }

        return in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true) ? $value : '#';
    }

    private function safeAssetPath(string $value): string
    {
        return Str::startsWith($value, ['assets/', 'uploads/']) && ! str_contains($value, '..') ? $value : '';
    }
}

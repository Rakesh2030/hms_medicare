<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\HomeSection;
use App\Models\Specialization;

/**
 * Combines the saved admin content with the defaults from config/home_page.php
 * and loads the database-driven parts (departments, doctors) of the home page.
 */
class HomePageService
{
    // ------------------------------------------------------------------
    // Schema helpers (also used by the admin editor)
    // ------------------------------------------------------------------

    public function schema(): array
    {
        return config('home_page.sections', []);
    }

    private function isInput(array $field): bool
    {
        return ! in_array($field['type'], ['heading', 'note'], true);
    }

    /**
     * Make sure a repeater row has every sub-field key.
     */
    private function fillRow(array $subFields, $row): array
    {
        $row = is_array($row) ? $row : [];
        $out = [];

        foreach ($subFields as $sub) {
            if ($this->isInput($sub)) {
                $out[$sub['name']] = $row[$sub['name']] ?? '';
            }
        }

        return $out;
    }

    public function defaultsFor(array $fields): array
    {
        $out = [];

        foreach ($fields as $field) {
            if (! $this->isInput($field)) {
                continue;
            }

            if ($field['type'] === 'repeater') {
                $out[$field['name']] = array_map(
                    fn($row) => $this->fillRow($field['fields'], $row),
                    $field['default'] ?? []
                );
            } else {
                $out[$field['name']] = $field['default'] ?? '';
            }
        }

        return $out;
    }

    private function merge(array $fields, array $defaults, ?array $saved): array
    {
        if (! $saved) {
            return $defaults;
        }

        foreach ($fields as $field) {
            if (! $this->isInput($field)) {
                continue;
            }

            $name = $field['name'];

            if (! array_key_exists($name, $saved) || $saved[$name] === null) {
                continue;
            }

            $defaults[$name] = $field['type'] === 'repeater'
                ? array_values(array_map(fn($row) => $this->fillRow($field['fields'], $row), (array) $saved[$name]))
                : $saved[$name];
        }

        return $defaults;
    }

    // ------------------------------------------------------------------
    // Reading sections
    // ------------------------------------------------------------------

    /**
     * Every section as ['visible' => bool, 'content' => array].
     */
    public function all(): array
    {
        $saved = HomeSection::all()->keyBy('section_key');
        $out = [];

        foreach ($this->schema() as $key => $definition) {
            $defaults = $this->defaultsFor($definition['fields']);
            $row = $saved->get($key);

            $out[$key] = [
                'visible' => $row ? (bool) $row->is_visible : true,
                'content' => $this->merge($definition['fields'], $defaults, $row?->content),
            ];
        }

        return $out;
    }

    public function section(string $key): array
    {
        return $this->all()[$key];
    }

    // ------------------------------------------------------------------
    // Data for the public home page
    // ------------------------------------------------------------------

    public function data(): array
    {
        $sections = $this->all();

        // Department cards: real departments flagged for the website
        $departments = collect();
        if ($sections['departments']['visible']) {
            $limit = max(3, min(12, (int) $sections['departments']['content']['card_limit']));

            $departments = Department::where('status', 'Active')
                ->where('show_on_website', true)
                ->withCount([
                    'doctors as active_doctors_count' => fn($q) => $q->where('status', 'Active'),
                    'services as active_services_count' => fn($q) => $q->where('status', 'Active'),
                ])
                ->orderBy('name')
                ->limit($limit)
                ->get();
        }

        // Doctors: real doctors flagged for the website (featured first)
        $doctors = collect();
        $doctorTotal = 0;
        if ($sections['doctors']['visible']) {
            $limit = max(2, min(12, (int) $sections['doctors']['content']['limit']));

            $doctors = Doctor::active()
                ->where('show_on_website', true)
                ->with([
                    'department',
                    'specializations',
                    'schedules',
                    'leaves' => fn($q) => $q->whereDate('date_to', '>=', now()->toDateString()),
                ])
                ->orderByDesc('is_featured')
                ->orderBy('first_name')
                ->limit($limit)
                ->get();

            $doctorTotal = Doctor::active()->where('show_on_website', true)->count();
        }

        return [
            'sections'              => $sections,
            'departments'           => $departments,
            'doctors'               => $doctors,
            'doctorTotal'           => $doctorTotal,
            'filterDepartments'     => Department::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
            'filterSpecializations' => Specialization::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
        ];
    }
}

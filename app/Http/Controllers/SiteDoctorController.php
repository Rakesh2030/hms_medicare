<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Services\HomePageService;
use Illuminate\Http\Request;

/**
 * Public doctor directory (doctors marked "Show on website").
 */
class SiteDoctorController extends Controller
{
    public function index(Request $request, HomePageService $homePage)
    {
        $filters = $request->validate([
            'doctor_name'       => 'nullable|string|max:100',
            'specialization_id' => 'nullable|integer',
            'department_id'     => 'nullable|integer',
        ]);

        $doctors = Doctor::active()
            ->where('show_on_website', true)
            ->with([
                'department',
                'specializations',
                'schedules',
                'leaves' => fn($q) => $q->whereDate('date_to', '>=', now()->toDateString()),
            ])
            ->when(! empty($filters['doctor_name']), function ($query) use ($filters) {
                $name = $filters['doctor_name'];

                $query->where(function ($inner) use ($name) {
                    $inner->where('first_name', 'like', "%{$name}%")
                        ->orWhere('last_name', 'like', "%{$name}%");
                });
            })
            ->when(! empty($filters['department_id']), fn($q) => $q->where('department_id', $filters['department_id']))
            ->when(! empty($filters['specialization_id']), function ($query) use ($filters) {
                $query->whereHas('specializations', fn($s) => $s->where('specializations.id', $filters['specialization_id']));
            })
            ->orderByDesc('is_featured')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        $texts = $homePage->section('doctors')['content'];

        return view('site.doctors', [
            'doctors'               => $doctors,
            'bookUrl'               => $texts['book_url'] ?: '#',
            'bookText'              => $texts['book_button_text'],
            'filterDepartments'     => Department::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
            'filterSpecializations' => Specialization::where('status', 'Active')->orderBy('name')->get(['id', 'name']),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteContent;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\HospitalService;
use App\Models\Specialization;

class HomeController extends Controller
{
    public function home()
    {
        $types = [
            'home_hero',
            'home_hero_slide',
            'home_hero_metric',
            'home_about',
            'home_about_stat',
            'home_capability',
            'home_department_spotlight',
            'departments',
            'home_department_banner',
            'services',
            'home_doctor_intro',
            'doctors',
            'home_cta',
            'home_cta_metric',
            'home_support',
        ];
        $content = WebsiteContent::published()->whereIn('type', $types)->get()->groupBy('type');

        return view('site.index', [
            'home' => collect($types)->mapWithKeys(fn(string $type) => [$type => $content->get($type, collect())]),
            'departments' => $content->get('departments', collect()),
            'services' => $content->get('services', collect()),
            'doctors' => $content->get('doctors', collect()),
        ]);
    }
    public function aboutIndex()
    {
        return view('site.about.index');
    }

    public function appointmentIndex()
    {
        return view('site.appointment.index', $this->content(['departments', 'doctors']));
    }

    public function contactIndex()
    {
        return view('site.contact.index');
    }

    public function departmentsIndex()
    {
        return view('site.departments.index', $this->content(['departments']));
    }

    public function doctorsIndex(Request $request)
    {
        $departmentId = $request->query('department');
        $specializationId = $request->query('specialization');
        $search = $request->query('search');

        $query = Doctor::active()
            ->with([
                'department',
                'specializations',
                'schedules',
                'leaves' => fn($q) => $q->whereDate('date_to', '>=', now()->toDateString()),
            ]);

        // Filter by website visibility unless a specific filter/search is applied
        if (! $departmentId && ! $specializationId && ! $search) {
            $hasWebsiteDoctors = (clone $query)->where('show_on_website', true)->exists();
            if ($hasWebsiteDoctors) {
                $query->where('show_on_website', true);
            }
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($specializationId) {
            $query->whereHas('specializations', fn($q) => $q->where('specializations.id', $specializationId));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('qualification', 'like', "%{$search}%");
            });
        }

        $doctors = $query->orderByDesc('is_featured')
            ->orderBy('first_name')
            ->get();

        // If no doctors in doctors table yet, fallback to WebsiteContent
        if ($doctors->isEmpty() && ! $departmentId && ! $specializationId && ! $search) {
            $content = $this->content(['doctors', 'departments']);
            $doctors = $content['doctors'];
            $departments = $content['departments'];
        } else {
            $departments = Department::where('status', 'Active')->orderBy('name')->get();
        }

        $specializations = Specialization::where('status', 'Active')->orderBy('name')->get();

        return view('site.doctors.index', [
            'doctors'           => $doctors,
            'departments'       => $departments,
            'specializations'   => $specializations,
            'selectedDept'      => $departmentId,
            'selectedSpec'      => $specializationId,
            'searchTerm'        => $search,
        ]);
    }

    public function faqIndex()
    {
        return view('site.faq.index', $this->content(['faqs']));
    }

    public function galleryIndex()
    {
        return view('site.gallery.index', $this->content(['gallery']));
    }

    public function privacyIndex()
    {
        return view('site.privacy.index');
    }

    public function servicesIndex()
    {
        $services = HospitalService::with('department')
            ->where('status', 'Active')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('site.services.index', compact('services'));
    }
    
    public function termsIndex()
    {
        return view('site.terms.index');
    }

    public function testimonialIndex()
    {
        return view('site.testimonial.index', $this->content(['testimonials']));
    }

    private function content(array $types): array
    {
        $content = WebsiteContent::published()->whereIn('type', $types)->get()->groupBy('type');
        return collect($types)->mapWithKeys(fn($type) => [$type => $content->get($type, collect())])->all();
    }
}

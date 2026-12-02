<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\PatientAppointment;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::with(['department', 'specializations'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('doctor_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('backend.doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        return view('backend.doctors.create', $this->formData());
    }

    public function store(Request $request)
    {
        $withLogin = $request->boolean('create_login');

        $validated = $request->validate($this->rules(null, $withLogin));

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('doctors', 'public');
        }

        $doctor = DB::transaction(function () use ($validated, $request, $withLogin) {
            $userId = null;

            // Optional: create a login account with the "Doctor" role
            if ($withLogin) {
                $user = new User();
                $user->name = trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''));
                $user->email = $validated['email'];
                $user->password = Hash::make($validated['password']);
                $user->save();
                $user->assignRole('Doctor');

                $userId = $user->id;
            }

            $data = Arr::except($validated, ['specializations', 'password', 'password_confirmation']);
            $data['user_id'] = $userId;

            $doctor = Doctor::create($data);
            $doctor->specializations()->sync($validated['specializations']);

            return $doctor;
        });

        return redirect()
            ->route('doctors.show', $doctor)
            ->with('success', "Doctor added successfully. Code: {$doctor->fresh()->doctor_code}. Now set the weekly schedule.");
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['department', 'specializations', 'user']);

        $schedules = $doctor->schedules()->orderBy('start_time')->get()->groupBy('day_of_week');

        $upcomingLeaves = $doctor->leaves()
            ->whereDate('date_to', '>=', now()->toDateString())
            ->orderBy('date_from')
            ->get();

        $onLeaveToday = $doctor->isOnLeave();

        // Doctor-wise appointment summary
        $appointmentStats = [
            'today' => PatientAppointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', now()->toDateString())
                ->whereIn('status', PatientAppointment::BLOCKING)
                ->count(),
            'upcoming' => PatientAppointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', '>', now()->toDateString())
                ->whereIn('status', ['Scheduled', 'Confirmed'])
                ->count(),
        ];

        return view('backend.doctors.show', compact(
            'doctor',
            'schedules',
            'upcomingLeaves',
            'onLeaveToday',
            'appointmentStats'
        ));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('specializations', 'user');

        return view('backend.doctors.edit', array_merge($this->formData(), ['doctor' => $doctor]));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate($this->rules($doctor, false));

        if ($request->hasFile('photo')) {
            if ($doctor->photo) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $validated['photo'] = $request->file('photo')->store('doctors', 'public');
        } else {
            unset($validated['photo']);
        }

        DB::transaction(function () use ($doctor, $validated) {
            $doctor->update(Arr::except($validated, ['specializations']));
            $doctor->specializations()->sync($validated['specializations']);

            // Keep the login account's display name in sync
            if ($doctor->user) {
                $doctor->user->name = $doctor->full_name;
                $doctor->user->save();
            }
        });

        return redirect()
            ->route('doctors.show', $doctor)
            ->with('success', 'Doctor updated successfully.');
    }

    /**
     * Soft delete: the record stays in the database.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Doctor removed successfully.');
    }

    /**
     * Only Active departments / specializations can be assigned to a doctor.
     */
    private function formData(): array
    {
        return [
            'departments'     => Department::where('status', 'Active')->orderBy('name')->get(),
            'specializations' => Specialization::where('status', 'Active')->orderBy('name')->get(),
        ];
    }

    private function rules(?Doctor $doctor = null, bool $withLogin = false): array
    {
        $rules = [
            'first_name'                  => 'required|string|max:255',
            'last_name'                   => 'nullable|string|max:255',
            'gender'                      => 'required|in:Male,Female,Other',
            'date_of_birth'               => 'nullable|date|before:today',
            'phone'                       => 'required|string|max:20',
            'email'                       => 'nullable|email|max:255',
            'photo'                       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'department_id'               => 'required|exists:departments,id',
            'specializations'             => 'required|array|min:1',
            'specializations.*'           => 'exists:specializations,id',
            'qualification'               => 'nullable|string|max:255',
            'medical_registration_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('doctors', 'medical_registration_number')->ignore($doctor?->id)
            ],
            'experience_years'            => 'nullable|integer|min:0|max:70',
            'consultation_fee'            => 'nullable|numeric|min:0',
            'joining_date'                => 'nullable|date',
            'bio'                         => 'nullable|string',
            'status'                      => 'required|in:Active,Inactive',
            'show_on_website'             => 'nullable|boolean',
            'is_featured'                 => 'nullable|boolean',
        ];

        if ($withLogin) {
            // Email becomes the login username, so it must be unique among users
            $rules['email'] = ['required', 'email', 'max:255', Rule::unique('users', 'email')];
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }
}

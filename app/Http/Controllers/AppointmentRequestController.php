<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientAppointment;
use App\Services\AppointmentSlotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Admin: appointment requests sent from the public website.
 */
class AppointmentRequestController extends Controller
{
    public function __construct(private AppointmentSlotService $slotService)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', AppointmentRequest::class);

        $restrictedDoctorId = $this->restrictedDoctorId();

        $scope = fn () => AppointmentRequest::query()
            ->when($restrictedDoctorId !== null, fn ($q) => $q->where('doctor_id', $restrictedDoctorId));

        $requests = $scope()->with(['department', 'doctor'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('preferred_date', $request->date))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('doctor_id') && $restrictedDoctorId === null,
                fn ($q) => $q->where('doctor_id', $request->doctor_id))
            // Pending first, then newest
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $counts = $scope()->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $departments = Department::orderBy('name')->get(['id', 'name']);
        $doctors = Doctor::orderBy('first_name')->get();

        return view('backend.appointment-requests.index', compact(
            'requests', 'counts', 'departments', 'doctors', 'restrictedDoctorId'
        ));
    }

    public function show(AppointmentRequest $appointmentRequest)
    {
        Gate::authorize('view', $appointmentRequest);

        $appointmentRequest->load(['department', 'doctor', 'patient', 'appointment.doctor', 'handledBy']);

        $user = auth()->user();

        $canHandle = $appointmentRequest->isPending()
            && $user->can('appointment-requests.update')
            && $user->can('patient-appointments.create');

        $matches = collect();
        $doctors = collect();

        if ($canHandle) {
            // Possible existing patients (same phone or MRN) so we do not create duplicates
            if ($user->can('patients.view')) {
                $matches = Patient::where('status', 'Active')
                    ->where(function ($q) use ($appointmentRequest) {
                        $q->where('phone', $appointmentRequest->phone)
                            ->orWhere('phone', $appointmentRequest->phone_normalized);

                        if ($appointmentRequest->mrn) {
                            $q->orWhere('mrn', $appointmentRequest->mrn);
                        }
                    })
                    ->limit(5)
                    ->get();
            }

            $doctors = Doctor::active()
                ->where(function ($q) use ($appointmentRequest) {
                    $q->where('department_id', $appointmentRequest->department_id);

                    if ($appointmentRequest->doctor_id) {
                        $q->orWhere('id', $appointmentRequest->doctor_id);
                    }
                })
                ->orderBy('first_name')
                ->get();
        }

        return view('backend.appointment-requests.show', compact(
            'appointmentRequest', 'canHandle', 'matches', 'doctors'
        ));
    }

    /**
     * Confirm: link or create the patient, then book the real appointment.
     */
    public function confirm(Request $request, AppointmentRequest $appointmentRequest)
    {
        Gate::authorize('update', $appointmentRequest);
        abort_unless($request->user()->can('patient-appointments.create'), 403);

        $validated = $request->validate([
            'patient_choice'   => ['required', 'regex:/^(new|\d+)$/'],
            'doctor_id'        => ['required', Rule::exists('doctors', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
        ]);

        $isNewPatient = $validated['patient_choice'] === 'new';

        if ($isNewPatient && ! $request->user()->can('patients.create')) {
            throw ValidationException::withMessages([
                'patient_choice' => 'You do not have permission to register new patients. Link an existing patient instead.',
            ]);
        }

        if (! $isNewPatient) {
            Patient::where('status', 'Active')->findOrFail((int) $validated['patient_choice']);
        }

        $appointment = DB::transaction(function () use ($appointmentRequest, $validated, $isNewPatient) {
            $locked = AppointmentRequest::whereKey($appointmentRequest->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'patient_choice' => 'This request has already been handled.',
                ]);
            }

            // 1) patient
            if ($isNewPatient) {
                // MRN is generated inside this transaction (see Patient::generateMrn)
                $patient = Patient::create([
                    'first_name'    => $locked->first_name,
                    'last_name'     => $locked->last_name,
                    'gender'        => $locked->gender,
                    'date_of_birth' => $locked->date_of_birth,
                    'phone'         => $locked->phone,
                    'email'         => $locked->email,
                    'status'        => 'Active',
                    'created_by'    => auth()->id(),
                ]);
            } else {
                $patient = Patient::findOrFail((int) $validated['patient_choice']);
            }

            // 2) slot (locked, so two staff members cannot take the same one)
            $doctor = Doctor::whereKey($validated['doctor_id'])->lockForUpdate()->firstOrFail();

            $slot = collect($this->slotService->slots($doctor, $validated['appointment_date']))
                ->firstWhere('start', $validated['start_time']);

            if (! $slot) {
                throw ValidationException::withMessages([
                    'start_time' => 'This time slot is not available (booked, outside the schedule, or on leave). Please choose another slot.',
                ]);
            }

            // 3) appointment
            $appointment = PatientAppointment::create([
                'patient_id'       => $patient->id,
                'doctor_id'        => $doctor->id,
                'appointment_date' => $validated['appointment_date'],
                'start_time'       => $slot['start'],
                'end_time'         => $slot['end'],
                'status'           => 'Confirmed',
                'reason'           => $locked->reason,
                'notes'            => 'Booked from online request ' . $locked->reference_no,
                'booked_by'        => auth()->id(),
            ]);

            // 4) close the request
            $locked->update([
                'status'         => 'Confirmed',
                'patient_id'     => $patient->id,
                'doctor_id'      => $doctor->id,
                'appointment_id' => $appointment->id,
                'handled_by'     => auth()->id(),
                'handled_at'     => now(),
            ]);

            return $appointment;
        });

        return redirect()
            ->route('appointment-requests.show', $appointmentRequest)
            ->with('success', 'Request confirmed. Appointment ' . $appointment->fresh()->appointment_no . ' has been booked.');
    }

    public function reject(Request $request, AppointmentRequest $appointmentRequest)
    {
        Gate::authorize('update', $appointmentRequest);

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        if (! $appointmentRequest->isPending()) {
            return back()->with('error', 'This request has already been handled.');
        }

        $appointmentRequest->update([
            'status'           => 'Rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'handled_by'       => auth()->id(),
            'handled_at'       => now(),
        ]);

        return back()->with('success', 'Request rejected.');
    }

    /**
     * Soft delete (for spam or test requests).
     */
    public function destroy(AppointmentRequest $appointmentRequest)
    {
        Gate::authorize('delete', $appointmentRequest);

        $appointmentRequest->delete();

        return redirect()
            ->route('appointment-requests.index')
            ->with('success', 'Request deleted.');
    }

    /**
     * Doctor role (without admin role): own doctor id, or 0 if no profile is linked.
     * Everyone else: null (no restriction).
     */
    private function restrictedDoctorId(): ?int
    {
        $user = auth()->user();

        if ($user->hasRole('Doctor') && ! $user->hasAnyRole(['Super Admin', 'Admin'])) {
            return (int) Doctor::where('user_id', $user->id)->value('id');
        }

        return null;
    }
}
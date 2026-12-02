<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientAppointment;
use App\Services\AppointmentSlotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PatientAppointmentController extends Controller
{
    public function __construct(private AppointmentSlotService $slotService) {}

    /**
     * Appointment list with filters.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', PatientAppointment::class);

        $restrictedDoctorId = $this->restrictedDoctorId();

        $appointments = PatientAppointment::with(['patient', 'doctor.department'])
            // Doctor role: own appointments only
            ->when($restrictedDoctorId !== null, fn($q) => $q->where('doctor_id', $restrictedDoctorId))
            ->when($request->filled('date'), fn($q) => $q->whereDate('appointment_date', $request->date))
            ->when(
                $request->filled('doctor_id') && $restrictedDoctorId === null,
                fn($q) => $q->where('doctor_id', $request->doctor_id)
            )
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('appointment_no', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($p) use ($search) {
                            $p->where('mrn', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('appointment_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        $doctors = Doctor::orderBy('first_name')->get();

        return view('backend.patient-appointments.index', compact('appointments', 'doctors', 'restrictedDoctorId'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', PatientAppointment::class);

        return view('backend.patient-appointments.create', array_merge($this->formData(), [
            'appointment'       => null,
            'selectedPatientId' => $request->query('patient_id'),
        ]));
    }

    /**
     * JSON: free slots for a doctor on a date (used by the booking form).
     */
    public function slots(Request $request)
    {
        abort_unless(
            $request->user()->can('patient-appointments.create') || $request->user()->can('patient-appointments.update'),
            403
        );

        $data = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date'      => 'required|date',
            'ignore'    => 'nullable|integer',
        ]);

        $doctor = Doctor::findOrFail($data['doctor_id']);

        $slots = $this->slotService->slots($doctor, $data['date'], $data['ignore'] ?? null);

        $message = null;
        if (empty($slots)) {
            $message = $doctor->isOnLeave($data['date'])
                ? 'The doctor is on leave on this date.'
                : 'No free slots on this date. Try another date.';
        }

        return response()->json(['slots' => $slots, 'message' => $message]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', PatientAppointment::class);

        $validated = $request->validate(array_merge($this->rules(), [
            'patient_id' => ['required', Rule::exists('patients', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
        ]));

        $appointment = $this->saveWithSlot($validated);

        return redirect()
            ->route('patient-appointments.show', $appointment)
            ->with('success', "Appointment booked. Number: {$appointment->fresh()->appointment_no}");
    }

    public function show(PatientAppointment $appointment)
    {
        Gate::authorize('view', $appointment);

        $appointment->load(['patient', 'doctor.department', 'bookedBy', 'medicalRecords']);

        return view('backend.patient-appointments.show', compact('appointment'));
    }

    public function edit(PatientAppointment $appointment)
    {
        Gate::authorize('update', $appointment);

        if (! $appointment->isReschedulable()) {
            return redirect()
                ->route('patient-appointments.show', $appointment)
                ->with('error', 'Only Scheduled or Confirmed appointments can be rescheduled.');
        }

        $appointment->load('patient');

        return view('backend.patient-appointments.edit', array_merge($this->formData(), [
            'appointment'       => $appointment,
            'selectedPatientId' => $appointment->patient_id,
        ]));
    }

    public function update(Request $request, PatientAppointment $appointment)
    {
        Gate::authorize('update', $appointment);

        if (! $appointment->isReschedulable()) {
            return redirect()
                ->route('patient-appointments.show', $appointment)
                ->with('error', 'Only Scheduled or Confirmed appointments can be rescheduled.');
        }

        $validated = $request->validate($this->rules());
        $validated['patient_id'] = $appointment->patient_id; // patient cannot be changed

        $this->saveWithSlot($validated, $appointment);

        return redirect()
            ->route('patient-appointments.show', $appointment)
            ->with('success', 'Appointment rescheduled successfully.');
    }

    /**
     * Move the appointment through its status flow.
     */
    public function updateStatus(Request $request, PatientAppointment $appointment)
    {
        Gate::authorize('update', $appointment);

        $validated = $request->validate([
            'status'              => ['required', Rule::in(PatientAppointment::STATUSES)],
            'cancellation_reason' => 'required_if:status,Cancelled|nullable|string|max:255',
        ]);

        if (! $appointment->canTransitionTo($validated['status'])) {
            return back()->with('error', "An appointment that is {$appointment->status} cannot be changed to {$validated['status']}.");
        }

        $appointment->status = $validated['status'];

        if ($validated['status'] === 'Cancelled') {
            $appointment->cancellation_reason = $validated['cancellation_reason'];
        }

        $appointment->save();

        return back()->with('success', "Appointment marked as {$appointment->status}.");
    }
 
    // ------------------------------------------------------------------

    /**
     * Book or reschedule inside a transaction.
     * The doctor row is locked, so two people cannot take the same slot at the same time.
     */
    private function saveWithSlot(array $validated, ?PatientAppointment $appointment = null): PatientAppointment
    {
        return DB::transaction(function () use ($validated, $appointment) {
            $doctor = Doctor::whereKey($validated['doctor_id'])->lockForUpdate()->firstOrFail();

            $slots = $this->slotService->slots($doctor, $validated['appointment_date'], $appointment?->id);
            $slot = collect($slots)->firstWhere('start', $validated['start_time']);

            if (! $slot) {
                throw ValidationException::withMessages([
                    'start_time' => 'This time slot is not available (already booked, outside the doctor\'s schedule, or on leave). Please choose another slot.',
                ]);
            }

            $data = [
                'patient_id'       => $validated['patient_id'],
                'doctor_id'        => $doctor->id,
                'appointment_date' => $validated['appointment_date'],
                'start_time'       => $slot['start'],
                'end_time'         => $slot['end'],
                'reason'           => $validated['reason'] ?? null,
                'notes'            => $validated['notes'] ?? null,
            ];

            if ($appointment) {
                $appointment->update($data);

                return $appointment;
            }

            $data['status'] = 'Scheduled';
            $data['booked_by'] = auth()->id();

            return PatientAppointment::create($data);
        });
    }

    /**
     * Doctor role (without admin role): the doctor's own id, or 0 if no profile is linked.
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

    private function formData(): array
    {
        return [
            'patients' => Patient::where('status', 'Active')->orderBy('first_name')->get(),
            'doctors'  => Doctor::active()->with('department')->orderBy('first_name')->get(),
        ];
    }

    private function rules(): array
    {
        return [
            'doctor_id'        => ['required', Rule::exists('doctors', 'id')->whereNull('deleted_at')->where('status', 'Active')],
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'reason'           => 'nullable|string|max:1000',
            'notes'            => 'nullable|string|max:1000',
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientAppointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdmissionController extends Controller
{
    public function index(Request $request)
    {
        $admissions = Admission::with(['patient', 'doctor', 'stays.bed.room'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('admission_no', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($p) use ($search) {
                            $p->where('mrn', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('doctor_id'), fn($q) => $q->where('doctor_id', $request->doctor_id))
            // Currently admitted patients first
            ->orderByRaw("CASE WHEN status = 'Admitted' THEN 0 ELSE 1 END")
            ->orderByDesc('admitted_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'admitted'        => Admission::where('status', 'Admitted')->count(),
            'availableBeds'   => $this->availableBedsQuery()->count(),
            'dischargedToday' => Admission::whereDate('discharged_at', now()->toDateString())->count(),
        ];

        $doctors = Doctor::orderBy('first_name')->get();

        return view('backend.admissions.index', compact('admissions', 'stats', 'doctors'));
    }

    /**
     * Optional ?patient_id= or ?appointment= pre-fills the form.
     */
    public function create(Request $request)
    {
        $appointment = $request->filled('appointment')
            ? PatientAppointment::find($request->appointment)
            : null;

        $selectedPatientId = $request->query('patient_id', $appointment?->patient_id);

        return view('backend.admissions.create', array_merge($this->formData(), [
            'appointment'       => $appointment,
            'selectedPatientId' => $selectedPatientId,
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
            'doctor_id' => ['required', Rule::exists('doctors', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
            'bed_id' => 'required|exists:beds,id',
            'appointment_id' => ['nullable', Rule::exists('patient_appointments', 'id')
                ->where('patient_id', $request->input('patient_id'))],
            'admitted_at' => 'required|date|before_or_equal:now',
            'admission_reason' => 'required|string|max:2000',
            'diagnosis_on_admission' => 'nullable|string|max:2000',
        ]);

        $admission = DB::transaction(function () use ($validated) {
            // Lock the patient row so the same patient cannot be admitted twice at once
            $patient = Patient::whereKey($validated['patient_id'])->lockForUpdate()->firstOrFail();

            $alreadyAdmitted = Admission::where('patient_id', $patient->id)
                ->where('status', 'Admitted')
                ->exists();

            if ($alreadyAdmitted) {
                throw ValidationException::withMessages([
                    'patient_id' => 'This patient is already admitted. Discharge the current admission first.',
                ]);
            }

            $bed = $this->lockAvailableBed((int) $validated['bed_id']);

            $admission = Admission::create([
                'patient_id'             => $patient->id,
                'doctor_id'              => $validated['doctor_id'],
                'appointment_id'         => $validated['appointment_id'] ?? null,
                'admitted_at'            => $validated['admitted_at'],
                'admission_reason'       => $validated['admission_reason'],
                'diagnosis_on_admission' => $validated['diagnosis_on_admission'] ?? null,
                'status'                 => 'Admitted',
                'admitted_by'            => auth()->id(),
            ]);

            $admission->stays()->create([
                'bed_id'       => $bed->id,
                'from_at'      => $validated['admitted_at'],
                'daily_charge' => $bed->room->type->daily_charge,
            ]);

            $bed->update(['status' => 'Occupied']);

            return $admission;
        });

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', "Patient admitted. Admission number: {$admission->fresh()->admission_no}");
    }

    public function show(Admission $admission)
    {
        $admission->load([
            'patient',
            'doctor.department',
            'appointment',
            'admittedBy',
            'dischargedBy',
            'stays.bed.room.type',
            'currentStay.bed.room',
        ]);

        $doctors = Doctor::active()->orderBy('first_name')->get();

        // Beds the patient could be moved to (only needed while admitted)
        $transferBeds = $admission->isActive() ? $this->groupedAvailableBeds() : collect();

        return view('backend.admissions.show', compact('admission', 'doctors', 'transferBeds'));
    }

    /**
     * Change attending doctor / admission details while the patient is admitted.
     */
    public function update(Request $request, Admission $admission)
    {
        if (! $admission->isActive()) {
            return back()->with('error', 'A discharged admission cannot be edited.');
        }

        $validated = $request->validate([
            'doctor_id' => ['required', Rule::exists('doctors', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
            'admission_reason'       => 'required|string|max:2000',
            'diagnosis_on_admission' => 'nullable|string|max:2000',
        ]);

        $admission->update($validated);

        return back()->with('success', 'Admission details updated.');
    }

    /**
     * Move the patient to another bed.
     * Old bed -> Cleaning, new bed -> Occupied.
     */
    public function transfer(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'bed_id' => 'required|exists:beds,id',
            'note'   => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($admission, $validated) {
            $locked = Admission::whereKey($admission->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isActive()) {
                throw ValidationException::withMessages(['bed_id' => 'Only an admitted patient can be transferred.']);
            }

            $current = $locked->stays()->whereNull('to_at')->lockForUpdate()->firstOrFail();

            if ((int) $current->bed_id === (int) $validated['bed_id']) {
                throw ValidationException::withMessages(['bed_id' => 'The patient is already in this bed.']);
            }

            $newBed = $this->lockAvailableBed((int) $validated['bed_id']);
            $now = now();

            // Close the old stay and release the old bed for cleaning
            $current->update(['to_at' => $now]);
            Bed::whereKey($current->bed_id)->update(['status' => 'Cleaning']);

            // Open the new stay
            $locked->stays()->create([
                'bed_id'       => $newBed->id,
                'from_at'      => $now,
                'daily_charge' => $newBed->room->type->daily_charge,
                'note'         => $validated['note'] ?? null,
            ]);

            $newBed->update(['status' => 'Occupied']);
        });

        return back()->with('success', 'Patient transferred to the new bed. The old bed is marked for cleaning.');
    }

    /**
     * Discharge: closes the stay and sends the bed to Cleaning.
     */
    public function discharge(Request $request, Admission $admission)
    {
        $admission->load('currentStay');

        $earliest = ($admission->currentStay?->from_at ?? $admission->admitted_at)->format('Y-m-d H:i:s');

        $validated = $request->validate([
            'discharged_at'       => "required|date|after_or_equal:{$earliest}|before_or_equal:now",
            'discharge_type'      => ['required', Rule::in(Admission::DISCHARGE_TYPES)],
            'discharge_diagnosis' => 'required|string|max:2000',
            'discharge_summary'   => 'required|string|max:5000',
            'follow_up_advice'    => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($admission, $validated) {
            $locked = Admission::whereKey($admission->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isActive()) {
                throw ValidationException::withMessages(['discharged_at' => 'This patient is already discharged.']);
            }

            $current = $locked->stays()->whereNull('to_at')->lockForUpdate()->first();

            if ($current) {
                $current->update(['to_at' => $validated['discharged_at']]);
                Bed::whereKey($current->bed_id)->update(['status' => 'Cleaning']);
            }

            $locked->update(array_merge($validated, [
                'status'        => 'Discharged',
                'discharged_by' => auth()->id(),
            ]));
        });

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', 'Patient discharged. The bed is marked for cleaning.');
    }

    /**
     * Printable discharge summary (discharged admissions only).
     */
    public function summary(Admission $admission)
    {
        if ($admission->isActive()) {
            return redirect()
                ->route('admissions.show', $admission)
                ->with('error', 'The discharge summary is available after discharge.');
        }

        $admission->load(['patient', 'doctor.department', 'stays.bed.room.type', 'dischargedBy']);

        return view('backend.admissions.summary', compact('admission'));
    }

    // ------------------------------------------------------------------

    private function availableBedsQuery()
    {
        return Bed::available()->whereHas('room', fn($q) => $q->where('status', 'Active'));
    }

    /**
     * Available beds grouped by room (for <optgroup> dropdowns).
     */
    private function groupedAvailableBeds()
    {
        return $this->availableBedsQuery()
            ->with('room.type')
            ->get()
            ->sortBy(fn(Bed $bed) => [$bed->room->room_number, strlen($bed->bed_number), $bed->bed_number])
            ->groupBy('room_id');
    }

    /**
     * Lock the bed row and make sure it can really be used right now.
     */
    private function lockAvailableBed(int $bedId): Bed
    {
        $bed = Bed::with('room.type')->whereKey($bedId)->lockForUpdate()->firstOrFail();

        if ($bed->status !== 'Available' || $bed->room->status !== 'Active') {
            throw ValidationException::withMessages([
                'bed_id' => 'This bed is not available any more. Please choose another bed.',
            ]);
        }

        return $bed;
    }

    private function formData(): array
    {
        return [
            // Only active patients who are not already admitted
            'patients' => Patient::where('status', 'Active')
                ->whereDoesntHave('admissions', fn($q) => $q->where('status', 'Admitted'))
                ->orderBy('first_name')
                ->get(),
            'doctors'  => Doctor::active()->with('department')->orderBy('first_name')->get(),
            'beds'     => $this->groupedAvailableBeds(),
        ];
    }
}

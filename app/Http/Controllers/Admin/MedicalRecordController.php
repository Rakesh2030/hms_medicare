<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\PatientAppointment;
use App\Models\PatientHistoryAccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MedicalRecordController extends Controller
{
    /**
     * Patient history (every view is logged).
     */
    public function index(Patient $patient)
    {
        Gate::authorize('viewAny', MedicalRecord::class);

        $records = $patient->medicalRecords()
            ->with(['recorder', 'doctor'])
            ->latest('visit_date')
            ->latest('id')
            ->paginate(10);

        PatientHistoryAccessLog::record($patient, 'viewed');

        return view('backend.patients.history.index', compact('patient', 'records'));
    }

    /**
     * Optional ?appointment=ID pre-fills the form from that visit.
     */
    public function create(Request $request, Patient $patient)
    {
        Gate::authorize('create', MedicalRecord::class);

        $appointment = $request->filled('appointment')
            ? PatientAppointment::where('patient_id', $patient->id)->find($request->appointment)
            : null;

        return view('backend.patients.history.create', array_merge(
            compact('patient', 'appointment'),
            $this->doctorData()
        ));
    }

    public function store(Request $request, Patient $patient)
    {
        Gate::authorize('create', MedicalRecord::class);

        $validated = $request->validate(array_merge($this->rules(), [
            // The appointment must belong to this same patient
            'appointment_id' => ['nullable', Rule::exists('patient_appointments', 'id')
                ->where('patient_id', $patient->id)],
        ]));

        // Set server-side, never trusted from the form
        $validated['patient_id']  = $patient->id;
        $validated['recorded_by'] = auth()->id();

        // If the logged-in user is a doctor and none was picked, use their own profile
        $validated['doctor_id'] = $validated['doctor_id']
            ?? Doctor::where('user_id', auth()->id())->value('id');

        MedicalRecord::create($validated);

        PatientHistoryAccessLog::record($patient, 'created');

        return redirect()
            ->route('patients.history.index', $patient)
            ->with('success', 'Medical record added successfully.');
    }

    public function edit(Patient $patient, MedicalRecord $record)
    {
        abort_if($record->patient_id !== $patient->id, 404);
        Gate::authorize('update', $record);

        return view('backend.patients.history.edit', array_merge(
            compact('patient', 'record'),
            $this->doctorData()
        ));
    }

    public function update(Request $request, Patient $patient, MedicalRecord $record)
    {
        abort_if($record->patient_id !== $patient->id, 404);
        Gate::authorize('update', $record);

        $record->update($request->validate($this->rules()));

        PatientHistoryAccessLog::record($patient, 'updated');

        return redirect()
            ->route('patients.history.index', $patient)
            ->with('success', 'Medical record updated successfully.');
    }

    private function doctorData(): array
    {
        return [
            'doctors'         => Doctor::active()->orderBy('first_name')->get(),
            'currentDoctorId' => Doctor::where('user_id', auth()->id())->value('id'),
        ];
    }

    private function rules(): array
    {
        return [
            'doctor_id'       => 'nullable|exists:doctors,id',
            'visit_date'      => 'required|date|before_or_equal:today',
            'visit_type'      => 'required|in:OPD,IPD,Emergency,Follow-up',
            'chief_complaint' => 'required|string',
            'symptoms'        => 'nullable|string',
            'diagnosis'       => 'required|string',
            'treatment'       => 'nullable|string',
            'prescription'    => 'nullable|string',
            'lab_tests'       => 'nullable|string',
            'blood_pressure'  => 'nullable|string|max:20',
            'pulse_rate'      => 'nullable|integer|min:20|max:300',
            'temperature'     => 'nullable|numeric|min:90|max:115',
            'weight'          => 'nullable|numeric|min:0.5|max:500',
            'follow_up_date'  => 'nullable|date|after_or_equal:visit_date',
            'notes'           => 'nullable|string',
        ];
    }
}

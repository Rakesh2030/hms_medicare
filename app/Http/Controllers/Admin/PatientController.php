<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('mrn', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('backend.patients.index', compact('patients'));
    }

    /**
     * Registration form.
     */
    public function create()
    {
        return view('backend.patients.create');
    }

    /**
     * Register a new patient (MRN is generated automatically).
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('patients', 'public');
        }

        $validated['created_by'] = auth()->id();

        // Transaction is required so MRN generation (lockForUpdate) is safe.
        $patient = DB::transaction(fn() => Patient::create($validated));

        return redirect()
            ->route('patients.index')
            ->with('success', "Patient registered successfully. MRN: {$patient->mrn}");
    }

    /**
     * Patient profile page.
     */
    public function show(Patient $patient)
    {
        $patient->load('creator');

        return view('backend.patients.show', compact('patient'));
    }

    /**
     * Edit form.
     */
    public function edit(Patient $patient)
    {
        return view('backend.patients.edit', compact('patient'));
    }

    /**
     * Update patient details (MRN can never be changed).
     */
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            if ($patient->photo) {
                Storage::disk('public')->delete($patient->photo);
            }
            $validated['photo'] = $request->file('photo')->store('patients', 'public');
        } else {
            unset($validated['photo']);
        }

        $patient->update($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    /**
     * Soft delete (record stays in database).
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient removed successfully.');
    }

    /**
     * Shared validation rules for store and update.
     */
    private function rules(): array
    {
        return [
            'first_name'                 => 'required|string|max:255',
            'last_name'                  => 'nullable|string|max:255',
            'gender'                     => 'required|in:Male,Female,Other',
            'date_of_birth'              => 'required|date|before_or_equal:today',
            'blood_group'                => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'photo'                      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'phone'                      => 'required|string|max:20',
            'email'                      => 'nullable|email|max:255',
            'address'                    => 'nullable|string',
            'city'                       => 'nullable|string|max:255',
            'state'                      => 'nullable|string|max:255',
            'pincode'                    => 'nullable|string|max:10',
            'emergency_contact_name'     => 'nullable|string|max:255',
            'emergency_contact_phone'    => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:255',
            'allergies'                  => 'nullable|string',
            'chronic_conditions'         => 'nullable|string',
            'status'                     => 'required|in:Active,Inactive',
        ];
    }
}

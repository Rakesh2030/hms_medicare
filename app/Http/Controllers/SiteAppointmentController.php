<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Department;
use App\Models\Doctor;
use App\Services\AppointmentSlotService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Public appointment page: shows the form, lists free slots and saves requests.
 */
class SiteAppointmentController extends Controller
{
    private const MAX_DAYS_AHEAD = 60;

    public function __construct(private AppointmentSlotService $slotService)
    {
    }

    public function create(Request $request)
    {
        $departments = Department::where('status', 'Active')->orderBy('name')->get(['id', 'name']);

        // Only doctors marked "Show on website" can be booked online
        $doctors = Doctor::active()
            ->where('show_on_website', true)
            ->orderBy('first_name')
            ->get()
            ->map(fn (Doctor $doctor) => [
                'id'            => $doctor->id,
                'name'          => $doctor->display_name,
                'department_id' => $doctor->department_id,
                'fee'           => (float) $doctor->consultation_fee,
            ])
            ->values();

        // "Track your request": reference number + phone must both match
        $tracked = null;
        $searched = false;

        if ($request->filled('reference') && $request->filled('phone')) {
            $searched = true;

            $tracked = AppointmentRequest::with(['doctor', 'department', 'appointment.doctor'])
                ->where('reference_no', strtoupper(trim($request->reference)))
                ->where('phone_normalized', preg_replace('/\D/', '', $request->phone))
                ->first();
        }

        return view('site.appointment', [
            'departments' => $departments,
            'doctors'     => $doctors,
            'tracked'     => $tracked,
            'searched'    => $searched,
            'maxDate'     => now()->addDays(self::MAX_DAYS_AHEAD)->toDateString(),
        ]);
    }

    /**
     * JSON: free slots of a doctor on a date.
     */
    public function slots(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', Rule::exists('doctors', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')->where('show_on_website', true)],
            'date' => 'required|date|after_or_equal:today|before_or_equal:' . now()->addDays(self::MAX_DAYS_AHEAD)->toDateString(),
        ]);

        $doctor = Doctor::findOrFail($data['doctor_id']);
        $slots = $this->slotService->slots($doctor, $data['date']);

        $message = null;
        if (empty($slots)) {
            $message = $doctor->isOnLeave($data['date'])
                ? 'The doctor is on leave on this date. Please choose another date.'
                : 'No free slots on this date. Please choose another date.';
        }

        return response()->json([
            'slots'   => array_map(fn ($slot) => ['start' => $slot['start'], 'label' => $slot['label']], $slots),
            'message' => $message,
        ]);
    }

    public function store(Request $request)
    {
        // Honeypot: real visitors never see or fill this field. Bots get a fake "success".
        if ($request->filled('website')) {
            return redirect()->route('site.appointment')
                ->with('success', 'Thank you! Your appointment request has been received.');
        }

        $maxDate = now()->addDays(self::MAX_DAYS_AHEAD)->toDateString();

        $validated = $request->validate([
            'name'           => 'required|string|max:120',
            'email'          => 'required|email|max:150',
            'phone'          => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{7,25}$/'],
            'gender'         => 'required|in:Male,Female,Other',
            'date_of_birth'  => 'required|date|before:today|after:1900-01-01',
            'mrn'            => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'],
            'department_id'  => ['required', Rule::exists('departments', 'id')->where('status', 'Active')],
            'doctor_id'      => ['nullable', Rule::exists('doctors', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')->where('show_on_website', true)
                ->where('department_id', $request->input('department_id'))],
            'preferred_date' => "required|date|after_or_equal:today|before_or_equal:{$maxDate}",
            'preferred_time' => 'nullable|date_format:H:i',
            'reason'         => 'nullable|string|max:1000',
        ], [
            'phone.regex'         => 'Please enter a valid phone number.',
            'doctor_id.exists'    => 'The selected doctor is not available for this department.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
        ]);

        $digits = preg_replace('/\D/', '', $validated['phone']);

        if (strlen($digits) < 7) {
            throw ValidationException::withMessages(['phone' => 'Please enter a valid phone number.']);
        }

        // A time only makes sense with a doctor, and it must still be free
        $time = null;
        if (! empty($validated['doctor_id']) && ! empty($validated['preferred_time'])) {
            $doctor = Doctor::findOrFail($validated['doctor_id']);
            $stillFree = collect($this->slotService->slots($doctor, $validated['preferred_date']))
                ->contains('start', $validated['preferred_time']);

            if (! $stillFree) {
                throw ValidationException::withMessages([
                    'preferred_time' => 'That time slot has just been taken. Please choose another slot.',
                ]);
            }

            $time = $validated['preferred_time'];
        }

        // Do not accept the same request twice
        $duplicate = AppointmentRequest::where('status', 'Pending')
            ->where('phone_normalized', $digits)
            ->whereDate('preferred_date', $validated['preferred_date'])
            ->where('department_id', $validated['department_id'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'phone' => 'You already have a pending request for this department and date. Our team will contact you shortly.',
            ]);
        }

        $appointmentRequest = AppointmentRequest::create([
            'name'             => trim($validated['name']),
            'email'            => $validated['email'],
            'phone'            => $validated['phone'],
            'phone_normalized' => $digits,
            'gender'           => $validated['gender'],
            'date_of_birth'    => $validated['date_of_birth'],
            'mrn'              => ! empty($validated['mrn']) ? strtoupper($validated['mrn']) : null,
            'department_id'    => $validated['department_id'],
            'doctor_id'        => $validated['doctor_id'] ?? null,
            'preferred_date'   => $validated['preferred_date'],
            'preferred_time'   => $time,
            'reason'           => $validated['reason'] ?? null,
            'status'           => 'Pending',
            'ip_address'       => $request->ip(),
        ]);

        return redirect()
            ->route('site.appointment')
            ->with('success', "Thank you! Your request has been received. Your reference number is {$appointmentRequest->reference_no}. Please keep it to check your request status.");
    }
}
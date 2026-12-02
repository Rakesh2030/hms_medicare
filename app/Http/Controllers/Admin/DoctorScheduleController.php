<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
 
class DoctorScheduleController extends Controller
{
    /**
     * Manage page: weekly schedule + leaves.
     */
    public function index(Doctor $doctor)
    {
        $doctor->load('department');
 
        $schedules = $doctor->schedules()->orderBy('start_time')->get()->groupBy('day_of_week');
        $leaves = $doctor->leaves()->orderByDesc('date_from')->get();
 
        return view('backend.doctors.schedule', compact('doctor', 'schedules', 'leaves'));
    }
 
    /**
     * Add a weekly availability window.
     */
    public function store(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'day_of_week'   => ['required', Rule::in(DoctorSchedule::DAYS)],
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'slot_duration' => 'required|integer|in:10,15,20,30,45,60',
            'max_patients'  => 'nullable|integer|min:1|max:500',
        ]);
 
        // Block overlapping windows on the same day
        $overlaps = $doctor->schedules()
            ->where('day_of_week', $validated['day_of_week'])
            ->where('start_time', '<', $validated['end_time'] . ':00')
            ->where('end_time', '>', $validated['start_time'] . ':00')
            ->exists();
 
        if ($overlaps) {
            return back()
                ->withErrors(['start_time' => "This time overlaps an existing {$validated['day_of_week']} schedule."])
                ->withInput();
        }
 
        $doctor->schedules()->create($validated);
 
        return redirect()
            ->route('doctors.schedule.index', $doctor)
            ->with('success', 'Schedule added successfully.');
    }
 
    public function destroy(Doctor $doctor, DoctorSchedule $schedule)
    {
        abort_if($schedule->doctor_id !== $doctor->id, 404);
 
        $schedule->delete();
 
        return redirect()
            ->route('doctors.schedule.index', $doctor)
            ->with('success', 'Schedule removed.');
    }
 
    /**
     * Mark dates when the doctor is unavailable.
     */
    public function storeLeave(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
            'reason'    => 'nullable|string|max:255',
        ]);
 
        $doctor->leaves()->create($validated);
 
        return redirect()
            ->route('doctors.schedule.index', $doctor)
            ->with('success', 'Leave added successfully.');
    }
 
    public function destroyLeave(Doctor $doctor, DoctorLeave $leave)
    {
        abort_if($leave->doctor_id !== $doctor->id, 404);
 
        $leave->delete();
 
        return redirect()
            ->route('doctors.schedule.index', $doctor)
            ->with('success', 'Leave removed.');
    }
}
 

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BedController extends Controller
{
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'bed_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('beds', 'bed_number')->where('room_id', $room->id)
            ],
        ]);

        $room->beds()->create($validated);

        return redirect()
            ->route('rooms.show', $room)
            ->with('success', "Bed {$validated['bed_number']} added.");
    }

    /**
     * Staff can set Available / Cleaning / Maintenance.
     * "Occupied" is controlled by admissions and discharge.
     */
    public function updateStatus(Request $request, Room $room, Bed $bed)
    {
        abort_if($bed->room_id !== $room->id, 404);

        if ($bed->status === 'Occupied') {
            return back()->with('error', 'This bed is occupied. Discharge or transfer the patient first.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(Bed::MANUAL_STATUSES)],
        ]);

        $bed->update($validated);

        return back()->with('success', "Bed {$bed->bed_number} marked as {$bed->status}.");
    }

    public function destroy(Room $room, Bed $bed)
    {
        abort_if($bed->room_id !== $room->id, 404);

        if ($bed->status === 'Occupied') {
            return back()->with('error', 'This bed is occupied and cannot be removed.');
        }

        // Keep admission history intact
        if ($bed->stays()->exists()) {
            return back()->with('error', 'This bed has admission history and cannot be deleted. Set it to Maintenance instead.');
        }

        $bed->delete();

        return redirect()
            ->route('rooms.show', $room)
            ->with('success', 'Bed removed.');
    }
}

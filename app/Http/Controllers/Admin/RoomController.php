<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with(['type', 'department', 'beds'])
            ->when($request->filled('search'), fn($q) => $q->where('room_number', 'like', "%{$request->search}%"))
            ->when($request->filled('room_type_id'), fn($q) => $q->where('room_type_id', $request->room_type_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderBy('room_number')
            ->paginate(10)
            ->withQueryString();

        // Hospital-wide bed counts by status
        $bedStats = Bed::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $roomTypes = RoomType::orderBy('name')->get();

        return view('backend.rooms.index', compact('rooms', 'bedStats', 'roomTypes'));
    }

    public function create()
    {
        return view('backend.rooms.create', array_merge($this->formData(), ['room' => null]));
    }

    /**
     * Create the room and, optionally, its beds (numbered 1..N).
     */
    public function store(Request $request)
    {
        $validated = $request->validate(array_merge($this->rules(), [
            'bed_count' => 'nullable|integer|min:0|max:50',
        ]));

        $bedCount = (int) ($validated['bed_count'] ?? 0);
        unset($validated['bed_count']);

        $room = DB::transaction(function () use ($validated, $bedCount) {
            $room = Room::create($validated);

            for ($i = 1; $i <= $bedCount; $i++) {
                $room->beds()->create(['bed_number' => (string) $i]);
            }

            return $room;
        });

        return redirect()
            ->route('rooms.show', $room)
            ->with('success', "Room {$room->room_number} created with {$bedCount} bed(s).");
    }

    public function show(Room $room)
    {
        $room->load(['type', 'department', 'beds.currentStay.admission.patient']);

        return view('backend.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('backend.rooms.edit', array_merge($this->formData(), ['room' => $room]));
    }

    public function update(Request $request, Room $room)
    {
        $room->update($request->validate($this->rules($room)));

        return redirect()
            ->route('rooms.show', $room)
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->beds()->exists()) {
            return redirect()
                ->route('rooms.index')
                ->with('error', 'This room still has beds. Remove its beds first, or mark the room Inactive.');
        }

        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'roomTypes'   => RoomType::where('status', 'Active')->orderBy('name')->get(),
            'departments' => Department::where('status', 'Active')->orderBy('name')->get(),
        ];
    }

    private function rules(?Room $room = null): array
    {
        return [
            'room_number'   => ['required', 'string', 'max:20', Rule::unique('rooms', 'room_number')->ignore($room?->id)],
            'room_type_id'  => 'required|exists:room_types,id',
            'floor'         => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'notes'         => 'nullable|string',
            'status'        => 'required|in:Active,Inactive',
        ];
    }
}

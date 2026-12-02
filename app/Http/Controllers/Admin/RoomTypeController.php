<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('name')->paginate(10);
 
        return view('backend.room-types.index', compact('roomTypes'));
    }
 
    public function store(Request $request)
    {
        RoomType::create($request->validate($this->rules()));
 
        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type created successfully.');
    }
 
    public function edit(RoomType $roomType)
    {
        return view('backend.room-types.edit', compact('roomType'));
    }
 
    public function update(Request $request, RoomType $roomType)
    {
        $roomType->update($request->validate($this->rules($roomType)));
 
        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type updated successfully.');
    }
 
    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return redirect()
                ->route('room-types.index')
                ->with('error', 'Rooms use this type. Move them to another type first, or mark it Inactive.');
        }
 
        $roomType->delete();
 
        return redirect()
            ->route('room-types.index')
            ->with('success', 'Room type deleted successfully.');
    }
 
    private function rules(?RoomType $roomType = null): array
    {
        return [
            'name'         => ['required', 'string', 'max:255', Rule::unique('room_types', 'name')->ignore($roomType?->id)],
            'daily_charge' => 'required|numeric|min:0|max:9999999.99',
            'description'  => 'nullable|string',
            'status'       => 'required|in:Active,Inactive',
        ];
    }
}

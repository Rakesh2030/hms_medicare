<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpecializationController extends Controller
{
    public function index()
    {
        $specializations = Specialization::withCount('doctors')->orderBy('name')->paginate(10);

        return view('backend.specializations.index', compact('specializations'));
    }

    public function store(Request $request)
    {
        Specialization::create($request->validate($this->rules()));

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Specialization created successfully.');
    }

    public function edit(Specialization $specialization)
    {
        return view('backend.specializations.edit', compact('specialization'));
    }

    public function update(Request $request, Specialization $specialization)
    {
        $specialization->update($request->validate($this->rules($specialization)));

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Specialization updated successfully.');
    }

    public function destroy(Specialization $specialization)
    {
        if ($specialization->doctors()->exists()) {
            return redirect()
                ->route('specializations.index')
                ->with('error', 'This specialization is assigned to doctors. Remove it from them first, or mark it Inactive.');
        }

        $specialization->delete();

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Specialization deleted successfully.');
    }

    private function rules(?Specialization $specialization = null): array
    {
        return [
            'name'        => ['required', 'string', 'max:255', Rule::unique('specializations', 'name')->ignore($specialization?->id)],
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ];
    }
}

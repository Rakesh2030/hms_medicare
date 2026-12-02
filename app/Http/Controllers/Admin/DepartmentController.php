<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('doctors')->orderBy('name')->paginate(10);

        return view('backend.departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        Department::create($request->validate($this->rules()));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        return view('backend.departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($request->validate($this->rules($department)));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->doctors()->exists()) {
            return redirect()
                ->route('departments.index')
                ->with('error', 'This department has doctors assigned. Reassign them first, or mark the department Inactive.');
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    private function rules(?Department $department = null): array
    {
        return [
            'name'        => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department?->id)],
            'description' => 'nullable|string',
            'status'      => 'required|in:Active,Inactive',
        ];
    }
}

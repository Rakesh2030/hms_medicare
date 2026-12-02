<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\HospitalService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HospitalServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = HospitalService::with('department')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('service_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('backend.hospital-services.index', array_merge(compact('services'), $this->formData()));
    }

    public function store(Request $request)
    {
        HospitalService::create($request->validate($this->rules()));

        return redirect()
            ->route('hospital-services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(HospitalService $hospitalService)
    {
        return view('backend.hospital-services.edit', array_merge(
            ['service' => $hospitalService],
            $this->formData()
        ));
    }

    public function update(Request $request, HospitalService $hospitalService)
    {
        $hospitalService->update($request->validate($this->rules($hospitalService)));

        return redirect()
            ->route('hospital-services.index')
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Soft delete, so old invoices can still show the service name later.
     */
    public function destroy(HospitalService $hospitalService)
    {
        $hospitalService->delete();

        return redirect()
            ->route('hospital-services.index')
            ->with('success', 'Service deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'categories'  => HospitalService::CATEGORIES,
            'departments' => Department::where('status', 'Active')->orderBy('name')->get(),
        ];
    }

    private function rules(?HospitalService $service = null): array
    {
        return [
            'name'          => [
                'required',
                'string',
                'max:255',
                Rule::unique('hospital_services', 'name')->ignore($service?->id)->whereNull('deleted_at')
            ],
            'category'      => ['required', Rule::in(HospitalService::CATEGORIES)],
            'department_id' => 'nullable|exists:departments,id',
            'price'         => 'required|numeric|min:0|max:9999999.99',
            'description'   => 'nullable|string',
            'status'        => 'required|in:Active,Inactive',
        ];
    }
}

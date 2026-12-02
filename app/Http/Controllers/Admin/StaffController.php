<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\StaffMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staffMembers = StaffMember::with(['department', 'user'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('employee_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('staff_role'), fn($q) => $q->where('staff_role', $request->staff_role))
            ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $roleCounts = StaffMember::select('staff_role', DB::raw('count(*) as total'))
            ->groupBy('staff_role')
            ->pluck('total', 'staff_role');

        $departments = Department::orderBy('name')->get();

        return view('backend.staff.index', compact('staffMembers', 'roleCounts', 'departments'));
    }

    public function create()
    {
        return view('backend.staff.create', $this->formData());
    }

    public function store(Request $request)
    {
        $withLogin = $request->boolean('create_login');

        $validated = $request->validate($this->rules(null, $withLogin));

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('staff', 'public');
        }

        $staff = DB::transaction(function () use ($validated, $withLogin) {
            $data = Arr::except($validated, ['password', 'password_confirmation']);
            $data['user_id'] = $withLogin ? $this->createLogin($validated)->id : null;

            $staff = StaffMember::create($data);
            $staff->load('user');

            $this->syncLoginRole($staff);

            return $staff;
        });

        return redirect()
            ->route('staff.show', $staff)
            ->with('success', "Staff member added. Employee code: {$staff->fresh()->employee_code}");
    }

    public function show(StaffMember $staff)
    {
        $staff->load(['department', 'user.roles']);

        return view('backend.staff.show', compact('staff'));
    }

    public function edit(StaffMember $staff)
    {
        $staff->load('user');

        return view('backend.staff.edit', array_merge($this->formData(), ['staff' => $staff]));
    }

    public function update(Request $request, StaffMember $staff)
    {
        // A login can be added later if the staff member does not have one yet
        $withLogin = ! $staff->user_id && $request->boolean('create_login');

        $validated = $request->validate($this->rules($staff, $withLogin));

        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }
            $validated['photo'] = $request->file('photo')->store('staff', 'public');
        } else {
            unset($validated['photo']);
        }

        DB::transaction(function () use ($staff, $validated, $withLogin) {
            $data = Arr::except($validated, ['password', 'password_confirmation']);

            if ($withLogin) {
                $data['user_id'] = $this->createLogin($validated)->id;
            }

            $staff->update($data);
            $staff->load('user');

            // Keep the login's display name in sync
            if ($staff->user) {
                $staff->user->name = $staff->full_name;
                $staff->user->save();
            }

            // Role follows staff_role; Inactive staff lose their staff role (no panel access)
            $this->syncLoginRole($staff);
        });

        return redirect()
            ->route('staff.show', $staff)
            ->with('success', 'Staff member updated successfully.');
    }

    /**
     * Soft delete. The login account keeps existing but loses its staff role.
     */
    public function destroy(StaffMember $staff)
    {
        DB::transaction(function () use ($staff) {
            $staff->load('user');

            if ($staff->user) {
                foreach (StaffMember::ROLES as $role) {
                    $staff->user->removeRole($role);
                }
            }

            $staff->delete();
        });

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member removed successfully.');
    }

    /**
     * Admin sets a new password for the staff member's login.
     */
    public function resetPassword(Request $request, StaffMember $staff)
    {
        abort_unless($staff->user, 404);

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $staff->user->password = Hash::make($validated['password']);
        $staff->user->save();

        return back()->with('success', 'Password updated. Share it with the staff member securely.');
    }

    // ------------------------------------------------------------------

    private function createLogin(array $validated): User
    {
        $user = new User();
        $user->name = trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''));
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->save();

        return $user;
    }

    /**
     * Make the login's staff role match the staff record.
     * Other roles on the user (if any) are left alone.
     */
    private function syncLoginRole(StaffMember $staff): void
    {
        if (! $staff->user) {
            return;
        }

        foreach (StaffMember::ROLES as $role) {
            $staff->user->removeRole($role);
        }

        if ($staff->status === 'Active') {
            $staff->user->assignRole($staff->staff_role);
        }
    }

    private function formData(): array
    {
        return [
            'roles'       => StaffMember::ROLES,
            'shifts'      => StaffMember::SHIFTS,
            'departments' => Department::where('status', 'Active')->orderBy('name')->get(),
        ];
    }

    private function rules(?StaffMember $staff = null, bool $withLogin = false): array
    {
        $rules = [
            'staff_role'              => ['required', Rule::in(StaffMember::ROLES)],
            'department_id'           => 'nullable|exists:departments,id',
            'first_name'              => 'required|string|max:255',
            'last_name'               => 'nullable|string|max:255',
            'gender'                  => 'required|in:Male,Female,Other',
            'date_of_birth'           => 'nullable|date|before:today',
            'phone'                   => 'required|string|max:20',
            'email'                   => 'nullable|email|max:255',
            'photo'                   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'address'                 => 'nullable|string',
            'designation'             => 'nullable|string|max:255',
            'qualification'           => 'nullable|string|max:255',
            'shift'                   => ['required', Rule::in(StaffMember::SHIFTS)],
            'joining_date'            => 'nullable|date',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'status'                  => 'required|in:Active,Inactive',
        ];

        if ($withLogin) {
            // Email becomes the login username, so it must be unique among users
            $rules['email'] = ['required', 'email', 'max:255', Rule::unique('users', 'email')];
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }
}

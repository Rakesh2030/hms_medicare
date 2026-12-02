<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class PatientAuthController extends Controller
{
    // -----------------------------------------------------------------------
    // Registration
    // -----------------------------------------------------------------------

    public function showRegister()
    {
        return view('site.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|max:150|unique:users,email',
            'phone'    => 'nullable|string|max:25',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'    => 'An account with this email already exists. Please log in.',
            'password.confirmed' => 'The passwords do not match.',
        ]);

        $user = User::create([
            'name'     => trim($validated['name']),
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => $validated['password'],   // cast: hashed by User model
            'status'   => 'Active',
        ]);

        // Assign Patient role (Spatie) – never a privileged role
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Patient', 'guard_name' => 'web']);
            $user->assignRole($role);
        }

        Auth::login($user, remember: false);

        return redirect()->intended(route('site.appointment'))
            ->with('success', 'Welcome, ' . $user->name . '! Your account has been created.');
    }

    // -----------------------------------------------------------------------
    // Login
    // -----------------------------------------------------------------------

    public function showLogin()
    {
        return view('site.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Check the user exists and is not an admin
        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->hasAnyRole(['Super Admin', 'Admin', 'Doctor', 'Receptionist',
                'Nurse', 'Lab Technician', 'Pharmacist', 'Accountant'])) {
            return back()->withErrors([
                'email' => 'Please use the admin login panel for staff accounts.',
            ])->onlyInput('email');
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->onlyInput('email');
        }

        // Check account status
        if (Auth::user()->status !== 'Active') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Your account has been suspended. Please contact support.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('site.appointment'))
            ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
    }

    // -----------------------------------------------------------------------
    // Logout
    // -----------------------------------------------------------------------

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    // -----------------------------------------------------------------------
    // Settings / Profile
    // -----------------------------------------------------------------------

    public function showSettings()
    {
        return view('site.account.settings', ['user' => Auth::user()]);
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'                  => 'required|string|max:120',
            'email'                 => 'required|email|max:150|unique:users,email,' . $user->id,
            'phone'                 => 'nullable|string|max:25',
            'current_password'      => 'nullable|string',
            'password'              => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'That email address is already in use by another account.',
        ]);

        // Password change – only when the user fills the new password field
        if (!empty($validated['password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
            }
        }

        $user->update([
            'name'     => trim($validated['name']),
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => !empty($validated['password']) ? $validated['password'] : $user->password,
        ]);

        return back()->with('success', 'Your profile has been updated successfully.');
    }
}

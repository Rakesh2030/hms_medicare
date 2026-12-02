<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $token = request()->input('token', '');
        return view('backend.index', compact('token'));
    }
    public function LoginIndex(Request $request)
    {
        if ($request->user()) {
            return $request->user()->can('access admin panel')
                ? redirect()->route('admin.index')
                : redirect()->route('site.home');
        }

        $token = $request->input('token');
        return view('backend.auth.login', compact('token'));
    }

    public function RegisterIndex()
    {
        return view('backend.auth.register');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $throttleKey = Str::transliterate(Str::lower((string) $request->input('email')).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => ['Too many login attempts. Please try again in '.RateLimiter::availableIn($throttleKey).' seconds.'],
            ]);
        }

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => app()->environment('production') ? 'required' : 'nullable',
        ]);

        $credentials = Arr::except($validated, ['g-recaptcha-response']);

        if (app()->environment('production')) {
            $result = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ])->json();

            if (!($result['success'] ?? false)) {
                RateLimiter::hit($throttleKey, 60);
                return back()->withErrors(['captcha' => 'Captcha verification failed.'])->withInput();
            }
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->status !== null && Auth::user()->status !== 'active') {
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);
                return back()->withErrors(['email' => 'This account is not active.'])->onlyInput('email');
            }

            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);
            return Auth::user()->can('access admin panel')
                ? redirect()->intended(route('admin.index'))
                : redirect()->route('site.home');
        }
        RateLimiter::hit($throttleKey, 60);
        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'g-recaptcha-response' => app()->environment('production') ? 'required' : 'nullable',
        ]);

        if (app()->environment('production')) {
            $result = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ])->json();
            if (!($result['success'] ?? false)) {
                return back()->withErrors(['captcha' => 'Captcha verification failed.'])->withInput();
            }
        }

        // Create the user
        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        // Public registration never accepts a role from the request.
        $user->assignRole('Patient');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('site.home');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $throttleKey = 'password-reset:'.Str::lower((string) $request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            throw ValidationException::withMessages([
                'email' => ['Too many reset requests. Please try again in '.RateLimiter::availableIn($throttleKey).' seconds.'],
            ]);
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        RateLimiter::hit($throttleKey, 60);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()
            ->withErrors(['email' => __($status)])
            ->withInput();
    }

    public function showForgotPasswordForm()
    {
        return view('backend.auth.forgot-password');
    }

    public function showResetPasswordForm(Request $request, $token)
    {
        return view('backend.auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('admin.login')
                ->with('status', 'Password successfully updated!');
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    public function updatePasswordIndex()
    {
        return view('backend.auth.update-password');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($request->password);
        $user->save();
        $request->session()->regenerate();

        return redirect()->route('admin.index')->with('success', 'Password updated successfully!');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

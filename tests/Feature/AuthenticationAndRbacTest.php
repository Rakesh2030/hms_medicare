<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Appointment;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['password' => Hash::make('correct-password')]);
        $user->assignRole('Admin');

        $this->post(route('admin.login.post'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_inactive_account_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'status' => 'inactive',
            'password' => Hash::make('correct-password'),
        ]);
        $user->assignRole('Admin');

        $this->from(route('admin.login'))
            ->post(route('admin.login.post'), ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_an_invalid_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('correct-password')]);
        $user->assignRole('Admin');

        $this->from(route('admin.login'))
            ->post(route('admin.login.post'), ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_public_registration_always_assigns_patient_role(): void
    {
        $this->post(route('admin.register.post'), [
            'name' => 'Public Patient',
            'email' => 'patient@example.test',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'Super Admin',
        ])->assertRedirect(route('site.home'));

        $user = User::where('email', 'patient@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('Patient'));
        $this->assertFalse($user->hasRole('Super Admin'));
    }

    public function test_password_reset_link_can_be_requested(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('admin.forgot.password'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password')]);
        $token = Password::broker()->createToken($user);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_authenticated_user_can_change_their_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password')]);
        $user->assignRole('Admin');

        $this->actingAs($user)
            ->post(route('password.change.post'), [
                'current_password' => 'old-password',
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('admin.index'));

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_patient_cannot_open_protected_admin_submission_route(): void
    {
        $patient = User::factory()->create();
        $patient->assignRole('Patient');

        $this->actingAs($patient)
            ->get(route('admin.appointments.index'))
            ->assertForbidden();
    }

    public function test_doctor_can_view_but_not_delete_appointments(): void
    {
        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');
        $appointment = Appointment::create([
            'name' => 'Test Patient',
            'email' => 'test.patient@example.test',
            'phone' => '1234567890',
            'preferred_date' => now()->addDay()->toDateString(),
            'department' => 'General Medicine',
            'doctor' => 'Dr Test',
        ]);

        $this->actingAs($doctor)
            ->get(route('admin.appointments.index'))
            ->assertOk();

        $this->actingAs($doctor)
            ->delete(route('admin.appointments.destroy', $appointment))
            ->assertForbidden();
    }
}

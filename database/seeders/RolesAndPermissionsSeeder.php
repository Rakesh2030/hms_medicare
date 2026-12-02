<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'access admin panel',
            'dashboard.view',
            'appointments.view',
            'appointments.update',
            'appointments.delete',
            'messages.view',
            'messages.update',
            'messages.delete',
            'sliders.manage',
            'sliders.view',
            'sliders.create',
            'sliders.update',
            'sliders.delete',
            'settings.manage',
            'settings.view',
            'settings.update',
            'clients.manage',
            'clients.view',
            'clients.create',
            'clients.update',
            'clients.delete',
            'projects.manage',
            'projects.view',
            'projects.create',
            'projects.update',
            'projects.delete',
            'enquiries.view',
            'enquiries.delete',
            'careers.view',
            'careers.delete',
            'contacts.view',
            'contacts.delete',
            'users.manage',
            'roles.manage',
            'content.manage',
            // Patient management
            'patients.view',
            'patients.create',
            'patients.update',
            'patients.delete',
            'patient-history.view',
            'patient-history.create',
            'patient-history.update',
            // Patient appointments
            'patient-appointments.view',
            'patient-appointments.create',
            'patient-appointments.update',
            // Doctor management
            'doctors.view',
            'doctors.create',
            'doctors.update',
            'doctors.delete',
            'departments.view',
            'departments.create',
            'departments.update',
            'departments.delete',
            'specializations.view',
            'specializations.create',
            'specializations.update',
            'specializations.delete',
            'doctor-schedules.manage',
            // Hospital management
            'hospital-services.view',
            'hospital-services.create',
            'hospital-services.update',
            'hospital-services.delete',
            'room-types.manage',
            'rooms.view',
            'rooms.create',
            'rooms.update',
            'rooms.delete',
            'beds.manage',
            // Staff management
            'staff.view',
            'staff.create',
            'staff.update',
            'staff.delete',
            'staff.reset-password',
            // Billing
            'invoices.view',
            'invoices.create',
            'invoices.update',
            'invoices.cancel',
            'payments.create',
            // Online appointment requests
            'appointment-requests.view',
            'appointment-requests.update',
            'appointment-requests.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $all = Permission::all();
        $rolePermissions = [
            'Super Admin' => $all,
            'Admin' => $all,
            'Doctor' => [
                'access admin panel',
                'dashboard.view',
                'appointments.view',
                'appointments.update',
                'patients.view',
                'patients.create',
                'patients.update',
                'patient-history.view',
                'patient-history.create',
                'patient-history.update',
                'doctors.view',
                'patient-appointments.view',
                'patient-appointments.update',
                'rooms.view',
                'hospital-services.view',
                'appointment-requests.view'
            ],
            'Receptionist' => [
                'access admin panel',
                'dashboard.view',
                'appointments.view',
                'appointments.update',
                'messages.view',
                'messages.update',
                'patients.view',
                'patients.create',
                'patients.update',
                'doctors.view',
                'patient-appointments.view',
                'patient-appointments.create',
                'patient-appointments.update',
                'rooms.view',
                'hospital-services.view',
                'invoices.view',
                'invoices.create',
                'invoices.update',
                'payments.create',
                'appointment-requests.view',
                'appointment-requests.update'
            ],
            'Nurse' => [
                'access admin panel',
                'dashboard.view',
                'appointments.view',
                'patients.view',
                'patient-history.view',
                'doctors.view',
                'patient-appointments.view',
                'rooms.view',
                'beds.manage',
                'appointment-requests.view'
            ],
            'Lab Technician' => ['access admin panel', 'dashboard.view', 'patients.view'],
            'Pharmacist' => ['access admin panel', 'dashboard.view', 'patients.view'],
            'Accountant' => [
                'access admin panel',
                'dashboard.view',
                'patients.view',
                'hospital-services.view',
                'invoices.view',
                'invoices.create',
                'invoices.update',
                'payments.create',
            ],
            'Patient' => [],
        ];

        foreach ($rolePermissions as $name => $grants) {
            $role = Role::findOrCreate($name, 'web');
            $role->syncPermissions($grants);
        }

        // Preserve users while giving legacy accounts a safe, deterministic role.
        User::query()->each(function (User $user): void {
            if ($user->roles()->exists()) {
                return;
            }

            $legacyAdmin = Schema::hasColumn('users', 'is_admin') && (bool) $user->getRawOriginal('is_admin');
            $user->assignRole($legacyAdmin ? 'Admin' : 'Patient');
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

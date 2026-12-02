<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AppointmentRequest;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientAppointment;
use Illuminate\Support\Facades\DB;

/**
 * Builds the numbers for the hospital dashboard.
 * Each section is only calculated if the logged-in user has the matching permission,
 * so nobody sees data they are not allowed to open elsewhere.
 */
class HospitalDashboardService
{
    public function data(): array
    {
        $user = auth()->user();
        $today = now()->toDateString();
        $data = [];

        // ---------- Appointments (today) ----------
        if ($user->can('patient-appointments.view')) {
            $restricted = $this->restrictedDoctorId($user);

            $base = PatientAppointment::query()
                ->when($restricted !== null, fn($q) => $q->where('doctor_id', $restricted))
                ->whereDate('appointment_date', $today);

            $data['appointments'] = [
                'ownOnly'  => $restricted !== null,
                'total'    => (clone $base)->count(),
                'byStatus' => (clone $base)->select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')->pluck('total', 'status'),
                'list'     => (clone $base)->with(['patient', 'doctor'])->orderBy('start_time')->limit(10)->get(),
            ];
        }

        // ---------- Admissions ----------
        if ($user->can('admissions.view')) {
            $data['admissions'] = [
                'current'         => Admission::where('status', 'Admitted')->count(),
                'admittedToday'   => Admission::whereDate('admitted_at', $today)->count(),
                'dischargedToday' => Admission::whereDate('discharged_at', $today)->count(),
                'recent'          => Admission::with(['patient', 'doctor', 'currentStay.bed.room'])
                    ->where('status', 'Admitted')
                    ->latest('admitted_at')
                    ->limit(5)
                    ->get(),
            ];
        }

        // ---------- Online appointment requests ----------
        if ($user->can('appointment-requests.view')) {
            $restricted = $this->restrictedDoctorId($user);

            $data['requests'] = [
                'pending' => AppointmentRequest::where('status', 'Pending')
                    ->when($restricted !== null, fn($q) => $q->where('doctor_id', $restricted))
                    ->count(),
            ];
        }

        // ---------- Beds ----------
        if ($user->can('rooms.view')) {
            $byStatus = Bed::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')->pluck('total', 'status');

            $total = (int) $byStatus->sum();
            $occupied = (int) ($byStatus['Occupied'] ?? 0);

            $byType = Bed::join('rooms', 'beds.room_id', '=', 'rooms.id')
                ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
                ->select(
                    'room_types.name',
                    DB::raw('count(*) as total'),
                    DB::raw("SUM(CASE WHEN beds.status = 'Occupied' THEN 1 ELSE 0 END) as occupied")
                )
                ->groupBy('room_types.name')
                ->orderBy('room_types.name')
                ->get();

            $data['beds'] = [
                'total'     => $total,
                'available' => (int) ($byStatus['Available'] ?? 0),
                'occupied'  => $occupied,
                'cleaning'  => (int) ($byStatus['Cleaning'] ?? 0),
                'maintenance' => (int) ($byStatus['Maintenance'] ?? 0),
                'occupancy' => $total > 0 ? (int) round($occupied / $total * 100) : 0,
                'byType'    => $byType,
            ];
        }

        // ---------- Billing ----------
        if ($user->can('invoices.view')) {
            // Plain query builder on purpose: keeps payment_date as a 'Y-m-d' string key
            $daily = DB::table('payments')
                ->whereDate('payment_date', '>=', now()->subDays(6)->toDateString())
                ->selectRaw('payment_date, SUM(amount) as total')
                ->groupBy('payment_date')
                ->pluck('total', 'payment_date');

            $last7 = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $last7[] = [
                    'label' => $date->format('D d'),
                    'total' => (float) ($daily[$date->toDateString()] ?? 0),
                ];
            }

            $open = Invoice::whereIn('status', ['Issued', 'Partially Paid']);

            $data['billing'] = [
                'today'       => (float) DB::table('payments')->whereDate('payment_date', $today)->sum('amount'),
                'month'       => (float) DB::table('payments')
                    ->whereDate('payment_date', '>=', now()->startOfMonth()->toDateString())->sum('amount'),
                'outstanding' => (float) (clone $open)->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as due')->value('due'),
                'unpaidCount' => (clone $open)->count(),
                'last7'       => $last7,
                'oldestUnpaid' => Invoice::with('patient')
                    ->whereIn('status', ['Issued', 'Partially Paid'])
                    ->orderBy('invoice_date')
                    ->limit(5)
                    ->get(),
            ];
        }

        // ---------- Patients ----------
        if ($user->can('patients.view')) {
            $data['patients'] = [
                'total'     => Patient::count(),
                'thisMonth' => Patient::where('created_at', '>=', now()->startOfMonth())->count(),
            ];
        }

        // ---------- Doctors ----------
        if ($user->can('doctors.view')) {
            $data['doctors'] = [
                'active'  => Doctor::where('status', 'Active')->count(),
                'onLeave' => DoctorLeave::whereDate('date_from', '<=', $today)
                    ->whereDate('date_to', '>=', $today)
                    ->distinct()
                    ->count('doctor_id'),
            ];
        }

        return $data;
    }

    /**
     * A Doctor-role user (without an admin role) sees only their own appointments.
     */
    private function restrictedDoctorId($user): ?int
    {
        if ($user->hasRole('Doctor') && ! $user->hasAnyRole(['Super Admin', 'Admin'])) {
            return (int) Doctor::where('user_id', $user->id)->value('id');
        }

        return null;
    }
}

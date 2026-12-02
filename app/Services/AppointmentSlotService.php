<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\PatientAppointment;
use Carbon\Carbon;

class AppointmentSlotService
{
    /**
     * Free slots for a doctor on a date, built from the weekly schedule.
     *
     * Rules:
     *  - doctor must be Active and not on leave
     *  - slots are cut from each schedule window using its slot_duration
     *  - slots already booked (Scheduled / Confirmed / Checked-in / Completed) are removed
     *  - a window with max_patients reached shows no more slots
     *  - slots in the past (for today) are removed
     *
     * @return array<int, array{start: string, end: string, label: string}>
     */
    public function slots(Doctor $doctor, string $date, ?int $ignoreAppointmentId = null): array
    {
        $day = Carbon::parse($date)->startOfDay();

        if ($doctor->status !== 'Active' || $doctor->isOnLeave($day)) {
            return [];
        }

        $schedules = $doctor->schedules()
            ->where('day_of_week', $day->format('l'))
            ->orderBy('start_time')
            ->get();

        if ($schedules->isEmpty()) {
            return [];
        }

        // Start times (H:i) already taken that day
        $booked = PatientAppointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $day->toDateString())
            ->whereIn('status', PatientAppointment::BLOCKING)
            ->when($ignoreAppointmentId, fn($q) => $q->where('id', '!=', $ignoreAppointmentId))
            ->pluck('start_time')
            ->map(fn($time) => substr($time, 0, 5))
            ->all();

        $now = now();
        $slots = [];

        foreach ($schedules as $schedule) {
            $windowStart = substr($schedule->start_time, 0, 5);
            $windowEnd = substr($schedule->end_time, 0, 5);

            // How many are already booked inside this window?
            $bookedInWindow = collect($booked)
                ->filter(fn($time) => $time >= $windowStart && $time < $windowEnd)
                ->count();

            if ($schedule->max_patients && $bookedInWindow >= $schedule->max_patients) {
                continue;
            }

            $cursor = Carbon::parse($day->toDateString() . ' ' . $schedule->start_time);
            $end = Carbon::parse($day->toDateString() . ' ' . $schedule->end_time);
            $duration = max((int) $schedule->slot_duration, 1);

            while ($cursor->copy()->addMinutes($duration)->lte($end)) {
                $slotStart = $cursor->copy();
                $slotEnd = $cursor->copy()->addMinutes($duration);
                $key = $slotStart->format('H:i');

                if (! in_array($key, $booked, true) && $slotStart->gt($now)) {
                    $slots[] = [
                        'start' => $key,
                        'end'   => $slotEnd->format('H:i'),
                        'label' => $slotStart->format('h:i A') . ' - ' . $slotEnd->format('h:i A'),
                    ];
                }

                $cursor->addMinutes($duration);
            }
        }

        return $slots;
    }
}

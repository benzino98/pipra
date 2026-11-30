<?php

namespace App\Services;

use App\Models\Application;
use App\Models\WorkingDay;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlaCalculatorService
{
    /**
     * Plateau State statutory working hours: 08:00 to 16:00 (8 working hours/day).
     */
    public const WORK_DAY_START_HOUR = 8;
    public const WORK_DAY_END_HOUR = 16;
    public const WORK_HOURS_PER_DAY = 8.0;

    /**
     * Calculate working hours elapsed between two timestamps, accounting for
     * weekends, holidays, and statutory 08:00 - 16:00 business hours.
     */
    public function calculateWorkingHours(Carbon $startDate, ?Carbon $endDate = null): float
    {
        $endDate = $endDate ?? Carbon::now();

        if ($startDate->greaterThanOrEqualTo($endDate)) {
            return 0.0;
        }

        // Cache holiday dates in range
        $holidays = WorkingDay::where('is_holiday', true)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $cursor = $startDate->copy();
        $totalWorkingHours = 0.0;

        // Iterate day by day
        while ($cursor->toDateString() <= $endDate->toDateString()) {
            $dateStr = $cursor->toDateString();
            $isWeekend = $cursor->isWeekend();
            $isHoliday = in_array($dateStr, $holidays, true);

            if (!$isWeekend && !$isHoliday) {
                $dayStart = $cursor->copy()->setTime(self::WORK_DAY_START_HOUR, 0, 0);
                $dayEnd = $cursor->copy()->setTime(self::WORK_DAY_END_HOUR, 0, 0);

                // Determine effective start on this day
                $effectiveStart = $cursor->isSameDay($startDate) && $startDate->greaterThan($dayStart)
                    ? $startDate
                    : $dayStart;

                // Determine effective end on this day
                $effectiveEnd = $cursor->isSameDay($endDate) && $endDate->lessThan($dayEnd)
                    ? $endDate
                    : $dayEnd;

                // Clamp to business hours window
                if ($effectiveStart->lessThan($dayStart)) {
                    $effectiveStart = $dayStart;
                }
                if ($effectiveEnd->greaterThan($dayEnd)) {
                    $effectiveEnd = $dayEnd;
                }

                if ($effectiveEnd->greaterThan($effectiveStart)) {
                    $hours = $effectiveStart->diffInMinutes($effectiveEnd) / 60.0;
                    $totalWorkingHours += $hours;
                }
            }

            $cursor->addDay()->startOfDay();
        }

        return round($totalWorkingHours, 2);
    }

    /**
     * Compute comprehensive SLA status metrics for a given application.
     */
    public function getApplicationSlaMetrics(Application $application): array
    {
        $targetDays = $application->service?->target_sla_days ?? 5;
        $targetHours = $targetDays * self::WORK_HOURS_PER_DAY;

        // Start clock at completeness_confirmed_at (or submitted_at if screening was automatic)
        $startClock = $application->completeness_confirmed_at ?? $application->submitted_at;

        if (!$startClock) {
            return [
                'target_days'            => $targetDays,
                'target_hours'           => $targetHours,
                'elapsed_working_hours'  => 0.0,
                'elapsed_working_days'   => 0.0,
                'gross_calendar_days'    => 0,
                'remaining_hours'        => $targetHours,
                'is_paused'              => false,
                'pause_reason'           => null,
                'is_breached'            => false,
                'percentage_consumed'    => 0,
                'status_badge'           => 'not_started',
            ];
        }

        $endClock = $application->permit_issued_at ?? $application->decision_at ?? Carbon::now();

        // Calculate gross working hours from start to end/now
        $grossWorkingHours = $this->calculateWorkingHours(Carbon::parse($startClock), Carbon::parse($endClock));

        // Deduct paused time if clock was paused
        $pausedHours = 0.0;
        if ($application->status === 'deficiency' && $application->waiting_for_applicant_at) {
            $pausedHours += $this->calculateWorkingHours(
                Carbon::parse($application->waiting_for_applicant_at),
                Carbon::now()
            );
        }

        if ($application->security_clearance_pending_at && $application->waiting_for_external_at) {
            $pausedHours += $this->calculateWorkingHours(
                Carbon::parse($application->waiting_for_external_at),
                Carbon::now()
            );
        }

        $netWorkingHours = max(0.0, round($grossWorkingHours - $pausedHours, 2));
        $netWorkingDays = round($netWorkingHours / self::WORK_HOURS_PER_DAY, 1);
        $grossCalendarDays = Carbon::parse($startClock)->diffInDays(Carbon::parse($endClock));

        $remainingHours = round($targetHours - $netWorkingHours, 2);
        $isBreached = $remainingHours < 0;
        $percentageConsumed = $targetHours > 0 ? min(999, round(($netWorkingHours / $targetHours) * 100)) : 100;

        $isPaused = (bool) $application->is_clock_paused || $application->status === 'deficiency';
        $pauseReason = $application->clock_paused_reason;

        $badge = 'on_track';
        if ($application->status === 'approved' || $application->permit_issued_at) {
            $badge = $isBreached ? 'completed_overdue' : 'completed_on_time';
        } elseif ($isPaused) {
            $badge = 'clock_paused';
        } elseif ($isBreached) {
            $badge = 'breached';
        } elseif ($percentageConsumed >= 75) {
            $badge = 'approaching_deadline';
        }

        return [
            'target_days'            => $targetDays,
            'target_hours'           => $targetHours,
            'elapsed_working_hours'  => $netWorkingHours,
            'elapsed_working_days'   => $netWorkingDays,
            'gross_calendar_days'    => $grossCalendarDays,
            'remaining_hours'        => $remainingHours,
            'is_paused'              => $isPaused,
            'pause_reason'           => $pauseReason,
            'is_breached'            => $isBreached,
            'percentage_consumed'    => $percentageConsumed,
            'status_badge'           => $badge,
        ];
    }
}

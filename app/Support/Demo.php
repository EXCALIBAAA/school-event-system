<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Read-only access to the static prototype data in config/demo.php.
 *
 * Every lookup, sum and percentage lives here so Blade templates only
 * describe the UI. When this prototype is replaced by real models, this
 * class is the one place that has to change.
 */
class Demo
{
    /** All events, including proposals that are still pending. */
    public static function events(): Collection
    {
        return collect(config('demo.events', []));
    }

    /** Events that have been approved and can receive contributions. */
    public static function approvedEvents(): Collection
    {
        return static::events()->where('status', 'Approved')->values();
    }

    /** Proposals that still need an administrator decision. */
    public static function pendingEvents(): Collection
    {
        return static::events()->where('status', 'Pending')->values();
    }

    public static function payments(): Collection
    {
        return collect(config('demo.payments', []));
    }

    public static function expenses(): Collection
    {
        return collect(config('demo.expenses', []));
    }

    public static function users(): Collection
    {
        return collect(config('demo.users', []));
    }

    public static function notes(): Collection
    {
        return collect(config('demo.notes', []));
    }

    public static function logs(): Collection
    {
        return collect(config('demo.logs', []));
    }

    /**
     * Profile for a role: Student, Faculty or Administrator.
     */
    public static function profile(string $role): array
    {
        return config('demo.profiles.' . $role, [
            'name' => 'Guest',
            'email' => '',
            'role' => $role,
        ]);
    }

    /** Find an event by id, or null when it does not exist. */
    public static function event(int|string|null $id): ?array
    {
        return static::events()->firstWhere('id', (int) $id);
    }

    /**
     * Find an event or abort with a 404.
     *
     * Without this an unknown /events/{id} URL silently rendered the first
     * sample event, which made broken links hard to spot.
     */
    public static function eventOrFail(int|string|null $id): array
    {
        return static::event($id) ?? abort(404);
    }

    /** Every payment submitted by one student. */
    public static function paymentsFor(string $student): Collection
    {
        return static::payments()->where('student', $student)->values();
    }

    /**
     * Events happening on or after the prototype reference date, soonest first.
     *
     * The reference date keeps the demo deterministic: the sample data should
     * not change meaning every time the clock rolls over.
     */
    public static function upcomingEvents(int $limit = 3, bool $approvedOnly = false): Collection
    {
        $events = $approvedOnly ? static::approvedEvents() : static::events();
        $reference = strtotime((string) config('demo.referenceDate', 'today'));

        $upcoming = $events
            ->filter(fn (array $event) => strtotime($event['date']) >= $reference)
            ->sortBy('date')
            ->values();

        // If every sample event is in the past, show the most recent ones
        // instead of an empty card.
        if ($upcoming->isEmpty()) {
            $upcoming = $events->sortByDesc('date')->values();
        }

        return $upcoming->take($limit);
    }

    /**
     * The event highlighted in the "Event Progress" dashboard card.
     *
     * Students see the event they paid for most recently; staff see the event
     * that has collected the most money.
     */
    public static function focusEvent(string $role): ?array
    {
        $approved = static::approvedEvents();

        if ($role === 'Student') {
            $latest = static::paymentsFor(static::profile('Student')['name'])
                ->sortByDesc('date')
                ->first();

            return $approved->firstWhere('id', $latest['eventId'] ?? 0)
                ?? $approved->first()
                ?? static::events()->first();
        }

        return $approved->sortByDesc('collected')->first() ?? static::events()->first();
    }

    /**
     * Percentage clamped to 0-100 so a progress bar can never overflow or
     * show a negative width.
     */
    public static function percent(float|int $part, float|int $whole): float
    {
        if ($whole <= 0) {
            return 0.0;
        }

        return round(min(100, max(0, ($part / $whole) * 100)), 1);
    }

    /**
     * Collection and attendance percentages for one event.
     */
    public static function progressFor(array $event): array
    {
        $attending = $event['attending'] ?? $event['students'];

        return [
            'funds' => static::percent($event['collected'], $event['expected']),
            'attendance' => static::percent($attending, $event['students']),
            'attending' => $attending,
        ];
    }

    /** Format an amount in Philippine pesos, e.g. ₱1,500. */
    public static function peso(float|int $amount): string
    {
        return '₱' . number_format((float) $amount);
    }

    /** First letters of the first two words, e.g. "Maria Lopez" -> "ML". */
    public static function initials(string $name): string
    {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');
    }

    /** Local SVG thumbnail for each event card. */
    public static function thumbs(): array
    {
        return [
            1 => 'event-foundation.svg',
            2 => 'event-science.svg',
            3 => 'event-intramurals.svg',
            4 => 'event-concert.svg',
        ];
    }

    /** The most recent activity entries for the dashboard feed. */
    public static function activity(int $limit = 3): array
    {
        return array_slice(config('demo.dashboard.activity', []), 0, $limit);
    }

    /**
     * SVG geometry for the four-month funds chart.
     *
     * The weights in config/demo.php are relative, so the last point always
     * lands on the real computed total.
     */
    public static function fundsChart(string $role, float|int $total): array
    {
        $months = config('demo.dashboard.months', []);
        $weights = config('demo.dashboard.funds.' . $role, [1]);
        $maxWeight = max($weights) ?: 1;

        $width = 520;
        $height = 150;
        $top = 40;

        $series = array_map(fn (float $weight) => $total * ($weight / $maxWeight), $weights);
        $maxSeries = max($series) ?: 1;
        $count = count($series);
        $points = [];

        foreach ($series as $index => $value) {
            $x = $count > 1 ? ($index * $width) / ($count - 1) : $width / 2;
            $y = $height - (($value / $maxSeries) * ($height - $top));
            $points[] = [round($x, 1), round($y, 1)];
        }

        $line = collect($points)->map(fn (array $point) => $point[0] . ',' . $point[1])->implode(' ');
        $last = $points[count($points) - 1] ?? [0, $height];

        return [
            'months' => $months,
            'series' => $series,
            'points' => $points,
            'line' => $line,
            'area' => '0,' . $height . ' ' . $line . ' ' . $width . ',' . $height,
            'tooltipLeft' => number_format(($last[0] / $width) * 100, 2, '.', ''),
            'tooltipTop' => number_format(($last[1] / $height) * 100, 2, '.', ''),
            'gradient' => 'fundsFill' . $role,
        ];
    }
}

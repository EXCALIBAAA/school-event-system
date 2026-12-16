<?php

namespace Tests\Feature;

use App\Support\Demo;
use Tests\TestCase;

/**
 * Guards for the shared demo helpers, so a data change cannot quietly break
 * the pages that rely on them.
 */
class DemoDataTest extends TestCase
{
    public function test_percent_is_clamped_between_zero_and_one_hundred(): void
    {
        $this->assertSame(50.0, Demo::percent(50, 100));
        $this->assertSame(0.0, Demo::percent(0, 0));
        $this->assertSame(0.0, Demo::percent(-20, 100));
        $this->assertSame(100.0, Demo::percent(150, 100));
    }

    public function test_upcoming_events_exclude_events_in_the_past(): void
    {
        $reference = strtotime((string) config('demo.referenceDate'));

        foreach (Demo::upcomingEvents(10) as $event) {
            $this->assertGreaterThanOrEqual(
                $reference,
                strtotime($event['date']),
                $event['title'] . ' should not be listed as upcoming.'
            );
        }
    }

    public function test_upcoming_events_can_be_restricted_to_approved_ones(): void
    {
        foreach (Demo::upcomingEvents(10, true) as $event) {
            $this->assertSame('Approved', $event['status']);
        }
    }

    public function test_unknown_event_is_not_found_instead_of_falling_back(): void
    {
        $this->assertNull(Demo::event(999));
    }

    public function test_event_or_fail_returns_the_matching_event(): void
    {
        $this->assertSame('Foundation Day', Demo::eventOrFail(1)['title']);
    }

    public function test_profiles_and_users_come_from_the_same_people_list(): void
    {
        $users = Demo::users();
        $profile = Demo::profile('Student');

        $this->assertTrue($users->contains('name', $profile['name']));
        $this->assertSame($profile['email'], $users->firstWhere('name', $profile['name'])['email']);
    }

    public function test_funds_chart_ends_on_the_real_total(): void
    {
        $chart = Demo::fundsChart('Administrator', 1000);

        $this->assertCount(4, $chart['points']);
        $this->assertSame(1000.0, end($chart['series']));
        $this->assertNotEmpty($chart['line']);
    }
}

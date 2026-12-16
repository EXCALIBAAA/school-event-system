<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Every page of the prototype must render.
 *
 * This is the guard that stops a broken routes/web.php or a bad Blade
 * template from reaching the demo unnoticed.
 */
class EventFlowRoutesTest extends TestCase
{
    public static function pageProvider(): array
    {
        return [
            'login' => ['/login'],
            'student dashboard' => ['/student/dashboard'],
            'student events' => ['/student/events'],
            'student event details' => ['/student/events/1'],
            'student payments' => ['/student/payments'],
            'student payment history' => ['/student/payment-history'],
            'student profile' => ['/student/profile'],
            'faculty dashboard' => ['/faculty/dashboard'],
            'faculty events' => ['/faculty/events'],
            'faculty create event' => ['/faculty/events/create'],
            'faculty event details' => ['/faculty/events/1'],
            'faculty contributions' => ['/faculty/contributions'],
            'faculty payments' => ['/faculty/payments'],
            'faculty expenses' => ['/faculty/expenses'],
            'faculty liquidation' => ['/faculty/liquidation'],
            'faculty profile' => ['/faculty/profile'],
            'admin dashboard' => ['/admin/dashboard'],
            'admin users' => ['/admin/users'],
            'admin events' => ['/admin/events'],
            'admin event approvals' => ['/admin/event-approvals'],
            'admin payments' => ['/admin/payments'],
            'admin financial reports' => ['/admin/financial-reports'],
            'admin liquidation reviews' => ['/admin/liquidation-reviews'],
            'admin announcements' => ['/admin/announcements'],
            'admin profile' => ['/admin/profile'],
        ];
    }

    #[DataProvider('pageProvider')]
    public function test_page_renders(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_unknown_event_returns_not_found(): void
    {
        $this->get('/student/events/999')->assertNotFound();
        $this->get('/faculty/events/999')->assertNotFound();
    }

    public function test_old_organizer_urls_are_gone(): void
    {
        $this->get('/organizer/dashboard')->assertNotFound();
    }

    public function test_login_links_to_every_role_dashboard(): void
    {
        $response = $this->get('/login');

        $response->assertSee(route('student.dashboard'), false);
        $response->assertSee(route('faculty.dashboard'), false);
        $response->assertSee(route('admin.dashboard'), false);
    }
}

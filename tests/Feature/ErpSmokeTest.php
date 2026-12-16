<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('GSG WebSoft');
    }

    public function test_authenticated_owner_can_access_all_erp_pages(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $routes = [
            '/dashboard',
            '/leads',
            '/leads/followups',
            '/clients',
            '/packages',
            '/quotations',
            '/projects',
            '/projects/timeline',
            '/modules',
            '/milestones',
            '/tasks',
            '/payments',
            '/payments/outstanding',
            '/invoices',
            '/expenses',
            '/whatsapp',
            '/whatsapp/templates',
            '/reminders',
            '/reports/business',
            '/reports/projects',
            '/reports/financial',
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertStatus(200);
        }
    }
}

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
            '/masters',
            '/quotations',
            '/projects',
            '/projects/timeline',
            '/modules',
            '/milestones',
            '/tasks',
            '/testing',
            '/feedback',
            '/addons',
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
            '/settings',
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_leads_ajax_crud_and_status_reload(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $this->actingAs($user)->get('/leads/create')->assertStatus(200)->assertSee('Add New Lead');

        $clientRes = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Quick Client',
            'company' => 'Quick Co',
            'mobile' => '9811223344',
            'type' => 'Enterprise',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $clientId = $clientRes->json('client.id');
        $this->actingAs($user)->patchJson("/clients/{$clientId}/status", ['status' => 'Inactive'])
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->actingAs($user)->getJson('/clients')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);
        $this->actingAs($user)->deleteJson("/clients/{$clientId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('clients', ['id' => $clientId]);

        $create = $this->actingAs($user)->postJson('/leads', [
            'lead_date' => '2026-12-16',
            'client_name' => 'Amitabh Mehta',
            'company' => 'ABC Technologies',
            'mobile' => '9810011223',
            'source' => 'Website',
            'category' => 'CRM Development',
            'budget' => 250000,
            'status' => 'New',
        ]);
        $create->assertStatus(200)->assertJson(['success' => true]);
        $leadId = $create->json('lead.id');

        $this->actingAs($user)->get("/leads/{$leadId}/edit")->assertStatus(200)->assertSee('Edit Lead');

        $this->actingAs($user)->patchJson("/leads/{$leadId}/status", ['status' => 'Follow-up'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->patchJson("/leads/{$leadId}/followup", [
            'interaction_type' => 'First Call',
            'conversation_date' => '2026-12-16',
            'outcome' => 'Meeting Scheduled',
            'follow_up_date' => '2026-12-20',
            'status' => 'Follow-up',
            'notes' => 'First conversation done, client asked for a meeting',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $hist = $this->actingAs($user)->getJson("/leads/{$leadId}/followup-history")
            ->assertStatus(200)
            ->assertJsonCount(1, 'history');

        $logId = $hist->json('history.0.id');
        $this->actingAs($user)->patchJson("/leads/followup-logs/{$logId}", [
            'interaction_type' => 'Meeting',
            'conversation_date' => '2026-12-17',
            'outcome' => 'Meeting Done',
            'follow_up_date' => '2026-12-22',
            'status' => 'Quotation Sent',
            'notes' => 'Meeting completed, quotation shared',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->deleteJson("/leads/followup-logs/{$logId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('lead_followups', ['id' => $logId]);

        $this->actingAs($user)->getJson('/leads/followups?filter=upcoming')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'counts']);

        $this->actingAs($user)->putJson("/leads/{$leadId}", [
            'lead_date' => '2026-12-16',
            'client_name' => 'Amitabh Mehta',
            'company' => 'ABC Tech Updated',
            'mobile' => '9810011223',
            'source' => 'Website',
            'category' => 'CRM Development',
            'budget' => 300000,
            'status' => 'Quotation Sent',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/leads')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/leads/{$leadId}")
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSoftDeleted('leads', ['id' => $leadId]);
    }

    public function test_masters_ajax_crud_and_lead_integration(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $cat = $this->actingAs($user)->postJson('/masters', [
            'type' => 'category',
            'name' => 'SaaS Platform',
            'is_active' => 1,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $catId = $cat->json('master.id');

        $this->actingAs($user)->putJson("/masters/{$catId}", [
            'type' => 'category',
            'name' => 'Enterprise SaaS',
            'is_active' => 1,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $ind = $this->actingAs($user)->postJson('/masters', [
            'type' => 'industry',
            'name' => 'Healthcare & Clinics',
            'is_active' => 1,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->get('/leads/create')
            ->assertStatus(200)
            ->assertSee('Enterprise SaaS')
            ->assertSee('Healthcare &amp; Clinics', false);

        $this->actingAs($user)->deleteJson("/masters/{$catId}")
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSoftDeleted('masters', ['id' => $catId]);
        $this->actingAs($user)->deleteJson('/masters/' . $ind->json('master.id'))
            ->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_quotations_create_and_ajax_reload(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $client = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Rajesh Sharma',
            'company' => 'Sharma Exports',
            'mobile' => '9898989898',
        ])->json('client');

        $this->actingAs($user)->get('/quotations/create')->assertStatus(200)->assertSee('Create Quotation');

        $this->actingAs($user)->post('/quotations', [
            'quotation_date' => '2026-12-16',
            'expiry_date' => '2027-01-15',
            'client_id' => $client['id'],
            'project_name' => 'ERP Portal',
            'pricing_type' => 'Custom Module Pricing',
            'item_name' => ['Core ERP'],
            'item_qty' => [1],
            'item_price' => [150000],
            'gst_enabled' => 1,
            'gst_percent' => 18,
            'status' => 'Draft',
        ])->assertRedirect();

        $qtnId = \App\Models\Quotation::first()->id;

        $this->actingAs($user)->get("/quotations/{$qtnId}/edit")->assertStatus(200)->assertSee('Edit Quotation');

        $this->actingAs($user)->postJson("/quotations/{$qtnId}/status", ['status' => 'Sent'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/quotations')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->postJson('/settings', [
            'company_name' => 'GSG WebSoft Solutions',
            'address' => 'Ahmedabad, Gujarat',
            'gstin' => '24AABCG4521K1Z8',
            'email' => 'navneet@gsgwebsoft.com',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->get("/quotations/{$qtnId}/preview")
            ->assertStatus(200)
            ->assertSee('Ahmedabad, Gujarat');

        $this->actingAs($user)->deleteJson("/quotations/{$qtnId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('quotations', ['id' => $qtnId]);
    }

    public function test_projects_ajax_list_status_and_soft_delete(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $client = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Amit Patel',
            'company' => 'Patel Tech',
            'mobile' => '9876543210',
        ])->json('client');

        $this->actingAs($user)->get('/projects/create')->assertStatus(200)->assertSee('Create New Project');

        $this->actingAs($user)->post('/projects', [
            'name' => 'SaaS CRM Rollout',
            'client_id' => $client['id'],
            'expected_delivery' => '2027-02-01',
            'amount' => 250000,
            'priority' => 'High',
            'status' => 'Planning',
            'progress' => 20,
        ])->assertRedirect();

        $projectId = \App\Models\Project::first()->id;

        $this->actingAs($user)->get("/projects/{$projectId}/edit")->assertStatus(200)->assertSee('Edit Project');

        $this->actingAs($user)->patchJson("/projects/{$projectId}/status", ['status' => 'In Progress'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/projects')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/projects/{$projectId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('projects', ['id' => $projectId]);
    }

    public function test_quotation_convert_creates_milestone_wise_modules(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $client = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Karan Mehta',
            'company' => 'Mehta Systems',
            'mobile' => '9822334455',
        ])->json('client');

        $this->actingAs($user)->post('/quotations', [
            'quotation_date' => '2026-12-17',
            'expiry_date' => '2027-01-16',
            'client_id' => $client['id'],
            'project_name' => 'Enterprise Suite',
            'pricing_type' => 'Custom Module Pricing',
            'item_name' => ['Core CRM', 'Billing Engine'],
            'item_qty' => [1, 1],
            'item_price' => [100000, 50000],
            'gst_enabled' => 1,
            'gst_percent' => 18,
            'status' => 'Approved',
        ])->assertRedirect();

        $qtn = \App\Models\Quotation::latest('id')->first();
        $this->actingAs($user)->post("/quotations/{$qtn->id}/convert")->assertRedirect();

        $project = \App\Models\Project::where('quotation_id', $qtn->id)->firstOrFail();
        $this->actingAs($user)->get("/projects/{$project->id}")
            ->assertStatus(200)
            ->assertSee($project->code)
            ->assertSee('Milestone Delivery Roadmap');

        $this->actingAs($user)->get("/modules/create?project_id={$project->id}")
            ->assertStatus(200)
            ->assertSee('Module &amp; Milestone Assignment', false);
        $this->assertCount(2, $project->milestones);
        $this->assertCount(2, $project->modules);
        $this->assertNotNull($project->modules->first()->milestone_id);

        $modId = $project->modules->first()->id;
        $this->actingAs($user)->patchJson("/modules/{$modId}/status", ['status' => 'In Progress'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/modules')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/modules/{$modId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('project_modules', ['id' => $modId]);
    }

    public function test_tasks_ajax_board_move_and_soft_delete(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $client = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Riya Verma',
            'company' => 'Verma Digital',
            'mobile' => '9833445566',
        ])->json('client');

        $this->actingAs($user)->post('/projects', [
            'name' => 'Mobile App',
            'client_id' => $client['id'],
            'expected_delivery' => '2027-02-15',
            'amount' => 180000,
            'priority' => 'High',
            'status' => 'Planning',
            'progress' => 10,
        ])->assertRedirect();

        $project = \App\Models\Project::latest('id')->first();

        $this->actingAs($user)->get('/tasks/create')->assertStatus(200)->assertSee('Task &amp; Project Assignment', false);

        $this->actingAs($user)->post('/tasks', [
            'project_id' => $project->id,
            'title' => 'Design Onboarding Flow',
            'est_hours' => 6,
            'actual_hours' => 0,
            'priority' => 'High',
            'status' => 'To Do',
        ])->assertRedirect();

        $task = \App\Models\Task::latest('id')->first();

        $this->actingAs($user)->get("/tasks/{$task->id}")->assertStatus(200)->assertSee('Subtasks Checklist');

        $this->actingAs($user)->postJson("/tasks/{$task->id}/move", ['status' => 'In Progress'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/tasks')
            ->assertStatus(200)
            ->assertJsonStructure(['boardHtml', 'listHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/tasks/{$task->id}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);

        $mls = $this->actingAs($user)->postJson('/milestones', [
            'project_id' => $project->id,
            'title' => 'Phase 1 Sign-off',
            'due_date' => '2027-01-20',
            'amount' => 60000,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $mlsId = $mls->json('milestone.id');
        $this->actingAs($user)->postJson("/milestones/{$mlsId}/complete")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->actingAs($user)->getJson('/milestones')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);
        $this->actingAs($user)->deleteJson("/milestones/{$mlsId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('milestones', ['id' => $mlsId]);

        $tst = $this->actingAs($user)->postJson('/testing', [
            'project_id' => $project->id,
            'title' => 'Verify Login Flow',
            'test_type' => 'Functional',
            'severity' => 'High',
            'status' => 'Pending',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $tstId = $tst->json('test.id');
        $this->actingAs($user)->patchJson("/testing/{$tstId}/status", ['status' => 'Passed'])
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->actingAs($user)->deleteJson("/testing/{$tstId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('project_tests', ['id' => $tstId]);

        $fb = $this->actingAs($user)->postJson('/feedback', [
            'project_id' => $project->id,
            'title' => 'Great UI Design',
            'category' => 'UAT Approval',
            'rating' => 5,
            'feedback_date' => '2026-12-20',
            'comments' => 'Looks clean and fast',
            'status' => 'Open',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $fbId = $fb->json('feedback.id');
        $this->actingAs($user)->patchJson("/feedback/{$fbId}/status", ['status' => 'Approved'])
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->actingAs($user)->deleteJson("/feedback/{$fbId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('project_feedbacks', ['id' => $fbId]);

        $addonRes = $this->actingAs($user)->postJson('/addons', [
            'project_id' => $project->id,
            'title' => 'WhatsApp Bot Add-on',
            'amount' => 25000,
            'extra_days' => 5,
            'addon_date' => '2026-12-20',
            'status' => 'Approved',
            'add_to_modules' => 1,
        ])->assertStatus(200)->assertJson(['success' => true]);

        $project->refresh();
        $this->assertEquals(205000.0, (float) $project->amount);
        $this->assertEquals('2027-02-20', $project->expected_delivery);
        $this->assertTrue((bool) $addonRes->json('addon.module.is_addon'));

        $addonId = $addonRes->json('addon.id');
        $this->actingAs($user)->deleteJson("/addons/{$addonId}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('project_addons', ['id' => $addonId]);
    }

    public function test_payments_list_add_edit_status_and_soft_delete(): void
    {
        $this->seed();
        $user = User::where('email', 'navneet@gsgwebsoft.com')->firstOrFail();

        $client = $this->actingAs($user)->postJson('/clients', [
            'name' => 'Suresh Nair',
            'company' => 'Nair Systems',
            'mobile' => '9844556677',
        ])->json('client');

        $this->actingAs($user)->post('/projects', [
            'name' => 'Billing Suite',
            'client_id' => $client['id'],
            'expected_delivery' => '2027-03-01',
            'amount' => 100000,
            'priority' => 'High',
            'status' => 'Planning',
            'progress' => 10,
        ])->assertRedirect();

        $project = \App\Models\Project::latest('id')->first();

        $this->actingAs($user)->get('/payments/create')->assertStatus(200)->assertSee('Record Payment');

        $this->actingAs($user)->post('/payments', [
            'project_id' => $project->id,
            'amount' => 40000,
            'payment_date' => '2026-12-20',
            'mode' => 'UPI',
            'reference' => 'UPI-998877',
            'status' => 'Confirmed',
        ])->assertRedirect();

        $payment = \App\Models\Payment::latest('id')->first();

        $this->actingAs($user)->get("/payments/{$payment->id}/edit")->assertStatus(200)->assertSee('Edit Payment');

        $this->actingAs($user)->put("/payments/{$payment->id}", [
            'project_id' => $project->id,
            'amount' => 45000,
            'payment_date' => '2026-12-20',
            'mode' => 'Bank Transfer',
            'reference' => 'NEFT-112233',
            'status' => 'Confirmed',
        ])->assertRedirect();

        $this->actingAs($user)->patchJson("/payments/{$payment->id}/status", ['status' => 'Pending'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/payments')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/payments/{$payment->id}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('payments', ['id' => $payment->id]);

        $this->actingAs($user)->get('/invoices/create')->assertStatus(200)->assertSee('Create Tax Invoice');

        $this->actingAs($user)->post('/invoices', [
            'client_id' => $client['id'],
            'project_id' => $project->id,
            'invoice_date' => '2026-12-20',
            'due_date' => '2027-01-05',
            'item_name' => ['Phase 1 Delivery'],
            'item_qty' => [1],
            'item_price' => [50000],
            'gst_enabled' => 1,
            'gst_percent' => 18,
            'payment_status' => 'Unpaid',
        ])->assertRedirect();

        $invoice = \App\Models\Invoice::latest('id')->first();

        $this->actingAs($user)->get("/invoices/{$invoice->id}/edit")->assertStatus(200)->assertSee('Edit Invoice');
        $this->actingAs($user)->get("/invoices/{$invoice->id}/preview")->assertStatus(200)->assertSee('TAX INVOICE');

        $this->actingAs($user)->patchJson("/invoices/{$invoice->id}/status", ['payment_status' => 'Paid'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/invoices')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/invoices/{$invoice->id}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('invoices', ['id' => $invoice->id]);

        $this->actingAs($user)->get('/expenses/create')->assertStatus(200)->assertSee('Record Expense');

        $this->actingAs($user)->post('/expenses', [
            'project_id' => $project->id,
            'category' => 'Cloud Hosting & Domain',
            'description' => 'AWS EC2 Server',
            'amount' => 4500,
            'expense_date' => '2026-12-20',
            'mode' => 'UPI',
            'status' => 'Approved',
        ])->assertRedirect();

        $expense = \App\Models\Expense::latest('id')->first();

        $this->actingAs($user)->get("/expenses/{$expense->id}/edit")->assertStatus(200)->assertSee('Edit Expense');

        $this->actingAs($user)->patchJson("/expenses/{$expense->id}/status", ['status' => 'Pending'])
            ->assertStatus(200)->assertJson(['success' => true]);

        $this->actingAs($user)->getJson('/expenses')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats', 'total']);

        $this->actingAs($user)->deleteJson("/expenses/{$expense->id}")
            ->assertStatus(200)->assertJson(['success' => true]);
        $this->assertSoftDeleted('expenses', ['id' => $expense->id]);
    }

    public function test_communication_whatsapp_and_reminders_ajax_crud_and_soft_delete(): void
    {
        $user = User::factory()->create();
        $client = \App\Models\Client::create([
            'code' => 'CL-COMM-1',
            'company' => 'Comm Client Co',
            'contact_person' => 'Rohan Mehta',
            'name' => 'Rohan Mehta',
            'mobile' => '9876543210',
            'whatsapp' => '9876543210',
            'status' => 'Active',
        ]);

        // WhatsApp Center & Templates CRUD
        $this->actingAs($user)->get('/whatsapp')->assertStatus(200)->assertSee('WhatsApp Communication Center');
        $this->actingAs($user)->get('/whatsapp/templates')->assertStatus(200)->assertSee('WhatsApp Message Templates');

        $this->actingAs($user)->postJson('/whatsapp/templates', [
            'name' => 'Weekly Status',
            'body' => 'Hi {client_name}, {project_name} is {project_progress}% complete.',
        ])->assertStatus(200)->assertJsonStructure(['message', 'template']);

        $template = \App\Models\WhatsappTemplate::latest('id')->first();

        $this->actingAs($user)->putJson("/whatsapp/templates/{$template->id}", [
            'name' => 'Weekly Status v2',
            'body' => 'Hello {client_name}, progress is {project_progress}%.',
        ])->assertStatus(200)->assertJsonStructure(['message', 'template']);

        $this->actingAs($user)->getJson('/whatsapp/templates?q=Weekly')
            ->assertStatus(200)->assertJsonStructure(['tableHtml', 'stats']);

        $this->actingAs($user)->postJson('/whatsapp/log', [
            'client_id' => $client->id,
            'template_name' => 'Weekly Status v2',
            'message' => 'Hello Comm Client Co, progress is 50%.',
        ])->assertStatus(200)->assertJsonStructure(['message', 'log']);

        $log = \App\Models\WhatsappLog::latest('id')->first();

        $this->actingAs($user)->getJson('/whatsapp?q=Weekly')
            ->assertStatus(200)->assertJsonStructure(['logsHtml', 'stats']);

        $this->actingAs($user)->deleteJson("/whatsapp/log/{$log->id}")->assertStatus(200);
        $this->assertSoftDeleted('whatsapp_logs', ['id' => $log->id]);

        $this->actingAs($user)->deleteJson("/whatsapp/templates/{$template->id}")->assertStatus(200);
        $this->assertSoftDeleted('whatsapp_templates', ['id' => $template->id]);

        // Reminders CRUD
        $this->actingAs($user)->get('/reminders')->assertStatus(200)->assertSee('Reminders & Follow-up Alerts');

        $this->actingAs($user)->postJson('/reminders', [
            'title' => 'Follow up on invoice',
            'category' => 'Payment Follow-up',
            'due_date' => now()->toDateString(),
            'due_time' => '11:00 AM',
            'related' => 'Comm Client Co',
        ])->assertStatus(200)->assertJsonStructure(['message', 'reminder']);

        $reminder = \App\Models\Reminder::latest('id')->first();

        $this->actingAs($user)->putJson("/reminders/{$reminder->id}", [
            'title' => 'Follow up on invoice #101',
            'category' => 'Payment Follow-up',
            'due_date' => now()->toDateString(),
            'due_time' => '03:00 PM',
            'related' => 'Comm Client Co',
        ])->assertStatus(200)->assertJsonStructure(['message', 'reminder']);

        $this->actingAs($user)->postJson("/reminders/{$reminder->id}/complete")->assertStatus(200);

        $this->actingAs($user)->getJson('/reminders?filter=completed')
            ->assertStatus(200)->assertJsonStructure(['tableHtml', 'counts']);

        $this->actingAs($user)->deleteJson("/reminders/{$reminder->id}")->assertStatus(200);
        $this->assertSoftDeleted('reminders', ['id' => $reminder->id]);
    }

    public function test_company_settings_page_and_ajax_update(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/settings')
            ->assertStatus(200)
            ->assertSee('Workspace & Company Settings');

        $this->actingAs($user)->postJson('/settings', [
            'company_name' => 'GSG WebSoft Pvt Ltd',
            'tagline' => 'Enterprise SaaS & Mobile Engineering',
            'address' => 'Ahmedabad, Gujarat 380015',
            'gstin' => '24AABCG4521K1Z8',
            'email' => 'hello@gsgwebsoft.com',
            'phone' => '+91 9876543210',
            'website' => 'www.gsgwebsoft.com',
            'signatory_name' => 'Navneet Gehlot',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseHas('company_settings', [
            'company_name' => 'GSG WebSoft Pvt Ltd',
            'gstin' => '24AABCG4521K1Z8',
        ]);
    }

    public function test_reports_business_projects_and_financial_pages_and_ajax(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/reports/business')
            ->assertStatus(200)
            ->assertSee('Business & Sales Analytics');

        $this->actingAs($user)->get('/reports/projects')
            ->assertStatus(200)
            ->assertSee('Project Delivery & Task Progress');

        $this->actingAs($user)->getJson('/reports/projects?q=test')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'stats']);

        $this->actingAs($user)->get('/reports/financial')
            ->assertStatus(200)
            ->assertSee('Financial & Profitability Report');

        $this->actingAs($user)->getJson('/reports/financial?q=test')
            ->assertStatus(200)
            ->assertJsonStructure(['tableHtml', 'totals']);
    }

    public function test_clients_and_all_modules_add_and_edit_pages_work(): void
    {
        $user = User::factory()->create();

        // 1. Clients Create + AJAX Store + Edit + AJAX Update + Soft Delete
        $this->actingAs($user)->get('/clients/create')
            ->assertStatus(200)
            ->assertSee('Add New Client')
            ->assertSee('Client Profile Preview');

        $this->actingAs($user)->postJson('/clients', [
            'company' => 'Client Form Test Co',
            'name' => 'Aman Verma',
            'contact_person' => 'Aman Verma',
            'mobile' => '9876543210',
            'email' => 'aman@clienttest.com',
            'gstin' => '24AABCG4521K1Z8',
            'type' => 'Enterprise',
            'status' => 'Active',
            'address' => 'Ahmedabad, Gujarat',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $client = \App\Models\Client::latest('id')->first();

        $this->actingAs($user)->get("/clients/{$client->id}/edit")
            ->assertStatus(200)
            ->assertSee('Edit Client: Client Form Test Co');

        $this->actingAs($user)->putJson("/clients/{$client->id}", [
            'company' => 'Client Form Updated Co',
            'name' => 'Aman Verma',
            'contact_person' => 'Aman Verma',
            'mobile' => '9876543211',
            'status' => 'Active',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 2. Verify Create & Edit GET pages across all other resource modules
        $lead = \App\Models\Lead::create([
            'lead_code' => 'LD-ALL-1',
            'lead_date' => '2026-12-20',
            'client_name' => 'Lead Check',
            'company' => 'Lead Check Co',
            'mobile' => '9998887776',
            'status' => 'New',
        ]);
        $quotation = \App\Models\Quotation::create([
            'quotation_number' => 'QTN-ALL-1',
            'client_id' => $client->id,
            'project_name' => 'All Module Check',
            'quotation_date' => '2026-12-20',
            'expiry_date' => '2027-01-20',
            'items' => [['name' => 'Core', 'qty' => 1, 'unit_price' => 10000]],
            'gst_percent' => 18,
            'status' => 'Draft',
        ]);
        $project = \App\Models\Project::create([
            'code' => 'PRJ-ALL-1',
            'client_id' => $client->id,
            'name' => 'All Module Project',
            'status' => 'In Progress',
            'progress' => 20,
        ]);
        $module = \App\Models\ProjectModule::create([
            'code' => 'MOD-ALL-1',
            'project_id' => $project->id,
            'name' => 'Auth Module',
            'status' => 'In Progress',
        ]);
        $task = \App\Models\Task::create([
            'code' => 'TSK-ALL-1',
            'project_id' => $project->id,
            'project_module_id' => $module->id,
            'title' => 'Build Login',
            'status' => 'Todo',
            'priority' => 'Medium',
        ]);
        $payment = \App\Models\Payment::create([
            'code' => 'PAY-ALL-1',
            'project_id' => $project->id,
            'client_id' => $client->id,
            'amount' => 10000,
            'payment_date' => '2026-12-20',
            'mode' => 'UPI',
            'status' => 'Confirmed',
        ]);
        $invoice = \App\Models\Invoice::create([
            'invoice_number' => 'INV-ALL-1',
            'project_id' => $project->id,
            'client_id' => $client->id,
            'items' => [['name' => 'Core', 'qty' => 1, 'unit_price' => 10000]],
            'gst_percent' => 18,
            'invoice_date' => '2026-12-20',
            'due_date' => '2026-12-30',
        ]);
        $expense = \App\Models\Expense::create([
            'code' => 'EXP-ALL-1',
            'project_id' => $project->id,
            'category' => 'Hosting',
            'description' => 'VPS',
            'amount' => 1500,
            'expense_date' => '2026-12-20',
            'mode' => 'UPI',
            'status' => 'Approved',
        ]);

        foreach ([
            '/leads/create', "/leads/{$lead->id}/edit",
            '/quotations/create', "/quotations/{$quotation->id}/edit",
            '/projects/create', "/projects/{$project->id}/edit",
            '/modules/create', "/modules/{$module->id}/edit",
            '/tasks/create', "/tasks/{$task->id}/edit",
            '/payments/create', "/payments/{$payment->id}/edit",
            '/invoices/create', "/invoices/{$invoice->id}/edit",
            '/expenses/create', "/expenses/{$expense->id}/edit",
        ] as $url) {
            $this->actingAs($user)->get($url)->assertStatus(200);
        }
    }
}

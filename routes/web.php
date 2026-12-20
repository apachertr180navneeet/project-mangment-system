<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProjectAddonController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFeedbackController;
use App\Http\Controllers\ProjectModuleController;
use App\Http\Controllers\ProjectTestController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('search');

    // CRM & Sales
    Route::get('leads/followups', [LeadController::class, 'followups'])->name('leads.followups');
    Route::post('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
    Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.status');
    Route::patch('leads/{lead}/followup', [LeadController::class, 'updateFollowup'])->name('leads.followup');
    Route::get('leads/{lead}/followup-history', [LeadController::class, 'followupHistory'])->name('leads.followupHistory');
    Route::patch('leads/followup-logs/{followup}', [LeadController::class, 'updateFollowupLog'])->name('leads.followupLog.update');
    Route::delete('leads/followup-logs/{followup}', [LeadController::class, 'destroyFollowupLog'])->name('leads.followupLog.destroy');
    Route::resource('leads', LeadController::class);

    Route::patch('clients/{client}/status', [ClientController::class, 'updateStatus'])->name('clients.status');
    Route::resource('clients', ClientController::class);
    Route::resource('masters', MasterController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('quotations/{quotation}/preview', [QuotationController::class, 'preview'])->name('quotations.preview');
    Route::post('quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])->name('quotations.status');
    Route::post('quotations/{quotation}/revise', [QuotationController::class, 'revise'])->name('quotations.revise');
    Route::post('quotations/{quotation}/convert', [QuotationController::class, 'convert'])->name('quotations.convert');
    Route::resource('quotations', QuotationController::class);

    // Project Management
    Route::get('projects/timeline', [ProjectController::class, 'timeline'])->name('projects.timeline');
    Route::patch('projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status');
    Route::resource('projects', ProjectController::class);
    Route::patch('modules/{module}/status', [ProjectModuleController::class, 'updateStatus'])->name('modules.status');
    Route::resource('modules', ProjectModuleController::class)->except(['show']);

    Route::get('milestones', [MilestoneController::class, 'index'])->name('milestones.index');
    Route::post('milestones', [MilestoneController::class, 'store'])->name('milestones.store');
    Route::put('milestones/{milestone}', [MilestoneController::class, 'update'])->name('milestones.update');
    Route::delete('milestones/{milestone}', [MilestoneController::class, 'destroy'])->name('milestones.destroy');
    Route::post('milestones/{milestone}/complete', [MilestoneController::class, 'complete'])->name('milestones.complete');

    Route::post('tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');
    Route::post('tasks/{task}/subtasks', [TaskController::class, 'addSubtask'])->name('tasks.subtasks.add');
    Route::post('tasks/{task}/subtasks/{index}/toggle', [TaskController::class, 'toggleSubtask'])->name('tasks.subtasks.toggle');
    Route::post('tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.add');
    Route::post('tasks/{task}/log-time', [TaskController::class, 'logTime'])->name('tasks.logTime');
    Route::resource('tasks', TaskController::class);

    Route::patch('testing/{testing}/status', [ProjectTestController::class, 'updateStatus'])->name('testing.status');
    Route::resource('testing', ProjectTestController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::patch('feedback/{feedback}/status', [ProjectFeedbackController::class, 'updateStatus'])->name('feedback.status');
    Route::resource('feedback', ProjectFeedbackController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::patch('addons/{addon}/status', [ProjectAddonController::class, 'updateStatus'])->name('addons.status');
    Route::resource('addons', ProjectAddonController::class)->only(['index', 'store', 'update', 'destroy']);

    // Finance
    Route::get('payments/outstanding', [PaymentController::class, 'outstanding'])->name('payments.outstanding');
    Route::patch('payments/{payment}/status', [PaymentController::class, 'updateStatus'])->name('payments.status');
    Route::resource('payments', PaymentController::class)->except(['show']);

    Route::get('invoices/{invoice}/preview', [InvoiceController::class, 'preview'])->name('invoices.preview');
    Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');
    Route::resource('invoices', InvoiceController::class)->except(['show']);

    Route::patch('expenses/{expense}/status', [ExpenseController::class, 'updateStatus'])->name('expenses.status');
    Route::resource('expenses', ExpenseController::class)->except(['show']);

    // Communication
    Route::get('whatsapp', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::post('whatsapp/log', [WhatsAppController::class, 'log'])->name('whatsapp.log');
    Route::delete('whatsapp/log/{log}', [WhatsAppController::class, 'destroyLog'])->name('whatsapp.log.destroy');
    Route::get('whatsapp/templates', [WhatsAppController::class, 'templates'])->name('whatsapp.templates');
    Route::post('whatsapp/templates', [WhatsAppController::class, 'storeTemplate'])->name('whatsapp.templates.store');
    Route::put('whatsapp/templates/{template}', [WhatsAppController::class, 'updateTemplate'])->name('whatsapp.templates.update');
    Route::delete('whatsapp/templates/{template}', [WhatsAppController::class, 'destroyTemplate'])->name('whatsapp.templates.destroy');

    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('reminders', [ReminderController::class, 'store'])->name('reminders.store');
    Route::put('reminders/{reminder}', [ReminderController::class, 'update'])->name('reminders.update');
    Route::delete('reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');
    Route::post('reminders/{reminder}/complete', [ReminderController::class, 'complete'])->name('reminders.complete');

    // Reports
    Route::get('reports/business', [ReportController::class, 'business'])->name('reports.business');
    Route::get('reports/projects', [ReportController::class, 'projects'])->name('reports.projects');
    Route::get('reports/financial', [ReportController::class, 'financial'])->name('reports.financial');

    // Company Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

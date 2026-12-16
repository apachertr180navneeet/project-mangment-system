<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('company');
            $table->string('contact_person');
            $table->string('mobile');
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('gstin')->nullable();
            $table->string('type')->default('Enterprise');
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead_code')->unique();
            $table->date('lead_date');
            $table->string('client_name');
            $table->string('company');
            $table->string('mobile');
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('source')->default('Website');
            $table->string('category')->default('Company Website Development');
            $table->text('description')->nullable();
            $table->decimal('budget', 12, 2)->default(0);
            $table->date('follow_up_date')->nullable();
            $table->string('status')->default('New');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category');
            $table->decimal('price', 12, 2)->default(0);
            $table->string('duration')->nullable();
            $table->json('features')->nullable();
            $table->timestamps();
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_number')->unique();
            $table->date('quotation_date');
            $table->date('expiry_date');
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('project_name');
            $table->string('pricing_type')->default('Fixed Package Pricing');
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->json('items');
            $table->decimal('discount', 12, 2)->default(0);
            $table->boolean('gst_enabled')->default(true);
            $table->decimal('gst_percent', 5, 2)->default(18);
            $table->string('payment_terms')->nullable();
            $table->text('terms')->nullable();
            $table->string('status')->default('Draft');
            $table->json('revisions')->nullable();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('quotation_id')->nullable()->constrained()->nullOnDelete();
            $table->date('received_date')->nullable();
            $table->date('approval_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('expected_delivery')->nullable();
            $table->date('actual_delivery')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('priority')->default('Medium');
            $table->string('status')->default('New');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('project_modules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->string('priority')->default('Medium');
            $table->decimal('budget', 12, 2)->default(0);
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status')->default('Planning');
            $table->timestamps();
        });

        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('due_date')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status')->default('Pending');
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->decimal('est_hours', 6, 2)->default(0);
            $table->decimal('actual_hours', 6, 2)->default(0);
            $table->string('priority')->default('Medium');
            $table->string('status')->default('To Do');
            $table->boolean('delayed')->default(false);
            $table->boolean('carry_forward')->default(false);
            $table->json('subtasks')->nullable();
            $table->json('comments')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('payment_date');
            $table->date('due_date')->nullable();
            $table->string('mode')->default('Bank Transfer');
            $table->string('reference')->nullable();
            $table->string('status')->default('Confirmed');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->json('items');
            $table->decimal('discount', 12, 2)->default(0);
            $table->boolean('gst_enabled')->default(true);
            $table->decimal('gst_percent', 5, 2)->default(18);
            $table->string('payment_status')->default('Unpaid');
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category');
            $table->string('description');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('expense_date');
            $table->string('mode')->default('Bank Transfer');
            $table->string('status')->default('Approved');
            $table->timestamps();
        });

        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('template_name');
            $table->string('phone');
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('category');
            $table->date('due_date');
            $table->string('due_time')->nullable();
            $table->string('related')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('whatsapp_templates');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('project_modules');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('clients');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_tests', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('test_type')->default('Functional');
            $table->string('severity')->default('Medium');
            $table->string('status')->default('Pending');
            $table->text('steps')->nullable();
            $table->text('expected_result')->nullable();
            $table->text('actual_result')->nullable();
            $table->date('tested_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('project_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_module_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('category')->default('UI/UX');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->date('feedback_date');
            $table->text('comments');
            $table->text('action_taken')->nullable();
            $table->string('status')->default('Open');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_feedbacks');
        Schema::dropIfExists('project_tests');
    }
};

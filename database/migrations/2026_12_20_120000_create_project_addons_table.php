<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_modules', function (Blueprint $table) {
            $table->boolean('is_addon')->default(false)->after('milestone_id');
        });

        Schema::create('project_addons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('milestone_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_module_id')->nullable()->constrained('project_modules')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->unsignedInteger('extra_days')->default(0);
            $table->date('addon_date');
            $table->boolean('add_to_modules')->default(true);
            $table->boolean('applied_to_project')->default(false);
            $table->string('status')->default('Approved');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_addons');

        Schema::table('project_modules', function (Blueprint $table) {
            $table->dropColumn('is_addon');
        });
    }
};

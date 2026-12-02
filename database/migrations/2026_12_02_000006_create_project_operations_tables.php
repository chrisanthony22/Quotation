<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('manpower', function (Blueprint $table) {
            $table->id();
            $table->string('worker_code')->unique();
            $table->string('full_name');
            $table->string('position')->nullable();
            $table->string('phone')->nullable();
            $table->string('employment_type')->default('employee');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('project_manpower', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            // SQL Server: noActionOnDelete avoids "multiple cascade paths" (project_id already cascades from projects)
            $table->foreignId('project_activity_id')->nullable()->constrained('project_activities')->noActionOnDelete();
            $table->foreignId('manpower_id')->constrained('manpower');
            $table->date('assigned_from')->nullable();
            $table->date('assigned_to')->nullable();
            $table->decimal('daily_rate', 18, 2)->default(0);
            $table->decimal('days_worked', 10, 2)->default(0);
            $table->decimal('total_cost', 18, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('project_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->date('expense_date');
            $table->string('category');
            $table->string('description');
            $table->string('reference_number')->nullable();
            $table->decimal('quantity', 18, 3)->default(1);
            $table->decimal('unit_cost', 18, 2)->default(0);
            $table->decimal('amount', 18, 2)->default(0);
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('report_number')->unique();
            $table->date('period_start');
            $table->date('period_end');
            $table->text('remarks')->nullable();
            $table->string('status')->default('draft');
            $table->foreignId('prepared_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('progress_report_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_report_id')->constrained('progress_reports')->cascadeOnDelete();
            $table->foreignId('project_activity_id')->constrained('project_activities');
            $table->decimal('previous_quantity', 18, 3)->default(0);
            $table->decimal('current_quantity', 18, 3)->default(0);
            $table->decimal('cumulative_quantity', 18, 3)->default(0);
            $table->decimal('billable_quantity', 18, 3)->default(0);
            $table->timestamps();
        });

        Schema::create('progress_billings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('progress_report_id')->unique()->constrained('progress_reports');
            $table->string('billing_number')->unique();
            $table->date('billing_date');
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('deductions', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        Schema::create('progress_billing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_billing_id')->constrained('progress_billings')->cascadeOnDelete();
            $table->foreignId('project_activity_id')->constrained('project_activities');
            $table->decimal('quantity', 18, 3)->default(0);
            $table->decimal('unit_rate', 18, 2)->default(0);
            $table->decimal('amount', 18, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('progress_billing_id')->constrained('progress_billings');
            $table->date('payment_date');
            $table->decimal('amount', 18, 2);
            $table->string('payment_method')->nullable();
            $table->string('reference_number')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('progress_billing_items');
        Schema::dropIfExists('progress_billings');
        Schema::dropIfExists('progress_report_items');
        Schema::dropIfExists('progress_reports');
        Schema::dropIfExists('project_expenses');
        Schema::dropIfExists('project_manpower');
        Schema::dropIfExists('manpower');
    }
};

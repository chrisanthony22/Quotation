<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->unique();
            $table->string('project_name');
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('quotation_id')->unique()->constrained('quotations');
            $table->date('start_date')->nullable();
            $table->date('target_end_date')->nullable();
            $table->decimal('contract_amount', 18, 2)->default(0);
            $table->string('status')->default('planning');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('projects'); }
};

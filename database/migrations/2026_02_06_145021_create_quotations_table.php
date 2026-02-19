<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            $table->string('quotation_number')->unique();

            // Project info
            $table->string('project_name');
            $table->string('customer_email')->nullable();

            // Project duration
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Quotation details
            $table->text('description')->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};

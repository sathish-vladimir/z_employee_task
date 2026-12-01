<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 20)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->string('department', 100);
            $table->string('designation', 100);
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('joining_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('department');
            $table->index(['is_active', 'joining_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
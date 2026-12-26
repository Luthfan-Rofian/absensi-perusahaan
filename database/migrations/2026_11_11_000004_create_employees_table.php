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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_code', 30)->unique();
            $table->string('nip', 50)->nullable();
            $table->string('position', 100);
            $table->date('join_date')->nullable();
            $table->enum('employment_status', ['tetap', 'kontrak', 'magang'])->default('tetap');
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->unsignedSmallInteger('annual_leave_quota')->default(12);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

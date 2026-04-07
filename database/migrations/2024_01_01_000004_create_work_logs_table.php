<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');

            // Os 4 registros do dia — nullable pois são preenchidos sequencialmente
            $table->dateTime('clock_in')->nullable();    // 1. Entrada
            $table->dateTime('lunch_out')->nullable();   // 2. Saída para almoço
            $table->dateTime('lunch_in')->nullable();    // 3. Retorno do almoço
            $table->dateTime('clock_out')->nullable();   // 4. Saída final

            // Calculado e persistido ao completar o registro (clock_out)
            // Fórmula: (clock_out - clock_in) - (lunch_in - lunch_out)
            $table->unsignedInteger('worked_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0); // pode ser negativo (horas a menos)

            $table->timestamps();

            // Garante 1 registro por funcionário por dia
            $table->unique(['employee_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_logs');
    }
};

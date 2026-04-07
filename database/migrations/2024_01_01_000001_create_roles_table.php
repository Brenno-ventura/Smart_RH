<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // 'hr_manager' | 'employee'
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['name' => 'Gestor de RH', 'slug' => 'hr_manager', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Funcionário',  'slug' => 'employee',   'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};

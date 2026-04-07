<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles já criadas pela migration, garante que existem
        $managerRole  = Role::firstOrCreate(['slug' => 'hr_manager'], ['name' => 'Gestor de RH']);
        $employeeRole = Role::firstOrCreate(['slug' => 'employee'],   ['name' => 'Funcionário']);

        // ── Gestor de RH ──────────────────────────────────────────────────────
        User::firstOrCreate(['email' => 'gestor@smartrh.com'], [
            'name'     => 'Admin RH',
            'password' => Hash::make('password'),
            'role_id'  => $managerRole->id,
        ]);

        // ── Funcionários de exemplo ───────────────────────────────────────────
        $employees = [
            ['name' => 'Ana Lima',      'email' => 'ana@smartrh.com',      'cpf' => '111.111.111-11', 'position' => 'Desenvolvedora',     'hired_at' => '2022-03-01'],
            ['name' => 'Carlos Mendes', 'email' => 'carlos@smartrh.com',   'cpf' => '222.222.222-22', 'position' => 'Analista de Dados',   'hired_at' => '2021-07-15'],
            ['name' => 'Julia Rocha',   'email' => 'julia@smartrh.com',    'cpf' => '333.333.333-33', 'position' => 'Designer UX',         'hired_at' => '2023-01-10'],
            ['name' => 'Marcos Silva',  'email' => 'marcos@smartrh.com',   'cpf' => '444.444.444-44', 'position' => 'Gerente de Projetos', 'hired_at' => '2020-11-20'],
            ['name' => 'Beatriz Costa', 'email' => 'beatriz@smartrh.com',  'cpf' => '555.555.555-55', 'position' => 'QA Engineer',         'hired_at' => '2023-06-01'],
        ];

        foreach ($employees as $data) {
            $user = User::firstOrCreate(['email' => $data['email']], [
                'name'     => $data['name'],
                'password' => Hash::make('password'),
                'role_id'  => $employeeRole->id,
            ]);

            $employee = Employee::firstOrCreate(['user_id' => $user->id], [
                'cpf'      => $data['cpf'],
                'position' => $data['position'],
                'address'  => 'Rua Exemplo, 100, São Paulo - SP',
                'hired_at' => $data['hired_at'],
            ]);

            // Gera registros dos últimos 7 dias
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->toDateString();

                // Pula finais de semana
                if (now()->subDays($i)->isWeekend()) continue;

                $clockIn  = "{$date} 08:" . str_pad(rand(0, 15), 2, '0', STR_PAD_LEFT) . ':00';
                $lunchOut = "{$date} 12:" . str_pad(rand(0, 10), 2, '0', STR_PAD_LEFT) . ':00';
                $lunchIn  = "{$date} 13:" . str_pad(rand(0, 15), 2, '0', STR_PAD_LEFT) . ':00';
                $clockOut = "{$date} 17:" . str_pad(rand(0, 30), 2, '0', STR_PAD_LEFT) . ':00';

                $totalMin  = (strtotime($clockOut) - strtotime($clockIn)) / 60;
                $lunchMin  = (strtotime($lunchIn) - strtotime($lunchOut)) / 60;
                $worked    = (int) ($totalMin - $lunchMin);
                $overtime  = $worked - 480;

                WorkLog::firstOrCreate(
                    ['employee_id' => $employee->id, 'date' => $date],
                    [
                        'clock_in'         => $clockIn,
                        'lunch_out'        => $lunchOut,
                        'lunch_in'         => $lunchIn,
                        'clock_out'        => $clockOut,
                        'worked_minutes'   => $worked,
                        'overtime_minutes' => $overtime,
                    ]
                );
            }
        }

        $this->command->info('✓ Seed concluído!');
        $this->command->info('  Gestor:     gestor@smartrh.com  / password');
        $this->command->info('  Funcionário: ana@smartrh.com    / password');
    }
}

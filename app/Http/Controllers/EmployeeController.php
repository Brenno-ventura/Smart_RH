<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user')
            ->when($request->search, fn($q, $s) =>
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"))
                  ->orWhere('position', 'like', "%{$s}%")
            )
            ->orderBy('id', 'desc');

        $employees = $query->paginate(15)->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users'],
            'password'  => ['required', 'confirmed', Password::defaults()],
            'cpf'       => ['required', 'string', 'size:14', 'unique:employees'],
            'position'  => ['required', 'string', 'max:255'],
            'address'   => ['required', 'string', 'max:500'],
            'hired_at'  => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $role = Role::where('slug', 'employee')->firstOrFail();

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'],
                'role_id'  => $role->id,
            ]);

            Employee::create([
                'user_id'  => $user->id,
                'cpf'      => $data['cpf'],
                'position' => $data['position'],
                'address'  => $data['address'],
                'hired_at' => $data['hired_at'],
            ]);
        });

        return redirect()->route('employees.index')
            ->with('success', 'Funcionário cadastrado com sucesso!');
    }

    public function show(Employee $employee)
    {
        $employee->load('user');

        $recentLogs = $employee->workLogs()
            ->orderByDesc('date')
            ->take(30)
            ->get();

        $workedThisMonth   = $employee->workedMinutesThisMonth();
        $overtimeThisMonth = $employee->overtimeMinutesThisMonth();

        return view('employees.show', compact('employee', 'recentLogs', 'workedThisMonth', 'overtimeThisMonth'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('user');
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', "unique:users,email,{$employee->user_id}"],
            'cpf'      => ['required', 'string', 'size:14', "unique:employees,cpf,{$employee->id}"],
            'position' => ['required', 'string', 'max:255'],
            'address'  => ['required', 'string', 'max:500'],
            'hired_at' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data, $employee) {
            $employee->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            $employee->update([
                'cpf'      => $data['cpf'],
                'position' => $data['position'],
                'address'  => $data['address'],
                'hired_at' => $data['hired_at'],
            ]);
        });

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Funcionário atualizado!');
    }

    public function destroy(Employee $employee)
    {
        // Cascade deleta work_logs e o user
        $employee->user->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Funcionário removido.');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Pekerjaan;
use App\Models\Employee;
use App\Models\JobHistory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Department
        $it = Department::create(['name' => 'IT']);
        $hr = Department::create(['name' => 'HR']);
        $finance = Department::create(['name' => 'Finance']);
        $marketing = Department::create(['name' => 'Marketing']);
        $ops = Department::create(['name' => 'Operations']);

        // 🔹 Pekerjaan
        $staff = Pekerjaan::create(['title' => 'Staff']);
        $supervisor = Pekerjaan::create(['title' => 'Supervisor']);
        $manager = Pekerjaan::create(['title' => 'Manager']);
        $director = Pekerjaan::create(['title' => 'Director']);
        $analyst = Pekerjaan::create(['title' => 'Analyst']);

        // 🔹 Employee
        $e1 = Employee::create([
            'name' => 'Andi',
            'pekerjaan_id' => $staff->id,
            'department_id' => $it->id,
            'salary' => 3000000
        ]);

        $e2 = Employee::create([
            'name' => 'Budi',
            'pekerjaan_id' => $manager->id,
            'department_id' => $it->id,
            'salary' => 15000000
        ]);

        $e3 = Employee::create([
            'name' => 'Citra',
            'pekerjaan_id' => $supervisor->id,
            'department_id' => $hr->id,
            'salary' => 7000000
        ]);

        $e4 = Employee::create([
            'name' => 'Dedi',
            'pekerjaan_id' => $director->id,
            'department_id' => $finance->id,
            'salary' => 20000000
        ]);

        $e5 = Employee::create([
            'name' => 'Eka',
            'pekerjaan_id' => $analyst->id,
            'department_id' => $marketing->id,
            'salary' => 8000000
        ]);

        $e6 = Employee::create([
            'name' => 'Fajar',
            'pekerjaan_id' => $staff->id,
            'department_id' => $ops->id,
            'salary' => 4000000
        ]);

        $e7 = Employee::create([
            'name' => 'Gina',
            'pekerjaan_id' => $manager->id,
            'department_id' => $hr->id,
            'salary' => 12000000
        ]);

        // 🔹 Job History
        JobHistory::create([
            'employee_id' => $e1->id,
            'pekerjaan_id' => $staff->id,
            'start_date' => '2021-01-01',
            'end_date' => '2022-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e1->id,
            'pekerjaan_id' => $supervisor->id,
            'start_date' => '2022-02-01',
            'end_date' => '2024-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e2->id,
            'pekerjaan_id' => $manager->id,
            'start_date' => '2020-01-01',
            'end_date' => '2024-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e3->id,
            'pekerjaan_id' => $staff->id,
            'start_date' => '2019-01-01',
            'end_date' => '2021-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e3->id,
            'pekerjaan_id' => $supervisor->id,
            'start_date' => '2021-02-01',
            'end_date' => '2024-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e4->id,
            'pekerjaan_id' => $manager->id,
            'start_date' => '2018-01-01',
            'end_date' => '2020-01-01'
        ]);

        JobHistory::create([
            'employee_id' => $e4->id,
            'pekerjaan_id' => $director->id,
            'start_date' => '2020-02-01',
            'end_date' => '2024-01-01'
        ]);
    }
}
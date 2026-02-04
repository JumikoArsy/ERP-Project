<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $employees = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@company.com',
                'phone' => '08123456789',
                'position' => 'HR Manager',
                'department_id' => 1,
                'hire_date' => '2020-01-15',
                'salary' => 7500000,
                'address' => 'Jl. Merdeka No. 123, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@company.com',
                'phone' => '08234567890',
                'position' => 'IT Manager',
                'department_id' => 2,
                'hire_date' => '2019-06-20',
                'salary' => 8000000,
                'address' => 'Jl. Ahmad Yani No. 456, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Ahmad Rahman',
                'email' => 'ahmad.rahman@company.com',
                'phone' => '08345678901',
                'position' => 'Finance Manager',
                'department_id' => 3,
                'hire_date' => '2018-03-10',
                'salary' => 8500000,
                'address' => 'Jl. Gatot Subroto No. 789, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Rina Wijaya',
                'email' => 'rina.wijaya@company.com',
                'phone' => '08456789012',
                'position' => 'Sales Manager',
                'department_id' => 4,
                'hire_date' => '2020-05-12',
                'salary' => 7000000,
                'address' => 'Jl. Sudirman No. 321, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Doni Prasetyo',
                'email' => 'doni.prasetyo@company.com',
                'phone' => '08567890123',
                'position' => 'Operations Manager',
                'department_id' => 5,
                'hire_date' => '2019-09-08',
                'salary' => 7200000,
                'address' => 'Jl. Diponegoro No. 654, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Linda Kusuma',
                'email' => 'linda.kusuma@company.com',
                'phone' => '08678901234',
                'position' => 'HR Staff',
                'department_id' => 1,
                'hire_date' => '2021-02-01',
                'salary' => 4000000,
                'address' => 'Jl. Rasuna Said No. 987, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi.hartono@company.com',
                'phone' => '08789012345',
                'position' => 'Software Developer',
                'department_id' => 2,
                'hire_date' => '2020-08-15',
                'salary' => 6000000,
                'address' => 'Jl. Cikini No. 111, Jakarta',
                'is_active' => true
            ],
            [
                'name' => 'Maya Saptya',
                'email' => 'maya.saptya@company.com',
                'phone' => '08890123456',
                'position' => 'Accountant',
                'department_id' => 3,
                'hire_date' => '2021-01-10',
                'salary' => 5000000,
                'address' => 'Jl. Tanah Abang No. 222, Jakarta',
                'is_active' => true
            ]
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}

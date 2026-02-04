<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'Departemen Sumber Daya Manusia bertanggung jawab atas perekrutan, pelatihan, dan pengembangan karyawan.',
                'location' => 'Lantai 2',
                'is_active' => true
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Departemen IT menangani infrastruktur, keamanan, dan pengembangan sistem informasi.',
                'location' => 'Lantai 3',
                'is_active' => true
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Departemen Keuangan mengelola keuangan perusahaan dan pelaporan finansial.',
                'location' => 'Lantai 1',
                'is_active' => true
            ],
            [
                'name' => 'Sales & Marketing',
                'description' => 'Departemen Penjualan dan Pemasaran bertanggung jawab atas strategi pemasaran dan penjualan.',
                'location' => 'Lantai 2',
                'is_active' => true
            ],
            [
                'name' => 'Operations',
                'description' => 'Departemen Operasional mengelola operasional harian perusahaan.',
                'location' => 'Lantai 1',
                'is_active' => true
            ]
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}

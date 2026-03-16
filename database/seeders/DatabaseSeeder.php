<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Wali Kelas (superadmin)
        User::create([
            'name' => 'Pak Budi (Wali Kelas)',
            'email' => 'walikelas@absen.com',
            'password' => 'password',
            'role' => 'wali_kelas',
        ]);

        // Create Sekretaris (admin)
        User::create([
            'name' => 'Siti (Sekretaris)',
            'email' => 'sekretaris@absen.com',
            'password' => 'password',
            'role' => 'sekretaris',
        ]);

        // Create sample students
        $students = [
            ['nis' => '2024001', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'kelas' => 'XII-A', 'alamat' => 'Jl. Merdeka No. 1'],
            ['nis' => '2024002', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'kelas' => 'XII-A', 'alamat' => 'Jl. Sudirman No. 5'],
            ['nis' => '2024003', 'nama' => 'Citra Dewi', 'jenis_kelamin' => 'P', 'kelas' => 'XII-A', 'alamat' => 'Jl. Gatot Subroto No. 10'],
            ['nis' => '2024004', 'nama' => 'Dian Purnama', 'jenis_kelamin' => 'P', 'kelas' => 'XII-A', 'alamat' => 'Jl. Ahmad Yani No. 15'],
            ['nis' => '2024005', 'nama' => 'Eko Prasetyo', 'jenis_kelamin' => 'L', 'kelas' => 'XII-A', 'alamat' => 'Jl. Diponegoro No. 20'],
            ['nis' => '2024006', 'nama' => 'Fitri Handayani', 'jenis_kelamin' => 'P', 'kelas' => 'XII-A', 'alamat' => 'Jl. Imam Bonjol No. 25'],
            ['nis' => '2024007', 'nama' => 'Gilang Ramadhan', 'jenis_kelamin' => 'L', 'kelas' => 'XII-A', 'alamat' => 'Jl. Pahlawan No. 30'],
            ['nis' => '2024008', 'nama' => 'Hana Salsabila', 'jenis_kelamin' => 'P', 'kelas' => 'XII-A', 'alamat' => 'Jl. Veteran No. 35'],
            ['nis' => '2024009', 'nama' => 'Irfan Hakim', 'jenis_kelamin' => 'L', 'kelas' => 'XII-A', 'alamat' => 'Jl. Kartini No. 40'],
            ['nis' => '2024010', 'nama' => 'Jasmine Putri', 'jenis_kelamin' => 'P', 'kelas' => 'XII-A', 'alamat' => 'Jl. RA Kartini No. 45'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}

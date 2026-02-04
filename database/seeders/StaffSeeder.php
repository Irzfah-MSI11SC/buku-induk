<?php
namespace Database\Seeders;
use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run()
    {
        $staffs = [
            ['name' => 'Staff Admin', 'email' => 'admin@bukuinduk.com', 'password' => 'admin', 'role' => 'staff'],
            ['name' => 'Wahyu Staff', 'email' => 'wahyu@bukuinduk.com', 'password' => 'wahyu', 'role' => 'staff'],
            ['name' => 'Siti Admin', 'email' => 'siti@bukuinduk.com', 'password' => 'siti', 'role' => 'staff'],
        ];
        
        foreach ($staffs as $s) {
            Staff::updateOrCreate(['email' => $s['email']], $s);
        }
    }
}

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
        ];
        
        foreach ($staffs as $s) {
            Staff::updateOrCreate(['email' => $s['email']], $s);
        }
    }
}

<?php
namespace Database\Seeders;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Staff::updateOrCreate(
            ['email' => 'admin@restaurant.sa'],
            [
                'name' => 'Admin',
                'password_hash' => Hash::make('admin123'),
                'role' => 'admin',
                'permissions' => json_encode(['*']),
            ]
        );

        Staff::updateOrCreate(
            ['email' => 'rider@restaurant.sa'],
            [
                'name' => 'Test Rider',
                'phone' => '966500000001',
                'password_hash' => Hash::make('rider123'),
                'role' => 'Rider',
                'status' => 'Online',
                'permissions' => json_encode(['delivery']),
            ]
        );
    }
}
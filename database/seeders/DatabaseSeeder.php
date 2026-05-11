<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@scholarverify.gov',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // State Authority
        User::create([
            'name' => 'State Authority',
            'email' => 'state@scholarverify.gov',
            'password' => bcrypt('password'),
            'role' => 'state_authority',
        ]);

        // Institution
        User::create([
            'name' => 'Delhi University',
            'email' => 'institution@scholarverify.gov',
            'password' => bcrypt('password'),
            'role' => 'institution',
        ]);

        // Student
        User::create([
            'name' => 'Rahul Student',
            'email' => 'student@scholarverify.gov',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);
        
        $this->command->info('Users seeded successfully!');
    }
}

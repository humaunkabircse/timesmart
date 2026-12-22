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
        // Seed Bangladesh divisions, districts, and upazillas first
        $this->call([
            DivisionDistrictSeeder::class,
            UpazillaSeeder::class,
        ]);

        // Create admin user
        User::factory()->admin()->create([
            'name'   => 'Admin User',
            'email'  => 'admin@example.com',
            'phone'  => '+1234567890',
            'status' => 'active',
        ]);

        // Create test student user
        User::factory()->student()->active()->create([
            'name'       => 'Test Student',
            'email'      => 'student@example.com',
            'phone'      => '+1234567891',
            'status'     => 'active',
            'dob'        => '1995-01-15',
            'profession' => 'Software Developer',
        ]);

        // Create additional random users
        User::factory(10)->create();

        // Seed courses
        // $this->call([
        //     CourseSeeder::class,
        // ]);
    }
}

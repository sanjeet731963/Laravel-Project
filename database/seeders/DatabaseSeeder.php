<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@edushield.com',
            'password' => bcrypt('password')
        ]);

        // Schools
        $schools = [];
        for ($i = 1; $i <= 5; $i++) {
            $schools[] = \App\Models\School::create([
                'name' => 'School ' . chr(64 + $i),
                'area' => $i % 2 == 0 ? 'Rural' : 'Urban',
                'category' => 'Govt'
            ]);
        }

        // Students
        $genders = ['Male', 'Female'];
        $castes = ['General', 'OBC', 'SC', 'ST'];
        $reasons = ['Poverty', 'Distance', 'Child Labor', 'Poor Infrastructure', 'Family Pressure'];
        
        for ($i = 1; $i <= 50; $i++) {
            $isDropout = rand(1, 10) > 7; // ~30% dropout rate
            \App\Models\Student::create([
                'name' => 'Student ' . $i,
                'gender' => $genders[array_rand($genders)],
                'age' => rand(12, 18),
                'standard' => rand(6, 12) . 'th',
                'school_id' => $schools[array_rand($schools)]->id,
                'caste' => $castes[array_rand($castes)],
                'dropout_status' => $isDropout ? 'Dropped Out' : 'Active',
                'reason' => $isDropout ? $reasons[array_rand($reasons)] : null,
            ]);
        }

        // Interventions
        \App\Models\Intervention::create([
            'problem_area' => 'High Dropout in Rural Areas',
            'observation' => 'Transport and distance major issue',
            'suggested_intervention' => 'Provide free transport and hostel facilities',
            'status' => 'View'
        ]);
        \App\Models\Intervention::create([
            'problem_area' => 'High Dropout of Girls',
            'observation' => 'Safety and hygiene concerns',
            'suggested_intervention' => 'Girls safety programs, scholarships, sanitary facilities',
            'status' => 'View'
        ]);
        \App\Models\Intervention::create([
            'problem_area' => 'Dropout at Age 14-16',
            'observation' => 'Students lose interest in studies',
            'suggested_intervention' => 'Career counselling, skill development programs',
            'status' => 'View'
        ]);
        \App\Models\Intervention::create([
            'problem_area' => 'High Dropout in SC/ST',
            'observation' => 'Social and economic barriers',
            'suggested_intervention' => 'Special mentoring and financial support',
            'status' => 'View'
        ]);
        \App\Models\Intervention::create([
            'problem_area' => 'Poverty',
            'observation' => 'Financial constraints',
            'suggested_intervention' => 'Midday meals, books, uniforms, scholarships',
            'status' => 'View'
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TrainingCenter;

class TrainingCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainingCenters = [
            [
                'name' => 'Tech Academy',
                'description' => 'Leading technology training center',
                'location' => 'Lagos, Nigeria'
            ],
            [
                'name' => 'Digital Skills Center',
                'description' => 'Specialized in digital skills development',
                'location' => 'Abuja, Nigeria'
            ],
            [
                'name' => 'Programming Institute',
                'description' => 'Advanced programming and software development',
                'location' => 'Port Harcourt, Nigeria'
            ],
            [
                'name' => 'Web Development School',
                'description' => 'Frontend and backend web development',
                'location' => 'Kano, Nigeria'
            ],
            [
                'name' => 'Software Engineering Center',
                'description' => 'Comprehensive software engineering training',
                'location' => 'Ibadan, Nigeria'
            ],
            [
                'name' => 'Data Science Institute',
                'description' => 'Data analysis and machine learning',
                'location' => 'Kaduna, Nigeria'
            ],
            [
                'name' => 'Mobile App Academy',
                'description' => 'iOS and Android development',
                'location' => 'Enugu, Nigeria'
            ],
            [
                'name' => 'Cybersecurity Training Center',
                'description' => 'Information security and ethical hacking',
                'location' => 'Calabar, Nigeria'
            ]
        ];

        foreach ($trainingCenters as $center) {
            TrainingCenter::create($center);
        }
    }
}

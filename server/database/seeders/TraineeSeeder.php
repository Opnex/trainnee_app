<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Trainee;
use App\Models\TrainingCenter;
use Illuminate\Support\Facades\Hash;

class TraineeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainingCenters = TrainingCenter::all();
        
        if ($trainingCenters->isEmpty()) {
            $this->command->error('No training centers found. Please run TrainingCenterSeeder first.');
            return;
        }

        $traineeData = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'skill' => 85,
                'bio' => 'Experienced web developer with 5 years of experience in React and Node.js. Passionate about creating user-friendly applications.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'skill' => 92,
                'bio' => 'Full-stack developer specializing in Laravel and Vue.js. Love working on challenging projects and learning new technologies.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike.johnson@example.com',
                'skill' => 78,
                'bio' => 'Mobile app developer with expertise in React Native and Flutter. Focused on creating intuitive mobile experiences.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Sarah Wilson',
                'email' => 'sarah.wilson@example.com',
                'skill' => 88,
                'bio' => 'Data scientist with strong background in Python and machine learning. Interested in AI and predictive analytics.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@example.com',
                'skill' => 75,
                'bio' => 'DevOps engineer with experience in Docker, Kubernetes, and AWS. Passionate about automation and infrastructure.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'skill' => 90,
                'bio' => 'Frontend developer specializing in modern JavaScript frameworks. Love creating beautiful and accessible user interfaces.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Robert Garcia',
                'email' => 'robert.garcia@example.com',
                'skill' => 82,
                'bio' => 'Backend developer with expertise in Java and Spring Boot. Focused on building scalable and secure APIs.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Lisa Martinez',
                'email' => 'lisa.martinez@example.com',
                'skill' => 87,
                'bio' => 'UI/UX designer with a passion for user-centered design. Experienced in Figma and design systems.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'James Taylor',
                'email' => 'james.taylor@example.com',
                'skill' => 79,
                'bio' => 'Cybersecurity specialist with knowledge of ethical hacking and security protocols. Dedicated to protecting digital assets.',
                'training_center_id' => $trainingCenters->random()->id
            ],
            [
                'name' => 'Amanda White',
                'email' => 'amanda.white@example.com',
                'skill' => 94,
                'bio' => 'Senior software architect with 10+ years of experience. Expert in system design and technical leadership.',
                'training_center_id' => $trainingCenters->random()->id
            ]
        ];

        foreach ($traineeData as $data) {
            // Create user account
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
            ]);

            // Create trainee profile
            Trainee::create([
                'name' => $data['name'],
                'skill' => $data['skill'],
                'bio' => $data['bio'],
                'training_center_id' => $data['training_center_id'],
                'user_id' => $user->id,
            ]);
        }

        $this->command->info('Created ' . count($traineeData) . ' sample trainees with user accounts.');
    }
}

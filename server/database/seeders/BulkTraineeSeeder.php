<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Trainee;
use App\Models\TrainingCenter;
use Illuminate\Support\Facades\Hash;

class BulkTraineeSeeder extends Seeder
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

        $firstNames = [
            'John', 'Jane', 'Mike', 'Sarah', 'David', 'Emily', 'Robert', 'Lisa', 'James', 'Amanda',
            'Michael', 'Jennifer', 'William', 'Linda', 'Richard', 'Patricia', 'Joseph', 'Barbara', 'Thomas', 'Elizabeth',
            'Christopher', 'Jessica', 'Charles', 'Sarah', 'Daniel', 'Karen', 'Matthew', 'Nancy', 'Anthony', 'Betty',
            'Mark', 'Helen', 'Donald', 'Sandra', 'Steven', 'Donna', 'Paul', 'Carol', 'Andrew', 'Ruth',
            'Joshua', 'Sharon', 'Kenneth', 'Michelle', 'Kevin', 'Laura', 'Brian', 'Emily', 'George', 'Kimberly'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez',
            'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
            'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson',
            'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores',
            'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell', 'Carter', 'Roberts'
        ];

        $skills = [
            'Web Development', 'Mobile Development', 'Data Science', 'DevOps', 'UI/UX Design',
            'Cybersecurity', 'Machine Learning', 'Cloud Computing', 'Database Administration', 'Network Security'
        ];

        $bios = [
            'Passionate developer with expertise in modern web technologies.',
            'Experienced in full-stack development and system architecture.',
            'Specialized in mobile app development and user experience design.',
            'Data scientist with strong background in analytics and visualization.',
            'DevOps engineer focused on automation and infrastructure scaling.',
            'UI/UX designer creating intuitive and accessible user interfaces.',
            'Cybersecurity specialist with knowledge of ethical hacking.',
            'Machine learning engineer developing AI-powered solutions.',
            'Cloud architect with experience in AWS and Azure platforms.',
            'Database administrator optimizing performance and security.'
        ];

        $count = 50; // Generate 50 trainees

        for ($i = 0; $i < $count; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $fullName = $firstName . ' ' . $lastName;
            $email = strtolower($firstName . '.' . $lastName . '.' . $i . '@example.com');
            $skill = rand(60, 95);
            $bio = $bios[array_rand($bios)];
            $trainingCenter = $trainingCenters->random();

            // Check if user already exists
            if (!User::where('email', $email)->exists()) {
                // Create user account
                $user = User::create([
                    'name' => $fullName,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                ]);

                // Create trainee profile
                Trainee::create([
                    'name' => $fullName,
                    'skill' => $skill,
                    'bio' => $bio,
                    'training_center_id' => $trainingCenter->id,
                    'user_id' => $user->id,
                ]);
            }
        }

        $this->command->info("Created {$count} sample trainees with user accounts.");
    }
} 
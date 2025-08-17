<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Seeder for Users (20 records - 5 per role)
        $users = [];
        $userId = 1;

        // 5 Admins
        for ($i = 1; $i <= 5; $i++) {
            $users[] = [
                'id_user' => $userId++,
                'email' => 'admin' . $i . '@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
            ];
        }

        // 5 Students
        for ($i = 1; $i <= 5; $i++) {
            $users[] = [
                'id_user' => $userId++,
                'email' => 'student' . $i . '@example.com',
                'password' => bcrypt('password'),
                'role' => 'student',
                'is_active' => true,
                'created_at' => now(),
            ];
        }

        // 5 Mentors
        for ($i = 1; $i <= 5; $i++) {
            $users[] = [
                'id_user' => $userId++,
                'email' => 'mentor' . $i . '@example.com',
                'password' => bcrypt('password'),
                'role' => 'mentor',
                'is_active' => true,
                'created_at' => now(),
            ];
        }

        // 5 Companies
        for ($i = 1; $i <= 5; $i++) {
            $users[] = [
                'id_user' => $userId++,
                'email' => 'company' . $i . '@example.com',
                'password' => bcrypt('password'),
                'role' => 'company',
                'is_active' => true,
                'created_at' => now(),
            ];
        }

        DB::table('users')->insert($users);

        // Seeder for Admins (5 records)
        $admins = [];
        for ($i = 1; $i <= 5; $i++) {
            $admins[] = [
                'id_admin' => $i,
                'id_user' => $i, // First 5 users are admins
                'full_name' => $faker->name,
            ];
        }
        DB::table('admins')->insert($admins);

        // Seeder for Students (5 records)
        $students = [];
        for ($i = 1; $i <= 5; $i++) {
            $students[] = [
                'id_student' => $i,
                'id_user' => $i + 5, // Next 5 users after admins (6-10)
                'full_name' => $faker->name,
                'desc' => $faker->sentence,
                'university' => $faker->company . ' University',
                'major' => $faker->word,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'sosmed' => json_encode([
                    'instagram' => 'https://instagram.com/' . $faker->userName,
                    'linkedin' => 'https://linkedin.com/in/' . $faker->userName,
                ]),
                'experience' => $faker->paragraph,
                'cv' => 'cv_' . $faker->uuid . '.pdf',
                'portfolio' => 'portfolio_' . $faker->uuid . '.pdf',
                'birth_date' => $faker->date(),
                'gender' => $faker->randomElement(['male', 'female']),
                'membership' => $faker->boolean,
                'img' => 'profile_' . $faker->uuid . '.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('students')->insert($students);

        // Seeder for Mentors (5 records)
        // Seeder for Mentors (5 records)
        // Seeder for Mentors (5 records)
        $mentors = [];
        $allowedStatuses = ['verified', 'pending']; // Adjust these to match your schema
        for ($i = 1; $i <= 5; $i++) {
            $mentors[] = [
                'id_mentor' => $i,
                'id_user' => $i + 10, // Next 5 users after students (11-15)
                'id_admin' => $faker->numberBetween(1, 5),
                'full_name' => $faker->name,
                'expertise' => $faker->randomElement(['Web Development', 'Data Science', 'Mobile Development', 'UI/UX Design', 'Digital Marketing']),
                'bio' => $faker->paragraph,
                'phone' => $faker->phoneNumber,
                'no_certificate' => 'CERT' . $faker->unique()->numberBetween(100000, 999999),
                'status' => $faker->randomElement($allowedStatuses), // Use only exact allowed values
                'img' => $faker->optional()->imageUrl(),
            ];
        }
        DB::table('mentors')->insert($mentors);

        // Seeder for Companies (5 records)
        $companies = [];
        for ($i = 1; $i <= 5; $i++) {
            $companies[] = [
                'id_company' => $i,
                'id_user' => $i + 15, // Last 5 users (16-20)
                'id_admin' => $faker->numberBetween(1, 5),
                'name' => $faker->company,
                'industry' => $faker->word,
                'desc' => $faker->paragraph,
                'address' => $faker->address,
                'website' => 'https://' . $faker->domainName,
                'status' => $faker->randomElement(['verified', 'pending']),
                'img' => $faker->optional()->imageUrl(),
            ];
        }
        DB::table('companies')->insert($companies);

        // Seeder for Job Listings (5 records)
        $jobs = [];
        for ($i = 1; $i <= 5; $i++) {
            $jobs[] = [
                'id_job' => $i,
                'id_company' => $faker->numberBetween(1, 5),
                'id_admin' => $faker->numberBetween(1, 5),
                'title' => $faker->jobTitle . ' ' . $faker->randomElement(['Internship', 'Full-time', 'Part-time', 'Contract', 'Freelance']),
                'desc' => $faker->paragraph,
                'requirement' => $faker->paragraph,
                'location' => $faker->city,
                'type_work' => $faker->randomElement(['remote', 'hybrid', 'onsite']),
                'type_paid' => $faker->randomElement(['paid', 'unpaid']),
                'quota' => $faker->numberBetween(1, 10),
                'status' => $faker->randomElement(['verified', 'pending']),
                'deadline' => Carbon::now()->addDays($faker->numberBetween(7, 30)),
                'created_at' => now(),
            ];
        }
        DB::table('job_listings')->insert($jobs);

        // Seeder for Job Applications (5 records)
        $applications = [];
        for ($i = 1; $i <= 5; $i++) {
            $applications[] = [
                'id_application' => $i,
                'id_student' => $faker->numberBetween(1, 5),
                'id_company' => $faker->numberBetween(1, 5),
                'id_job' => $faker->numberBetween(1, 5),
                'status' => $faker->randomElement(['pending', 'accepted', 'rejected']),
                'applied_at' => $faker->dateTimeBetween('-1 month', 'now'),
            ];
        }
        DB::table('job_applications')->insert($applications);

        // Seeder for Connections (5 records)
        $connections = [];
        for ($i = 1; $i <= 5; $i++) {
            $connections[] = [
                'id_connection' => $i,
                'id_company' => $faker->numberBetween(1, 5),
                'id_student' => $faker->numberBetween(1, 5),
                'status' => $faker->randomElement(['connected', 'pending', 'rejected']),
                'created_at' => $faker->dateTimeBetween('-3 months', 'now'),
            ];
        }
        DB::table('connections')->insert($connections);

        // Seeder for Payments (5 records)
        $payments = [];
        for ($i = 1; $i <= 5; $i++) {
            $payments[] = [
                'id_payment' => $i,
                'id_student' => $faker->numberBetween(1, 5),
                'amount' => $faker->randomFloat(2, 50000, 500000),
                'methode' => $faker->randomElement(['bank', 'qris', 'e-wallet']),
                'payment_date' => $faker->dateTimeBetween('-2 months', 'now'),
                'status' => $faker->randomElement(['paid', 'pending', 'failed']),
            ];
        }
        DB::table('payments')->insert($payments);

        // Seeder for Fields (5 records)
        $fields = [];
        for ($i = 1; $i <= 5; $i++) {
            $fields[] = [
                'id_field' => $i,
                'id_student' => $faker->numberBetween(1, 5),
                'position' => $faker->jobTitle,
                'skill' => implode(', ', $faker->words($faker->numberBetween(3, 8))),
            ];
        }
        DB::table('fields')->insert($fields);

        // Seeder for Mentorships (5 records)
        $mentorships = [];
        for ($i = 1; $i <= 5; $i++) {
            $startDate = $faker->dateTimeBetween('-1 month', '+1 month');
            $endDate = (clone $startDate)->modify('+'. $faker->numberBetween(2, 8) .' weeks');
            
            $mentorships[] = [
                'id_mentorship' => $i,
                'id_mentor' => $faker->numberBetween(1, 5),
                'id_student' => $faker->numberBetween(1, 5),
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'status' => $faker->randomElement(['pending','ongoing', 'completed', 'canceled']),
                'no_certificate' => 'MENTORCERT' . $faker->unique()->numberBetween(1000, 9999),
            ];
        }
        DB::table('mentorships')->insert($mentorships);

        // Seeder for Calendars (5 records)
        $calendars = [];
        for ($i = 1; $i <= 5; $i++) {
            $date = $faker->dateTimeBetween('-1 month', '+1 month');
            $calendars[] = [
                'id_calendar' => $i,
                'id_mentorship' => $faker->numberBetween(1, 5),
                'date' => $date->format('Y-m-d'),
                'time' => $faker->time('H:i:s'),
                'topic' => $faker->sentence,
            ];
        }
        DB::table('calendars')->insert($calendars);

        // Seeder for Honors (5 records)
        $honors = [];
        for ($i = 1; $i <= 5; $i++) {
            $honors[] = [
                'id_honor' => $i,
                'id_mentor' => $faker->numberBetween(1, 5),
                'title' => $faker->randomElement(['Best Mentor Award', 'Outstanding Contribution', 'Excellence in Teaching', 'Innovator Award', 'Leadership Award']),
                'desc' => $faker->paragraph,
                'date_awarded' => $faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            ];
        }
        DB::table('honors')->insert($honors);
    }
}
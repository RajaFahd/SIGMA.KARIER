<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => Carbon::now(),
            ],
            [
                'email' => 'student@example.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'created_at' => Carbon::now(),
            ],
            [
                'email' => 'mentor@example.com',
                'password' => Hash::make('password'),
                'role' => 'mentor',
                'is_active' => true,
                'created_at' => Carbon::now(),
            ],
            [
                'email' => 'company@example.com',
                'password' => Hash::make('password'),
                'role' => 'company',
                'is_active' => true,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}

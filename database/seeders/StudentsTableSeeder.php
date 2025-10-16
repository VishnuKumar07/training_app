<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StudentsTableSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('students')->insert([
        [
            'name' => 'Aarav Sharma',
            'email' => 'aarav.sharma@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('password123'),
            'course_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Ananya Singh',
            'email' => 'ananya.singh@example.com',
            'phone' => '9876543211',
            'password' => Hash::make('password123'),
            'course_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Rohan Verma',
            'email' => 'rohan.verma@example.com',
            'phone' => '9876543212',
            'password' => Hash::make('password123'),
            'course_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Isha Kapoor',
            'email' => 'isha.kapoor@example.com',
            'phone' => '9876543213',
            'password' => Hash::make('password123'),
            'course_id' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Arjun Mehta',
            'email' => 'arjun.mehta@example.com',
            'phone' => '9876543214',
            'password' => Hash::make('password123'),
            'course_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Sanya Jain',
            'email' => 'sanya.jain@example.com',
            'phone' => '9876543215',
            'password' => Hash::make('password123'),
            'course_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Kabir Rao',
            'email' => 'kabir.rao@example.com',
            'phone' => '9876543216',
            'password' => Hash::make('password123'),
            'course_id' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Meera Desai',
            'email' => 'meera.desai@example.com',
            'phone' => '9876543217',
            'password' => Hash::make('password123'),
            'course_id' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Vivaan Nair',
            'email' => 'vivaan.nair@example.com',
            'phone' => '9876543218',
            'password' => Hash::make('password123'),
            'course_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ],
        [
            'name' => 'Diya Patil',
            'email' => 'diya.patil@example.com',
            'phone' => '9876543219',
            'password' => Hash::make('password123'),
            'course_id' => 3,
            'created_at' => $now,
            'updated_at' => $now,
        ],
    ]);

    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Needed for DB::table
use Illuminate\Support\Str;       // Optional, for generating random strings

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'name' => 'John Doe',
                'section' => 'A',
                'year' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'John Lee',
                'section' => 'B',
                'year' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

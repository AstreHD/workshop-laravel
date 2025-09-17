<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('books')->insert([
            [
                'title' => 'Le Petit Prince',
                'pages' => 96,
                'quantity' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Great Gatsby',
                'pages' => 328,
                'quantity' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

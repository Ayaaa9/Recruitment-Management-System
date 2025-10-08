<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory(20)->create();

        DB::table('users')->insert([
            'name' => 'Karim BK',
            'email' => 'kareem@company.com',
            'password' => Hash::make('abcabc12'),
            'type' => 'admin',
        ]);
    }
}

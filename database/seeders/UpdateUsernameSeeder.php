<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateUsernameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')
            ->where('email', 'admin@example.com')
            ->update(['username' => 'admin']);

        DB::table('users')
            ->where('email', 'user@example.com')
            ->update(['username' => 'user']);
    }
}

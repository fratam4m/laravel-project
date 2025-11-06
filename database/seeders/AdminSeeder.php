<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            User::create([
                'name' => 'Administrator',
                'email' => 'tama@gmail.com',
                'password' => Hash::make('12345678'),
                'is_admin' => 1,
            ]);
        }
    }
}


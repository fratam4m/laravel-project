<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Jika tabel users kosong, buat admin default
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

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminOwnerSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'role' => 'admin',
                'name' => 'Administrator SYFA',
                'email' => env('SYFA_ADMIN_EMAIL'),
                'password' => env('SYFA_ADMIN_PASSWORD'),
            ],
            [
                'role' => 'owner',
                'name' => 'Owner SYFA',
                'email' => env('SYFA_OWNER_EMAIL'),
                'password' => env('SYFA_OWNER_PASSWORD'),
            ],
        ];

        foreach ($accounts as $account) {
            if (! $account['email'] || ! $account['password']) {
                throw new RuntimeException(
                    "Konfigurasi kredensial {$account['role']} belum lengkap. "
                    .'Tambahkan email dan password pada .env sesuai petunjuk .env.example.'
                );
            }

            $user = User::where('email', $account['email'])->first();

            if (! $user) {
                $user = new User;
                $user->name = $account['name'];
                $user->email = $account['email'];
                $user->password = $account['password'];
            }

            $user->role = $account['role'];
            $user->save();
        }
    }
}

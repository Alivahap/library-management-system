<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUser(
            email: 'admin@yonetici.com',
            name: 'Yönetici Admin',
            password: 'Admin123*',
            role: 'admin',
        );

        $this->seedUser(
            email: 'user@standart.com',
            name: 'Standart Kullanıcı',
            password: 'User123*',
            role: 'user',
        );
    }

    /**
     * role fillable dışında tutulur; kayıt formundan admin atanmasın diye
     * seeder'da forceFill ile güvenli şekilde ayarlanır.
     */
    private function seedUser(string $email, string $name, string $password, string $role): void
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if ($user->role !== $role) {
            $user->forceFill(['role' => $role])->save();
        }
    }
}

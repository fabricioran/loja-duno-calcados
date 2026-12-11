<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $name || ! $email || ! $password || strlen($password) < 12) {
            throw new RuntimeException('Configure ADMIN_NAME, ADMIN_EMAIL e ADMIN_PASSWORD (mínimo de 12 caracteres) no .env antes de criar o administrador.');
        }

        $user = User::query()->firstOrNew(['email' => mb_strtolower($email)]);
        $user->name = $name;
        $user->password = Hash::make($password);
        $user->forceFill(['is_admin' => true])->save();
    }
}

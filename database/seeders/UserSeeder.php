<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HealthUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $unit = HealthUnit::where(
            'name',
            'Hospital Regional de Paraíso do Tocantins'
        )->firstOrFail();

        $email = config('services.initial_admin.email');
        $password = config('services.initial_admin.password');

        if (! $email || ! $password || strlen($password) < 12) {
            throw new \RuntimeException(
                'Configure o e-mail e uma senha de pelo menos 12 caracteres.'
            );
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrador AlergTO',
                'password' => Hash::make($password),
                'role' => 'admin',
                'health_unit_id' => $unit->id,
                'professional_registry' => null,
                'is_active' => true,
            ]
        );
    }
}
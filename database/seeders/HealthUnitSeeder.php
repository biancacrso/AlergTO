<?php

namespace Database\Seeders;

use App\Models\HealthUnit;
use Illuminate\Database\Seeder;

class HealthUnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'name' => 'Hospital Regional de Paraíso do Tocantins',
                'type' => 'hospital',
                'city' => 'Paraíso do Tocantins',
            ],
            [
                'name' => 'Hospital Geral de Palmas',
                'type' => 'hospital',
                'city' => 'Palmas',
            ],
            [
                'name' => 'Hospital Regional de Araguaína',
                'type' => 'hospital',
                'city' => 'Araguaína',
            ],
            [
                'name' => 'Hospital Regional de Gurupi',
                'type' => 'hospital',
                'city' => 'Gurupi',
            ],
            [
                'name' => 'UBS Demonstrativa',
                'type' => 'ubs',
                'city' => 'Paraíso do Tocantins',
            ],
            [
                'name' => 'UPA Demonstrativa',
                'type' => 'upa',
                'city' => 'Palmas',
            ],
        ];

        foreach ($units as $unit) {
            HealthUnit::firstOrCreate(
                ['name' => $unit['name']],
                $unit
            );
        }
    }
}

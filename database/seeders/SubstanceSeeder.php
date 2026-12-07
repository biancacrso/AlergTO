<?php

namespace Database\Seeders;

use App\Models\Substance;
use Illuminate\Database\Seeder;

class SubstanceSeeder extends Seeder
{
    public function run(): void
    {
        $substances = [
            ['name' => 'Dipirona', 'category' => 'medication'],
            ['name' => 'Amoxicilina', 'category' => 'medication'],
            ['name' => 'Penicilina', 'category' => 'medication'],
            ['name' => 'Ibuprofeno', 'category' => 'medication'],
            ['name' => 'Cefalexina', 'category' => 'medication'],
            ['name' => 'Cefalotina', 'category' => 'medication'],
            ['name' => 'Paracetamol', 'category' => 'medication'],
            ['name' => 'Ácido acetilsalicílico', 'category' => 'medication'],

            ['name' => 'Amendoim', 'category' => 'food'],
            ['name' => 'Leite', 'category' => 'food'],
            ['name' => 'Ovo', 'category' => 'food'],
            ['name' => 'Camarão', 'category' => 'food'],
            ['name' => 'Soja', 'category' => 'food'],
            ['name' => 'Trigo', 'category' => 'food'],

            ['name' => 'Ácaros', 'category' => 'environmental'],
            ['name' => 'Pólen', 'category' => 'environmental'],
            ['name' => 'Mofo', 'category' => 'environmental'],

            ['name' => 'Látex', 'category' => 'latex'],

            ['name' => 'Níquel', 'category' => 'other'],
        ];

        foreach ($substances as $substance) {
            Substance::withTrashed()->firstOrCreate(
                ['name' => $substance['name']],
                $substance
            );
        }
    }
}
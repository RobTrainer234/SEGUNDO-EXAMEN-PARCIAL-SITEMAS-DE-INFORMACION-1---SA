<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'Admin'],
            ['nombre' => 'Docente']
        ];

        foreach ($roles as $role) {
            Rol::create($role);
        }
    }
}
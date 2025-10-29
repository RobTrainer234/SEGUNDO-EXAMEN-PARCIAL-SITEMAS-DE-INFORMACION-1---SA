<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nombre' => 'Administrador',
            'apellido' => 'Sistema',
            'user_name' => 'admin',
            'password' => Hash::make('admin123'),
            'correo' => 'admin@ficct.uagrm.edu.bo',
            'ci' => '0000001',
            'sexo' => 'M',
            'activo' => true
        ]);
    }
}

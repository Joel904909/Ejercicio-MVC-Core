<?php

namespace Database\Seeders;

use App\Models\{Regla, Vendedor, Venta};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([0 => 2, 50000 => 5, 100000 => 8] as $desde => $porcentaje) {
            Regla::updateOrCreate(compact('desde'), compact('porcentaje'));
        }

        $equipo = [
            'Camila Ruiz' => [1 => 300, 5 => 500, 12 => 1200, 26 => 850],
            'Mateo Vega' => [3 => 1500, 8 => 460, 17 => 650, 30 => 1000],
            'Ana Torres' => [6 => 760, 14 => 230, 18 => 1190, 23 => 320],
            'Diego Lara' => [2 => 240, 11 => 800, 19 => 930, 28 => 510],
        ];
        $id = 0;
        foreach ($equipo as $nombre => $ventas) {
            $email = strtolower(str_replace(' ', '.', $nombre)).'@example.com';
            $persona = Vendedor::updateOrCreate(compact('email'), compact('nombre'));
            foreach ($ventas as $dia => $monto) {
                Venta::updateOrCreate(['id' => ++$id], [
                    'vendedor_id' => $persona->id,
                    'fecha' => sprintf('2026-11-%02d', $dia),
                    'centavos' => $monto * 100,
                ]);
            }
        }
    }
}

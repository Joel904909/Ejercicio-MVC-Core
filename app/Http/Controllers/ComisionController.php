<?php

namespace App\Http\Controllers;

use App\Models\{Regla, Vendedor, Venta};
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComisionController extends Controller
{
    public function __invoke(Request $request): View
    {
        if ($request->hasAny(['inicio', 'fin'])) {
            $filtro = $request->validate([
                'inicio' => 'required|date_format:Y-m-d',
                'fin' => 'required|date_format:Y-m-d|after_or_equal:inicio',
            ], [
                'required' => 'Completa las dos fechas.',
                'date_format' => 'Ingresa una fecha válida.',
                'after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
            ]);
            $inicio = $filtro['inicio'];
            $fin = $filtro['fin'];
        } else {
            $inicio = Venta::min('fecha') ?? today()->toDateString();
            $fin = Venta::max('fecha') ?? $inicio;
        }

        $reglas = Regla::orderBy('desde')->get();
        $equipo = Vendedor::with(['ventas' => fn ($query) =>
            $query->whereBetween('fecha', [$inicio, $fin])->orderBy('fecha')
        ])->get();

        $filas = $equipo->map(function ($persona) use ($reglas) {
            $detalle = $persona->ventas->map(function ($venta) use ($reglas) {
                [$tasa, $pago] = $venta->liquidar($reglas);
                return compact('venta', 'tasa', 'pago');
            });
            $total = $persona->ventas->sum('centavos');
            $comision = $detalle->sum('pago');
            return compact('persona', 'detalle', 'total', 'comision');
        })->sortByDesc('comision');

        return view('comisiones', compact('filas', 'inicio', 'fin', 'reglas'));
    }
}

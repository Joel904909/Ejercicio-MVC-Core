<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Venta extends Model
{
    public $timestamps = false;

    public function liquidar(Collection $reglas): array
    {
        $tasa = $reglas->where('desde', '<=', $this->centavos)->sortByDesc('desde')->first()?->porcentaje ?? 0;
        // Redondeo al centavo más cercano por operación.
        return [$tasa, intdiv($this->centavos * $tasa + 50, 100)];
    }
}

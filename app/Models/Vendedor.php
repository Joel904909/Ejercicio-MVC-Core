<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendedor extends Model
{
    protected $table = 'vendedores';
    public $timestamps = false;

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}

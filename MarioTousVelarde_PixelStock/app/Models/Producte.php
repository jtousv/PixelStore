<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    protected $table = 'productes';

    protected $fillable = ['sku','nom', 'plataforma', 'preu_venda', 'categoria_id'];



    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    protected function casts(): array
    {
        return [
            'plataforma' => Plataforma::class,
            'preu_venda' => 'decimal:2',
        ];
    }
}

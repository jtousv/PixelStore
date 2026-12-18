<?php

namespace App\Models;

use App\Enums\Departament;
use Illuminate\Database\Eloquent\Model;
class Empleat extends Model
{
    protected $table = 'empleats';

    protected $fillable = ['nom', 'email', 'departament', 'hores_setmanals', 'sou', 'telefon'];

    protected function casts(): array
    {
        return [
            'departament' => Departament::class,
            'sou' => 'decimal:2',
        ];
    }
}
/*
  Empleat::create(['nom' => 'Marta Soler', 'email' => 'marta@pixel.cat', 'departament' => 'VENDES', 'sou' => 1850]);
  Empleat::create(['nom' => 'Pau Ribas', 'email' => 'pau@pixel.cat', 'departament' => 'VENDES', 'sou' => 1820.50]);
  Empleat::create(['nom' => 'Jordi Vila', 'email' => 'jordi@pixel.cat', 'departament' => 'MAGATZEM', 'sou' => 1700, 'telefon' => '600111222']);
*/

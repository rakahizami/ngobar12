<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rayon extends Model
{
    protected $table = 'tb_rayon';

    protected $fillable = [
        'rayon',
        'ps',
        'no_ps',
        'jumlah_murid_rayon',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_murid_rayon' => 'integer',
        ];
    }
}

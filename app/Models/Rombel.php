<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $table = 'tb_rombel';

    protected $fillable = [
        'rombel',
        'jumlah_murid_rombel',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_murid_rombel' => 'integer',
        ];
    }
}

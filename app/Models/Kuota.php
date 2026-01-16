<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kuota extends Model
{
    use HasFactory;

    protected $fillable = ['tanggal', 'kuota_total', 'kuota_sisa', 'is_full'];

    protected $casts = [
        'tanggal' => 'date',
        'is_full' => 'boolean',
    ];
}

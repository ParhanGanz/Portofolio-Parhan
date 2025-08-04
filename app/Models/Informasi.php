<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    use HasFactory;

    protected $table = 'informasis';

    protected $fillable = [
        'foto',
        'nama_lengkap',
        'status',
        'tanggal_lahir',
        'alamat',
        'telepon',
        'email',
    ];
}

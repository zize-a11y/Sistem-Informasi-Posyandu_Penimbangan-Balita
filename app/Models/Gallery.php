<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries'; // Pastikan pakai tabel ini
    protected $fillable = ['file', 'keterangan'];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // kasih tahu Laravel tabel yang benar
    protected $table = 'books';  

    protected $fillable = [
        'judul',
        'penulis',
        'harga',
        'tgl_terbit',
    ];
}

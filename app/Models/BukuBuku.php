<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuBuku extends Model
{
    use HasFactory;
    protected $table = 'bukubuku_tabel'; 
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'harga',
        'tgl_terbit'
    ]; 
}

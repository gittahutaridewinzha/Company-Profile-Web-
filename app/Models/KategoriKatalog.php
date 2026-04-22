<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKatalog extends Model
{
    use HasFactory;
    protected $table = 'kategori_katalog';


    protected $fillable = ['judul'];
}

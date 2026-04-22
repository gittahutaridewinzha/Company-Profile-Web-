<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Blog extends Model
{
    use HasFactory;

    protected $table = 'blog';


    protected $fillable = [
        'judul', 'isi', 'gambar', 'meta_deskripsi', 'meta_kata_kunci', 'slug', 'tanggal_terbit'
    ];

    // Menambahkan event untuk membuat slug otomatis
    public static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = Str::slug($blog->judul);
        });
    }
}

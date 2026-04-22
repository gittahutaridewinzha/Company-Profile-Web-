<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Katalog extends Model
{
    use HasFactory;
    protected $table = 'katalog';

    protected $fillable = ['judul','jenis_hunian_id', 'ruangan_id', 'kategori_katalog_id', 'deskripsi', 'harga'];

    public function kategorikatalog()
    {
        return $this->belongsTo(KategoriKatalog::class, 'kategori_katalog_id');
    }

    public function jenishunian()
    {
        return $this->belongsTo(JenisHunian::class, 'jenis_hunian_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($katalog) {
            $katalog->slug = Str::slug($katalog->judul);
        });
    }



}

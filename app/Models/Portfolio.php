<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory;
    protected $table = 'portfolio';

    protected $fillable = ['jenis_hunian_id', 'judul', 'slug', 'deskripsi', 'thumbnail', 'total_harga', 'lokasi'];

    public function jenishunian()
    {
        return $this->belongsTo(JenisHunian::class, 'jenis_hunian_id');
    }

    public function ruangans()
    {
        return $this->hasMany(PortRuangan::class, 'portfolio_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($portfolio) {
            $portfolio->slug = Str::slug($portfolio->judul);
        });
    }
}

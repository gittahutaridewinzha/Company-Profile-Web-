<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortRuangan extends Model
{
    use HasFactory;
    protected $table = 'portfolio_ruangan';


    protected $fillable = ['portfolio_id', 'ruangan_id', 'deskripsi', 'gambar', 'harga', 'cat', 'furniture'];

    public function portfolio(){
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    public function ruangan(){
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}

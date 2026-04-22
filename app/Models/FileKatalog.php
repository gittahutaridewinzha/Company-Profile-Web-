<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileKatalog extends Model
{
    use HasFactory;
    protected $table = 'file_katalog';

    // Define the fillable properties
    protected $fillable = ['katalog_id', 'gambar'];

    public function katalog(){
        return $this->belongsTo(Katalog::class, 'katalog_id');
    }
}

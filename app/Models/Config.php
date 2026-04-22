<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    use HasFactory;
    protected $table = 'konfigurasi';


    protected $fillable = ['logo','favicon', 'email', 'alamat', 'no_telp', 'maps'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisHunian extends Model
{
    use HasFactory;
    protected $table = 'jenis_hunian';


    protected $fillable = ['name'];
}

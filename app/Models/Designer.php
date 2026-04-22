<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Designer extends Authenticatable
{
    use HasFactory;
    protected $table = 'designers';
    protected $guard = 'designers';


    protected $fillable = ['name', 'email', 'no_telp', 'password'];


    protected $hidden = ['password'];
}

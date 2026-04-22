<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileRevisi extends Model
{
    use HasFactory;

    protected $fillable = ['revisi_id', 'file'];

    public function revisi()
    {
        return $this->belongsTo(Revisi::class);
    }
}

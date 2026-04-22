<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revisi extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'judul', 'deskripsi', 'status'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function fileRevisi()
    {
        return $this->hasMany(FileRevisi::class); // Karena setiap revisi bisa memiliki banyak file revisi
    }
}

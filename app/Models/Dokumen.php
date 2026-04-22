<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'nama', 'file_path'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}

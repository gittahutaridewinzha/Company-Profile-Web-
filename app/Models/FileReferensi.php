<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileReferensi extends Model
{
    use HasFactory;
    protected $table = 'file_referensis';

    // Define the fillable properties
    protected $fillable = ['project_id', 'file'];

    public function project(){
        return $this->belongsTo(Project::class, 'project_id');
    }
}


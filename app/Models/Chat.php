<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'pengirim', 'pesan'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}

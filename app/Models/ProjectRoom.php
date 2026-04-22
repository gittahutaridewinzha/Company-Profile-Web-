<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRoom extends Model
{
    use HasFactory;
    protected $table = 'project_rooms';

    protected $fillable = ['project_id', 'ruangan_id', 'jumlah'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}

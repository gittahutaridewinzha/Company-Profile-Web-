<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimelinesProject extends Model
{
    use HasFactory;
    protected $table = 'timelines_projects';

    protected $fillable = ['project_id', 'timelines_id', 'status'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function timeline()
    {
        return $this->belongsTo(Timeline::class, 'timelines_id');
    }
}

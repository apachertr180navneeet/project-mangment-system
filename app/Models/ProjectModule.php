<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectModule extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'is_addon' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone()
    {
        return $this->belongsTo(Milestone::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}

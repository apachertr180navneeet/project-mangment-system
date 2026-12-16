<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'delayed' => 'boolean',
        'carry_forward' => 'boolean',
        'subtasks' => 'array',
        'comments' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function module()
    {
        return $this->belongsTo(ProjectModule::class, 'project_module_id');
    }
}

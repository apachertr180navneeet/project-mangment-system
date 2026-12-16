<?php

namespace App\Models;

use App\Models\Concerns\HasLineItems;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasLineItems;

    protected $guarded = [];

    protected $casts = [
        'items' => 'array',
        'gst_enabled' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}

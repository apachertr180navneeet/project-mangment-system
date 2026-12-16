<?php

namespace App\Models;

use App\Models\Concerns\HasLineItems;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasLineItems;

    protected $guarded = [];

    protected $casts = [
        'items' => 'array',
        'revisions' => 'array',
        'gst_enabled' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}

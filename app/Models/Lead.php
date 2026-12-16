<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function followups(): HasMany
    {
        return $this->hasMany(LeadFollowup::class)->latest('conversation_date')->latest('id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $guarded = [];

    public static function current(): self
    {
        return static::first() ?? new static([
            'company_name' => 'GSG WebSoft Solutions',
            'tagline' => 'Enterprise Software • Web & Mobile Engineering',
            'address' => '',
            'gstin' => '',
            'email' => 'navneet@gsgwebsoft.com',
            'phone' => '',
            'website' => 'www.gsgwebsoft.com',
            'signatory_name' => 'Navneet Gehlot',
        ]);
    }
}

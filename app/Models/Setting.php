<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'contact_email',
        'contact_phone',
        'currency_icon',
    ];
}
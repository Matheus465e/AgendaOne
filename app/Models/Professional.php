<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professional extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'email',
        'phone',
        'specialty',
        'active',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function workingHours()
    {
        return $this->hasMany(WorkingHour::class);
    }
}
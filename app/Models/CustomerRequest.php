<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerRequest extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerRequestFactory> */
    use HasFactory;

    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function preferences()
    {
        return $this->hasOne(CustomerRequestPreference::class);
    }

    public function skills()
    {
        return $this->hasMany(CustomerRequestSkill::class);
    }

    public function positions()
    {
        return $this->hasMany(CustomerRequestPosition::class);
    }

    public function weights()
    {
        return $this->hasOne(CustomerCriteriaWeight::class);
    }
}

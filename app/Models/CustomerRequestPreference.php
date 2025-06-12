<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerRequestPreference extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerRequestPreferenceFactory> */
    use HasFactory;

    protected $guarded = [];

    public function request()
    {
        return $this->belongsTo(CustomerRequest::class, 'customer_request_id');
    }
}

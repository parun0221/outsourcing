<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerCriteriaWeight extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerCriteriaWeightFactory> */
    use HasFactory;

    protected $guarded = [];

    public function request()
    {
        return $this->belongsTo(CustomerRequest::class, 'customer_request_id');
    }
}

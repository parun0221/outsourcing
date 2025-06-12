<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerRequestSkill extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerRequestSkillFactory> */
    use HasFactory;

    protected $guarded = [];

    public function request()
    {
        return $this->belongsTo(CustomerRequest::class, 'customer_request_id');
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePreference extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeePreferenceFactory> */
    use HasFactory;

    protected $guarded = [];
    
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

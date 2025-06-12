<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    /** @use HasFactory<\Database\Factories\AttendanceFactory> */
    use HasFactory;

    protected $guarded = [];

        public function customerEmployee()
    {
        return $this->belongsTo(CustomerEmployee::class);
    }

    public function employee()
    {
        return $this->customerEmployee->employee;
    }

    public function customer()
    {
        return $this->customerEmployee->customer;
    }
}

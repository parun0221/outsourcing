<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerEmployee extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerEmployeeFactory> */
    use HasFactory;

    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class);
}

public function weeklyReports()
{
    return $this->hasMany(WeeklyReport::class);
}

public function leaveRequests() {
    return $this->hasMany(LeaveRequest::class);
}
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

}


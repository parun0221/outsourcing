<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Employee extends Model
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $guarded=[];

    // DATABASE RELATIONSHIP
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'employee_skill');
    }

    public function employeeinfo()
    {
        return $this->hasOne(EmployeeInfo::class);
    }

    public function preference()
    {
        return $this->hasOne(EmployeePreference::class);
    }

    public function favoredByCustomers()
    {
        return $this->belongsToMany(Customer::class, 'customer_employee_favorites', 'employee_id', 'customer_id')->withTimestamps();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerEmployee()
    {
        return $this->hasMany(CustomerEmployee::class);
    }

}

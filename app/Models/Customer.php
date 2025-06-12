<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $guarded=[];

    // DATABASE RELATIONS
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function favoriteEmployees()
    {
        return $this->belongsToMany(Employee::class, 'customer_employee_favorites', 'customer_id', 'employee_id')->withTimestamps();
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function customerEmployees()
    {
        return $this->hasMany(CustomerEmployee::class);
    }


}

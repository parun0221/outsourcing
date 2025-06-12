<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSkill extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeSkillFactory> */
    use HasFactory;

    protected $table = 'employee_skill';
    
}

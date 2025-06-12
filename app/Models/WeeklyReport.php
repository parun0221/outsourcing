<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    /** @use HasFactory<\Database\Factories\WeeklyReportFactory> */
    use HasFactory;

    protected $guarded = [];

    public function customerEmployee()
    {
        return $this->belongsTo(CustomerEmployee::class);
    }
}

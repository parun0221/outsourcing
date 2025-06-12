<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CreateDailyAttendance extends Command
{
    protected $signature = 'attendance:create-daily';
    protected $description = 'Buat absensi otomatis setiap hari kerja';

    public function handle()
    {
        $today = Carbon::now();

        // Libur Sabtu/Minggu
        if ($today->isWeekend()) return;

        // Libur nasional (hardcoded)
        $holidays = ['2025-06-17', '2025-12-25'];
        if (in_array($today->toDateString(), $holidays)) return;

        $users = \App\Models\User::with('employee.customeremployee.attendances')->get();

        foreach ($users as $user) {
            $employee = $user->employee;
            if (!$employee) continue;

            foreach ($employee->customeremployee as $ce) {
                if (!$ce->attendances()->where('date', $today->toDateString())->exists()) {
                    $ce->attendances()->create(['date' => $today->toDateString()]);
                }
            }
        }

        
        Log::info("Absensi otomatis berhasil: {$today->toDateString()}");
    }
}

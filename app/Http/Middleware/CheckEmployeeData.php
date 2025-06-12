<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckEmployeeData
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Cek apakah user punya data di tabel employees
        if ($user->employee) {
            $employee = $user->employee;

            // Cek apakah ada data yang belum lengkap
            if (!$employee->name || !$employee->address || !$employee->phone) {
                return redirect()->route('employee.complete-profile')
                    ->with('warning', 'Silakan lengkapi data profil Anda terlebih dahulu.');
            }

            return $next($request);
        }

        // Jika tidak punya data di tabel employee, arahkan ke halaman pelengkapan data
        return redirect()->route('employee.complete-profile')
            ->with('warning', 'Silakan lengkapi data profil Anda terlebih dahulu.');
    }
}

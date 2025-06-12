<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Models\CustomerEmployee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $customerEmployees = $user->employee
            ? $user->employee->customeremployee()
                ->with(['attendances' => function ($query) {
                    $query->whereDate('created_at', Carbon::today());
                }])
                ->get()
            : collect();

        return view('Talent_Views.talent.attendance', compact('customerEmployees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAttendanceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        //
    }

    public function createToday(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString();

        // Ambil data employee
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('attendance.index')->with('error', 'Data employee tidak ditemukan.');
        }

        // Ambil semua customerContracts milik employee
        $customerEmployees = $employee->customeremployee;

        if ($customerEmployees->isEmpty()) {
            return redirect()->route('attendance.index')->with('warning', 'Tidak ada data customer employee.');
        }

        // Cek apakah semua sudah absen hari ini
        $allAlreadyCreated = $customerEmployees->every(function ($ce) use ($today) {
            return $ce->attendances()->where('date', $today)->exists();
        });

        if ($allAlreadyCreated) {
            return redirect()->route('attendance.index')->with('warning', 'Absensi hari ini sudah dibuat untuk semua customer employee.');
        }

        // Buat absensi hanya jika belum ada
        foreach ($customerEmployees as $ce) {
            $alreadyExists = $ce->attendances()->where('date', $today)->exists();

            if (!$alreadyExists) {
                $ce->attendances()->create([
                    'date' => $today,
                ]);
            }
        }

        return redirect()->route('attendance.index')->with('success', 'Absensi hari ini berhasil dibuat.');
    }



    public function checkIn($id)
    {
        $attendance = Attendance::findOrFail($id);
        $now = now();

        $status = $now->format('H:i') <= '08:00' ? 'present' : 'late';

        $attendance->update([
            'check_in_time' => $now->format('H:i:s'),
            'status' => $status
        ]);

        return back()->with('success', 'Check-in berhasil dicatat.');
    }

    public function checkOut(Request $request, $id)
    {
        $request->validate([
            'work_type' => 'required|in:WFH,WFO',
            'aktivitas_harian' => 'required|string|max:2000',
            'kendala' => 'nullable|string|max:2000',
            'rencana_besok' => 'nullable|string|max:2000',
            'bukti_kerja' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $attendance = Attendance::findOrFail($id);

        // Simpan file jika di-upload
        $filePath = null;
        if ($request->hasFile('bukti_kerja')) {
            $filePath = $request->file('bukti_kerja')->store('bukti_kerja', 'public');
        }

        $attendance->update([
            'check_out_time'    => now()->format('H:i:s'),
            'work_type'         => $request->work_type,
            'aktivitas_harian'  => $request->aktivitas_harian,
            'kendala'           => $request->kendala,
            'rencana_besok'     => $request->rencana_besok,
            'bukti_kerja'       => $filePath,
        ]);

        return back()->with('success', 'Check-out berhasil dan laporan harian tersimpan.');
    }

    public function leaverequest(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'leave_type' => 'required',
        ]);

        $file_cuti = null;
        if ($request->hasFile('surat')) {
            $file_cuti = $request->file('surat')->store('surat_cuti', 'public');
        }

        // Ambil customerEmployee yang aktif dari relasi employee
        $customerEmployee = Auth::user()->employee->customerEmployee()
            ->where('status', 'active')
            ->latest('start_date') // jika ada lebih dari 1, ambil yang terbaru
            ->first();

        if (!$customerEmployee) {
            return back()->withErrors(['msg' => 'Tidak ditemukan data penugasan aktif.']);
        }

        LeaveRequest::create([
            'customer_employee_id' => $customerEmployee->id,
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'file_cuti' => $file_cuti,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function verify(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $leave = LeaveRequest::findOrFail($id);
    $leave->status = $request->status;
    $leave->approved_at = now();
    $leave->save();

    // Jika disetujui, buat attendance untuk tanggal cuti
    if ($request->status === 'approved') {
        $start = \Carbon\Carbon::parse($leave->start_date);
        $end = \Carbon\Carbon::parse($leave->end_date);
        $dates = [];

        for ($date = $start; $date->lte($end); $date->addDay()) {
            $dates[] = $date->copy();
        }

        foreach ($dates as $date) {
            Attendance::firstOrCreate([
                'customer_employee_id' => $leave->customer_employee_id,
                'date' => $date->format('Y-m-d'),
            ], [
                'status' => $leave->leave_type,
            ]);
        }
    }

    return response()->json(['message' => 'Status berhasil diperbarui']);
}

}

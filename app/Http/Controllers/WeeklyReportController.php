<?php

namespace App\Http\Controllers;

use App\Models\WeeklyReport;
use App\Http\Requests\StoreWeeklyReportRequest;
use App\Http\Requests\UpdateWeeklyReportRequest;
use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeInfo;
use App\Models\EmployeePreference;
use App\Models\Position;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class WeeklyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $employee = Auth::user()->employee;

    if (!$employee) {
        return redirect()->back()->with('error', 'Anda belum terhubung sebagai employee.');
    }

    // Ambil salah satu customer_employee yang aktif
    $customerEmployee = $employee->customerEmployee->where('status', 'active')->first();

    if (!$customerEmployee) {
        return redirect()->back()->with('error', 'Tidak ada data customer employee yang aktif.');
    }

    $weeklyReports = $customerEmployee->weeklyReports()->orderBy('start_of_week', 'desc')->get();

    return view('Talent_views.talent.weekly', compact('weeklyReports'));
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

public function store(Request $request)
{
    $employee = Auth::user()->employee;

    if (!$employee) {
        return redirect()->back()->with('error', 'Anda belum terhubung sebagai employee.');
    }

    // Ambil customer_employee yang aktif
    $customerEmployee = $employee->customerEmployee->where('status', 'active')->first();

    if (!$customerEmployee) {
        return redirect()->back()->with('error', 'Tidak ada data customer employee yang aktif.');
    }

    $validated = $request->validate([
        'start_of_week' => 'required|date',
        'end_of_week' => 'required|date|after_or_equal:start_of_week',
        'ringkasan_aktivitas' => 'required|string',
        'pencapaian' => 'nullable|string',
        'kendala' => 'nullable|string',
        'rencana_minggu_depan' => 'nullable|string',
        'bukti_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
    ]);

    $validated['customer_employee_id'] = $customerEmployee->id;

    if ($request->hasFile('bukti_file')) {
        $validated['bukti_file'] = $request->file('bukti_file')->store('bukti_file', 'public');
    }

    WeeklyReport::create($validated);

    return redirect()->route('weekly-reports.index')->with('success', 'Laporan berhasil ditambahkan.');
}




    /**
     * Display the specified resource.
     */
    public function show(WeeklyReport $weeklyReport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WeeklyReport $weeklyReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $employee = Auth::user()->employee;

    if (!$employee) {
        return redirect()->back()->with('error', 'Anda belum terhubung sebagai employee.');
    }

    // Ambil customer_employee yang aktif
    $customerEmployee = $employee->customerEmployee->where('status', 'active')->first();

    if (!$customerEmployee) {
        return redirect()->back()->with('error', 'Tidak ada data customer employee yang aktif.');
    }

    $weeklyReport = WeeklyReport::where('id', $id)
        ->where('customer_employee_id', $customerEmployee->id)
        ->firstOrFail();

    $validated = $request->validate([
        'start_of_week' => 'required|date',
        'end_of_week' => 'required|date|after_or_equal:start_of_week',
        'ringkasan_aktivitas' => 'required|string',
        'pencapaian' => 'nullable|string',
        'kendala' => 'nullable|string',
        'rencana_minggu_depan' => 'nullable|string',
        'bukti_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('bukti_file')) {
        // Hapus file lama jika ada
        if ($weeklyReport->bukti_file && Storage::disk('public')->exists($weeklyReport->bukti_file)) {
            Storage::disk('public')->delete($weeklyReport->bukti_file);
        }
        $validated['bukti_file'] = $request->file('bukti_file')->store('bukti_laporan', 'public');
    }

    $weeklyReport->update($validated);

    return redirect()->route('weekly-reports.index')->with('success', 'Laporan berhasil diupdate.');
}

    /**
     * Remove the specified resource from storage.
     */
  
public function destroy($id)
{
    $employee = Auth::user()->employee;

    if (!$employee) {
        return redirect()->back()->with('error', 'Anda belum terhubung sebagai employee.');
    }

    // Ambil customer_employee yang aktif
    $customerEmployee = $employee->customerEmployee->where('status', 'active')->first();

    if (!$customerEmployee) {
        return redirect()->back()->with('error', 'Tidak ada data customer employee yang aktif.');
    }

    $weeklyReport = WeeklyReport::where('id', $id)
        ->where('customer_employee_id', $customerEmployee->id)
        ->firstOrFail();

    // Hapus file bukti jika ada
    if ($weeklyReport->bukti_file && Storage::disk('public')->exists($weeklyReport->bukti_file)) {
        Storage::disk('public')->delete($weeklyReport->bukti_file);
    }

    $weeklyReport->delete();

    return redirect()->route('weekly-reports.index')->with('success', 'Laporan berhasil dihapus.');
}

public function verifikasi($id)
{
    $laporan = WeeklyReport::findOrFail($id);
    $laporan->is_verified = 1;
    $laporan->save();

    return response()->json(['message' => 'Laporan diverifikasi']);
}


}

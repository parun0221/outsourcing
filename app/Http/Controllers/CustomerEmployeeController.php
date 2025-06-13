<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CustomerEmployee;
use App\Models\Evaluation;
use App\Models\LeaveRequest;
use App\Models\WeeklyReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;

class CustomerEmployeeController extends Controller
{
    public function index()
    {
        
    // $employees = Employee::with(['user', 'employeeInfo', 'skills', 'preference'])->paginate(10);

    //     return view('Admin_Views.Customerlogin.index', compact('employees', 'positions', 'skills'));
    }

    public function show(string $id)
    {
        
    $employees = Employee::with(['user', 'employeeInfo', 'skills', 'preference'])->findOrFail($id);

        return view('Client_Views.Client.show', compact('employees'));
    }

    public function showAdmin(string $id)
    {
        $customeremployees = CustomerEmployee::with(['customer', 'employee', 'attendances', 'weeklyReports' , 'evaluations'])
        ->where('customer_id', $id)
        ->get();

        return view('Admin_Views.Client.showCE', compact('customeremployees'));
    }

    public function addFavorite($employeeId)
    {
        $customer = Auth::user()->customer;
        $customer->favoriteEmployees()->syncWithoutDetaching([$employeeId]);
        return back()->with('success', 'Talent ditambahkan ke favorit.');
    }

    public function removeFavorite($employeeId)
    {
        $customer = Auth::user()->customer;
        $customer->favoriteEmployees()->detach($employeeId);
        return back()->with('success', 'Talent dihapus dari favorit.');
    }

    public function showFavorites()
    {
        $customer = Auth::user()->customer;

        // Ambil daftar talent favorit milik customer ini
        $employees = $customer->favoriteEmployees()->with(['user', 'employeeInfo', 'skills', 'preference'])->paginate(10);
        $positions = Position::all();
        $skills = Skill::all();
        $cities = $employees->pluck('city')->filter()->unique();

        return view('Client_Views.client.favorite', compact('employees', 'positions', 'skills', 'cities'));
   
   
    }


public function filterFavorites(Request $request)
{
    $customer = Auth::user()->customer;
    $favoriteIds = $customer->favoriteEmployees()->pluck('employees.id')->toArray();

    $query = Employee::with(['user', 'skills', 'preference', 'employeeInfo'])
        ->whereIn('id', $favoriteIds);

    if ($request->filled('skills')) {
        $skillIds = (array) $request->skills;
        if (count($skillIds)) {
            $query->whereHas('skills', function ($q) use ($skillIds) {
                $q->whereIn('skills.id', $skillIds);
            });
        }
    }

    if ($request->filled('experience')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('works_experience', $request->experience)
        );
    }

    if ($request->filled('education')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('education', $request->education)
        );
    }

    if ($request->filled('preference')) {
        $query->whereHas('preference', fn($q) =>
            $q->where('work_preference', $request->preference)
        );
    }

    if ($request->filled('city')) {
        $query->whereHas('employeeInfo', fn($q) =>
            $q->where('city', $request->city)
        );
    }

    $employees = $query->paginate(3); // 10 data per halaman

    return view('client_views.partials.filtered-employees', compact('employees'))->render();
}


    public function showEmployee()
    {
        $customerId = Auth::user()->customer->id;

    // Ambil semua employee yang terhubung ke customer melalui pivot
        $customerEmployees = CustomerEmployee::with([
            'employee.user',
            'employee.skills',
            'employee.preference',
            'employee.employeeInfo'
        ])
        ->where('customer_id', $customerId)
        ->get();

        $positions = Position::all();

        return view('Client_Views.Client.employee', compact('customerEmployees', 'positions'));

    }

    public function recruitTalent(Request $request)
{
    $request->validate([
        'serial_number' => 'required|string|max:255',
        'jobposition'   => 'required|string|max:255',
        'startDate'     => 'required|date',
        'endDate'       => 'nullable|date|after_or_equal:startDate',
    ]);

    $employee = Employee::where('serial_number', $request->serial_number)->first();

    if (!$employee) {
        return redirect()->back()->withErrors(['serial_number' => 'Talent tidak ditemukan.']);
    }

        $existingActive = CustomerEmployee::where('employee_id', $employee->id)
        ->where('status', 'active')
        ->first();

    if ($existingActive) {
        return redirect()->back()->withErrors(['serial_number' => 'Talent ini masih aktif dalam kontrak.']);
    }

    $customerEmployee = CustomerEmployee::create([
        'employee_id'   => $employee->id,
        'customer_id'   => Auth::user()->customer->id,
        'job_position'  => $request->jobposition,
        'start_date'    => $request->startDate,
        'end_date'      => $request->endDate,
        'notes'         => null,
    ]);

    // Generate evaluation entries setiap bulan
    $start = Carbon::parse($request->startDate)->startOfMonth();
    $end   = Carbon::parse($request->endDate)->startOfMonth();
    $periodNumber = 1;

    while ($start->lte($end)) {
        $evaluationStart = $start->copy()->startOfMonth();
        $evaluationEnd   = $start->copy()->endOfMonth();

        Evaluation::create([
            'customer_employee_id' => $customerEmployee->id,
            'period'               => 'Bulan ' . $periodNumber,
            'start_date'           => $evaluationStart,
            'end_date'             => $evaluationEnd,
            'evaluation_date'      => null, // bisa juga $evaluationEnd tergantung preferensi
            'score_teknis'         => null,
            'score_non_teknis'     => null,
            'note_teknis'          => null,
            'note_non_teknis'      => null,
        ]);

        $start->addMonth();
        $periodNumber++;
    }

    return redirect()->back()->with('success', 'Data kontrak talent dan penilaian bulanan berhasil dibuat!');
}


    public function configEmployee(string $id)
{
    $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests'])->findOrFail($id);

    if (Auth::user()->role === 'admin') {
        return view('Admin_Views.talent.config', compact('customeremployee'));
    }

    return view('Client_Views.employee.config', compact('customeremployee'));
}


        public function configAbsensi(string $id)
    {
        
        $attendances = Attendance::with(['customeremployee'])->where('customer_employee_id', $id)->get();
        $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests'])->findOrFail($id);
        if (Auth::user()->role === 'admin') {
            return view('Admin_Views.talent.absensi', compact('customeremployee', 'attendances'));
        }
        return view('Client_Views.employee.absensi', compact('customeremployee', 'attendances'));
    }

        public function configReport(string $id)
    {
        
        $weeklies = WeeklyReport::with(['customeremployee'])->where('customer_employee_id', $id)->get();
        $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests'])->findOrFail($id);
        if (Auth::user()->role === 'admin') {
            return view('Admin_Views.talent.weekly', compact('customeremployee', 'weeklies'));
        }
        return view('Client_Views.employee.weekly', compact('customeremployee', 'weeklies'));
    }

        public function configEvaluation(string $id)
    {
        $evaluations = Evaluation::with(['customeremployee'])->where('customer_employee_id', $id)->get();
        $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests', 'evaluations'])->findOrFail($id);
        if (Auth::user()->role === 'admin') {
            return view('Admin_Views.talent.evaluation', compact('customeremployee', 'evaluations'));
        }
        return view('Client_Views.employee.evaluation', compact('customeremployee', 'evaluations'));
    }

           public function openEvaluation($id)
            {
                $evaluation = Evaluation::with('customeremployee.attendances', 'customeremployee.weeklyreports')
                    ->where('id', $id)
                    ->firstOrFail();

                $customerEmployee = $evaluation->customeremployee;

                $startDate = $evaluation->start_date;
                $endDate = $evaluation->end_date;

                $weeklyReports = $customerEmployee->weeklyreports
                    ->whereBetween('start_of_week', [$startDate, $endDate]);

                $attendanceData = $customerEmployee->attendances
                    ->whereBetween('date', [$startDate, $endDate]);

                // Susun data per minggu
                $processedReports = $weeklyReports->map(function ($report, $index) use ($attendanceData) {
                    $weeklyAttendance = $attendanceData->filter(function ($att) use ($report) {
                        return $att->date >= $report->start_of_week && $att->date <= $report->end_of_week;
                    });

                    $attendanceCounts = $weeklyAttendance->groupBy('status')->map->count();

                    $kehadiran = collect(['cuti', 'present', 'late', 'sakit', 'absent'])
                        ->filter(fn($status) => isset($attendanceCounts[$status]))
                        ->map(fn($status) => ucfirst($status) . ' = ' . $attendanceCounts[$status])
                        ->implode(', ');

                    $workTypeCounts = $weeklyAttendance->groupBy('work_type')->map->count();

                    $workType = collect(['WFO', 'WFH'])
                        ->filter(fn($type) => isset($workTypeCounts[$type]))
                        ->map(fn($type) => strtoupper($type) . ' = ' . $workTypeCounts[$type])
                        ->implode(', ');

                    $totalMinutes = $weeklyAttendance->reduce(function ($carry, $att) {
                        if ($att->check_in_time && $att->check_out_time) {
                            $checkIn = \Carbon\Carbon::createFromFormat('H:i:s', $att->check_in_time);
                            $checkOut = \Carbon\Carbon::createFromFormat('H:i:s', $att->check_out_time);
                            return $carry + $checkIn->diffInMinutes($checkOut);
                        }
                        return $carry;
                    }, 0);

                    $jam = floor($totalMinutes / 60);
                    $menit = $totalMinutes % 60;
                    $totalWaktu = "{$jam} jam {$menit} menit";

                    return [
                        'no' => $index + 1,
                        'periode' => $report->start_of_week . ' - ' . $report->end_of_week,
                        'kehadiran' => $kehadiran,
                        'work_type' => $workType,
                        'total_waktu' => $totalWaktu,
                        'aktivitas' => $report->ringkasan_aktivitas,
                    ];
                });


                return view('Client_Views.employee.openevaluation', compact('evaluation', 'processedReports'));
            }

        public function getEvaluation(string $id)
    {
        $evaluation = Evaluation::with(['customeremployee'])->where('id', $id)->firstOrFail();
        $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests', 'evaluations'])->findOrFail($evaluation->customer_employee_id);

        if (Auth::user()->role === 'admin') {
            return view('Admin_Views.talent.evaluationgive', compact('customeremployee', 'evaluation'));
        }

        return view('Client_Views.employee.evaluationgive', compact('customeremployee', 'evaluation'));
    }

    public function updateEvaluation(Request $request, $id)
{
    $request->validate([
        'teknis' => 'required|array|size:5',
        'non_teknis' => 'required|array|size:5',
        'note_teknis' => 'nullable|string',
        'note_non_teknis' => 'nullable|string',
    ]);

    $evaluation = Evaluation::findOrFail($id);
    $teknis = array_sum($request->teknis) / count($request->teknis);
    $non_teknis = array_sum($request->non_teknis) / count($request->non_teknis);

    $evaluation->score_teknis = $teknis * 10;
    $evaluation->score_non_teknis = $non_teknis * 10;
    $evaluation->note_teknis = $request->note_teknis;
    $evaluation->note_non_teknis = $request->note_non_teknis;

    // Tambahkan tanggal evaluasi sekarang
    $evaluation->evaluation_date = Carbon::now();

    $evaluation->save();

    return redirect()->route('evaluation.open', $evaluation->id)->with('success', 'Evaluasi berhasil diperbarui.');
}



        public function configLeave(string $id)
    {
        $leaves = LeaveRequest::with(['customeremployee'])->where('customer_employee_id', $id)->get();
        $customeremployee = CustomerEmployee::with(['employee', 'customer', 'attendances', 'leaveRequests'])->findOrFail($id);

        if (Auth::user()->role === 'admin') {
            return view('Admin_Views.talent.requests', compact('customeremployee', 'leaves'));
        }

        return view('Client_Views.employee.requests', compact('customeremployee', 'leaves'));
    }



public function printWord($id)
{
    $evaluation = Evaluation::with('customeremployee.attendances', 'customeremployee.weeklyreports', 'customeremployee.employee.user')
        ->where('id', $id)->firstOrFail();

    $customerEmployee = $evaluation->customeremployee;
    $user = $customerEmployee->employee->user;

    $startDate = $evaluation->start_date;
    $endDate = $evaluation->end_date;

    $startLabel = \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y');
    $endLabel = \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y');

    $weeklyReports = $customerEmployee->weeklyreports->whereBetween('start_of_week', [$startDate, $endDate]);
    $attendanceData = $customerEmployee->attendances->whereBetween('date', [$startDate, $endDate]);

    $processedReports = $weeklyReports->map(function ($report, $index) use ($attendanceData) {
        $weeklyAttendance = $attendanceData->filter(fn($att) =>
            $att->date >= $report->start_of_week && $att->date <= $report->end_of_week
        );

        $attendanceCounts = $weeklyAttendance->groupBy('status')->map->count();
        $kehadiran = collect(['cuti', 'present', 'late', 'sakit', 'absent'])
            ->filter(fn($status) => isset($attendanceCounts[$status]))
            ->map(fn($status) => ucfirst($status) . ' = ' . $attendanceCounts[$status])
            ->implode(', ');

        $workTypeCounts = $weeklyAttendance->groupBy('work_type')->map->count();
        $workType = collect(['WFO', 'WFH'])
            ->filter(fn($type) => isset($workTypeCounts[$type]))
            ->map(fn($type) => strtoupper($type) . ' = ' . $workTypeCounts[$type])
            ->implode(', ');

        $totalMinutes = $weeklyAttendance->reduce(function ($carry, $att) {
            if ($att->check_in_time && $att->check_out_time) {
                $checkIn = \Carbon\Carbon::createFromFormat('H:i:s', $att->check_in_time);
                $checkOut = \Carbon\Carbon::createFromFormat('H:i:s', $att->check_out_time);
                return $carry + $checkIn->diffInMinutes($checkOut);
            }
            return $carry;
        }, 0);

        $jam = floor($totalMinutes / 60);
        $menit = $totalMinutes % 60;
        $totalWaktu = "{$jam} jam {$menit} menit";

        return [
            'no' => $index + 1,
            'periode' => "{$report->start_of_week} - {$report->end_of_week}",
            'kehadiran' => $kehadiran,
            'work_type' => $workType,
            'total_waktu' => $totalWaktu,
            'aktivitas' => $report->ringkasan_aktivitas,
        ];
    });

    $phpWord = new PhpWord();
    $section = $phpWord->addSection([
        'marginTop' => 600,
        'marginBottom' => 600,
        'marginLeft' => 1200,
        'marginRight' => 1200,
    ]);

    // HEADER SURAT
    $section->addText('Bandung, ' . now()->translatedFormat('d F Y'), ['size' => 10], ['alignment' => Jc::RIGHT]);
    $section->addTextBreak(1);
    $section->addText("No. : JT-{$evaluation->id}/SURE.04/HCM/" . now()->format('Y'), ['size' => 10]);
    $section->addText("Lampiran : 1 (satu) berkas", ['size' => 10]);
    $section->addText("Hal : Report Talenta JagooIT", ['size' => 10]);
    $section->addTextBreak(1);

    // PENERIMA
    $section->addText("Kepada", ['size' => 10]);
    $section->addText("PT Telekomunikasi Indonesia International", ['size' => 10]);
    $section->addText("di tempat", ['size' => 10]);
    $section->addTextBreak(1);

    // PEMBUKA
    $section->addText("Dengan Hormat,", ['size' => 10]);
    $section->addTextBreak(1);
    $section->addText(
        "Pada kesempatan ini kami PT Jago Talenta Indonesia (JagooIT) menyampaikan informasi terkait dengan " .
        "produktivitas Talenta JagooIT yang telah onboard di PT Telekomunikasi Indonesia International, dengan data sebagai berikut:",
        ['size' => 10]
    );
    $section->addTextBreak(1);

    // INFO UMUM
    $labelStyle = ['bold' => true, 'color' => '333333'];
    $valueStyle = ['color' => '000000'];
    $section->addText("Nama Talenta: {$user->name}", $valueStyle);
    $section->addText("Periode: {$startLabel} - {$endLabel}", $valueStyle);
    $section->addText("Departemen: " . ($customerEmployee->jobposition ?? '-'), $valueStyle);
    $section->addText("Perusahaan: PT Telekomunikasi Indonesia International", $valueStyle);
    $section->addTextBreak();

    // TABEL AKTIVITAS
    $section->addText('Kehadiran dan Aktivitas', ['bold' => true, 'size' => 12]);
    $tableStyle = [
        'borderSize' => 6,
        'borderColor' => '999999',
        'cellMargin' => 80,
        'alignment' => JcTable::CENTER,
    ];
    $firstRowStyle = ['bgColor' => 'DDDDDD'];

    $table = $section->addTable($tableStyle);
    $table->addRow(900);
    foreach (['No', 'Tanggal Kerja', 'Kehadiran', 'Tipe Kerja', 'Total Jam', 'Aktivitas'] as $heading) {
        $table->addCell(2000, $firstRowStyle)->addText($heading, ['bold' => true, 'size' => 10]);
    }

    foreach ($processedReports as $data) {
        $table->addRow();
        $table->addCell(500)->addText($data['no'], ['size' => 10]);
        $table->addCell(1800)->addText($data['periode'], ['size' => 10]);
        $table->addCell(1500)->addText($data['kehadiran'], ['size' => 10]);
        $table->addCell(1500)->addText($data['work_type'], ['size' => 10]);
        $table->addCell(1200)->addText($data['total_waktu'], ['size' => 10]);
        $table->addCell(4000)->addText($data['aktivitas'], ['size' => 10]);
    }

    $section->addTextBreak();

    // EVALUASI KINERJA
    $section->addText('Evaluasi Kinerja', ['bold' => true, 'size' => 12]);
    $section->addText("Nilai Teknis: {$evaluation->score_teknis}", ['size' => 10]);
    $section->addText("Nilai Non-Teknis: {$evaluation->score_non_teknis}", ['size' => 10]);
    $section->addTextBreak(1);

    // CHART
    $chartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode([
        'type' => 'bar',
        'data' => [
            'labels' => ['Teknis', 'Non-Teknis'],
            'datasets' => [[
                'label' => 'Skor',
                'data' => [(int)$evaluation->score_teknis, (int)$evaluation->score_non_teknis],
                'backgroundColor' => ['#007bff', '#17a2b8'],
            ]]
        ],
        'options' => [
            'legend' => ['display' => false],
            'scales' => [
                'yAxes' => [[
                    'ticks' => [
                        'beginAtZero' => true,
                        'max' => 100,
                    ]
                ]]
            ]
        ]
    ]));

    $imageContent = file_get_contents($chartUrl);
    $imagePath = storage_path('app/public/chart_' . $evaluation->id . '.png');
    file_put_contents($imagePath, $imageContent);

    $section->addImage($imagePath, [
        'width' => 400,
        'height' => 200,
        'alignment' => Jc::CENTER,
    ]);

    $section->addTextBreak(1);

    // CATATAN
    $section->addText('Catatan Teknis:', ['bold' => true]);
    $section->addText($evaluation->note_teknis ?? '-', ['italic' => true]);

    $section->addTextBreak();
    $section->addText('Catatan Non-Teknis:', ['bold' => true]);
    $section->addText($evaluation->note_non_teknis ?? '-', ['italic' => true]);

    // PENUTUP
    $section->addTextBreak(1);
    $section->addText(
        "Demikian informasi ini disampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.",
        ['size' => 10]
    );
    $section->addTextBreak(2);

    // TANDA TANGAN SEJAJAR
    $section->addText('Bandung, ' . now()->translatedFormat('d F Y'), ['size' => 10]);
    $section->addTextBreak(1);

    $ttdTable = $section->addTable([
        'alignment' => JcTable::CENTER,
        'cellMargin' => 80
    ]);

    $ttdTable->addRow();

    // Kolom kiri
    $leftCell = $ttdTable->addCell(4000);
    $leftCell->addText('PT JAGO TALENTA INDONESIA');
    $leftCell->addTextBreak(2);
    $leftCell->addText('Widdy Nisya', ['bold' => true]);
    $leftCell->addText('Human Capital Management');

    // Kolom kanan
    $rightCell = $ttdTable->addCell(4000);
    $rightCell->addText('PT JAGO TALENTA INDONESIA');
    $rightCell->addTextBreak(2);
    $rightCell->addText('Septian Nugraha K', ['bold' => true]);
    $rightCell->addText('Account Manager');

    // SIMPAN FILE
    $filename = 'Laporan_Bulanan_' . $user->name . '_' . now()->format('Ymd_His') . '.docx';
    $path = storage_path('app/public/' . $filename);
    IOFactory::createWriter($phpWord, 'Word2007')->save($path);

    if (file_exists($imagePath)) unlink($imagePath);

    return response()->download($path)->deleteFileAfterSend(true);
}



}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\EmployeeInfo;
use App\Models\EmployeePreference;
use App\Models\Position;
use App\Models\Skill;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('employee')
            ->where('role', 'employee')
            ->orderBy('name')
            ->paginate(10);

        return view('Admin_Views.Talent.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = User::with('customer')
            ->where('role', 'customer')
            ->orderBy('name')
            ->paginate(10);

        return view('Admin_Views.Talent.create', compact('customers'));
        
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'status',
            'startDate',
            'endDate',
            'phone',
            'gender',
            'customer_id',
            
        ]);
    
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active',
            'role' => 'employee',
            
            
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'status' => 'freelancer',
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
            'phone' => $request->phone,
            'gender' => $request->gender,
        
        ]);

        return redirect('/admin-employee')->with('pesan','data berhasil di simpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function completeProfile()
    {
        $positions = Position::all(); // Mengambil semua data posisi dari tabel `positions`
        $skills = Skill::all(); 
        return view('admin_views.employeelogin.complete-profile', compact('skills', 'positions'));
    }



public function saveCompleteProfile(Request $request)
{
    $request->validate([
        // Validasi untuk langkah 1
        'birthDate' => 'required|date',
        'Statustalent' => 'required|string',
        'phone' => 'required|string|max:15',
        'province_name' => 'required|string',
        'city_name' => 'required|string',

        // Validasi untuk langkah 2
        'education' => 'required',
        'major' => 'required|string|max:255',
        'university' => 'required|string|max:255',
        'works_experience' => 'required',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
        'portofolio_file' => 'nullable|file|mimes:pdf|max:2048',
        'portofolio_link' => 'nullable|url',

        // Validasi untuk langkah 3
        'skills' => 'required|array',
        'skills.*' => 'exists:skills,id',
        'desired_position' => 'required|string|max:255',
        'other_interested_positions' => 'nullable|array',
        'availability_date' => 'required|date',
        'willing_to_relocate' => 'required|boolean',
        'work_preference' => 'required|in:Remote,Onsite,Both',
        'expected_salary' => 'required|string|min:0',
    ]);

    $employee = Auth::user()->employee;

    // Simpan data ke tabel `employees`
    $employee->update([
        'birthDate' => $request->birthDate,
        'status' => $request->Statustalent,
        'phone' => $request->phone,
        'state' => $request->province_name,
        'city' => $request->city_name,
    ]);

    // Simpan data ke tabel `employee_infos`
    $infoData = [
        'employee_id' => $employee->id,
        'education' => $request->education,
        'major' => $request->major,
        'university' => $request->university,
        'works_experience' => $request->works_experience,
    ];

    if ($request->hasFile('cv')) {
        $infoData['cv'] = $request->file('cv')->store('cv_files', 'public');
    }

    if ($request->hasFile('portofolio_file') && $request->filled('portofolio_link')) {
        return back()->withErrors(['portofolio' => 'Hanya boleh mengisi salah satu: file atau link.']);
    } elseif ($request->hasFile('portofolio_file')) {
        // Simpan file portofolio
        $infoData['portofolio'] = $request->file('portofolio')->store('portofolio_files', 'public');
    } elseif ($request->filled('portofolio_link')) {
        // Simpan link portofolio
        $infoData['portofolio'] = $request->portofolio_link;
    }

    EmployeeInfo::updateOrCreate(['employee_id' => $employee->id], $infoData);

    // Simpan data ke tabel pivot `employee_skills`
    $employee->skills()->sync($request->skills);

    // Simpan data ke tabel `employee_preferences`
    EmployeePreference::updateOrCreate(
        ['employee_id' => $employee->id],
        [
            'desired_position' => $request->desired_position,
            'other_interested_positions' => implode(',', $request->other_interested_positions ?? []),
            'availability_date' => $request->availability_date,
            'willing_to_relocate' => $request->willing_to_relocate,
            'work_preference' => $request->work_preference,
            'expected_salary' => $request->expected_salary,
        ]
    );

    return redirect()->route('dashboard')->with('success', 'Profil lengkap berhasil disimpan!');
}

//     public function saveProfile(Request $request)
// {
//     $request->validate([
//         'birthDate' => 'required|date',
//         'maritalStatus' => 'required|in:single,married',
//         'fax' => 'nullable|string|max:20',
//         'address1' => 'required|string|max:255',
//         'address2' => 'nullable|string|max:255',
//         'city' => 'required|string|max:100',
//         'state' => 'required|string|max:100',
//         'country' => 'required|string|max:100',
//         'postalCode' => 'required|string|max:10',
//     ]);

//     $employee = Auth::user()->employee;
//     $employee->update([
//         'birthDate' => $request->birthDate,
//         'maritalStatus' => $request->maritalStatus,
//         'fax' => $request->fax,
//         'address1' => $request->address1,
//         'address2' => $request->address2,
//         'city' => $request->city,
//         'state' => $request->state,
//         'country' => $request->country,
//         'postalCode' => $request->postalCode,
//     ]);

//     return view('admin_views.employeelogin.complete-info', [
//         'success' => 'Profil berhasil diperbarui!'
//     ]);
    
// }

// public function saveInfo(Request $request)
// {
//     $request->validate([
//         'education'        => 'required|in:SMA,S1,S2,S3',
//         'major'            => 'required|string|max:255',
//         'university'       => 'required|string|max:255',
//         'works_experience' => 'required|in:Kurang dari 1 tahun,1-3 tahun,4-5 tahun,Lebih dari 5 tahun',
//         'experience'       => 'required|string',
//         'cv'               => 'nullable|file|mimes:pdf|max:2048',
//         'portofolio'       => 'nullable|file|mimes:pdf|max:2048',
//     ]);

//     $employee = Auth::user()->employee;

//     $data = [
//         'employee_id'      => $employee->id,
//         'education'        => $request->education,
//         'major'            => $request->major,
//         'university'       => $request->university,
//         'works_experience' => $request->works_experience,
//         'experience'       => $request->experience,
//     ];

//     if ($request->hasFile('cv')) {
//         $data['cv'] = $request->file('cv')->store('cv_files', 'public');
//     }

//     if ($request->hasFile('portofolio')) {
//         $data['portofolio'] = $request->file('portofolio')->store('portofolio_files', 'public');
//     }

//     EmployeeInfo::create($data);

//     $skills = Skill::all(); // Mengambil semua data skill dari tabel `skills`
//     return view('admin_views.employeelogin.complete-skill', compact('skills'))->with('success', 'Data berhasil disimpan!');
// }




// public function saveSkill(Request $request)
//     {
//         $request->validate([
//             'skills' => 'required|array', // Pastikan array dikirimkan
//             'skills.*' => 'exists:skills,id', // Setiap skill ID harus valid di tabel skills
//         ]);

//         $employee = Auth::user()->employee;

//         $employee->skills()->sync($request->skills);

//         return view('admin_views.employeelogin.complete-preference', [
//             'success' => 'Profil berhasil diperbarui!'
//         ]);
//     }

//     public function savePreference(Request $request)
//     {
//         $request->validate([
//             'desired_position' => 'required|string|max:255',
//             'other_interested_positions' => 'nullable|string',
//             'availability_date' => 'required|date',
//             'willing_to_relocate' => 'required|boolean',
//             'work_preference' => 'required|in:Remote,Onsite,Both',
//             'expected_salary' => 'required|numeric|min:0',
//         ]);

//         EmployeePreference::create([
//             'employee_id' => Auth::user()->employee->id,
//             'desired_position' => $request->desired_position,
//             'other_interested_positions' => $request->other_interested_positions,
//             'availability_date' => $request->availability_date,
//             'willing_to_relocate' => $request->willing_to_relocate,
//             'work_preference' => $request->work_preference,
//             'expected_salary' => $request->expected_salary,
//         ]);

//         return redirect()->route('dashboard')->with('success', 'Preferensi pekerjaan berhasil disimpan.');
//     }

}

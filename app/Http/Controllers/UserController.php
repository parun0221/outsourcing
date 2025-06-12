<?php

namespace App\Http\Controllers;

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

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if (Auth::check() && Auth::user()->role === 'customer') {
            // Jika role adalah customer, arahkan ke view lain
        $employees = Employee::with(['user', 'employeeInfo', 'skills', 'preference'])->paginate(10);
        $positions = Position::all(); // Mengambil semua data posisi dari tabel `positions`
        $skills = Skill::all();
        
        $cities = Employee::select('city')->whereNotNull('city')->distinct()->pluck('city');

            return view('Client_Views.client.contoh', compact('employees','positions','skills', 'cities'));
        }
        if (Auth::check() && Auth::user()->role === 'employee') {
            // Jika role adalah customer, arahkan ke view lain
        $employees = Employee::with(['user', 'employeeInfo', 'skills', 'preference'])->paginate(10);
        $positions = Position::all(); // Mengambil semua data posisi dari tabel `positions`
        $skills = Skill::all();
        
        $cities = Employee::select('city')->whereNotNull('city')->distinct()->pluck('city');

            return view('Talent_Views.talent.index', compact('employees','positions','skills', 'cities'));
        }
        
        $employees = Employee::with('user')->get();
        $customers = Customer::with('user')->get();

        // Return ke view dengan data
        return view('Admin_Views.layouts.main', compact('employees','customers'));
    }

    public function register()
    {
        
        

        // Return ke view dengan data
        return view('register');
    }
    public function registrasi(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            
            
        ]);
    
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active',
            'role' => 'employee',
            
            
        ]);

        $serialNumber = 'EMP-' . str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);

        $employee = Employee::create([
            'user_id' => $user->id,
            'status' => 'freelancer',
            'serial_number' => $serialNumber,
        ]);

        Auth::login($user);
        // return redirect('/login')->with('pesan','data berhasil di simpan');
        return redirect()->route('verification.notice');
    }

    public function profileshow()
    {
        $user = Auth::user();
        $positions = Position::all();
        if ($user->role === 'customer') {
            return view('Client_Views.profile.index', compact('user', 'positions'));
        } else {
            return view('Admin_Views.profile.index', compact('user', 'positions'));
        }
        
    }

    
    
    public function profileupdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:fresh,freelancer,contract',
            'phone' => 'required|string|max:15',
            'birthDate' => 'required|date',
            'gender' => 'required|in:male,female',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // Ambil data user dan employee
        $user = User::findOrFail(Auth::id());
        $employee = Employee::findOrFail($id);
    
        // Update data di tabel users
        $userData = [
            'name' => $request->name,
        ];
    
        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
    
            // Simpan foto baru
            $userData['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }
    
        $user->update($userData);
    
        // Update data di tabel employees
        $employeeData = [
            'status' => $request->status,
            'phone' => $request->phone,
            'birthDate' => $request->birthDate,
            'gender' => $request->gender,
        ];
    
        $employee->update($employeeData);
    
        return redirect()->back()->with('success', 'Data employee berhasil diperbarui!');
    }

    
public function updateInfo(Request $request, $id)
{
    $request->validate([
        'education' => 'required|in:SMA,S1,S2,S3',
        'major' => 'required|string|max:255',
        'university' => 'required|string|max:255',
        'works_experience' => 'required|in:Kurang dari 1 tahun,1-3 tahun,4-5 tahun,Lebih dari 5 tahun',
        'experience' => 'required|string',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
        'portofolio' => 'nullable|file|mimes:pdf|max:2048',
    ]);

    $employee = Employee::findOrFail($id);

    $data = [
        'education' => $request->education,
        'major' => $request->major,
        'university' => $request->university,
        'works_experience' => $request->works_experience,
        'experience' => $request->experience,
    ];

    if ($request->hasFile('cv')) {
        $data['cv'] = $request->file('cv')->store('cv_files', 'public');
    }

    if ($request->hasFile('portofolio')) {
        $data['portofolio'] = $request->file('portofolio')->store('portofolio_files', 'public');
    }

    EmployeeInfo::updateOrCreate(['employee_id' => $employee->id], $data);

    return redirect()->back()->with('success', 'Informasi pendidikan berhasil diperbarui!');
}


public function updatePreference(Request $request, $id)
{
    $request->validate([
        'desired_position' => 'required|string|max:255',
        'other_interested_positions' => 'nullable|array',
        'availability_date' => 'required|date',
        'willing_to_relocate' => 'required|boolean',
        'work_preference' => 'required|in:Remote,Onsite,Both',
        'expected_salary' => 'required|string',
    ]);

    $employee = Employee::findOrFail($id);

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

    return redirect()->back()->with('success', 'Preferensi kerja berhasil diperbarui!');
}


public function profilecustomerupdate(Request $request)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'companyName' => 'nullable|string|max:255',
            'companyEmail' => 'nullable|email|max:255',
            'companyPhone' => 'nullable|string|max:20',
            'companyWebsite' => 'nullable|string|max:255',
            'companyDescription' => 'nullable|string',
            'companyAddress1' => 'nullable|string|max:255',
            'companyAddress2' => 'nullable|string|max:255',
            'companyCity' => 'nullable|string|max:100',
            'companyState' => 'nullable|string|max:100',
            'companyCountry' => 'nullable|string|max:100',
            'companyPostalCode' => 'nullable|string|max:20',
        ]);
        $user = User::find(Auth::id());

        

        // Update user data
        $user->Name = $request->Name;

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $path = $file->store('profile_photos', 'public');
            
            // Simpan foto baru di tabel users
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = $path;
        }

        $user->save();

        // Update atau buat data customer
        $customer = Customer::updateOrCreate(
            ['user_id' => $user->id],
            [
                'companyName' => $request->companyName,
                'companyEmail' => $request->companyEmail,
                'companyPhone' => $request->companyPhone,
                'companyWebsite' => $request->companyWebsite,
                'companyDescription' => $request->companyDescription,
                'companyAddress1' => $request->companyAddress1,
                'companyAddress2' => $request->companyAddress2,
                'companyCity' => $request->companyCity,
                'companyState' => $request->companyState,
                'companyCountry' => $request->companyCountry,
                'companyPostalCode' => $request->companyPostalCode,
            ]
        );

        return back()->with('success', 'Data berhasil diperbarui!');
    }

    public function lohgin()
    {
        
        return view('login');
    }
    
    
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => [
            'required',
            'string',
            // 'min:10',
            // 'regex:/[a-z]/',      
            // 'regex:/[A-Z]/',      
            // 'regex:/[0-9]/',      
            // 'regex:/[@$!%*#?&]/', 
        ],
        'captcha' => 'required|captcha'
    ], [
        'captcha.captcha' => 'Captcha salah, coba lagi!',
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        Auth::login($user, $request->remember);

        if ($user->role == 'employee' && $user->employee) {
            $employee = $user->employee;

            if (is_null($employee->birthDate) || is_null($employee->phone) || is_null($employee->status)) {
                return redirect()->route('employee.complete-profile')
                    ->with('warning', 'Silakan lengkapi data profil Anda.');
            }
            
        }

        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil!');
    }

    return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
}

    
    

   

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
 
        $request->session()->invalidate();
 
        $request->session()->regenerateToken();
 
        return redirect('/');
    }

    public function newpassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $ouser = Auth::user();

        if (!$ouser) {
            return redirect()->back()->withErrors(['error' => 'User not authenticated.']);
        }

        if (!Hash::check($validated['current_password'], Auth::user()->password)) {
            return response()->json(['errors' => ['current_password' => ['Password saat ini tidak benar.']]], 422);
        }
        
        User::where('id', $ouser->id)->update(['password' => Hash::make($validated['new_password'])]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }


    public function resetPassword($id)
    {
        try {
            $customer = User::findOrFail($id);

            $customer->password = Hash::make('12345678');
            $customer->save();

            return response()->json(['success' => true, 'message' => 'Password berhasil direset.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function block($id, Request $request)
    {
        try {
            $user = User::findOrFail($id);
            $user->status = $request->status;  
            $user->save();

            return response()->json(['success' => true, 'message' => 'Status akun berhasil diupdate.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            // Cari user berdasarkan ID
            $user = User::findOrFail($id);

            // Hapus user
            $user->delete();

            return response()->json(['success' => true, 'message' => 'User berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}

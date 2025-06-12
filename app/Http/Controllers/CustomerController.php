<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('customer')
            ->where('role', 'customer')
            ->orderBy('name')
            ->paginate(10);

        return view('Admin_Views.Client.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin_Views.Client.create');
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
            'usedFor' => 'required|string',
            // 'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'phone_number' => 'required|string|max:15',
            // 'address' => 'required|string|max:255',
        ]);
    
        
        // $profilePhotoPath = null;
        // if ($request->hasFile('profile_photo')) {
        //     $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
        // }
    
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'active',
            'role' => 'customer',
            
            // 'phone_number' => $request->phone_number,
            // 'address' => $request->address,
            // 'role' => 'admin',
            // 'profile_photo' => $profilePhotoPath, //
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
            'usedFor' => $request->usedFor,
        
        ]);

        return redirect('/admin-customer')->with('pesan','data berhasil di simpan');
            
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
}

@extends('Client_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <h4 class="fw-bold text-dark mb-4">Detail Data Talent</h4>

     {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
            
    <div class="card shadow-sm p-4">
        {{-- Data User --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Informasi Pengguna</h5>
            </div>
            <div class="card-body">
                {{-- @if (Auth::user()->customer->favoriteEmployees->contains($employees->id))
                    <form action="{{ route('favorite.remove', $employees->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Hapus dari Favorit</button>
                    </form>
                @else
                    <form action="{{ route('favorite.add', $employees->id) }}" method="POST">
                        @csrf
                        <button>Tambahkan ke Favorit</button>
                    </form>
                @endif --}}
                <div class="row align-items-center gap-2">
                    <div class="col-auto">
                        @if($employees->user->profile_photo)
                            <img src="{{ asset('storage/' . $employees->user->profile_photo) }}" alt="Foto Profil" class="img-thumbnail" width="150">
                        @else
                            <div class="img-thumbnail d-flex align-items-center justify-content-center" style="width: 150px; height: 150px; background-color: #f0f0f0;">
                                <i class="fas fa-user fa-3x text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <p class="mb-1 text-dark"><strong>Nama:</strong> {{ $employees->user->name }}</p>
                        <p class="mb-1 text-dark"><strong>Email:</strong> {{ $employees->user->email }}</p>
                        <p class="mb-1 text-dark"><strong>Status:</strong> {{ ucfirst($employees->user->status) }}</p>
                        <p class="mb-0 text-dark"><strong>Role:</strong> {{ ucfirst($employees->user->role) }}</p>
                    </div>
                </div>
            </div>
        </div>
        

        {{-- Data Employee --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Informasi Karyawan</h5>
                <hr>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Status Pekerjaan:</strong> {{ ucfirst($employees->status) }}</p>
                        <p class="text-dark"><strong>Telepon:</strong> {{ $employees->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Tanggal Lahir:</strong> {{ $employees->birthDate ?? '-' }}</p>
                        <p class="text-dark"><strong>Jenis Kelamin:</strong> {{ ucfirst($employees->gender) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data EmployeeInfo --}}
        @if($employees->employeeInfo)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="fw-bold text-dark mb-0">Informasi Pendidikan</h5>
                    <hr>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-dark"><strong>Pendidikan:</strong> {{ $employees->employeeInfo->education }}</p>
                            <p class="text-dark"><strong>Jurusan:</strong> {{ $employees->employeeInfo->major }}</p>
                            <p class="text-dark"><strong>Universitas:</strong> {{ $employees->employeeInfo->university }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-dark"><strong>Pengalaman Kerja:</strong> {{ $employees->employeeInfo->works_experience }}</p>
                            <p class="text-dark"><strong>Deskripsi Pengalaman:</strong> {{ $employees->employeeInfo->experience }}</p>
                            @if($employees->employeeInfo->cv)
                                <p class="text-dark"><strong>CV:</strong> <a href="{{ asset('storage/' . $employees->employeeInfo->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat CV</a></p>
                            @endif
                            @if($employees->employeeInfo->portofolio)
                                <p class="text-dark"><strong>Portofolio:</strong> <a href="{{ asset('storage/' . $employees->employeeInfo->portofolio) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Portofolio</a></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Data EmployeePreference --}}
        @if($employees->preference)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="fw-bold text-dark mb-0">Preferensi Kerja</h5>
                    <hr>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-dark"><strong>Posisi yang Diinginkan:</strong> {{ $employees->preference->desired_position }}</p>
                            <p class="text-dark"><strong>Posisi Lain yang Diminati:</strong> {{ $employees->preference->other_interested_positions ?? '-' }}</p>
                            <p class="text-dark"><strong>Tanggal Ketersediaan:</strong> {{ $employees->preference->availability_date }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-dark"><strong>Bersedia Relokasi:</strong> {{ $employees->preference->willing_to_relocate ? 'Ya' : 'Tidak' }}</p>
                            <p class="text-dark"><strong>Preferensi Kerja:</strong> {{ ucfirst($employees->preference->work_preference) }}</p>
                            <p class="text-dark"><strong>Gaji yang Diharapkan:</strong>  {{ ($employees->preference->expected_salary) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Data Skills --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Keahlian</h5>
                <hr>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($employees->skills as $skill)
                        <li class="list-group-item">{{ $skill->name }} - <small>{{ $skill->description }}</small></li>
                    @empty
                        <li class="list-group-item">Tidak ada keahlian</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Alamat --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Alamat</h5>
                <hr>
            </div>
            <div class="card-body">
                <p class="text-dark">
                    {{ $employees->address1 ?? '-' }}{{ $employees->address2 ? ', ' . $employees->address2 : '' }},
                    {{ $employees->city ?? '-' }}, {{ $employees->state ?? '-' }} - {{ $employees->postalCode ?? '-' }}
                </p>
            </div>
        </div>

        <div class="d-flex mt-3">
            <a href="{{ route('customer-employee.index') }}" class="btn button-simpan me-2">Kembali</a>
        </div>
    </div>
</div>

@endsection
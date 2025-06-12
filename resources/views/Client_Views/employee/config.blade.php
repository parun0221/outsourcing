@extends('Client_views.layouts.main')

@section('User', 'active')

@section('content')
<style>
    .talent-card {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .talent-content {
        display: flex;
        gap: 20px;
    }

    .talent-avatar img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 100%;
        border: 3px solid #007bff;
    }

    .linkedin-icon img {
        width: 40px;
        height: 40px;
        margin-top: 10px;
    }

    .talent-main {
        flex: 2;
    }

    .talent-info {
        flex: 1;
        font-size: 14px;
        color: #555;
    }

    .skills span {
        background-color: #eef1f5;
        color: #333;
        padding: 4px 8px;
        margin: 2px;
        border-radius: 8px;
        font-size: 12px;
        display: inline-block;
    }

    .config-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }

    .config-list li {
        background: #f9fafc;
        border: 1px solid #e1e4e8;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: 0.3s;
    }

    .config-list li:hover {
        background-color: #f0f5ff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .config-list i {
        font-size: 30px;
        color: #007bff;
        margin-bottom: 10px;
    }

    .superad-text-mua h3 {
        margin: 0;
        font-size: 18px;
        color: #333;
    }

    .superad-text-mua p a {
        color: #007bff;
        text-decoration: none;
    }

    .superad-text-mua p a:hover {
        text-decoration: underline;
    }
</style>

<div class="d-flex gap-4 px-3" style="min-height: 80vh;">
    <div class="sisi2 flex-grow-1">
        <div id="main-content">
            <div class="card-header mb-3">
                <i class="fas fa-gears me-1"></i>
                Employee Config
            </div>

            {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach

            {{-- Kartu Talent --}}
            <div class="talent-card">
                @php
                    $employee = $customeremployee->employee;
                    $customer = $customeremployee->customer;
                @endphp

                <div class="talent-content">
                    <div class="talent-avatar">
                        <img src="{{ $employee->user->profile_photo ? asset('storage/' . $employee->user->profile_photo) : '/images/gambar2.png' }}" alt="User Avatar">
                        <a href="{{ $employee->preference->linkedin_url ?? '#' }}" target="_blank" class="linkedin-icon">
                            <img src="/images/linkedin.png" alt="LinkedIn">
                        </a>
                    </div>

                    <div class="talent-main">
                        <div class="talent-name-access">
                            <h4>{{ $employee->user->name }}</h4>
                            <p>{{ ucfirst($employee->status) }}</p>
                        </div>
                        <div class="talent-details">
                            <p class="job-title">{{ $customeremployee->job_position ?? 'N/A' }}</p>
                            <div class="skills">
                                @foreach ($employee->skills as $skill)
                                    <span>{{ $skill->name }}</span>
                                @endforeach
                            </div>
                            <div class="talent-experience">
                                <p>{{ $employee->employeeInfo->experience ?? 'No experience provided.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="talent-info">
                        <p class="available">
                            {{ $customeremployee->start_date ?? 'Status tidak tersedia' }} · 
                            <span>{{ $customeremployee->end_date ?? 'Siap untuk wawancara' }}</span>
                        </p>
                        <p>{{ $employee->employeeInfo->city ?? 'Lokasi tidak tersedia' }}</p>
                        <p>{{ $employee->preference->work_preference ?? 'Preferensi kerja tidak tersedia' }}</p>
                        <p>{{ $employee->employeeInfo->works_experience ?? 'Pengalaman tidak tersedia' }}</p>
                        <p>{{ $employee->employeeInfo->university ?? 'Universitas tidak tersedia' }} · {{ $employee->employeeInfo->major ?? 'Jurusan tidak tersedia' }}</p>
                    </div>
                </div>
            </div>

            {{-- Card Config Pilihan --}}
            <ul class="config-list">
                <li>
                    <i class='bx bxs-brush'></i>
                    <div class="superad-text-mua">
                        <h3>Absensi</h3>
                        <p><a href="/config-employee/absensi/{{$customeremployee->id}}">Cek Absensi</a></p>
                    </div>
                </li>
                <li>
                    <i class='bx bxs-photo-album'></i>
                    <div class="superad-text-mua">
                        <h3>Weekly Report</h3>
                        <p><a href="/config-employee/report/{{$customeremployee->id}}">Lihat Report</a></p>
                    </div>
                </li>
                <li>
                    <i class='bx bxs-calendar'></i>
                    <div class="superad-text-mua">
                        <h3>Evaluasi</h3>
                        <p><a href="/config-employee/evaluation/{{$customeremployee->id}}">Lihat Evaluasi</a></p>
                    </div>
                </li>
                <li>
                    <i class='bx bxs-star'></i>
                    <div class="superad-text-mua">
                        <h3>Leave Requests</h3>
                        <p><a href="/config-employee/leave/{{$customeremployee->id}}">Cek Cuti</a></p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection

{{-- filepath: d:\DEV\1.MAGANG\perfor-manage\resources\views\Admin_Views\Customerlogin\indexx.blade.php --}}
@extends('Client_Views.layouts.main')

@section('User', 'active')
@section('content')

<h2>Rekomendasi Kandidat</h2>

@if (!empty($ranked))


    @foreach ($ranked as $index => $rank)
        @php
            $employee = $rank['employee'];
            
        @endphp

        

        {{-- Kartu Talent --}}
        <div class="talent-card">
            <div class="talent-content">
                {{-- Ranking Badge --}}
                <div class="ranking-badge">
                    <span class="badge badge-success">Ranking #{{ $index + 1 }}</span>
                    @if (Auth::user()->customer->favoriteEmployees->contains($employee->id))
                        <form action="{{ route('favorite.remove', $employee->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button>Hapus dari Favorit</button>
                        </form>
                    @else
                        <form action="{{ route('favorite.add', $employee->id) }}" method="POST">
                            @csrf
                            <button>Tambahkan ke Favorit</button>
                        </form>
                    @endif
                </div>
                

                {{-- Foto Profil --}}
                <div class="talent-avatar">
                    <img src="{{ $employee->user->profile_photo ? asset('storage/' . $employee->user->profile_photo) : '/images/gambar2.png' }}" alt="User Avatar">
                    <a href="{{ $employee->preference->linkedin_url ?? '#' }}" target="_blank" class="linkedin-icon">
                        <img src="/images/linkedin.png" alt="LinkedIn">
                    </a>
                </div>

                {{-- Detail Utama --}}
                <div class="talent-main">
                    <div class="talent-name-access">
                        <h4>{{ $employee->user->name }}</h4>
                        <p>{{ ucfirst($employee->status) }}</p>
                    </div>

                    <div class="talent-details">
                        <p class="job-title">{{ $employee->preference->desired_position ?? 'N/A' }}</p>
                        <p class="job-title">{{ $employee->preference->other_interested_positions ?? 'N/A' }}</p>

                        <div class="skills">
                            @foreach ($employee->skills ?? [] as $skill)
                                <span>{{ $skill->name }}</span>
                            @endforeach
                        </div>

                        <div class="talent-experience">
                            <p>Pengalaman: {{ $employee->employeeInfo->works_experience ?? 'Tidak tersedia' }} tahun</p>
                            <p>Gaji yang diharapkan: Rp {{ number_format($employee->preference->expected_salary ?? 0, 0, ',', '.') }}</p>
                        </div>

                        {{-- Tambahan Informasi Pendidikan --}}
                        <div class="talent-education">
                            <p>Pendidikan Terakhir: {{ $employee->employeeinfo->education ?? 'Tidak tersedia' }}</p>
                            <p>Jurusan: {{ $employee->employeeinfo->major ?? 'Tidak tersedia' }}</p>
                            <p>Universitas: {{ $employee->employeeinfo->university ?? 'Tidak tersedia' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Informasi Tambahan --}}
                <div class="talent-info">
                    <p class="available">
                        {{ $employee->preference->availability_status ?? 'Status tidak tersedia' }} · 
                        <span>{{ $employee->preference->availability_date ? 'Siap untuk wawancara' : 'Belum tersedia' }}</span>
                    </p>
                    <p>{{ $employee->city ?? 'Lokasi tidak tersedia' }}</p>
                    <p>{{ $employee->preference->work_preference ?? 'Preferensi kerja tidak tersedia' }}</p>
                    <p>Skor Total: {{ number_format($rank['score'], 2) }}</p>
                    <p>Skor Pengalaman: {{ number_format($rank['experienceScore'], 2) }}</p>
                    <p>Skor Skill: {{ number_format($rank['skillScore'], 2) }}</p>
                    <p>Skor Edukasi: {{ number_format($rank['educationScore'], 2) }}</p>
                    <p>Skor Preference: {{ number_format($rank['preferenceScore'], 2) }}</p>

                    {{-- Tambahan Kontak --}}
                    <p>Email: {{ $employee->user->email ?? 'Tidak tersedia' }}</p>
                    <p>No. Telepon: {{ $employee->employeeInfo->phone ?? 'Tidak tersedia' }}</p>
                </div>
            </div>

            <div class="talent-footer">
                <button class="button-lihat">Lihat Profile</button>
            </div>
        </div>
    @endforeach
@else
    <p>Tidak ada hasil ranking.</p>
@endif

@endsection

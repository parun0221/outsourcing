{{-- filepath: d:\DEV\1.MAGANG\perfor-manage\resources\views\Admin_Views\Customerlogin\indexx.blade.php --}}
@extends('Client_Views.layouts.main')

@section('User', 'active')
@section('content')

<h2>Rekomendasi Kandidat</h2>z

@if (!empty($ranked))

<form action="{{ route('customer-makerequest') }}" method="POST">
    @csrf

    {{-- Hidden input untuk menyimpan ulang request yang telah dikirim --}}
    @foreach (request()->input('interested_positions', []) as $position)
        <input type="hidden" name="interested_positions[]" value="{{ $position }}">
    @endforeach

    @foreach (request()->input('skills', []) as $skill)
        <input type="hidden" name="skills[]" value="{{ $skill }}">
    @endforeach

    <input type="hidden" name="experience" value="{{ request()->input('experience') }}">
    <input type="hidden" name="education" value="{{ request()->input('education') }}">
    <input type="hidden" name="work_preference" value="{{ request()->input('work_preference') }}">

    @php
        $priorities = request()->input('priorities', []);
    @endphp
    <input type="hidden" name="priorities[skills]" value="{{ $priorities['skills'] ?? 0 }}">
    <input type="hidden" name="priorities[education]" value="{{ $priorities['education'] ?? 0 }}">
    <input type="hidden" name="priorities[preference]" value="{{ $priorities['preference'] ?? 0 }}">
    <input type="hidden" name="priorities[experience]" value="{{ $priorities['experience'] ?? 0 }}">

    <input type="hidden" name="title" value="{{ request()->input('title') }}">
    <input type="hidden" name="description" value="{{ request()->input('description') }}">

    {{-- Action submit --}}
    <input type="hidden" name="action" value="submit">
    <button type="submit" class="btn btn-primary">Submit</button>
</form>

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

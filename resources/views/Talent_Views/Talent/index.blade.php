@extends('Talent_Views.layouts.main')

@section('content')
<div class="main-wrapper">
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="container mt-4">
            {{-- Alert Session --}}
             {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach

            {{-- Kartu Informasi Absensi --}}
            <div class="card shadow mb-4">
                <div class="card-body">
                    @php
                        $employee = Auth::user()->employee ?? null;

                        // Ambil satu relasi customerEmployee yang status-nya 'active'
                        $customerEmployee = $employee?->customerEmployee()
                            ->where('status', 'active')
                            ->first();

                        $customer = $customerEmployee?->customer;
                        $startDate = $customerEmployee?->start_date;

                        $hariKe = $startDate ? \Carbon\Carbon::parse($startDate)->diffInDays(now()) + 1 : null;

                        $sudahAbsen = $customerEmployee?->attendances()
                            ->whereDate('created_at', now()->toDateString())
                            ->exists();

                        
                        use Carbon\CarbonPeriod;
                        use Carbon\Carbon;

                        // Tentukan tanggal mulai
                        $startDate = Carbon::parse('2025-05-22');
                        $endDate = Carbon::now();

                        // List libur nasional (contoh)
                        $liburNasional = [
                            '2025-05-23',
                            '2025-05-29', // Contoh tanggal merah
                            // Tambahkan tanggal merah lainnya di sini
                        ];

                        // Buat periode
                        $periode = CarbonPeriod::create($startDate, $endDate);

                        // Hitung hari kerja (Senin–Jumat) dan bukan tanggal merah
                        $hariKerja = 0;
                        foreach ($periode as $tanggal) {
                            if ($tanggal->isWeekday() && !in_array($tanggal->toDateString(), $liburNasional)) {
                                $hariKerja++;
                            }
                        }
                    @endphp


                    @if ($customer)
                        <div class="alert alert-info">
                            <h5>Selamat datang kembali, {{ Auth::user()->name }}!</h5>
                            <p>Anda sedang bekerja untuk <strong>{{ $customer->companyName ?? 'Perusahaan Tidak Diketahui' }}</strong>.</p>
                            <p>Hari ini adalah hari ke-{{ $hariKerja }} sejak Anda mulai pada {{ $startDate->translatedFormat('d F Y') }}.</p>
                            <p>Status absen hari ini:
                                @if ($sudahAbsen)
                                    <div>
                                        <span class="badge bg-success">Sudah Absen</span>
                                    </div>
                                @else
                                    <div>
                                        <span class="badge bg-danger">Belum Absen</span>
                                    </div>
                                    <div class="mt-2">
                                        <a href="/attendance" class="btn btn-sm btn-outline-primary">Absen Sekarang</a>
                                    </div>
                                @endif

                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <h5>Halo, {{ Auth::user()->name }}!</h5>
                            <p>Saat ini Anda belum terhubung dengan klien/customer manapun.</p>
                            <p>Silakan hubungi admin untuk mengatur penugasan Anda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@extends('Talent_Views.layouts.main')

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Absensi Karyawan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Absensi Hari Ini</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-calendar-check me-1"></i>
            Kelola Absensi
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Tombol buat absensi hari ini -->
            <form action="{{ route('attendance.createToday') }}" method="POST" class="mb-3">
                @csrf
                <button class="btn btn-primary">Buat Absensi Hari Ini</button>
            </form>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cutiModal">Ajukan Cuti</button>

            <!-- Tampilkan absensi HANYA jika data sudah dibuat -->
            @php
                $attendancesToday = $customerEmployees->pluck('attendances')->flatten()->where('date', now()->toDateString());
            @endphp

            @if ($attendancesToday->isNotEmpty())
                @forelse ($customerEmployees as $ce)
                    @foreach ($ce->attendances->where('date', now()->toDateString()) as $attendance)
                        <div class="mt-4 p-3 border rounded shadow-sm">
                            <h5>Absensi Hari Ini - {{ now()->format('d M Y') }}</h5>
                            <p><strong>Nama:</strong> {{ $ce->employee->user->name }}</p>

                            <!-- Check-in -->
                            @if (!$attendance->check_in_time)
                                <form action="{{ route('attendance.checkIn', $attendance->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success mt-2">Check In</button>
                                </form>
                            @else
                                <p><strong>Sudah Check-in:</strong> {{ $attendance->check_in_time }}</p>
                            @endif

                            <!-- Check-out -->
                            @if ($attendance->check_in_time && !$attendance->check_out_time)
                                <form action="{{ route('attendance.checkOut', $attendance->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                                    @csrf

                                    <div class="mb-2">
                                        <label for="work_type">Tipe Kerja:</label>
                                        <select name="work_type" class="form-control" required>
                                            <option value="">-- Pilih Tipe --</option>
                                            <option value="WFH">WFH (Work From Home)</option>
                                            <option value="WFO">WFO (Work From Office)</option>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <textarea name="aktivitas_harian" rows="3" class="form-control" placeholder="Aktivitas hari ini..." required></textarea>
                                    </div>

                                    <div class="mb-2">
                                        <textarea name="kendala" rows="2" class="form-control" placeholder="Kendala (jika ada)..."></textarea>
                                    </div>

                                    <div class="mb-2">
                                        <textarea name="rencana_besok" rows="2" class="form-control" placeholder="Rencana kerja besok..."></textarea>
                                    </div>

                                    <div class="mb-2">
                                        <label for="bukti_kerja">Upload Bukti Kerja (opsional):</label>
                                        <input type="file" name="bukti_kerja" class="form-control">
                                    </div>

                                    <button class="btn btn-warning">Check Out & Simpan Laporan</button>
                                </form>

                            @elseif($attendance->check_out_time)
                                <p><strong>Sudah Check-out:</strong> {{ $attendance->check_out_time }}</p>
                                <p><strong>Tipe Kerja:</strong> {{ $attendance->work_type }}</p>
                                <p><strong>Aktivitas:</strong> {{ $attendance->aktivitas_harian }}</p>
                                <p><strong>Kendala:</strong> {{ $attendance->kendala }}</p>
                                <p><strong>Rencana Besok:</strong> {{ $attendance->rencana_besok }}</p>
                                @if($attendance->bukti_kerja)
                                    <p><strong>Bukti Kerja:</strong> <a href="{{ asset('storage/' . $attendance->bukti_kerja) }}" target="_blank">Lihat File</a></p>
                                @endif
                            @endif

                        </div>
                    @endforeach
                @empty
                    <p>Tidak ada data karyawan untuk ditampilkan.</p>
                @endforelse
            @else
                <p class="text-muted">Klik tombol "Buat Absensi Hari Ini" untuk memulai proses absensi.</p>
            @endif

        </div>
    </div>
</div>

<!-- Modal CUTI -->
<div class="modal fade" id="cutiModal" tabindex="-1" aria-labelledby="cutiModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="/attendance-leave" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="cutiModalLabel">Form Pengajuan Cuti</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label for="leave_type" class="form-label">Tipe Izin</label>
            <select class="form-control" name="leave_type" id="leave_type" required>
                <option value="">-- Pilih Tipe Izin --</option>
                <option value="cuti">Cuti</option>
                <option value="sakit">Sakit</option>
            </select>
        </div>
        <div class="mb-3">
          <label for="start_date" class="form-label">Tanggal Mulai</label>
          <input type="date" class="form-control" name="start_date" id="start_date" required>
        </div>
        <div class="mb-3">
          <label for="end_date" class="form-label">Tanggal Selesai</label>
          <input type="date" class="form-control" name="end_date" id="end_date" required>
        </div>
        <div class="mb-3">
          <label for="reason" class="form-label">Alasan</label>
          <textarea class="form-control" name="reason" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label for="surat" class="form-label">Surat Izin (PDF/DOC/DOCX)</label>
          <input type="file" class="form-control" name="surat" accept=".pdf,.doc,.docx">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Ajukan</button>
      </div>
    </form>
  </div>
</div>

<!-- ✅ Script untuk Validasi Dinamis -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    // Set min start_date = today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.setAttribute('min', today);

    // Set min end_date saat user memilih start_date
    startDateInput.addEventListener('change', function () {
      endDateInput.value = ''; // kosongkan dulu end_date
      endDateInput.setAttribute('min', this.value);
    });
  });
</script>

@endsection

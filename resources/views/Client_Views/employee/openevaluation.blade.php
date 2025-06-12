@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">

    {{-- SECTION: Kehadiran dan Aktivitas --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex align-items-center">
            <i class="bi bi-calendar-check me-2 fs-4 text-primary"></i>
            <h4 class="fw-semibold mb-0 text-dark">Kehadiran & Aktivitas Harian</h4>
            <a href="{{ route('evaluation.print', $evaluation->id) }}" class="btn btn-outline-secondary">
    <i class="bi bi-download"></i> Unduh Laporan Word
</a>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table" id="tabledata">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Kerja</th>
                            <th>Kehadiran</th>
                            <th>Tipe Kerja</th>
                            <th>Total Jam</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($processedReports as $data)
                        <tr>
                            <td>{{ $data['no'] }}</td>
                            <td>{{ $data['periode'] }}</td>
                            <td>
                                <span class="badge 
                                    {{ $data['kehadiran'] === 'Hadir' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $data['kehadiran'] }}
                                </span>
                            </td>
                            <td>{{ $data['work_type'] }}</td>
                            <td>{{ $data['total_waktu'] }}</td>
                            <td>{{ $data['aktivitas'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SECTION: Evaluasi --}}
    <div class="mt-4">
        @if (is_null($evaluation->score_teknis) || is_null($evaluation->score_non_teknis))
            <div class="alert alert-warning shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 text-dark"><i class="bi bi-clipboard-x-fill me-1 text-warning"></i> Evaluasi Belum Tersedia</h5>
                    <p class="mb-0">Silakan lakukan evaluasi teknis dan non-teknis untuk periode ini.</p>
                </div>
                <a href="/evaluation-get/{{ $evaluation->id }}" class="btn btn-outline-primary">Beri Evaluasi</a>
            </div>
        @else
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-bar-chart-fill text-success fs-4 me-2"></i>
                        <h5 class="fw-bold mb-0 text-dark">Hasil Evaluasi</h5>
                    </div>
                    <a href="/evaluation-get/{{ $evaluation->id }}" class="btn btn-sm btn-outline-primary">Edit Evaluasi</a>
                </div>
                <div class="card-body">

                    {{-- Progress Nilai --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-semibold">Nilai Teknis</label>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $evaluation->score_teknis }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: {{ $evaluation->score_teknis }}%">
                                    {{ $evaluation->score_teknis }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-semibold">Nilai Non-Teknis</label>
                            <div class="progress" role="progressbar" aria-valuenow="{{ $evaluation->score_non_teknis }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-info" style="width: {{ $evaluation->score_non_teknis }}%">
                                    {{ $evaluation->score_non_teknis }}%
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Catatan Evaluasi --}}
                    <div class="mb-3">
                        <label class="fw-semibold">Catatan Teknis</label>
                        <div class="border rounded p-2 bg-light">
                            {{ $evaluation->note_teknis ?? '-' }}
                        </div>
                    </div>
                    <div>
                        <label class="fw-semibold">Catatan Non-Teknis</label>
                        <div class="border rounded p-2 bg-light">
                            {{ $evaluation->note_non_teknis ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        @endif
    </div>
</div>

@endsection

@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-white d-flex align-items-center justify-content-between rounded-top-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-clipboard-check me-2 fs-4 text-primary"></i>
                <h4 class="fw-bold mb-0 text-dark">
                    {{ isset($evaluation) ? 'Edit Evaluasi Kinerja' : 'Evaluasi Kinerja Baru' }}
                </h4>
            </div>
            @if(isset($evaluation->evaluation_date))
                <span class="badge bg-info text-dark px-3 py-2">
                    <i class="bi bi-calendar-check me-1"></i> Evaluasi: {{ \Carbon\Carbon::parse($evaluation->evaluation_date)->format('d M Y') }}
                </span>
            @endif
        </div>

        <div class="card-body px-4 py-3">
            <form action="{{ isset($evaluation) ? route('evaluation.update', $evaluation->id) : route('evaluation.update') }}" method="POST">
                @csrf
                @if(isset($evaluation))
                    @method('PUT')
                @endif

                {{-- Informasi Periode Evaluasi --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="fw-semibold">Periode</label>
                        <input type="text" name="period" class="form-control bg-light" value="{{ old('period', $evaluation->period ?? '') }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control bg-light" value="{{ old('start_date', $evaluation->start_date ?? '') }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control bg-light" value="{{ old('end_date', $evaluation->end_date ?? '') }}" readonly>
                    </div>
                </div>

                {{-- Penilaian Teknis --}}
                <div class="mt-4 p-3 border rounded bg-white shadow-sm">
                    <h5 class="text-primary fw-bold mb-3">A. Kompetensi Teknis</h5>
                    @php
                        $aspek_teknis = ['Kualitas Pekerjaan', 'Kecepatan', 'Pemahaman', 'Penguasaan Tools', 'Problem Solving'];
                    @endphp
                    @foreach($aspek_teknis as $i => $label)
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <select name="teknis[]" class="form-select" required>
                                <option value="">-- Pilih Nilai (1–10) --</option>
                                @for($j = 1; $j <= 10; $j++)
                                    <option value="{{ $j }}" {{ old('teknis.' . $i) == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endfor
                            </select>
                        </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan (Teknis)</label>
                        <textarea name="note_teknis" class="form-control" rows="2">{{ old('note_teknis', $evaluation->note_teknis ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Penilaian Non-Teknis --}}
                <div class="mt-4 p-3 border rounded bg-white shadow-sm">
                    <h5 class="text-success fw-bold mb-3">B. Kompetensi Non-Teknis</h5>
                    @php
                        $aspek_non_teknis = ['Disiplin', 'Komunikasi', 'Teamwork', 'Etika', 'Inisiatif'];
                    @endphp
                    @foreach($aspek_non_teknis as $i => $label)
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <select name="non_teknis[]" class="form-select" required>
                                <option value="">-- Pilih Nilai (1–10) --</option>
                                @for($j = 1; $j <= 10; $j++)
                                    <option value="{{ $j }}" {{ old('non_teknis.' . $i) == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endfor
                            </select>
                        </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan (Non-Teknis)</label>
                        <textarea name="note_non_teknis" class="form-control" rows="2">{{ old('note_non_teknis', $evaluation->note_non_teknis ?? '') }}</textarea>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-save me-1"></i>
                        {{ isset($evaluation) ? 'Perbarui Evaluasi' : 'Simpan Evaluasi' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

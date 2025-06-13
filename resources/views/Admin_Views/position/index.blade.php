@extends('Admin_Views.layouts.main')

@section('Skill', 'active') {{-- Ganti jika pakai sidebar berbeda --}}
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Position</h4>
            <button class="btn button-tambah" data-bs-toggle="modal" data-bs-target="#addPositionModal">
                <i data-feather="plus"></i> Tambah Position
            </button>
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
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama Position</th>
                            <th class="text-dark">Deskripsi</th>
                            <th class="text-dark text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($positions as $position)
                        <tr>
                            <td class="text-dark">{{ $loop->iteration }}</td>
                            <td class="text-dark">{{ $position->name }}</td>
                            <td class="text-dark">{{ $position->description }}</td>
                            <td class="text-center">
                                <!-- Edit Button -->
                                <button type="button" class="btn btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editPositionModal{{ $position->id }}">
                                    <i data-feather="edit-2" width="18" height="18"></i>
                                </button>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editPositionModal{{ $position->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="/admin-position/{{ $position->id }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-dark">Edit Position</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label text-dark">Nama</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $position->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-dark">Deskripsi</label>
                                                        <textarea name="description" class="form-control">{{ $position->description }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn button-batal" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn button-simpan">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Button -->
                                <form action="/admin-position/{{ $position->id }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn button-hapus me-1" onclick="return confirm('Yakin ingin menghapus position ini?')">
                                        <i data-feather="trash-2" width="18" height="18"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tambah Modal -->
<div class="modal fade" id="addPositionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin-position.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-dark">Tambah Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark">Deskripsi</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn button-batal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn button-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

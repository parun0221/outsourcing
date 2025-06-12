@extends('Admin_Views.layouts.main')

@section('Skill', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Skill</h4>
            <button class="btn button-tambah" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                <i data-feather="plus"></i> Tambah Skill
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama Skill</th>
                            <th class="text-dark text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($skills as $skill)
                        <tr>
                            <td class="text-dark">{{ $loop->iteration }}</td>
                            <td class="text-dark">{{ $skill->name }}</td>
                            <td class="text-center">
                                <form action="#" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn button-hapus me-1" 
                                            onclick="return confirm('Yakin ingin menghapus skill ini?')" 
                                            title="Hapus">
                                        <i class="align-middle" data-feather="trash-2" width="18" height="18"></i>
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

<!-- Modal Tambah Skill -->
<div class="modal fade" id="addSkillModal" tabindex="-1" aria-labelledby="addSkillModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="addSkillModalLabel">Tambah Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.skills.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label text-dark">Nama Skill</label>
                        <input type="text" name="name" id="name" class="form-control" required>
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

@extends('Admin_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Tambah Client</h4>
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
    <div class="card p-4">
        <form action="/admin-customer" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="firstName" class="form-label text-dark">Nama Lengap</label>
                        <input type="text" class="form-control" id="firstName" name="name" required>
                    </div>

                    

                    <div class="mb-3">
                        <label for="email" class="form-label text-dark">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label text-dark">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label text-dark">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="mb-3">
                        <label for="usedFor" class="form-label text-dark">Digunakan Untuk</label>
                        <select class="form-select" id="usedFor" name="usedFor" required>
                            <option value="private">Private</option>
                            <option value="company">Company</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn button-simpan">Simpan</button>
                <a class="btn button-batal" href="/admin-customer">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection

@extends('Admin_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Talent Client</h4>
            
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
                <table class="table table-hover align-middle custom-table" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama Talent</th>
                            <th class="text-dark">Email</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark">Job Position</th>
                            <th class="text-dark">Start - End</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customeremployees as $index => $ce)
                        <tr>
                            <td class="text-dark">{{ $index + 1 }}</td>
                            <td class="text-dark">{{ $ce->employee->user->name }}</td>
                            <td class="text-dark">{{ $ce->employee->user->email }}</td>
                            <td class="text-dark">
                                <span class="status {{ strtolower($ce->status) }}">{{ ucfirst($ce->status) }}</span>
                            </td>
                            <td class="text-dark">{{ $ce->job_position ?? '-' }}</td>
                            <td class="text-dark">
                                {{ $ce->start_date }} - {{ $ce->end_date ?? '-' }}
                            </td>
                            <td class="text-center">
                                <a href="/config-employee/{{ $ce->id }}" class="btn btn-success btn-sm rounded-pill me-1" title="Config">
                                    <i class="fa fa-gears"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection

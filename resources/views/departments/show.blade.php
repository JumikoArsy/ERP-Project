@extends('layouts.app')

@section('title', 'Detail Departemen - Sistem ERP')
@section('page-title', 'Detail Departemen')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Informasi Departemen</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">NAMA DEPARTEMEN</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600; font-size: 16px;">{{ $department->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">LOKASI</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600; font-size: 16px;">{{ $department->location ?? '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">STATUS</label>
                        <p style="margin: 0;">
                            <span class="badge {{ $department->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $department->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">DESKRIPSI</label>
                    <p style="margin: 0; color: #2c3e50;">{{ $department->description ?? '-' }}</p>
                </div>

                <hr>

                <div class="mb-3">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">JUMLAH KARYAWAN</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600; font-size: 16px;">{{ $department->employees()->count() }} Karyawan</p>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people"></i> Karyawan</h5>
            </div>
            <div class="card-body">
                @if($department->employees()->count() > 0)
                    <div class="list-group">
                        @foreach($department->employees as $employee)
                            <a href="{{ route('employees.show', $employee->id) }}" class="list-group-item list-group-item-action">
                                <strong>{{ $employee->name }}</strong>
                                <br><small class="text-muted">{{ $employee->position }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">Tidak ada karyawan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

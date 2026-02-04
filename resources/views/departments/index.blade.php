@extends('layouts.app')

@section('title', 'Departemen - Sistem ERP')
@section('page-title', 'Data Departemen')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 style="color: #2c3e50;"><i class="bi bi-diagram-3"></i> Daftar Departemen</h4>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Departemen
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($departments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Departemen</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $key => $department)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <strong>{{ $department->name }}</strong>
                                    @if($department->description)
                                        <br><small class="text-muted">{{ substr($department->description, 0, 50) }}{{ strlen($department->description) > 50 ? '...' : '' }}</small>
                                    @endif
                                </td>
                                <td>{{ $department->location ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $department->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $department->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('departments.show', $department->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">
                <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 10px;"></i>
                Belum ada departemen. <a href="{{ route('departments.create') }}">Tambah departemen sekarang</a>
            </p>
        @endif
    </div>
</div>
@endsection

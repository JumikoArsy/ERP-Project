@extends('layouts.app')

@section('title', 'Dashboard - Sistem ERP')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <i class="bi bi-diagram-3" style="font-size: 32px; color: #3498db;"></i>
            <div class="stat-value">{{ $totalDepartments }}</div>
            <div class="stat-label">Departemen</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <i class="bi bi-people" style="font-size: 32px; color: #27ae60;"></i>
            <div class="stat-value">{{ $totalEmployees }}</div>
            <div class="stat-label">Karyawan</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <i class="bi bi-person-check" style="font-size: 32px; color: #e74c3c;"></i>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Pengguna Aktif</div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <i class="bi bi-activity" style="font-size: 32px; color: #f39c12;"></i>
            <div class="stat-value">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Staff' }}</div>
            <div class="stat-label">Role Anda</div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Karyawan Terbaru</h5>
            </div>
            <div class="card-body">
                @if($recentEmployees->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Posisi</th>
                                    <th>Departemen</th>
                                    <th>Tanggal Ditambah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEmployees as $employee)
                                    <tr>
                                        <td><strong>{{ $employee->name }}</strong></td>
                                        <td>{{ $employee->position }}</td>
                                        <td>{{ $employee->department->name }}</td>
                                        <td>{{ $employee->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3">Belum ada karyawan yang ditambahkan</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px;">NAMA PENGGUNA</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ auth()->user()->name }}</p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px;">EMAIL</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ auth()->user()->email }}</p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px;">ROLE</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">
                        <span class="badge" style="background-color: {{ auth()->user()->role === 'admin' ? '#e74c3c' : '#3498db' }};">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px;">STATUS</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">
                        <span class="badge bg-success">
                            {{ auth()->user()->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px;">TANGGAL LOGIN</label>
                    <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ now()->format('d M Y H:i') }}</p>
                </div>

                <hr>

                <div style="text-align: center; padding: 15px 0;">
                    <a href="{{ route('employees.index') }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-people"></i> Kelola Data Karyawan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

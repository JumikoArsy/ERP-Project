@extends('layouts.app')

@section('title', 'Detail Karyawan - Sistem ERP')
@section('page-title', 'Detail Karyawan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Informasi Karyawan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">NAMA</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600; font-size: 16px;">{{ $employee->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">EMAIL</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600; font-size: 16px;">{{ $employee->email }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">NOMOR TELEPON</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ $employee->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">POSISI</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ $employee->position }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">DEPARTEMEN</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ $employee->department->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">TANGGAL MASUK</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600;">{{ $employee->hire_date->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">GAJI</label>
                        <p style="margin: 0; color: #2c3e50; font-weight: 600;">
                            @if($employee->salary)
                                Rp {{ number_format($employee->salary, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">STATUS</label>
                        <p style="margin: 0;">
                            <span class="badge {{ $employee->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">ALAMAT</label>
                    <p style="margin: 0; color: #2c3e50;">{{ $employee->address ?? '-' }}</p>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Tambahan</h5>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">TERDAFTAR SEJAK</label>
                    <p style="margin: 0; color: #2c3e50;">{{ $employee->created_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">TERAKHIR DIUPDATE</label>
                    <p style="margin: 0; color: #2c3e50;">{{ $employee->updated_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="color: #7f8c8d; font-size: 12px; font-weight: 600;">LAMA BEKERJA</label>
                    <p style="margin: 0; color: #2c3e50;">
                        @php
                            $days = now()->diffInDays($employee->hire_date);
                            $years = intdiv($days, 365);
                            $months = intdiv($days % 365, 30);
                        @endphp
                        {{ $years }} tahun {{ $months }} bulan
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

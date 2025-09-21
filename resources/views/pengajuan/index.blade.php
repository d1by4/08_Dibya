@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Pengajuan</h3>
        <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">+ Buat Pengajuan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Jenis Layanan</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Dibuat Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengajuans as $pengajuan)
                <tr>
                    <td>{{ $pengajuan->id }}</td>
                    <td>{{ $pengajuan->jenis_layanan }}</td>
                    <td>{{ Str::limit($pengajuan->deskripsi, 50) }}</td>
                    <td>
                        <span class="badge bg-{{ $pengajuan->status == 'pending' ? 'warning' : ($pengajuan->status == 'approved' ? 'success' : 'danger') }}">
                            {{ ucfirst($pengajuan->status) }}
                        </span>
                    </td>
                    <td>{{ $pengajuan->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn btn-sm btn-info">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada pengajuan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

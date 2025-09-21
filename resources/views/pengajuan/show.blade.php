@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4>Detail Pengajuan</h4>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $pengajuan->id }}</p>
                    <p><strong>Jenis Layanan:</strong> {{ $pengajuan->jenis_layanan }}</p>
                    <p><strong>Deskripsi:</strong> {{ $pengajuan->deskripsi }}</p>
                    <p>
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $pengajuan->status == 'pending' ? 'warning' : ($pengajuan->status == 'approved' ? 'success' : 'danger') }}">
                            {{ ucfirst($pengajuan->status) }}
                        </span>
                    </p>
                    <p><strong>Dibuat Pada:</strong> {{ $pengajuan->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection

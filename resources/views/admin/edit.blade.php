@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning">
                    <h4>Edit Status Pengajuan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <p><strong>Jenis Layanan:</strong> {{ $pengajuan->jenis_layanan }}</p>
                        <p><strong>Deskripsi:</strong> {{ $pengajuan->deskripsi }}</p>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ $pengajuan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $pengajuan->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $pengajuan->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="4">{{ $pengajuan->keterangan }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

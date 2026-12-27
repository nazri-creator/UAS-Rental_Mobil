@extends('layouts.app')
@section('title', 'Rental')
@section('content')
    <div class="card">
        <div class="card-body">
            <a href="{{ route('rental.create') }}" class="btn btn-primary mb-2">Tambah Rental</a>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Petugas</th>
                        <th>Tgl Sewa</th>
                        <th>Tgl Kembali</th>
                        <th>Hari</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                    @foreach ($rental as $r)
                        <tr>
                            <td>{{ $rental->firstItem() + $loop->index }}</td>
                            <td>{{ $r->pelanggan->nama }}</td>
                            <td>{{ $r->mobil->merk }} {{ $r->mobil->model }}</td>
                            <td>{{ $r->user->nama }}</td>
                            <td>{{ $r->tanggal_sewa }}</td>
                            <td>{{ $r->tanggal_kembali }}</td>
                            <td>{{ $r->total_hari }}</td>
                            <td>Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                            <td>{{ $r->status }}</td>
                            <td>{{ $r->keterangan }}</td>
                            <td class="d-flex gap-1">
                                @if ($r->status == 'disewa')
                                    <a href="{{ route('rental.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('rental.selesai', $r->id) }}"
                                        onsubmit="return confirm('Mobil sudah dikembalikan?')">
                                        @csrf @method('PUT')
                                        <button class="btn btn-success btn-sm">Selesai</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('rental.delete', $r->id) }}"
                                    onsubmit="return confirm('Hapus data?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
            {{ $rental->links() }}
        </div>
    </div>
@endsection

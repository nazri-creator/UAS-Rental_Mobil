@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
    <div class="card">
        <div class="card-body">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-2">Tambah Data</a>
            <form class="d-flex gap-2 mb-2">
                <input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari Pelanggan">
                <button class="btn btn-success">Cari</button>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>No KTP</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                    @foreach ($pelanggan as $p)
                        <tr>
                            <td>{{ $pelanggan->firstItem() + $loop->index }}</td>
                            <td>{{ $p->kode_pelanggan }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td>{{ $p->alamat }}</td>
                            <td>{{ $p->no_ktp }}</td>
                            <td>{{ $p->keterangan }}</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="{{ route('pelanggan.delete', $p->id) }}"
                                    onsubmit="return confirm('Hapus data?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
            {{ $pelanggan->links() }}
        </div>
    </div>
@endsection

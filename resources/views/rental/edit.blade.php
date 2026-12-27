@extends('layouts.app')
@section('title', 'Edit Rental')
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('rental.update', $rental->id) }}">
                        @csrf
                        @method('PUT')
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-select mb-2">
                            <option value="">Pilih Pelanggan</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}" @selected(old('pelanggan_id', $rental->pelanggan_id) == $p->id)>{{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                        <label class="form-label">Mobil</label>
                        <select name="mobil_id" class="form-select mb-2">
                            <option value="">Pilih Mobil</option>
                            @foreach ($mobil as $m)
                                <option value="{{ $m->id }}" @selected(old('mobil_id', $rental->mobil_id) == $m->id)>{{ $m->merk }}
                                    {{ $m->model }} - Rp {{ number_format($m->harga_sewa_harian, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                        <label class="form-label">Tanggal Sewa</label>
                        <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa', $rental->tanggal_sewa) }}"
                            class="form-control mb-2">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali"
                            value="{{ old('tanggal_kembali', $rental->tanggal_kembali) }}" class="form-control mb-2">
                        <label class="form-label">Keterangan</label>
                        <input name="keterangan" value="{{ old('keterangan', $rental->keterangan) }}"
                            class="form-control mb-3">
                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Edit Mobil')
@section('content')
<div class="row"><div class="col-md-6"><div class="card">
    <div class="card-header"><h3 class="card-title">Input Data</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('mobil.update', $mobil->id) }}">
            @csrf
            @method('PUT')
            @foreach (['kode_mobil' => 'Kode Mobil', 'merk' => 'Merk', 'model' => 'Model', 'tahun' => 'Tahun', 'no_polisi' => 'No Polisi', 'harga_sewa_harian' => 'Harga Sewa Harian', 'keterangan' => 'Keterangan'] as $field => $label)
            <div class="mb-2">
                <label class="form-label">{{ $label }}</label>
                <input name="{{ $field }}" value="{{ old($field, $mobil->$field) }}" class="form-control @error($field) is-invalid @enderror">
                @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            @endforeach
            <div class="mb-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="tersedia" @selected(old('status', $mobil->status) == 'tersedia')>tersedia</option>
                    <option value="disewa" @selected(old('status', $mobil->status) == 'disewa')>disewa</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </form>
    </div>
</div></div></div>
@endsection
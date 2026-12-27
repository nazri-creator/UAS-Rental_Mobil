@extends('layouts.app')
@section('title', 'Edit Pelanggan')
@section('content')
<div class="row"><div class="col-md-6"><div class="card">
    <div class="card-header"><h3 class="card-title">Input Data</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('pelanggan.update', $pelanggan->id) }}">
            @csrf
            @method('PUT')
            @foreach (['kode_pelanggan' => 'Kode Pelanggan', 'nama' => 'Nama Pelanggan', 'no_hp' => 'No Telepon', 'alamat' => 'Alamat', 'no_ktp' => 'No KTP', 'keterangan' => 'Keterangan'] as $field => $label)
            <div class="mb-2">
                <label class="form-label">{{ $label }}</label>
                <input name="{{ $field }}" value="{{ old($field, $pelanggan->$field) }}" placeholder="{{ $label }}" class="form-control @error($field) is-invalid @enderror">
                @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            @endforeach
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </form>
    </div>
</div></div></div>
@endsection
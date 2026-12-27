@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    <div class="col-md-4"><div class="small-box text-bg-primary"><div class="inner"><h3>{{ \App\Models\Pelanggan::count() }}</h3><p>Pelanggan</p></div></div></div>
    <div class="col-md-4"><div class="small-box text-bg-success"><div class="inner"><h3>{{ \App\Models\Mobil::where('status', 'tersedia')->count() }}</h3><p>Mobil Tersedia</p></div></div></div>
    <div class="col-md-4"><div class="small-box text-bg-warning"><div class="inner"><h3>{{ \App\Models\Rental::where('status', 'disewa')->count() }}</h3><p>Sedang Disewa</p></div></div></div>
</div>
@endsection
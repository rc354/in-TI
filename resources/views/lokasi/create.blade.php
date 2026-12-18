@extends('layouts.app')
@section('title', 'Tambah Lokasi')
@section('content')
<h4 class="mb-3">Tambah Lokasi</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('lokasi.store') }}">@csrf @include('lokasi._form')</form>
</div></div>
@endsection

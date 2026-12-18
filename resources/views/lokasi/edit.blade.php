@extends('layouts.app')
@section('title', 'Ubah Lokasi')
@section('content')
<h4 class="mb-3">Ubah Lokasi</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('lokasi.update', $item) }}">@csrf @method('PUT') @include('lokasi._form')</form>
</div></div>
@endsection

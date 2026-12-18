@extends('layouts.app')
@section('title', 'Tambah Laporan')
@section('content')
<h4 class="mb-3">Tambah Laporan</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('pemeliharaan.store') }}">@csrf @include('pemeliharaan._form')</form>
</div></div>
@endsection

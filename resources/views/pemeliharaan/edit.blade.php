@extends('layouts.app')
@section('title', auth()->user()->isAdmin() ? 'Ubah Pemeliharaan' : 'Ubah Laporan')
@section('content')
<h4 class="mb-3">{{ auth()->user()->isAdmin() ? 'Ubah Data Pemeliharaan' : 'Ubah Laporan' }}</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('pemeliharaan.update', $item) }}">@csrf @method('PUT') @include('pemeliharaan._form')</form>
</div></div>
@endsection

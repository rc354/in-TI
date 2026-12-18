@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('content')
<h4 class="mb-3">Tambah Aset</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('aset.store') }}">@csrf @include('aset._form')</form>
</div></div>
@include('aset._kategori_modal')
@endsection

@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('heading', 'Tambah Kategori')
@section('content')
<div class="card">
<form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <label for="name">Nama kategori</label>
    <input id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
    <p class="actions"><button type="submit">Simpan</button><a class="btn secondary" href="{{ route('categories.index') }}">Batal</a></p>
</form>
</div>
@endsection

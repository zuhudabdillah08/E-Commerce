@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('heading', 'Edit Kategori')
@section('content')
<div class="card">
<form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf @method('PUT')
    <label for="name">Nama kategori</label>
    <input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="255" required>
    <p class="actions"><button type="submit">Simpan Perubahan</button><a class="btn secondary" href="{{ route('categories.index') }}">Batal</a></p>
</form>
</div>
@endsection

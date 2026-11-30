@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('heading', 'Tambah Produk')
@section('content')
<div class="card">
<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <label for="name">Nama produk</label>
    <input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description') }}</textarea>
    <label for="price">Harga</label>
    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required>
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id" required>
        <option value="">-- Pilih kategori --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @if($categories->isEmpty())<p class="muted">Belum ada kategori. Tambahkan kategori dahulu.</p>@endif
    <p class="actions"><button type="submit" @disabled($categories->isEmpty())>Simpan</button><a class="btn secondary" href="{{ route('products.index') }}">Batal</a></p>
</form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Edit Produk')
@section('heading', 'Edit Produk')
@section('content')
<div class="card">
<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf @method('PUT')
    <label for="name">Nama produk</label>
    <input id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="255" required>
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
    <label for="price">Harga</label>
    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <p class="actions"><button type="submit">Simpan Perubahan</button><a class="btn secondary" href="{{ route('products.index') }}">Batal</a></p>
</form>
</div>
@endsection

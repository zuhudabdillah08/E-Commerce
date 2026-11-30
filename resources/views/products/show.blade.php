@extends('layouts.app')
@section('title', 'Detail Produk')
@section('heading', 'Detail Produk')
@section('content')
<div class="card">
<p><strong>ID:</strong> {{ $product->id }}</p>
<p><strong>Nama:</strong> {{ $product->name }}</p>
<p><strong>Deskripsi:</strong> {{ $product->description ?: '-' }}</p>
<p><strong>Harga:</strong> Rp {{ number_format((float)$product->price, 2, ',', '.') }}</p>
<p><strong>Kategori:</strong> {{ $product->category?->name ?? '-' }}</p>
<a class="btn secondary" href="{{ route('products.index') }}">Kembali</a>
</div>
@endsection

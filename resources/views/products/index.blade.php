@extends('layouts.app')
@section('title', 'Daftar Produk')
@section('heading', 'Daftar Produk')
@section('content')
<div class="card">
    <div class="bar"><p>Data produk dan kategori.</p><a class="btn" href="{{ route('products.create') }}">Tambah Produk</a></div>
    <table>
        <thead><tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Harga</th><th>Kategori</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description ?: '-' }}</td>
                <td>Rp {{ number_format((float)$product->price, 2, ',', '.') }}</td>
                <td>{{ $product->category?->name ?? '-' }}</td>
                <td><div class="actions">
                    <a class="btn secondary small" href="{{ route('products.show', $product) }}">Lihat</a>
                    <a class="btn small" href="{{ route('products.edit', $product) }}">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="danger small" type="submit">Hapus</button>
                    </form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('heading', 'Detail Kategori')
@section('content')
<div class="card"><p><strong>ID:</strong> {{ $category->id }}</p><p><strong>Nama:</strong> {{ $category->name }}</p>
<a class="btn secondary" href="{{ route('categories.index') }}">Kembali</a></div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="mb-4">
        <a href="{{ route('books.index') }}" class="text-decoration-none subtle small"><i class="bi bi-arrow-left me-1"></i>Kembali ke koleksi</a>
        <p class="eyebrow mt-4 mb-2">Koleksi buku</p>
        <h1 class="page-title mb-2">Tambah buku</h1>
        <p class="subtle mb-0">Lengkapi informasi buku baru untuk dimasukkan ke koleksi.</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger"><div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-2"></i>Mohon periksa kembali data yang dimasukkan.</div><ul class="mb-0 ps-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="card p-3 p-md-4">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf
            @include('books._form', ['book' => null, 'submitLabel' => 'Simpan buku'])
        </form>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h1 class="page-title mb-2">Dashboard</h1>
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-success px-3 py-2"><i class="bi bi-plus-lg me-2"></i>Tambah buku</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div><p class="small subtle mb-2">Jenis buku</p><div class="stat-value">{{ number_format($bookCount, 0, ',', '.') }}</div><p class="small subtle mb-0">judul dalam koleksi</p></div>
                    <span class="stat-icon"><i class="bi bi-book"></i></span>
                    <span class="stat-orb"></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div><p class="small subtle mb-2">Total stok</p><div class="stat-value">{{ number_format($totalStock, 0, ',', '.') }}</div><p class="small subtle mb-0">eksemplar tersedia</p></div>
                    <span class="stat-icon"><i class="bi bi-stack"></i></span>
                    <span class="stat-orb"></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div><p class="small subtle mb-2">Kategori</p><div class="stat-value">{{ number_format($categoryCount, 0, ',', '.') }}</div><p class="small subtle mb-0">kategori buku</p></div>
                    <span class="stat-icon"><i class="bi bi-bookmarks"></i></span>
                    <span class="stat-orb"></span>
                </div>
            </div>
        </div>
    </div>

    <section class="card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-4">
            <a href="{{ route('books.index') }}" class="btn btn-light btn-sm px-3">Lihat semua <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        @if ($recentBooks->isEmpty())
            <div class="empty-state"><div class="empty-icon"><i class="bi bi-journal-plus"></i></div><h3 class="h6 fw-bold">Belum ada buku</h3><p class="subtle mb-3">Mulai isi perpustakaan dengan koleksi pertamamu.</p><a href="{{ route('books.create') }}" class="btn btn-success btn-sm">Tambah buku pertama</a></div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Kode buku</th><th>Judul buku</th><th>Penulis</th><th>Kategori</th><th>Stok</th></tr></thead>
                    <tbody>
                    @foreach ($recentBooks as $book)
                        <tr>
                            <td><span class="book-code">{{ $book->kode_buku }}</span></td>
                            <td class="fw-semibold">{{ $book->judul }}</td>
                            <td class="subtle">{{ $book->penulis }}</td>
                            <td>@if ($book->category)<span class="category-pill">{{ $book->category->name }}</span>@else<span class="subtle">—</span>@endif</td>
                            <td><span class="stock-pill">{{ number_format($book->stok, 0, ',', '.') }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

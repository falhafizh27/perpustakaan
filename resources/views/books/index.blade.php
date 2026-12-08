@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <p class="eyebrow mb-2">Semua koleksi</p>
            <h1 class="page-title mb-2">Koleksi buku</h1>
            <p class="subtle mb-0">Kelola buku dan temukan koleksi yang Anda cari.</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-success px-3 py-2"><i class="bi bi-plus-lg me-2"></i>Tambah buku</a>
    </div>

    <section class="card overflow-hidden">
        <form action="{{ route('books.index') }}" method="GET" class="p-3 p-md-4 border-bottom" style="border-color:var(--line)!important">
            <div class="row g-2">
                <div class="col-md">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Cari berdasarkan judul buku..." aria-label="Cari judul buku">
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <select class="form-select" name="category_id" aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button class="btn btn-success px-3" type="submit"><i class="bi bi-search me-1"></i><span class="d-none d-sm-inline">Cari</span></button>
                    @if (count($filters) > 0)
                        <a class="btn btn-light px-3" href="{{ route('books.index') }}">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3">
            <h2 class="h6 fw-bold mb-0">Daftar buku <span class="subtle fw-normal">({{ number_format($books->total(), 0, ',', '.') }})</span></h2>
            <span class="small subtle">Menampilkan {{ $books->firstItem() ?? 0 }}–{{ $books->lastItem() ?? 0 }} dari {{ number_format($books->total(), 0, ',', '.') }} buku</span>
        </div>
        @if ($books->isEmpty())
            <div class="empty-state border-top" style="border-color:var(--line)!important">
                <div class="empty-icon"><i class="bi bi-search"></i></div>
                <h3 class="h6 fw-bold">Buku tidak ditemukan</h3>
                <p class="subtle mb-3">Coba kata kunci atau kategori yang berbeda.</p>
                @if (count($filters) > 0)<a href="{{ route('books.index') }}" class="btn btn-light btn-sm">Hapus filter</a>@endif
            </div>
        @else
            <div class="table-responsive border-top" style="border-color:var(--line)!important">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Kode buku</th><th>Judul buku</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Kategori</th><th>Stok</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($books as $book)
                        <tr>
                            <td><span class="book-code">{{ $book->kode_buku }}</span></td>
                            <td class="fw-semibold" style="min-width:170px">{{ $book->judul }}</td>
                            <td class="subtle" style="min-width:140px">{{ $book->penulis }}</td>
                            <td class="subtle" style="min-width:145px">{{ $book->penerbit }}</td>
                            <td>{{ $book->tahun_terbit }}</td>
                            <td>@if ($book->category)<span class="category-pill">{{ $book->category->name }}</span>@else<span class="subtle">—</span>@endif</td>
                            <td><span class="stock-pill">{{ number_format($book->stok, 0, ',', '.') }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('books.edit', $book) }}" class="action-btn text-decoration-none me-1" title="Edit {{ $book->judul }}" aria-label="Edit {{ $book->judul }}"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="action-btn text-danger" data-bs-toggle="modal" data-bs-target="#deleteBook{{ $book->id }}" title="Hapus {{ $book->judul }}" aria-label="Hapus {{ $book->judul }}"><i class="bi bi-trash3"></i></button>
                                <div class="modal fade text-start" id="deleteBook{{ $book->id }}" tabindex="-1" aria-labelledby="deleteBookLabel{{ $book->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0" style="border-radius:18px">
                                            <div class="modal-body p-4">
                                                <div class="empty-icon mx-0 mb-3" style="color:#b24b43;background:#faeeeb"><i class="bi bi-trash3"></i></div>
                                                <h2 class="h5 fw-bold mb-2" id="deleteBookLabel{{ $book->id }}">Hapus buku ini?</h2>
                                                <p class="subtle mb-4">Buku <strong>{{ $book->judul }}</strong> akan dihapus dari koleksi. Tindakan ini tidak dapat dibatalkan.</p>
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                                    <form action="{{ route('books.destroy', $book) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-danger px-3" type="submit">Ya, hapus</button></form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($books->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:var(--line)!important">{{ $books->links() }}</div>
            @endif
        @endif
    </section>
@endsection

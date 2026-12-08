<div class="row g-3">
    <div class="col-md-6">
        <label for="kode_buku" class="form-label">Kode buku <span class="text-danger">*</span></label>
        <input id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $book?->kode_buku) }}" class="form-control @error('kode_buku') is-invalid @enderror" placeholder="Contoh: BK-008" required maxlength="30">
        @error('kode_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="judul" class="form-label">Judul buku <span class="text-danger">*</span></label>
        <input id="judul" name="judul" value="{{ old('judul', $book?->judul) }}" class="form-control @error('judul') is-invalid @enderror" placeholder="Masukkan judul buku" required maxlength="200">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
        <input id="penulis" name="penulis" value="{{ old('penulis', $book?->penulis) }}" class="form-control @error('penulis') is-invalid @enderror" placeholder="Nama penulis" required maxlength="150">
        @error('penulis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
        <input id="penerbit" name="penerbit" value="{{ old('penerbit', $book?->penerbit) }}" class="form-control @error('penerbit') is-invalid @enderror" placeholder="Nama penerbit" required maxlength="150">
        @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tahun_terbit" class="form-label">Tahun terbit <span class="text-danger">*</span></label>
        <input id="tahun_terbit" name="tahun_terbit" type="number" value="{{ old('tahun_terbit', $book?->tahun_terbit) }}" class="form-control @error('tahun_terbit') is-invalid @enderror" placeholder="Contoh: {{ date('Y') }}" min="1000" max="{{ date('Y') }}" required>
        @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="stok" class="form-label">Jumlah stok <span class="text-danger">*</span></label>
        <input id="stok" name="stok" type="number" value="{{ old('stok', $book?->stok ?? 0) }}" class="form-control @error('stok') is-invalid @enderror" placeholder="Jumlah eksemplar" min="0" required>
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="category_id" class="form-label">Kategori</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Pilih kategori (opsional)</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($categories->isEmpty())<div class="form-text">Belum ada kategori. Buku tetap dapat disimpan tanpa kategori.</div>@endif
    </div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color:var(--line)!important">
    <a href="{{ route('books.index') }}" class="btn btn-light px-3">Batal</a>
    <button type="submit" class="btn btn-success px-4"><i class="bi bi-check2 me-1"></i>{{ $submitLabel }}</button>
</div>

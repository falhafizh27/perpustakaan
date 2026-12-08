<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_book_category_and_stock_totals(): void
    {
        $category = Category::factory()->create(['name' => 'Fiksi']);
        Book::factory()->for($category)->create(['stok' => 7]);
        Book::factory()->for($category)->create(['stok' => 11]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('2')
            ->assertSee('18')
            ->assertSee('Fiksi');
    }

    public function test_book_list_can_search_by_title_and_filter_by_category(): void
    {
        $fiction = Category::factory()->create(['name' => 'Fiksi']);
        $history = Category::factory()->create(['name' => 'Sejarah']);
        Book::factory()->for($fiction)->create(['judul' => 'Laut Bercerita']);
        Book::factory()->for($history)->create(['judul' => 'Laut dalam Sejarah']);
        Book::factory()->for($fiction)->create(['judul' => 'Laut dan Langit']);

        $this->get(route('books.index', ['search' => 'Laut', 'category_id' => $fiction->id]))
            ->assertOk()
            ->assertSee('Laut Bercerita')
            ->assertSee('Laut dan Langit')
            ->assertDontSee('Laut dalam Sejarah');
    }

    public function test_book_can_be_created_with_a_category(): void
    {
        $category = Category::factory()->create();

        $this->post(route('books.store'), [
            'kode_buku' => 'BK-900',
            'judul' => 'Belajar Laravel',
            'penulis' => 'Nadia Putri',
            'penerbit' => 'Pustaka Digital',
            'tahun_terbit' => 2024,
            'stok' => 5,
            'category_id' => $category->id,
        ])->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Buku berhasil ditambahkan.');

        $this->assertDatabaseHas('books', [
            'kode_buku' => 'BK-900',
            'judul' => 'Belajar Laravel',
            'stok' => 5,
            'category_id' => $category->id,
        ]);
    }

    public function test_book_creation_requires_its_core_fields(): void
    {
        $this->from(route('books.create'))
            ->post(route('books.store'), [])
            ->assertRedirect(route('books.create'))
            ->assertSessionHasErrors([
                'kode_buku' => 'Kode buku wajib diisi.',
                'judul' => 'Judul buku wajib diisi.',
                'penulis' => 'Nama penulis wajib diisi.',
                'penerbit' => 'Nama penerbit wajib diisi.',
                'tahun_terbit' => 'Tahun terbit wajib diisi.',
                'stok' => 'Jumlah stok wajib diisi.',
            ]);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_book_code_must_be_unique(): void
    {
        Book::factory()->create(['kode_buku' => 'BK-100']);

        $this->from(route('books.create'))
            ->post(route('books.store'), [
                'kode_buku' => 'BK-100',
                'judul' => 'Buku Duplikat',
                'penulis' => 'Dina',
                'penerbit' => 'Penerbit',
                'tahun_terbit' => 2024,
                'stok' => 2,
            ])
            ->assertRedirect(route('books.create'))
            ->assertSessionHasErrors(['kode_buku' => 'Kode buku sudah digunakan.']);

        $this->assertDatabaseCount('books', 1);
    }

    public function test_book_can_be_updated_and_deleted(): void
    {
        $book = Book::factory()->create(['kode_buku' => 'BK-200', 'judul' => 'Judul Lama']);

        $this->put(route('books.update', $book), [
            'kode_buku' => 'BK-200',
            'judul' => 'Judul Baru',
            'penulis' => $book->penulis,
            'penerbit' => $book->penerbit,
            'tahun_terbit' => $book->tahun_terbit,
            'stok' => 0,
            'category_id' => $book->category_id,
        ])->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Data buku berhasil diperbarui.');

        $this->assertDatabaseHas('books', ['id' => $book->id, 'judul' => 'Judul Baru', 'stok' => 0]);

        $this->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success', 'Buku berhasil dihapus.');

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }
}

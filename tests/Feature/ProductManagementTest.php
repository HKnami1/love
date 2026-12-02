<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_product_list_shows_the_empty_state(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Belum ada data produk');
    }

    public function test_blank_stock_is_stored_as_zero(): void
    {
        $this->post(route('products.store'), [
            'kode_produk' => 'PRD-002',
            'nama_produk' => 'Pensil',
            'kategori' => 'Alat Tulis',
            'harga' => 3000,
            'stok' => '',
            'deskripsi' => '',
        ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $this->assertDatabaseHas('products', [
            'kode_produk' => 'PRD-002',
            'stok' => 0,
        ]);
    }

    public function test_product_can_be_created_updated_and_deleted(): void
    {
        $productData = [
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Buku Tulis',
            'kategori' => 'Alat Tulis',
            'harga' => 15000,
            'stok' => 10,
            'deskripsi' => 'Buku tulis 40 lembar',
        ];

        $this->post(route('products.store'), $productData)
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $product = Product::firstOrFail();
        $this->assertSame('Buku Tulis', $product->nama_produk);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Rp 15.000');

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('Buku Tulis')
            ->assertSee('Buku tulis 40 lembar')
            ->assertSee('value="Alat Tulis" selected', false);

        $this->put(route('products.update', $product), [
            ...$productData,
            'nama_produk' => 'Buku Gambar',
            'kategori' => 'Lainnya',
        ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil diperbarui.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'nama_produk' => 'Buku Gambar',
            'kategori' => 'Lainnya',
        ]);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}

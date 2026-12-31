<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InventarisApiTest extends TestCase
{
    use RefreshDatabase;

    private function masuk(string $role): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();
        Sanctum::actingAs($user);
    }

    private function barang(int $stok = 5): Product
    {
        return Product::create([
            'code' => 'A1', 'name' => 'Kaos', 'stock' => $stok,
            'category_id' => Category::create(['name' => 'Atasan'])->id,
            'location_id' => Location::create(['name' => 'Rak 1'])->id,
            'purchase_price' => 1000, 'selling_price' => 2000,
        ]);
    }

    private function transaksi(Product $barang, string $jenis, int $jumlah)
    {
        return $this->postJson('/api/stock-movements', [
            'product_id' => $barang->id, 'type' => $jenis,
            'quantity' => $jumlah, 'date' => '2026-12-31',
        ]);
    }

    public function test_tanpa_token_ditolak(): void
    {
        $this->getJson('/api/products')->assertUnauthorized();
    }

    public function test_petugas_tidak_boleh_menambah_kategori(): void
    {
        $this->masuk('petugas');
        $this->postJson('/api/categories', ['name' => 'X'])->assertForbidden();
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_barang_masuk_menambah_stok(): void
    {
        $this->masuk('petugas');
        $barang = $this->barang(5);
        $this->transaksi($barang, 'masuk', 3)->assertCreated();
        $this->assertSame(8, (int) $barang->fresh()->stock);
    }

    public function test_barang_keluar_melebihi_stok_ditolak(): void
    {
        $this->masuk('petugas');
        $barang = $this->barang(5);
        $this->transaksi($barang, 'keluar', 6)->assertUnprocessable();
        $this->assertSame(5, (int) $barang->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_barang_dengan_riwayat_tidak_bisa_dihapus(): void
    {
        $this->masuk('admin');
        $barang = $this->barang();
        $this->transaksi($barang, 'masuk', 1);
        $this->deleteJson("/api/products/{$barang->id}")->assertStatus(409);
    }

    public function test_pencarian_barang(): void
    {
        $this->masuk('petugas');
        $this->barang();
        $this->getJson('/api/products?search=Kao')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/products?search=zzz')->assertOk()->assertJsonCount(0, 'data');
    }
}

<?php

namespace App\Support;

class AturanStok
{
    /** Barang keluar hanya boleh jika stok mencukupi. */
    public static function cukup(int $stok, int $jumlah): bool
    {
        return $jumlah >= 1 && $jumlah <= $stok;
    }
}

<?php

namespace Tests\Unit;

use App\Support\AturanStok;
use PHPUnit\Framework\TestCase;

class AturanStokTest extends TestCase
{
    public function test_batas_stok(): void
    {
        $this->assertTrue(AturanStok::cukup(5, 4));
        $this->assertTrue(AturanStok::cukup(5, 5));
        $this->assertFalse(AturanStok::cukup(5, 6));
        $this->assertFalse(AturanStok::cukup(5, 0));
    }
}

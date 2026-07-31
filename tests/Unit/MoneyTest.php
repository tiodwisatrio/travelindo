<?php

use App\Support\Money;

test('rupiah memformat angka dengan pemisah ribuan titik dan prefix Rp', function () {
    expect(Money::rupiah(150000))->toBe('Rp 150.000')
        ->and(Money::rupiah(0))->toBe('Rp 0')
        ->and(Money::rupiah(1000000))->toBe('Rp 1.000.000')
        ->and(Money::rupiah(999))->toBe('Rp 999');
});

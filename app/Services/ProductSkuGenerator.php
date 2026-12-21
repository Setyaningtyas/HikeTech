<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;
use RuntimeException;

class ProductSkuGenerator
{
    public function generate(string $productName): string
    {
        $prefix = Str::upper(substr(Str::slug($productName), 0, 40));
        $prefix = trim($prefix, '-');

        if ($prefix === '') {
            $prefix = 'PRODUK';
        }

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $sku = $prefix.'-'.Str::upper(Str::random(8));

            if (! Product::where('sku', $sku)->exists()) {
                return $sku;
            }
        }

        throw new RuntimeException('SKU unik gagal dibuat. Silakan coba kembali.');
    }
}

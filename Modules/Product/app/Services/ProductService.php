<?php

namespace Modules\Product\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Product\Models\Product;

class ProductService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): Product
    {
        $data = $this->handleUploads($data, $files);

        return Product::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(Product $product, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $product->{$field}) {
                Storage::disk('public')->delete($product->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $product->update($data);
    }

    public function destroy(Product $product): void
    {
        foreach (['image_product'] as $field) {
            if ($product->{$field}) {
                Storage::disk('public')->delete($product->{$field});
            }
        }

        $product->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = $file->store('products', 'public');
            }
        }

        return $data;
    }
}

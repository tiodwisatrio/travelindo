<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Product\Http\Requests\StoreProductRequest;
use Modules\Product\Http\Requests\UpdateProductRequest;
use Modules\Product\Models\Product;
use Modules\Product\Services\ProductService;

class ProductController extends Controller implements HasMiddleware
{
    public function __construct(private ProductService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:product.view', only: ['index', 'show']),
            new Middleware('permission:product.create', only: ['create', 'store']),
            new Middleware('permission:product.edit', only: ['edit', 'update']),
            new Middleware('permission:product.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $products = Product::when(request('search'), fn ($q, $search) => $q->where('nama_product', 'like', "%{$search}%"))
            ->orderBy('urutan')->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('product::admin.index', compact('products'));
    }

    public function create()
    {
        return view('product::admin.create');
    }

    public function store(StoreProductRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['image_product']),
            [
                'image_product' => $request->file('image_product'),
            ]
        );

        return redirect()->route('admin.products.index')
            ->with('success', 'Product berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('product::admin.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->service->update(
            $product,
            $request->safe()->except(['image_product']),
            [
                'image_product' => $request->file('image_product'),
            ]
        );

        return redirect()->route('admin.products.index')
            ->with('success', 'Product berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->service->destroy($product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product berhasil dihapus.');
    }
}

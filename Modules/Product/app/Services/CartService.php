<?php

namespace Modules\Product\Services;

use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Modules\Product\Models\Product;

class CartService
{
    protected string $sessionKey = 'cart';

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->raw();
        $cart[$product->id] = ($cart[$product->id] ?? 0) + max(1, $quantity);

        Session::put($this->sessionKey, $cart);
    }

    public function update(Product $product, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $quantity;
        }

        Session::put($this->sessionKey, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = $this->raw();
        unset($cart[$product->id]);

        Session::put($this->sessionKey, $cart);
    }

    public function items(): Collection
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(fn (int $quantity, int $productId) => $products->has($productId) ? [
                'product' => $products[$productId],
                'quantity' => $quantity,
                'subtotal' => $products[$productId]->harga_product * $quantity,
            ] : null)
            ->filter()
            ->values();
    }

    public function total(): int
    {
        return (int) $this->items()->sum('subtotal');
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function whatsappCheckoutUrl(?string $phoneNumber): ?string
    {
        $items = $this->items();

        if (! $phoneNumber || $items->isEmpty()) {
            return null;
        }

        $lines = $items->map(fn (array $item) => "- {$item['product']->nama_product} x{$item['quantity']} (".Money::rupiah($item['subtotal']).')');

        $message = "Hi, I'd like to order:\n".$lines->implode("\n")
            ."\n\nTotal: ".Money::rupiah($this->total());

        $phone = preg_replace('/\D/', '', $phoneNumber);

        return "https://wa.me/{$phone}?text=".urlencode($message);
    }

    /**
     * @return array<int, int>
     */
    protected function raw(): array
    {
        return Session::get($this->sessionKey, []);
    }
}

<?php

namespace Modules\Product\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Product\Models\Product;
use Modules\Product\Services\CartService;
use Modules\SiteSetting\Models\SiteSetting;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index(): View
    {
        return view('product::frontend.cart', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $this->cart->add($product, (int) $request->input('quantity', 1));

        $message = "{$product->nama_product} added to cart.";

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'cartCount' => $this->cart->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->cart->update($product, (int) $request->input('quantity', 1));

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return back()->with('success', 'Item removed from cart.');
    }

    public function checkout(): RedirectResponse
    {
        $url = $this->cart->whatsappCheckoutUrl(SiteSetting::current()->no_whatsapp);

        if (! $url) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty or the WhatsApp number is not set.');
        }

        return redirect()->away($url);
    }
}

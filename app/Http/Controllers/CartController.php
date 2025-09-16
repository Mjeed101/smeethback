<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;

class CartController extends Controller
{
    // 1) Bulk‐add items into the authenticated user's cart
    public function addItems(Request $request)
    {
        try {
            $data = $request->validate([
                'items'              => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:product,id',
                'items.*.quantity'   => 'required|integer|min:1',
            ]);

            $userId = auth()->id();

            // get or create the cart
            $cart = Cart::firstOrCreate(
                ['user_id' => $userId],
                ['user_id' => $userId]
            );

            // upsert each CartItem
            foreach ($data['items'] as $item) {
                CartItem::updateOrCreate(
                    ['cart_id'    => $cart->cart_id, 'product_id' => $item['product_id']],
                    ['quantity'   => $item['quantity']]
                );
            }

            return response()->json(['message' => 'Items added to cart'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add items to cart',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // 2) List cart
    public function index()
{
    try {
        $cart = Cart::with('items.product.productInfo')
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        // rebuild the items array with real prices
        $items = $cart->items->map(function($ci) {
            $info      = $ci->product->productInfo;
            $unitPrice = optional($info)->price ?? 0;
            $total     = $unitPrice * $ci->quantity;

            return [
                'cart_item_id' => $ci->cart_item_id,
                'quantity'     => $ci->quantity,
                'unit_price'   => number_format($unitPrice, 2, '.', ''),   // e.g. "35.00"
                'total_price'  => number_format($total,     2, '.', ''),   // e.g. "105.00"
                'product'      => [
                    'id'          => $ci->product->id,
                    'name'        => optional($info)->name,
                    'description' => optional($info)->description,
                    'price'       => number_format($unitPrice, 2, '.', ''),
                    'image'       => optional($info)->image,
                ],
            ];
        });

        return response()->json([
            'cart_id'    => $cart->cart_id,
            'user_id'    => $cart->user_id,
            'created_at' => $cart->created_at,
            'updated_at' => $cart->updated_at,
            'items'      => $items,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Cart not found',
            'error'   => $e->getMessage(),
        ], 404);
    }
}

    // 3) Checkout: atomically create orders & clear cart
    public function checkout()
    {
        try {
            $userId = auth()->id();

            DB::transaction(function() use ($userId) {
                $cart = Cart::with('items.product.productInfo')
                            ->where('user_id', $userId)
                            ->firstOrFail();

                foreach ($cart->items as $ci) {
                    $price     = optional($ci->product->productInfo)->price ?? 0;
                    $total     = $price * $ci->quantity;

                    Order::create([
                        'user_id'     => $userId,
                        'product_id'  => $ci->product_id,
                        'quantity'    => $ci->quantity,
                        'price'       => $price,
                        'total_price' => $total,
                    ]);
                }

                // empty the cart
                $cart->items()->delete();
            });

            return response()->json(['message' => 'Checkout successful'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Checkout failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function updateItem(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        try {
            $cart = Cart::where('user_id', auth()->id())->firstOrFail();

            $item = CartItem::where('cart_item_id', $id)
                            ->where('cart_id', $cart->cart_id)
                            ->firstOrFail();

            if ($data['quantity'] > 0) {
                $item->update(['quantity' => $data['quantity']]);
            } else {
                $item->delete();
            }

            return response()->json(['message'=>'Item updated'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>'Failed to update item',
                'error'  =>$e->getMessage()
            ], 500);
        }
    }

    public function removeItem($id)
    {
        try {
            $cart = Cart::where('user_id', auth()->id())->firstOrFail();

            CartItem::where('cart_item_id', $id)
                    ->where('cart_id', $cart->cart_id)
                    ->delete();

            return response()->json(['message'=>'Item removed'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message'=>'Failed to remove item',
                'error'  =>$e->getMessage()
            ], 500);
        }
    }
}



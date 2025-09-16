<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\ProductInfo;

class OrderController extends Controller
{
   public function storeCompanyRequest(Request $request)
    {
        $data = $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.product_id'=> 'required|exists:product,product_id',
            'items.*.quantity'  => 'required|integer|min:1',
        ]);

        $userId = auth()->id();
        DB::transaction(function() use ($data, $userId) {
            // ensure a cart exists for this user
            $cart = Cart::firstOrCreate(['user_id' => $userId]);

            foreach ($data['items'] as $line) {
                CartItem::updateOrCreate(
                    ['cart_id' => $cart->cart_id, 'product_id' => $line['product_id']],
                    ['quantity' => DB::raw("quantity + {$line['quantity']}")]
                );
            }
        });

        // return the updated cart
        $cart = Cart::with('items.product')->where('user_id', $userId)->first();
        return response()->json([
            'message' => 'Company request added to cart',
            'data'    => $cart,
        ], 201);
    }


    public function index()
    {
        try {
            return response()->json(Order::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch orders', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Order::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Order not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Order::create($request->all());
            return response()->json(['message' => 'Order created', 'order' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create order', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Order::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Order updated', 'order' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update order', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Order::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Order deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete order', 'error' => $e->getMessage()], 500);
        }
    }
}

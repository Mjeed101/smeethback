<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Payment::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch payments', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Payment::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Payment not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Payment::create($request->all());
            return response()->json(['message' => 'Payment created', 'payment' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create payment', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Payment::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Payment updated', 'payment' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update payment', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Payment::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Payment deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete payment', 'error' => $e->getMessage()], 500);
        }
    }
}

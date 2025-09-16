<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class ShipmentController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Shipment::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch shipments', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Shipment::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Shipment not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Shipment::create($request->all());
            return response()->json(['message' => 'Shipment created', 'shipment' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create shipment', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Shipment::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Shipment updated', 'shipment' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update shipment', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Shipment::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Shipment deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete shipment', 'error' => $e->getMessage()], 500);
        }
    }
}

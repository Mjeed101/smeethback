<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketResponse;

class TicketResponseController extends Controller
{
    public function index()
    {
        try {
            return response()->json(TicketResponse::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch ticket responses', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = TicketResponse::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Ticket response not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = TicketResponse::create($request->all());
            return response()->json(['message' => 'Ticket response created', 'ticketresponse' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create ticket response', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = TicketResponse::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Ticket response updated', 'ticketresponse' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update ticket response', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = TicketResponse::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Ticket response deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete ticket response', 'error' => $e->getMessage()], 500);
        }
    }
}

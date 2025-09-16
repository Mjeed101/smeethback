<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Ticket::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch tickets', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Ticket::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Ticket not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Ticket::create($request->all());
            return response()->json(['message' => 'Ticket created', 'ticket' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create ticket', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Ticket::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Ticket updated', 'ticket' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update ticket', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Ticket::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Ticket deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete ticket', 'error' => $e->getMessage()], 500);
        }
    }
}

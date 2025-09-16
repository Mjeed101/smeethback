<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Approval;

class ApprovalController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Approval::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch approvals', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Approval::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Approval not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Approval::create($request->all());
            return response()->json(['message' => 'Approval created', 'approval' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create approval', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Approval::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Approval updated', 'approval' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update approval', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Approval::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Approval deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete approval', 'error' => $e->getMessage()], 500);
        }
    }
}

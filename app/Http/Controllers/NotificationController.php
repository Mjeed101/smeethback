<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Notification::all(), 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch notifications', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $item = Notification::findOrFail($id);
            return response()->json($item, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Notification not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $item = Notification::create($request->all());
            return response()->json(['message' => 'Notification created', 'notification' => $item], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create notification', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $item = Notification::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Notification updated', 'notification' => $item], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update notification', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Notification::findOrFail($id);
            $item->delete();
            return response()->json(['message' => 'Notification deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete notification', 'error' => $e->getMessage()], 500);
        }
    }
}

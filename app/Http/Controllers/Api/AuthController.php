<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        // 1) Validate incoming data
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'fail',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // 2) Create the user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3) Return the newly created user
            return response()->json([
                'status'  => 'success',
                'message' => 'User registered successfully',
                'user'    => $user,
            ], 201);

        } catch (\Exception $e) {
            // 4) Something went wrong on the server side
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        // 1) Validate
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2) Attempt to find the user
        $user = User::where('email', $request->email)->first();

        // 3) Check credentials
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'fail',
                'message' => 'Invalid credentials',
            ], 401);
        }

        // 4) Create a Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5) Return token + user
        return response()->json([
            'status'       => 'success',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 200);
    }
}

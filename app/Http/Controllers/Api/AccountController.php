<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class AccountController extends Controller
{
    /** Standard JSON error helper */
    protected function error(Throwable $e, string $fallback = 'حدث خطأ في الخادم', int $status = 500)
    {
        Log::error('[AccountController] '.$e->getMessage(), [
            'exception' => get_class($e),
            'file'      => $e->getFile().':'.$e->getLine(),
            'trace'     => config('app.debug') ? $e->getTraceAsString() : null,
        ]);

        return response()->json([
            'message' => config('app.debug') ? $e->getMessage() : $fallback,
        ], $status);
    }

    /** GET /api/account */
    public function show(Request $request)
    {
        try {
            return response()->json($request->user());
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    /** PATCH /api/account/profile */
    public function updateProfile(Request $request)
    {
        try {
            $user = $request->user();

            $data = $request->validate([
                'full_name' => 'nullable|string|max:190',
                'email'     => 'nullable|email|unique:users,email,'.$user->id,
                'phone'     => 'nullable|string|max:30',
                'address'   => 'nullable|string|max:255',
            ]);

            // Assign explicitly
            foreach (['full_name','email','phone','address'] as $f) {
                if (array_key_exists($f, $data)) {
                    $user->{$f} = $data[$f];
                }
            }

            $user->save();

            return response()->json([
                'message' => 'updated',
                'user'    => $user->fresh(),
            ]);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    /** PATCH /api/account/settings */
    public function updateSettings(Request $request)
    {
        try {
            $user = $request->user();

            $prefs = $request->validate([
                'email_notifications' => 'boolean',
                'sms_notifications'   => 'boolean',
                'theme'               => 'in:system,light,dark',
                'language'            => 'in:ar,en',
            ]);

            // merge into JSON settings
            $current = (array) ($user->settings ?? []);
            $user->settings = array_merge($current, $prefs);
            $user->save();

            return response()->json([
                'message'  => 'updated',
                'settings' => $user->settings,
            ]);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    /** POST /api/account/change-password */
    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password'           => 'required|string',
                'new_password'               => 'required|string|min:8|confirmed',
                // expects new_password_confirmation in payload
            ]);

            $user = $request->user();

            if (! Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'كلمة المرور الحالية غير صحيحة'], 422);
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['message' => 'password changed']);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthTokenController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], (string) $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        if ((int) ($user->is_active ?? 1) !== 1) {
            return response()->json(['message' => 'User is inactive.'], 403);
        }

        $role = (string) ($user->role ?? 'admin');
        $abilities = $user->apiTokenAbilities();
        $deviceName = $validated['device_name'] ?? 'api';

        $token = $user->createToken($deviceName, $abilities, now()->addDays(30));

        ActivityLog::query()->create([
            'organisasi_id' => $user->organisasi_id,
            'user_id' => $user->id,
            'action' => 'api_login',
            'description' => 'API token issued.',
            'meta' => [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_name' => $deviceName,
            ],
        ]);

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at?->toISOString(),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role,
            ],
        ]);
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        $token = $request->user()->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        ActivityLog::query()->create([
            'organisasi_id' => $user?->organisasi_id,
            'user_id' => $user?->id,
            'action' => 'api_logout',
            'description' => 'API token revoked.',
            'meta' => [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
            ],
        ]);

        return response()->json(['message' => 'Logged out.']);
    }

    public function refresh(Request $request)
    {
        $user = $request->user();
        $currentToken = $user->currentAccessToken();
        $abilities = $currentToken?->abilities ?? $user->apiTokenAbilities();
        $deviceName = $currentToken?->name ?? 'api';

        $token = $user->createToken($deviceName, $abilities, now()->addDays(30));

        if ($currentToken) {
            $currentToken->delete();
        }

        ActivityLog::query()->create([
            'organisasi_id' => $user->organisasi_id,
            'user_id' => $user->id,
            'action' => 'api_refresh',
            'description' => 'API token rotated.',
            'meta' => [
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'device_name' => $deviceName,
            ],
        ]);

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at?->toISOString(),
        ]);
    }
}

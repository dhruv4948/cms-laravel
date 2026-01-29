<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
            'device'   => 'nullable|string',
        ]);

        // 2. Fetch user
        $user = User::where('email', $request->email)->first();

        // 3. Validate credentials + status
        if (
            ! $user ||
            ! Hash::check($request->password, $user->password) ||
            $user->status !== 'active'
        ) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials or inactive account.'],
            ]);
        }

        // 4. Create Sanctum token
        $token = $user->createToken(
            $request->device ?? 'default'
        )->plainTextToken;

        // 5. Response
        return response()->json([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->getRoleNames()->first(),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(auth()->attempt($credentials)){
            $user = auth()->user();
            $token = $user-> createToken('auth_token')->plainTextToken;

            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]);
        }

        return response()->json(['message' => 'unaithorized'],401);
    }
}

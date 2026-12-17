<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // Register
    public function register(Request $request) {
        $val = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $val['name'],
            'email' => $val['email'],
            'password' => bcrypt($val['password'])
        ]);

        $token = $this->createUserToken($user);
        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    // Login
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message'=> 'Invalid credentials',
            ], 401);
        }
        $user = Auth::user();
        $token = $this->createUserToken($user);
        return response()->json([
            'success'=> true,
            'token'=> $token,
            'user'=> $user,
        ]);
    }

    // Logout
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success'=> true,
            'message' => 'Logout successful',
        ]);
    }

    // Current user
    public function me(Request $request) {
        return response()->json([
            'success'=> true,
            'data'=> $request->user(),
        ]);
    }

    /**
     * Issue a personal access token for the given user.
     */
    private function createUserToken(User $user): string
    {
        return $user->createToken('api-token')->plainTextToken;
    }
}

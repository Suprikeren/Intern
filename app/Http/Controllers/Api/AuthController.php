<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $user = $this->authService->register($request->all());

            return response()->json([
                'message' => 'User berhasil didaftarkan sebagai Employee.',
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            $result = $this->authService->login($credentials);

            return response()->json([
                'message' => 'Login berhasil',
                'token' => $result['token'],
                'user' => $result['user'],
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 401);
        }
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $result = $this->authService->loginOAuth($googleUser);

            return response()->json([
                'message' => 'Login via Google berhasil',
                'token' => $result['token'],
                'user' => $result['user'],
            ], 200);
        }  catch (Exception $e) {
    // Ubah jadi ini biar ketahuan aslinya apa
    return response()->json([
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ], 500);
}
    }
    public function redirectToGoogle()
{

    return Socialite::driver('google')->stateless()->redirect();
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Trainee;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        \Log::info('Registration attempt', $request->all());
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:20|max:100',
            'training_center_id' => 'required|exists:training_centers,id',
        ]);

        try {
            \Log::info('Creating user account');
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            \Log::info('User created successfully', ['user_id' => $user->id]);

            \Log::info('Creating trainee profile');
            $trainee = Trainee::create([
                'name' => $request->name,
                'skill' => $request->skill,
                'bio' => $request->bio,
                'training_center_id' => $request->training_center_id,
                'user_id' => $user->id,
            ]);
            \Log::info('Trainee created successfully', ['trainee_id' => $trainee->id]);

            $token = $user->createToken('auth_token')->plainTextToken;
            \Log::info('Token created successfully');

            \Log::info('Registration successful', ['user_id' => $user->id]);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'data' => [
                    'user' => $user,
                    'trainee' => $trainee->load('training_center'),
                    'token' => $token,
                ]
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Registration failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $user,
                'trainee' => $user->trainee->load('training_center'),
                'token' => $token,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $request->user(),
                'trainee' => $request->user()->trainee->load('training_center'),
            ]
        ]);
    }
}
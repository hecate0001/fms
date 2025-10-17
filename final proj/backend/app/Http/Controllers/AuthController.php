<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    /**
     * Handle login and issue token
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => [
                    'icon'  => 'error',
                    'title' => 'Error',
                    'text'  => 'Invalid credentials',
                ]
            ], Response::HTTP_UNAUTHORIZED); // 👈 401 is more correct
        }

        $user  = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => [
                'id'          => $user->id,
                'name'        => $user->name,
                'employee_id' => $user->employee_id,
                'email'       => $user->email,
                'phone_number'=> $user->phone_number,
                'hire_date'   => $user->hire_date,
                'role'        => $user->role,
                'avatar_url'  => $user->avatar_url,
                'created_at'  => $user->created_at,
            ],
            'token'   => $token,
            'message' => [
                'icon'  => 'success',
                'title' => 'Success',
                'text'  => 'Login successful',
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Logout (idempotent)
     */
    public function logout(Request $request)
    {
        try {
            $request->user()?->currentAccessToken()?->delete();
        } catch (\Throwable $e) {
            // ignore if user/token already gone
        }

        return response()->json([
            'message' => [
                'icon'  => 'success',
                'title' => 'Success',
                'text'  => 'User logged out successfully',
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'hire_date'    => 'nullable|date',
        ]);

        $user->update($data);

        return response()->json([
            'user' => $user,
            'message' => [
                'icon'  => 'success',
                'title' => 'Success',
                'text'  => 'Profile updated successfully',
            ],
        ]);
    }

    /**
     * Update avatar
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $path = $request->file('avatar')->store('avatars', 'public');

        $user = $request->user();
        $user->avatar_url = asset('storage/' . $path);
        $user->save();

        return response()->json([
            'user' => $user,
            'message' => [
                'icon'  => 'success',
                'title' => 'Success',
                'text'  => 'Avatar updated successfully',
            ],
        ]);
    }
}

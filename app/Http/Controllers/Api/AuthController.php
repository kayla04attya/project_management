<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Employee;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LogoutRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = Employee::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
            'divisi_id'=> $request->divisi_id,
            'roles_id' => $request->roles_id,
        ]);
        return response()->json(['token' => $user->createToken('api')->plainTextToken]);
    }

    public function login(LoginRequest $request)
{
    $user = Employee::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['message' => 'Email not found'], 401);
    }

    if (!Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Wrong password'], 401);
    }

    return response()->json(['token' => $user->createToken('api')->plainTextToken]);
}

    public function logout(LogoutRequest $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Logged out']);
    }

    public function me(): JsonResponse
    {
        
        
        $user = auth()->user()
                      ->load([
                          // Hanya kolom id & name supaya respons lebih ringan
                          'division:id,name',
                          'role:id,name',
                      ]);

        return response()->json($user);
    }
}

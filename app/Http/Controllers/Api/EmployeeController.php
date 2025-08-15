<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * GET /api/users/count
     */
    public function count(): JsonResponse
    {
        return response()->json([
            'total' => Employee::count(),
        ]);
    }

    /**
     * GET /api/user/profile
     * kembalikan data lengkap milik user yang sedang login
     */
    public function showProfile(Request $request): JsonResponse
    {
        // contoh: ikutkan relasi division & role kalau ada
        $user = $request->user()->load('division', 'role');
        return response()->json($user);
    }

    /**
     * PUT /api/user/profile
     * update data profil milik sendiri
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'code'     => 'sometimes|required|string|max:50',          // <─ NEW
            'name'     => 'sometimes|required|string|max:100',
            'email'    => 'sometimes|required|email|unique:m_employee,email,' . $user->id,
            'address'  => 'sometimes|nullable|string',
            'phone'    => 'sometimes|nullable|string|max:25',
            'password' => 'sometimes|nullable|string|min:6',
            'picture'  => 'sometimes|nullable|image|mimes:jpg,png|max:2048',
        ]);

        /* Hash password hanya kalau benar-benar dikirim dan tidak kosong */
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        /* Simpan file foto jika ada */
        if ($request->hasFile('picture')) {
            $data['picture'] = $request->file('picture')
                                    ->store('images/profile', 'public');
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profile updated',
            'user'    => $user->fresh(),
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    
    public function profile(Request $request)
    {
        $admin = Auth::guard('sanctum')->user();

        return response()->json([
            'message' => 'Profile admin',
            'data' => $admin,
        ]);
    }

    
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('sanctum')->user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'username' => 'sometimes|required|string|unique:admin,username,'.$admin->id,
            'email' => 'sometimes|required|email|unique:admin,email,'.$admin->id,
        ]);

        $admin->update([
            'name' => $request->name ?? $admin->name,
            'username' => $request->username ?? $admin->username,
            'email' => $request->email ?? $admin->emaill,
        ]);

        return response()->json([
            'message' => 'Profil berhasil diupdate',
            'data' => $admin,
        ]);
    }

   
    public function changePassword(Request $request)
    {
        $admin = Auth::guard('sanctum')->user();

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (! Hash::check($request->old_password, $admin->password)) {
            return response()->json([
                'message' => 'Password lama salah',
            ], 401);
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'message' => 'Password berhasil diubah',
        ]);
    }
}

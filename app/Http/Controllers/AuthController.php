<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $admin = Admin::where('email',$request->email)->first();
        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            return response()->json(['message'=>'Identifiants invalides'], 401);
        }

        $token = $admin->createToken('api-token')->plainTextToken;
        return response()->json(['token'=>$token,'admin'=>$admin]);
    }

    public function logout(Request $request)
    {
        // Revoke current token
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Déconnecté']);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
}

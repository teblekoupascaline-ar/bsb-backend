<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required', 'prenom' => 'required',
            'email' => 'required|unique:users', 'password' => 'required|confirmed',
            'promotion' => 'required'
        ]);
        $user = User::create([...$data, 'password' => Hash::make($data['password'])]);
        return response(['user' => $user, 'token' => $user->createToken('token')->plainTextToken], 201);
    }

    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response(['message' => 'Identifiants invalides'], 401);
        }
        return response(['user' => $user, 'token' => $user->createToken('token')->plainTextToken]);
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|string|unique:users',
            'name'     => 'required|string|max:65',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'email' => $validated['email'], 
            'name' => $validated['name'],
            'password' => bcrypt($validated['password'])
        ]);

        // Назначаем роль user
        $role = Role::where('name', 'user')->firstOrFail();
        $user->roles()->attach($role->id);

        return [
            'token' => $user->createToken('api')->plainTextToken,
            'user'  => $user,
        ];
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::where('email',$request->email)->first();

        if(! $user || ! Hash::check($request->password,$user->password)){
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return [
            'token' => $user->createToken('api')->plainTextToken,
            'user'  => $user,
        ];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class AdminController extends Controller
{
    public function index()
    {
        return User::with('roles')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|string|unique:users',
            'name'     => 'required|string|max:65',
            'password' => 'required|string|min:6',
            'role'     => 'nullable|string|in:admin,manager,user',
        ]);

        $user = User::create([
            'email'    => $validated['email'],
            'name'     => $validated['name'],
            'password' => bcrypt($validated['password'])
        ]);

        // default: admin
        $roleName = $validated['role'] ?? 'admin';
        $role = Role::where('name', $roleName)->first();
        $user->roles()->attach($role);

        return [
            'message' => "User with role {$roleName} created",
            'user' => $user,
        ];
    }
}
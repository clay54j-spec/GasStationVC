<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // The User model casts 'password' => 'hashed' so create will hash automatically
        User::create($data);

        return redirect()->back()->with('success', 'Usuario creado correctamente.');
    }
}

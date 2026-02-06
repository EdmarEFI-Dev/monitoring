<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function store(UserRequest $request)
    {
        $default_password = 'Password@1';

        User::updateOrCreate(
            ['id' => $request->hide_id,],
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->hide_id ? User::find($request->hide_id)->password : Hash::make($default_password),
                'role' => $request->role == true ? 'admin' : null,
                'active' => 1
            ]
        );

        return response()->json(['data' => 'success'], 200);
    }
    public function edit($id)
    {
        return response()->json(['data' => User::find($id)], 200);
    }
}

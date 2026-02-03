<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends AdminController
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(50);

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'membership' => ['required', 'in:Beginner,Advance,Royal'],
            'is_admin' => ['sometimes', 'boolean'],
        ]);

        $user->membership = $data['membership'];
        $user->is_admin = isset($data['is_admin']) ? (bool)$data['is_admin'] : false;
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'User updated.');
    }
}

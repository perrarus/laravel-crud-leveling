<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->level == 'admin') {
            $users = User::all();
        } else {
            $users = User::where('id', Auth::id())->get();
        }

        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (Auth::user()->level != 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('users.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->level != 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'npm' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'level' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $request->name,
            'npm' => $request->npm,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        if (Auth::user()->level == 'user' && Auth::id() != $id) {
            abort(403, 'Unauthorized action.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if (Auth::user()->level == 'user' && Auth::id() != $id) {
            abort(403, 'Unauthorized action.');
        }

        if (Auth::user()->level == 'admin') {
            $request->validate([
                'name' => 'required|string|max:255',
                'npm' => 'required|string|max:255',
                'jenis_kelamin' => 'required|in:L,P',
                'email' => 'required|email|unique:users,email,' . $id,
                'level' => 'required|in:admin,user',
            ]);

            $user->update([
                'name' => $request->name,
                'npm' => $request->npm,
                'jenis_kelamin' => $request->jenis_kelamin,
                'email' => $request->email,
                'level' => $request->level,
            ]);
        } else {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
            ]);

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Data user berhasil diupdate!');
    }

    public function destroy($id)
    {
        if (Auth::user()->level != 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}
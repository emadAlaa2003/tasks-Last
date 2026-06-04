<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // $users = DB::table('users')->get();

        $users = User::all();

        return view('users', compact('users'));
    }
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->back();
    }

    public function edit($id)
    {
        $user = User::find($id);
        $users = User::all();

        return view('users', compact('user', 'users'));
    }

public function update(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|unique:users,email,' . $request->id,
            'password' => 'nullable|min:6',
        ]);

        $user = User::find($request->id);

        $user->name  = $request->name;
        $user->email = $request->email;

        if (!empty($request->password)) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect('users');
    }
    public function destroy($id)
    {
        User::destroy($id);

        return redirect()->back();
    }
}

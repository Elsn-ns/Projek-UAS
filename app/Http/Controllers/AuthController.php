<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'noTelp' => '089',
            'role' => 'customer',
            'status' => 'active',
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login');
    }
    public function login()
    {
        return view('login');
    }

    public function process(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

        if (auth()->user()->role === 'admin') {
            return redirect('/admin');
        }

            return redirect('/');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah',
        ]);
    }

    public function customerProfile()
    {
        return view('profile', [
            'user' => auth()->user()
        ]);
    }


    public function editProfile()
    {
        return view('profile-edit', [
            'user' => auth()->user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email'    => 'required|email',
            'noTelp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'password' => 'nullable|min:6'
        ]);

        $user = auth()->user();

        $user->username = $request->username;
        $user->email    = $request->email;
        $user->noTelp = $request->noTelp;
        $user->alamat = $request->alamat;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('images'), $photoName);
            $user->photo = $photoName;
        }

        $user->save();

        return back()->with('success', 'Profile berhasil diperbarui');
    }    


    public function profile()
    {
        return view('admin.profile', [
            'user' => auth()->user()
        ]);
    }
    public function editAdminProfile()
    {
        return view('admin.profile-edit', [
            'user' => auth()->user()
        ]);
    }
}

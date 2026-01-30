<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataAdminController extends Controller
{
    public function index()
    {
        // Ambil data ADMIN saja
        $admins = User::where('role', 'admin')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        
        return view('admin.admin', [
            'admins' => $admins,  
            'title' => 'Data Admin'
        ]);
    }
    
    public function show($id)
    {
        $admin = User::findOrFail($id);
        
        return view('dataadmin.show', [
            'admin' => $admin,  
            'title' => 'Detail Admin - ' . $admin->name
        ]);
    }
    
    public function create()
    {
        return view('admin.create-admin', [
            'title' => 'Tambah Admin'
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'noTelp' => 'nullable|string|max:15',
            'status' => 'sometimes|in:active,inactive',
        ]);
        
        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'admin';
        
        $admin = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($request->password),
            'noTelp' => $validated['noTelp'] ?? null,
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(), // Verifikasi otomatis untuk admin
        ]);
        return redirect()->route('dataadmin')
            ->with('success', 'Admin berhasil ditambahkan');
    }
    
    

    
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();
        
        return redirect()->route('dataadmin')
            ->with('success', 'Admin berhasil dihapus');
    }
}
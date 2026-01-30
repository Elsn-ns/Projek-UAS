<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DataCustomerController extends Controller
{
    /**
     * Menampilkan semua data customer untuk admin
     * URL: /datacustomer
     */
    public function index()
    {
        // Ambil data customer (bukan admin)
        $customers = User::where(function($query) {
                            $query->whereIn('role', ['customer', 'user'])
                                  ->orWhereNull('role')
                                  ->orWhere('role', '!=', 'admin');
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        
        
        // Return view dengan data
        return view('admin.customer', [
            'customers' => $customers,
            'title' => 'Data Customer'
        ]);
    }
    
    /**
     * Menampilkan detail customer
     * URL: /datacustomer/{id}
     */
    public function show($id)
    {
        $customer = User::findOrFail($id);
        
        return view('datacustomer.show', [
            'customer' => $customer,
            'title' => 'Detail Customer - ' . $customer->name
        ]);
    }
    
    /**
     * Method tambahan jika diperlukan
     */
    public function create()
    {
        // Form tambah customer (jika diperlukan)
        return view('datacustomer.create', ['title' => 'Tambah Customer']);
    }
    
    public function store(Request $request)
    {
        // Simpan customer baru
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:15',
        ]);
        
        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'customer';
        
        User::create($validated);
        
        return redirect()->route('datacustomer.index')
            ->with('success', 'Customer berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('datacustomer.edit', [
            'customer' => $customer,
            'title' => 'Edit Customer - ' . $customer->name
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:15',
            'is_active' => 'boolean',
        ]);
        
        $customer->update($validated);
        
        return redirect()->route('datacustomer.index')
            ->with('success', 'Customer berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();
        
        return redirect()->route('datacustomer.index')
            ->with('success', 'Customer berhasil dihapus');
    }
}
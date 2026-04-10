<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'admin')->where('presence', 1)->get(); 
        return view('users.index', compact('users'));
    }

    public function operator()
    {
        // Ambil data user yang rolenya operator
        $users = User::where('role', 'operator')->where('presence', 1)->get(); 
        return view('users.operator', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|string',
        ]);

        $emailPart = substr($request->email, 0, 4);
        $nextId = (User::max('id') ?? 0) + 1;
        $rawPassword = $emailPart . $nextId;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($rawPassword), // Hash password untuk database
        ]);
        return redirect()->route('users.index')->with('success', "User berhasil ditambahkan! Password akun ini adalah: **{$rawPassword}**");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $users = User::findOrFail($id);
        return view('users.edit', compact('users'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6'
        ]);

        $users = User::findOrFail($id);
        if ($request->filled('password')) {
            $users->password = bcrypt($request->password);
            $users->is_password_updated = 1;
        }
        $users->update($request->all());

        return redirect()->route('dashboard')->with('success', 'User berhasil diperbarui!');
    }

    public function resetPassword(string $id)
    {
        $users = User::findOrFail($id);
        $emailPart = substr($users->email, 0, 4);
        $rawPassword = $emailPart . $users->id;
        $users->update([
            'password' => bcrypt($rawPassword),
            'is_password_updated' => 0,
        ]);

        return redirect()->route('users.index')->with('success', "Password berhasil direset! Password baru akun ini adalah: **{$rawPassword}**");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $users = User::findOrFail($id);
        $users->update(['presence' => 0]);
        return redirect()->route('users.index')->with('success', 'User berhasil dinonaktifkan!');
    }

    public function exportExcel()
    {
        return Excel::download(new UserExport, 'user-accounts.xlsx');
    }
}

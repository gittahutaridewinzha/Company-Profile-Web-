<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Designer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showRegisterForm()
    {
        return view('back-end.layouts.register');
    }

    // Menangani proses registrasi
    // Controller untuk Admin

    public function registerAdmin(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:admins,email',
                'no_telp' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Mengambil data dari request
            $data = $request->only('name', 'email', 'no_telp', 'password');
            $data['password'] = Hash::make($data['password']);

            // Menyimpan data Admin
            Admin::create($data);

            return redirect()->route('login-admin')->with('success', 'Pendaftaran Admin berhasil.');
        } catch (\Exception $e) {
            Log::error('Error pendaftaran Admin: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat mendaftar Admin. Silakan coba lagi.']);
        }
    }

    public function registerDesigner(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:designers,email',
                'no_telp' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Mengambil data dari request
            $data = $request->only('name', 'email', 'no_telp', 'password');
            $data['password'] = Hash::make($data['password']);

            // Menyimpan data Designer
            Designer::create($data);

            return redirect()->route('login-admin')->with('success', 'Pendaftaran Designer berhasil.');
        } catch (\Exception $e) {
            Log::error('Error pendaftaran Designer: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat mendaftar Designer. Silakan coba lagi.']);
        }
    }

    public function showLoginForm()
    {
        return view('back-end.layouts.login');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin);

            // ⬇️ Tambahkan ini
            session(['guard' => 'admin']);

            return redirect()->route('dashboard.index')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['error' => 'Email atau Password salah']);
    }


    // Proses Login Guru
    public function loginDesigner(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $designer = Designer::where('email', $request->email)->first();

        if ($designer && Hash::check($request->password, $designer->password)) {
            Auth::guard('designer')->login($designer);

            // ⬇️ Tambahkan ini untuk fix session guard
            session(['guard' => 'designer']);

            return redirect()->route('dashboard.index')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['error' => 'Email atau Password salah']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

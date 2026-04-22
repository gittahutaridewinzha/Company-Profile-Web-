<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('front-end.pages.customer');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'panggilan' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string|email|unique:customer,email',
            'no_telp' => 'required|string',
            'password' => 'required|string|min:8', // Pastikan password ada dan cukup panjang
        ]);

        // Membuat customer baru dengan password terenkripsi
        $customer = Customer::create([
            'panggilan' => $request->panggilan,
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password), // Encrypt password
        ]);

        // Redirect ke halaman dashboard atau halaman lain setelah login
        return redirect()->route('project.create', ['customerId' => $customer->id]);
    }

    public function showLoginForm()
    {
        return view('front-end.pages.login-client');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('customer')->attempt($credentials)) {
            return redirect()->route('client.dashboard'); // Redirect to dashboard client
        } else {
            return back()->withErrors([
                'login_error' => 'Email atau password salah',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('front-end.pages.detail-customer');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::FindorFail($id);
        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'data berhasil ditambahkan');
    }
}

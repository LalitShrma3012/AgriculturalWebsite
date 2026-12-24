<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    // Register a new admin
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'admin_id' => 'required|string|max:100|unique:admins,admin_id',

            'password' => 'required|string|min:6|confirmed',
        ]);

        // Store admin in database
        $admin = Admin::create([
            'name' => $validated['name'],
            'admin_id' => $validated['admin_id'],
            'password' => $validated['password'],
        ]);

        // Create login session immediately
        $request->session()->regenerate();

        $request->session()->put([
            'admin_logged_in' => true,
            'admin_db_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_login_id' => $admin->admin_id,
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Registration successful!');
    }

    // Login existing admin
    public function login(Request $request)
    {
        $validated = $request->validate([
            'admin_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Admin::where(
            'admin_id',
            $validated['admin_id']
        )->first();

        // Check admin ID and plain-text password
        if (!$admin || $admin->password !== $validated['password']) {

            return back()
                ->withErrors([
                    'login_error' => 'Invalid Admin ID or Password.'
                ])
                ->withInput($request->only('admin_id'));
        }

        // Regenerate session after successful login
        $request->session()->regenerate();

        $request->session()->put([
            'admin_logged_in' => true,
            'admin_db_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_login_id' => $admin->admin_id,
        ]);

        return redirect('/admin/dashboard')
            ->with('success', 'Login successful!');
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/admin/login')
            ->with('success', 'You have been logged out.');
    }
}
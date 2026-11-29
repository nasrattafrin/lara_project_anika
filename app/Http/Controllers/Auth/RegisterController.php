<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            // The customer must pick an active (or trial) printing press
            'tenant_id' => [
                'required',
                Rule::exists('tenants', 'id')
                    ->whereIn('status', ['active', 'trial'])
                    ->whereNull('deleted_at'),
            ],
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'password'     => ['required', 'confirmed', Password::min(8)],
        ], [], [
            'tenant_id' => 'printing press',
        ]);

        $user = User::create([
            'tenant_id'    => $validated['tenant_id'],
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'phone'        => $validated['phone'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'password'     => Hash::make($validated['password']),
            'role'         => User::ROLE_CUSTOMER,
            'status'       => User::STATUS_ACTIVE,
        ]);

        $user->assignRole(User::ROLE_CUSTOMER);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Account created successfully!');
    }
}
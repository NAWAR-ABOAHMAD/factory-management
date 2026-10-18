<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RegistrationCode;
use App\Models\TenantRegistrationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return Inertia::render('Auth/Register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'registration_code' => 'required|string|max:255',
            'factory_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'domain' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9][a-z0-9.-]+\.[a-z]{2,}$/i',
                Rule::unique('tenants', 'domain'),
            ],
            'subdomain' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('tenants', 'subdomain'),
            ],
            'notes' => 'nullable|string|max:65535',
        ]);

        $codeValue = strtoupper(trim($validated['registration_code']));
        $code = RegistrationCode::where('code', $codeValue)->first();

        if (! $code) {
            return back()->withErrors([
                'registration_code' => __('Invalid registration code. Please check the code and try again.'),
            ])->withInput();
        }

        if (! $code->isValid()) {
            return back()->withErrors([
                'registration_code' => __('Registration code is invalid, expired, or has reached maximum uses.'),
            ])->withInput();
        }

        $existingRequest = TenantRegistrationRequest::where('email', $validated['email'])
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->withErrors([
                'email' => __('A pending registration request already exists for this email.'),
            ]);
        }

        TenantRegistrationRequest::create([
            'code' => $codeValue,
            'factory_name' => $validated['factory_name'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'domain' => $validated['domain'] ?? null,
            'subdomain' => $validated['subdomain'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('register')->with('success', __('Registration request submitted successfully. It will be reviewed by the administration. You will receive an email notification when your request is approved.'));
    }
}

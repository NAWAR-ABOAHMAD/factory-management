<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\RegistrationCode;
use App\Models\TenantRegistrationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
            'domain' => 'nullable|string|max:255',
            'subdomain' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:65535',
        ]);

        // Normalize registration code (uppercase, trim)
        $codeValue = strtoupper(trim($validated['registration_code']));
        
        // Check if registration code is valid
        $code = RegistrationCode::where('code', $codeValue)->first();

        if (!$code) {
            return back()->withErrors([
                'registration_code' => app()->getLocale() === 'ar' 
                    ? 'رمز التسجيل غير صحيح. يرجى التحقق من الرمز والمحاولة مرة أخرى.' 
                    : 'Invalid registration code. Please check the code and try again.',
            ])->withInput();
        }

        if (!$code->isValid()) {
            $errorMessage = app()->getLocale() === 'ar' 
                ? 'رمز التسجيل غير صالح أو منتهي الصلاحية أو تم استخدامه بالكامل.' 
                : 'Registration code is invalid, expired, or has reached maximum uses.';
            
            return back()->withErrors([
                'registration_code' => $errorMessage,
            ])->withInput();
        }

        // Check if email is already used in a pending request
        $existingRequest = TenantRegistrationRequest::where('email', $validated['email'])
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->withErrors([
                'email' => 'يوجد طلب تسجيل معلق بهذا البريد الإلكتروني',
            ]);
        }

        // Create registration request (store hashed password)
        $registrationRequest = TenantRegistrationRequest::create([
            'code' => $codeValue, // Use normalized code
            'factory_name' => $validated['factory_name'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Store hashed password
            'phone' => $validated['phone'] ?? null,
            'domain' => $validated['domain'] ?? null,
            'subdomain' => $validated['subdomain'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        $successMessage = app()->getLocale() === 'ar'
            ? 'تم إرسال طلب التسجيل بنجاح. سيتم مراجعته من قبل الإدارة. ستصلك رسالة بريد إلكتروني عند الموافقة على طلبك.'
            : 'Registration request submitted successfully. It will be reviewed by the administration. You will receive an email notification when your request is approved.';

        return redirect()->route('register')->with('success', $successMessage);
    }
}

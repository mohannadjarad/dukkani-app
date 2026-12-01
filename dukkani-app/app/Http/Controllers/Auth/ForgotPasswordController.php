<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:190'],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
        ]);

        Password::sendResetLink($request->only('email'));

        // The same answer for known and unknown addresses, so the form cannot
        // be used to discover which emails have accounts.
        return back()->with(
            'status',
            'إذا كان هذا البريد مسجّلاً لدينا، ستصل رسالة لإعادة تعيين كلمة المرور خلال دقائق.'
        );
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('status', 'بريدك الإلكتروني مؤكد مسبقاً.');
        }

        return view('auth.verify-email');
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        // The link is signed, so reaching this point already proves the URL was
        // not edited. These two checks keep a signed link from verifying the
        // wrong account or with a hash that does not match the address.
        abort_unless($user->is($request->user()), 403);
        abort_unless(hash_equals($hash, sha1($user->getEmailForVerification())), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();

            event(new Verified($user));
        }

        return redirect()
            ->route('dashboard')
            ->with('status', 'تم تأكيد بريدك الإلكتروني. شكراً لك!');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('status', 'بريدك الإلكتروني مؤكد مسبقاً.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'email' => 'تعذّر إرسال رسالة التأكيد الآن. حاولي مرة أخرى بعد قليل.',
            ]);
        }

        return back()->with('status', 'أرسلنا رابط تأكيد جديد إلى بريدك الإلكتروني.');
    }
}

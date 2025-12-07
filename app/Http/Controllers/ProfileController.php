<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\SmtpMailer;
use App\Models\User;
use App\Mail\GenericMail;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }




    public function sendTestEmail($userId)
    {
        $user = User::findOrFail($userId);

        try {
            $mailable = new GenericMail("Test Email from {$user->email}", "<p>Hello! This is a test email sent using your SMTP settings.</p>");

            SmtpMailer::sendMailableAsUser(
                $user,
                $mailable,
                'ismaelhuz45@gmail.com'
            );

            return "Email sent successfully from {$user->mail_username} to ismaelhuz45@gmail.com";

        } catch (\Exception $e) {
            return "SMTP failed for {$user->mail_username}: " . $e->getMessage();
        }
    }

}

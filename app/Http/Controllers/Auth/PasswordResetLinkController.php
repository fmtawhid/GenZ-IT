<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use App\Rules\CustomRecaptcha;
use App\Services\MailSenderService;
use App\Traits\GetGlobalInformationTrait;
use Cache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Str;

class PasswordResetLinkController extends Controller
{
    use GetGlobalInformationTrait;

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);
    }

    public function custom_forget_password(Request $request)
    {

        $setting = Cache::get('setting');

        $request->validate([
            'email' => ['required', 'email'],
            'g-recaptcha-response' => $setting->recaptcha_status == 'active' ? ['required', new CustomRecaptcha()] : '',
        ], [
            'email.required' => __('Email is required'),
            'g-recaptcha-response.required' => __('Please complete the recaptcha to submit the form'),
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $user->forget_password_token = Str::random(100);
            $user->save();

            (new MailSenderService)->sendUserForgetPasswordFromTrait($user);

            $notification = __('A password reset link has been send to your mail');
            $notification = ['messege' => $notification, 'alert-type' => 'success'];

            return redirect()->back()->with($notification);

        } else {
            $notification = __('Email does not exist');
            throw ValidationException::withMessages(['email' => $notification]);
        }
    }



    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);
        $user = User::where('email', $request->email)->first();
        $otp = Str::random(6);
       

        Cache::put('otp_for_' . $user->email, $otp, now()->addMinutes(10));
        session(['email' => $user->email]);
        Mail::to($user->email)->send(new OtpMail($otp));
        // Return success message
        return  redirect('/verify-otp');
    }



    public function getverifyOtp(){
        return view('auth.verify');
    }
   



    public function verifyOtp(Request $request)
    {
        // Validate the OTP input
        $request->validate([
            'otp' => 'required',
        ]);
    
        // Retrieve the email from the session
        $email = session('email');
    
        // If no email is found in the session, return an error
        if (!$email) {
            return back()->withErrors(['email' => 'Session expired. Please request a new OTP.']);
        }
    
        // Retrieve the cached OTP for this email
        $cachedOtp = Cache::get('otp_for_' . $email);
    
        // Check if the OTP is correct
        if ($cachedOtp && $cachedOtp == $request->otp) {
            // OTP is valid, proceed with further actions (e.g., reset password)
            return redirect()->route('reset-password-form');
        } else {
            // OTP is incorrect or expired
            return back()->withErrors(['otp' => __('Invalid OTP or OTP has expired.')]);
        }
    }
    


    public function resetPasswordForm(){
        return view('auth.resetpasswordform');
    }


    public function resetPassword(Request $request)
    {
        // Validate the new password and confirmation
        $request->validate([
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Get the email from the session (from OTP verification)
        $email = $request->session()->get('email');
        
        // Ensure the OTP is still valid (you can also set a time limit for OTP expiry)
        $cachedOtp = Cache::get('otp_for_' . $email);

        if (!$cachedOtp) {
            return back()->withErrors(['otp' => __('OTP is invalid or has expired.')]);
        }

        // Find the user by email and update the password
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->password = Hash::make($request->new_password);
            $user->save();

            // Clear the OTP cache after successful password reset
            Cache::forget('otp_for_' . $email);

            // Log the user in if needed (optional)
            Auth::login($user);

            // Redirect to login or a success page
            return redirect()->route('login')->with('status', __('Password has been reset successfully.'));
        }

        return back()->withErrors(['email' => __('We could not find your account.')]);
    }



}

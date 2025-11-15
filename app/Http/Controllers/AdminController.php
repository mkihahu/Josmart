<?php

namespace App\Http\Controllers;

use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $notification = array(
            'message' => 'Logout Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('login')->with($notification);
    }

    public function loginForm(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $verificationCode = random_int(100000, 999999);

            // Store the code in the database or session associated with the user
            Session(['verifiction_code' => $verificationCode, 'user_id'=>$user->id]);

            // Send the code to the user's email or phone number
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

            Auth::logout(); // Log out the user until they verify the code

            return redirect()->route('2fa.verify.show')->with('status', 'Verification code sent to your email'); // Redirect to the 2FA verification page
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function twoFaVerifyShow()
    {
        return view('auth.2fa_verify');
    }

    public function twoFaVerifySubmit(Request $request)
    {
        $request->validate([
            'verification_code' => 'required|digits:6',
        ]);

        $storedCode = session('verifiction_code');
        $userId = session('user_id');

        if ($request->input('verification_code') == $storedCode) {
            // Code is correct, log in the user
            $user = User::find($userId);
            Auth::login($user);

            // Clear the verification code from the session
            $request->session()->forget(['verifiction_code', 'user_id']);

            $notification = array(
                'message' => 'Logged In Successfully',
                'alert-type' => 'success'
            );

            return redirect()->intended(route('admin.dashboard'))->with($notification);
        } else {
            return redirect()->back()->withErrors(['verification_code' => 'Invalid verification code'])->withInput();
        }
    }

    public function twoFaVerifyResend(Request $request)
    {
        $userId = session('user_id');
        $user = User::find($userId);

        if ($user) {
            $verificationCode = random_int(100000, 999999);

            // Update the code in the session
            Session(['verifiction_code' => $verificationCode]);

            // Resend the code to the user's email
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

            return redirect()->back()->with('status', 'A new verification code has been sent to your email');
        } else {
            return redirect()->route('login')->withErrors(['email' => 'User not found. Please log in again.']);
        }
    }

    public function profileEdit()
    {
        $adminData = Auth::user();
        return view('admin.profile', compact('adminData'));
    }

    public function profileUpdate(Request $request)
    {
        $id = Auth::user()->id;
        $adminData = User::find($id);

        $adminData->first_name = $request->first_name;
        $adminData->last_name = $request->last_name;
        $adminData->email = $request->email;
        $adminData->phone = $request->phone;
        $adminData->dob = $request->dob;
        $adminData->country = $request->country;
        $adminData->city = $request->city;
        $adminData->postal_code = $request->postal_code;
        $adminData->address = $request->address;
        $adminData->about = $request->about;

        // Handle the photo upload
        // Check if a file was uploaded
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            // Validate the file type and size
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust the max size as needed
            ]);
            // Check if the file is valid
            if (!$file->isValid()) {
                return redirect()->back()->withErrors(['photo' => 'Invalid file upload.']);
            }
            // Check if the file is an image
            if (!in_array($file->getClientOriginalExtension(), ['jpeg', 'png', 'jpg', 'svg'])) {
                return redirect()->back()->withErrors(['photo' => 'Invalid image format.']);
            }
            // Check if the file size exceeds the limit
            if ($file->getSize() > 2048 * 1024) { // 2MB limit
                return redirect()->back()->withErrors(['photo' => 'File size exceeds the limit.']);
            }
            // Check if the file already exists
            if (file_exists(public_path('uploads/profile_images/' . $adminData->photo))) {
                // Delete the old file
                @unlink(public_path('uploads/profile_images/' . $adminData->photo));
            }
            // Generate a unique filename
            $filename = time() . '.' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_images'), $filename);
            $adminData->photo = $filename;
        }
        $adminData->save();
        $notification = array(
            'message' => 'Profile updated successfully',
            'alert-type' => 'success'
        );
        // Redirect to the profile page with a success message
        return redirect()->back()->with($notification);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        // Validate the request data
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);
        // Check if the current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        // Check if the new password is the same as the current password
        if ($request->current_password === $request->new_password) {
            return back()->withErrors(['new_password' => 'New password cannot be the same as the current password.']);
        }
        // Update The new password
        User::whereId(Auth::user()->id)->update([
            'password' => Hash::make($request->new_password)

        ]);
        // Redirect back with a success message
        $notification = array(
            'message' => 'Password Changed Successfully',
            'alert-type' => 'success'
        );
        return back()->with($notification);
    }
}

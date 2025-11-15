<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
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

    public function profileEdit()
    {
        $userData = Auth::user();
        return view('user.profile', compact('userData'));
    }

    public function profileUpdate(Request $request)
    {
        $id = Auth::user()->id;
        $userData = User::find($id);

        $userData->first_name = $request->first_name;
        $userData->last_name = $request->last_name;
        $userData->email = $request->email;
        $userData->phone = $request->phone;
        $userData->dob = $request->dob;
        $userData->country = $request->country;
        $userData->city = $request->city;
        $userData->postal_code = $request->postal_code;
        $userData->address = $request->address;
        $userData->about = $request->about;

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
            if (file_exists(public_path('uploads/profile_images/' . $userData->photo))) {
                // Delete the old file
                @unlink(public_path('uploads/profile_images/' . $userData->photo));
            }
            // Generate a unique filename
            $filename = time() . '.' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_images'), $filename);
            $userData->photo = $filename;
        }
        $userData->save();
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

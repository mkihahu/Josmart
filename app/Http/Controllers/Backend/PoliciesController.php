<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\Http\Request;

class PoliciesController extends Controller
{
    public function privacyEdit()
    {
        $privacy = Policy::find(1);
        return view('backend.policies.privacy_edit', compact('privacy'));
    }

    public function privacyUpdate(Request $request)
    {
        $privacy = Policy::find(1);
        $privacy->title = $request->title;
        $privacy->content = $request->content;
        $privacy->save();

        $notification = array(
                'message' => 'Privacy Policy updated successfully.',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }
}

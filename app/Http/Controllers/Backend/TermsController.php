<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Terms;
use Illuminate\Http\Request;


class TermsController extends Controller
{
    public function termsEdit()
    {
        $terms = Terms::find(1);
        return view('backend.terms.terms_edit', compact('terms'));
    }

    public function termsUpdate(Request $request)
    {
        $terms = Terms::find(1);
        $terms->title = $request->title;
        $terms->content = $request->content;
        $terms->save();

        $notification = array(
                'message' => 'Terms updated successfully.',
                'alert-type' => 'success'
            );

        return redirect()->back()->with($notification);
    }
}

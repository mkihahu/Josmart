<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FAQ;

class FaqsController extends Controller
{
    public function faqsIndex()
    {
        $faqs = FAQ::all();
        return view('backend.faqs.index', compact('faqs'));
    }

    public function faqsCreate()
    {
        return view('backend.faqs.create');
    }

    public function faqsStore(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);
        FAQ::create([
            'question' => $request->input('question'),
            'answer' => $request->input('answer'),
        ]);
        $notification = array(
                'message' => 'FAQ created successfully.',
                'alert-type' => 'success'
            );
        return redirect()->route('faqs.index')->with($notification);
    }

    public function faqsEdit($id)
    {
        // Logic to show form for editing an existing FAQ
    }

    public function faqsUpdate(Request $request, $id)
    {
        // Logic to update an existing FAQ
    }

    public function faqsDestroy($id)
    {
        // Logic to delete an existing FAQ
    }
}

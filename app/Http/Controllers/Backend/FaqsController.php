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
        $faq = FAQ::find($id);
        return view('backend.faqs.edit', compact('faq'));
    }

    public function faqsUpdate(Request $request, $id)
    {
        $faq = FAQ::find($id);
        $faq->update([
            'question' => $request->input('question'),
            'answer' => $request->input('answer'),
        ]);
        $notification = array(
                'message' => 'FAQ updated successfully.',
                'alert-type' => 'success'
            );
        return redirect()->route('faqs.index')->with($notification);
    }

    public function faqsDestroy($id)
    {
        $faq = FAQ::find($id);
        $faq->delete();

        $notification = array(
                'message' => 'FAQ deleted successfully.',
                'alert-type' => 'success'
            );
        return redirect()->route('faqs.index')->with($notification);
    }
}

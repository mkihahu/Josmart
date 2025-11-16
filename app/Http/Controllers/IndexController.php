<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Feature;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Terms;
use App\Rules\ReCaptcha;

class IndexController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function contact()
    {
        return view('website.contact_page');
    }

    public function contactMessage(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'message' => 'required',
            // 'g-recaptcha-response' => ['required', new ReCaptcha]
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        return redirect()->back()->with('success', 'Your message has been sent successfully.');
    }

    public function contactQuestion(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'message' => 'required',
            // 'g-recaptcha-response' => ['required', new ReCaptcha]
        ]);

        Contact::create([
            'name' => $request->name,
            'message' => $request->message,
        ]);
        return redirect()->back()->with('success', 'Your question has been sent successfully.');
    }

    public function contactMessages()
    {
        $messages = Contact::all();
        return view('backend.contact.messages', compact('messages'));
    }

    public function messagesDestroy($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();

        $notification = array(
                'message' => 'Message deleted successfully.',
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);
    }

    public function about()
    {
        return view('website.about_page');
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('website.services_page', compact('services'));
    }

    public function serviceDetails($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $services = Service::all();
        return view('website.service_details', compact('service', 'services'));
    }

    public function portfolio()
    {
        return view('website.portfolio_page');
    }

    public function blog()
    {
        return view('website.blog_page');
    }

    public function faqs()
    {
        return view('website.faq_page');
    }

    public function termsOfService()
    {
        return view('website.terms_page');
    }

    public function privacyPolicy()
    {
        return view('website.privacy_page');
    }
}

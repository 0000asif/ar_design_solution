<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Contact page view
    public function show()
    {
        return view('home.contact'); // আপনার ভিউ ফাইল যদি home/contact.blade.php হয়
    }

    // Handle Contact Form Submission
    public function send(Request $request)
    {
        // 1. Validation
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Process your message (Send Email or Save to Database)
        // উদাহরণ: ইমেইল পাঠাতে চাইলে বা ডাটাবেজে সেভ করতে চাইলে এখানে লজিক লিখবেন।

        // 3. Redirect back with success message
        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
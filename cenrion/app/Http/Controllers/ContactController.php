<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function __construct(protected MailService $mailService)
    {
    }

    /**
     * Display the Contact page.
     */
    public function index()
    {
        return view('pages.contact');
    }

    /**
     * Handle the contact form submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email'],
            'company'  => ['required', 'string', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'array'],
            'scope'    => ['required', 'string', 'max:2000'],
        ]);

        $inquiry = array_merge($validated, [
            'submitted_at' => now()->toDateTimeString(),
        ]);

        $recipient = config('mail.contact_hello_to', 'hello@cenrion.com') ?: 'hello@cenrion.com';

        $this->mailService->storeSubmission('contact_inquiries.json', $inquiry);
        $this->mailService->sendTo(new ContactInquiryMail($inquiry), $recipient);

        Log::info('Contact enquiry received', [
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'company' => $validated['company'],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Thank you! Your message has been sent and we will be in touch within 1 - 2 business day.');
    }
}

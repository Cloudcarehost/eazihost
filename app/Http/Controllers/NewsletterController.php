<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Services\NewsletterService;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request, NewsletterService $newsletter)
    {
        $validated = $request->validate([
            'email' => 'required|email:rfc|max:255',
            'source' => 'nullable|string|max:80',
        ]);

        $newsletter->subscribe($validated['email'], $validated['source'] ?? 'website');

        return back()->with('newsletter_success', 'Thanks! You are now subscribed.');
    }

    public function unsubscribe(string $token, NewsletterService $newsletter)
    {
        $subscriber = NewsletterSubscriber::where('unsubscribe_token', $token)->firstOrFail();
        $newsletter->unsubscribe($subscriber);

        return response()->view('newsletter.unsubscribed');
    }
}

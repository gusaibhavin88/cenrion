<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterSubscriptionMail;
use App\Services\ContentManager;
use App\Services\MailService;
use Illuminate\Http\Request;

class InsightsController extends Controller
{
    protected ContentManager $contentManager;
    protected MailService $mailService;

    public function __construct(ContentManager $contentManager, MailService $mailService)
    {
        $this->contentManager = $contentManager;
        $this->mailService = $mailService;
    }

    /**
     * Display the insights listing page.
     */
    public function index()
    {
        $articles = $this->contentManager->getPublishedBlogs();

        return view('pages.insights.index', [
            'articles' => $articles,
        ]);
    }

    /**
     * Display a single insight article.
     */
    public function show(string $slug)
    {
        $article = $this->contentManager->findBlogBySlug($slug);

        if (!$article) {
            abort(404);
        }

        // Fetch related articles (excluding the current one)
        $all = $this->contentManager->getPublishedBlogs();
        $related = array_slice(array_values(array_filter($all, fn($a) => ($a['slug'] ?? '') !== $slug)), 0, 3);

        return view('pages.insights.show', compact('article', 'related'));
    }

    /**
     * Handle Insights newsletter subscription and notify careers@cenrion.com.
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $subscribedAt = now()->toDateTimeString();

        $this->mailService->storeSubmission('newsletter_subscribers.json', [
            'email' => $validated['email'],
            'subscribed_at' => $subscribedAt,
        ]);

        $this->mailService->sendToCareer(
            new NewsletterSubscriptionMail($validated['email'], $subscribedAt)
        );

        return redirect(route('insights') . '#newsletter-section')
            ->with('newsletter_success', 'Thank you for subscribing! You will receive upcoming Cenrion Insights.');
    }
}

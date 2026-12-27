<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactLeadRequest;
use App\Http\Requests\StoreNewsletterRequest;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('frontend.pages.about');
    }

    public function services(): View
    {
        return view('frontend.pages.services');
    }

    public function serviceSingle(): View
    {
        return view('frontend.pages.service-single');
    }

    public function blog(): View
    {
        return view('frontend.pages.blog');
    }

    public function blogSingle(): View
    {
        return view('frontend.pages.blog-single');
    }

    public function chef(): View
    {
        return view('frontend.pages.chef');
    }

    public function chefSingle(): View
    {
        return view('frontend.pages.chef-single');
    }

    public function pricing(): View
    {
        return view('frontend.pages.pricing');
    }

    public function testimonials(): View
    {
        return view('frontend.pages.testimonials');
    }

    public function imageGallery(): View
    {
        return view('frontend.pages.image-gallery');
    }

    public function videoGallery(): View
    {
        return view('frontend.pages.video-gallery');
    }

    public function faqs(): View
    {
        return view('frontend.pages.faqs');
    }

    public function contact(): View
    {
        return view('frontend.pages.contact');
    }

    public function submitContact(StoreContactLeadRequest $request, LeadService $leadService): JsonResponse|RedirectResponse
    {
        $leadService->createContactLead($request->validated());

        $message = 'Thank you! Your enquiry has been received.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }

    public function submitNewsletter(StoreNewsletterRequest $request, LeadService $leadService): JsonResponse|RedirectResponse
    {
        $leadService->createNewsletterLead($request->validated()['mail']);

        $message = 'Thank you! Your email has been added to our mailing list.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ]);
        }

        return back()->with('newsletter_status', $message);
    }
}

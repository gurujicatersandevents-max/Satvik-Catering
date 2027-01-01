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

    public function serviceSingle(?string $slug = null): View
    {
        $services = $this->getServicesData();
        $activeSlug = $slug ?? 'wedding-catering';

        if (!array_key_exists($activeSlug, $services)) {
            abort(404);
        }

        return view('frontend.pages.service-single', [
            'service' => $services[$activeSlug],
            'allServices' => $services,
        ]);
    }

    private function getServicesData(): array
    {
        return [
            'wedding-catering' => [
                'slug' => 'wedding-catering',
                'title' => 'Luxury Wedding Catering',
                'image' => 'images/service-image-1.jpg',
                'intro_1' => 'Our luxury wedding catering service is designed to make your special day truly unforgettable. We offer a wide range of pure vegetarian cuisines, heritage recipes, beautifully presented dishes, and customized menus tailored to your traditions and celebrations.',
                'intro_2' => 'From intimate ceremonies and haldi/mehndi functions to grand wedding receptions, our experienced chefs and dedicated hospitality team ensure every detail is handled with purity, warmth, and perfection.',
                'planning_title' => 'Custom Wedding Menu Planning',
                'planning_desc' => 'Every wedding is unique, and your feast should reflect your family traditions and taste. We curate multi-cuisine pure-vegetarian menus—from royal Indian thalis and chaat streets to global gourmet counters—tailored to your theme and guest count.',
            ],
            'corporate-catering' => [
                'slug' => 'corporate-catering',
                'title' => 'Premium Corporate Catering',
                'image' => 'images/service-image-2.jpg',
                'intro_1' => 'Our premium corporate catering delivers punctual, hygienic, and refined pure-vegetarian dining for board meetings, conferences, executive summits, product launches, and annual corporate galas.',
                'intro_2' => 'We understand the pace and professionalism of corporate events. From curated working lunches and executive buffet spreads to high-tea service, our team ensures seamless execution with zero disruption.',
                'planning_title' => 'Tailored Corporate Dining Solutions',
                'planning_desc' => 'We design balanced, energizing vegetarian menus suited for all-day conferences, VIP hospitality lounges, and team celebrations, complete with uniformed service staff and on-time setup.',
            ],
            'private-party-catering' => [
                'slug' => 'private-party-catering',
                'title' => 'Private Party Catering',
                'image' => 'images/service-image-3.jpg',
                'intro_1' => 'Whether you are hosting an anniversary, birthday milestone, housewarming, or intimate family get-together, our private party catering brings restaurant-quality Satvik cuisine right to your home or venue.',
                'intro_2' => 'Our chefs craft fresh, flavorful appetizers, mains, and artisanal desserts prepared with pure ingredients so you can relax and enjoy quality time with your guests.',
                'planning_title' => 'Bespoke Home & Boutique Party Menus',
                'planning_desc' => 'From cozy 25-guest dinners to lively terrace soirées, we personalize every course, presentation style, and serving arrangement to match your occasion.',
            ],
            'event-outdoor-catering' => [
                'slug' => 'event-outdoor-catering',
                'title' => 'Event & Outdoor Catering',
                'image' => 'images/service-image-4.jpg',
                'intro_1' => 'Our event and outdoor catering service provides complete end-to-end kitchen setup, chafing stations, decor-matched buffet layouts, and experienced service staff for large-scale outdoor celebrations and social festivals.',
                'intro_2' => 'No matter the venue—farmhouses, lawns, destination resorts, or community grounds—we maintain strict hygiene, fresh on-site cooking, and hot, timely service for every guest.',
                'planning_title' => 'Full-Scale Outdoor Setup & Logistics',
                'planning_desc' => 'We handle kitchen infrastructure, live cooking equipment, tableware, and coordinated service flow so large outdoor gatherings run effortlessly from welcome drinks to dessert.',
            ],
            'buffet-catering' => [
                'slug' => 'buffet-catering',
                'title' => 'Buffet Catering',
                'image' => 'images/service-image-5.jpg',
                'intro_1' => 'Our buffet catering combines generous variety with elegant presentation. Guests enjoy a thoughtfully arranged spread of freshly prepared pure-vegetarian starters, curries, breads, rice delicacies, salads, and traditional sweets.',
                'intro_2' => 'Designed for smooth guest flow and continuous replenishment, our buffet setups keep every dish at its ideal serving temperature throughout your event.',
                'planning_title' => 'Structured & Elegant Buffet Layouts',
                'planning_desc' => 'We plan buffet counters, dish sequencing, and dietary labeling so every guest—from elders to kids—enjoys a comfortable, abundant, and memorable dining experience.',
            ],
            'live-food-stations' => [
                'slug' => 'live-food-stations',
                'title' => 'Live Food Stations',
                'image' => 'images/service-image-6.jpg',
                'intro_1' => 'Bring energy, aroma, and culinary theatre to your celebration with our interactive live food stations—featuring authentic Old Delhi chaat, live dosa & south Indian counters, pasta & risotto bars, wood-fired style snacks, and tandoor platters.',
                'intro_2' => 'Every dish is prepared fresh to order right in front of your guests by skilled station chefs, ensuring peak crispness, flavor, and customization.',
                'planning_title' => 'Interactive Counter Curation',
                'planning_desc' => 'Mix and match regional Indian street-food favorites with global live stations, styled with clean thematic counters and rapid service to keep queues moving smoothly.',
            ],
            'beverage-catering' => [
                'slug' => 'beverage-catering',
                'title' => 'Beverage Catering',
                'image' => 'images/service-image-7.jpg',
                'intro_1' => 'Elevate your event hospitality with our specialized beverage catering—offering handcrafted mocktails, fresh cold-pressed juices, traditional Indian coolers like thandai, aam panna, and kesar badam milk, plus artisan coffee and masala chai bars.',
                'intro_2' => 'Paired with curated dessert accompaniments and garnished to perfection, our beverage counters keep guests refreshed across every season and celebration.',
                'planning_title' => 'Signature Mocktail & Refreshment Bars',
                'planning_desc' => 'From welcome drinks on arrival to post-dinner herbal infusions and specialty tea/coffee lounges, we craft zero-alcohol refreshment menus tailored to your event mood.',
            ],
            'meal-distribution' => [
                'slug' => 'meal-distribution',
                'title' => 'Meal Distribution',
                'image' => 'images/service-image-8.jpg',
                'intro_1' => 'Our meal distribution service provides hygienic, neatly packed, and nutritious pure-vegetarian meal boxes and thalis for community drives, religious gatherings, prasad distribution, corporate teams, and institutional events.',
                'intro_2' => 'Prepared in sanitized kitchens using pure ingredients and eco-friendly packaging options, every meal box is sealed fresh and delivered right on schedule.',
                'planning_title' => 'High-Volume Hygienic Meal Packaging',
                'planning_desc' => 'Whether you need 100 or 5,000+ packed meals, we standardize portion quality, customizable Satvik/Jain/vegan options, and punctual multi-point delivery.',
            ],
        ];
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

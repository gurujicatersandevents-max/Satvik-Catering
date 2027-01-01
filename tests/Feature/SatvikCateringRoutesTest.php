<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class SatvikCateringRoutesTest extends TestCase
{
    public function test_all_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/about',
            '/services',
            '/services/wedding-catering',
            '/services/corporate-catering',
            '/services/private-party-catering',
            '/services/event-outdoor-catering',
            '/services/buffet-catering',
            '/services/live-food-stations',
            '/services/beverage-catering',
            '/services/meal-distribution',
            '/service-single',
            '/blog',
            '/blog-single',
            '/chef',
            '/chef-single',
            '/pricing',
            '/testimonials',
            '/image-gallery',
            '/video-gallery',
            '/faqs',
            '/contact',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Satvik Catering', false);
        }
    }

    public function test_404_routes_return_404_status(): void
    {
        $this->get('/404')->assertStatus(404);
        $this->get('/does-not-exist')->assertStatus(404);
    }

    public function test_contact_and_newsletter_forms_validate_and_save(): void
    {
        $tmpDir = sys_get_temp_dir() . '/satvik-test-' . uniqid();
        putenv("SATVIK_STORAGE_DIR={$tmpDir}");

        try {
            // Invalid contact submission returns 422 JSON
            $this->postJson('/contact/submit', [
                'fname' => 'Test',
            ])->assertStatus(422)->assertJson(['ok' => false]);

            // Valid contact submission saves to enquiries.jsonl
            $this->postJson('/contact/submit', [
                'fname' => 'Aarav',
                'lname' => 'Sharma',
                'email' => 'aarav@example.com',
                'phone' => '+91 9876543210',
                'message' => 'Wedding catering enquiry',
                'website' => '',
            ])->assertStatus(200)->assertJson(['ok' => true]);

            $this->assertFileExists($tmpDir . '/enquiries.jsonl');

            // Valid newsletter submission saves to newsletter.jsonl
            $this->postJson('/newsletter/submit', [
                'mail' => 'aarav@example.com',
                'website' => '',
            ])->assertStatus(200)->assertJson(['ok' => true]);

            $this->assertFileExists($tmpDir . '/newsletter.jsonl');
        } finally {
            putenv('SATVIK_STORAGE_DIR');
            @unlink($tmpDir . '/enquiries.jsonl');
            @unlink($tmpDir . '/newsletter.jsonl');
            @rmdir($tmpDir);
        }
    }
}

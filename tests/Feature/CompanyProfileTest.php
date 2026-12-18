<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public function mainPageProvider(): array
    {
        return [
            'home' => ['/', 'Company Profile', 'Vintage spaces'],
            'about' => ['/about', 'About Us', 'The company behind'],
            'services' => ['/services', 'Our Services', 'Two ways to'],
            'projects' => ['/projects', 'Our Projects', 'Selected work,'],
            'organization' => ['/organization', 'Organization', 'The company,'],
            'contact' => ['/contact', 'Contact', 'Tell us what you'],
        ];
    }

    /**
     * @return array<string, array{0: string}>
     */
    public function allPageProvider(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/about'],
            'services' => ['/services'],
            'projects' => ['/projects'],
            'project detail' => ['/projects/project-01'],
            'organization' => ['/organization'],
            'contact' => ['/contact'],
        ];
    }

    /**
     * @dataProvider mainPageProvider
     */
    public function test_main_profile_pages_render_with_shared_layout(string $uri, string $title, string $heading): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee('<title>'.$title.' &mdash; Propshouse Indonesia</title>', false);
        $response->assertSee($heading);
        $response->assertSee('images/propshouse-logo.jpg', false);
        $response->assertSee('aria-label="Primary"', false);
        $response->assertSee('aria-label="Mobile"', false);
        $response->assertSee('aria-label="Footer"', false);
        $response->assertSee('Skip to content');
    }

    /**
     * @dataProvider allPageProvider
     */
    public function test_rendered_pages_do_not_expose_internal_setup_text_or_placeholder_brackets(string $uri): void
    {
        $html = $this->get($uri)->assertOk()->getContent();
        $withoutScripts = preg_replace('~<script\b[^>]*>.*?</script>~is', '', $html) ?? $html;
        $visibleText = html_entity_decode(strip_tags($withoutScripts), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalised = strtolower(preg_replace('~\s+~', ' ', $visibleText) ?? $visibleText);

        foreach (['placeholder', 'wireframe', 'replace via', 'image slot', 'frame 0', 'lorem ipsum', '[', ']'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $normalised, "Internal setup text \"{$forbidden}\" leaked on {$uri}");
        }
    }

    public function test_named_routes_resolve_to_the_expected_paths(): void
    {
        $expectedPaths = [
            'home' => '/',
            'about' => '/about',
            'services' => '/services',
            'projects.index' => '/projects',
            'organization' => '/organization',
            'contact' => '/contact',
        ];

        foreach ($expectedPaths as $name => $path) {
            $this->assertTrue(Route::has($name), "Missing route: {$name}");
            $this->assertSame($path, parse_url(route($name), PHP_URL_PATH) ?: '/', "Unexpected path for route: {$name}");
        }

        $this->assertSame('/projects/project-01', parse_url(route('projects.show', 'project-01'), PHP_URL_PATH));
        $this->assertContains('POST', Route::getRoutes()->getByName('contact.submit')->methods());
    }

    public function test_primary_navigation_links_to_all_six_pages(): void
    {
        $response = $this->get('/');
        $html = $response->getContent();

        foreach (['about', 'services', 'projects.index', 'organization', 'contact'] as $name) {
            $this->assertStringContainsString('href="'.route($name).'"', $html, "Navigation link missing for {$name}");
        }

        foreach (['Home', 'About', 'Services', 'Projects', 'Organization', 'Contact'] as $label) {
            $this->assertStringContainsString($label, $html);
        }
    }

    public function test_contact_page_does_not_fabricate_direct_contact_details(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertSee('Official phone, email, and address details are being finalised');
        $response->assertDontSee('mailto:', false);
        $response->assertDontSee('tel:', false);
        $response->assertDontSee('@propshouse', false);
    }

    public function test_home_highlights_use_verified_facts_only(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('id="highlights-heading"', $html);
        $this->assertStringNotContainsString('[00]', $html);
        $this->assertStringNotContainsString('clients', strtolower(strip_tags($html)));
        $this->assertStringContainsString('Company highlights.', $html);

        $start = strpos($html, 'id="highlights-heading"');
        $end = strpos($html, 'id="contact-cta-heading"');
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $this->assertGreaterThan($start, $end);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'Vintage-themed',
                'Two rental capabilities',
                'Film &amp; photography',
                'Propshouse Indonesia is based in Indonesia',
            ], false);
    }

    public function test_services_page_presents_both_capabilities_and_the_comparison(): void
    {
        $response = $this->get('/services');

        $response->assertOk();
        $response->assertSee('id="studio-rental"', false);
        $response->assertSee('id="property-rental"', false);
        $response->assertSee('Studio Rental');
        $response->assertSee('Property Rental');
        $response->assertSee('Choosing between');
        $response->assertSee('Inquire about Studio Rental');
        $response->assertSee('Inquire about Property Rental');
    }

    public function test_projects_gallery_links_to_all_project_pages(): void
    {
        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee('Project 01');
        $response->assertSee('Project 06');
        $response->assertSee('/projects/project-01', false);
        $response->assertSee('/projects/project-06', false);
        $response->assertDontSee('Category placeholders');
    }

    public function test_project_detail_page_renders_for_a_valid_slug_and_returns_404_otherwise(): void
    {
        $this->get('/projects/project-01')
            ->assertOk()
            ->assertSee('Project 01')
            ->assertSee('Project overview')
            ->assertSee('Props &amp; spaces', false)
            ->assertSee('Production notes')
            ->assertSee('/projects/project-02', false);

        $this->get('/projects/not-a-project')->assertNotFound();
    }

    public function test_organization_page_presents_the_three_areas_without_inventing_people(): void
    {
        $response = $this->get('/organization');

        $response->assertOk();
        $response->assertSee('Areas of focus');
        $response->assertSee('Company leadership');
        $response->assertSee('Studio Rental');
        $response->assertSee('Property Rental');
        $response->assertSee('Profiles and departmental structure');
        $response->assertSee('Named management profiles, team roles, and departmental contacts are being prepared for publication.');
    }

    public function test_contact_page_exposes_the_form_structure_and_preselects_the_requested_service(): void
    {
        $response = $this->get('/contact?service=property-rental');

        $response->assertOk();
        $response->assertSee('name="_token"', false);
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="phone"', false);
        $response->assertSee('name="inquiry_type"', false);
        $response->assertSee('name="message"', false);
        $response->assertSee('<option value="property-rental" selected>', false);
        $response->assertSee('Inquiry delivery is not connected yet');
    }

    public function test_contact_form_validates_and_returns_a_clear_status_without_sending(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Validation Tester',
            'email' => 'tester@example.com',
            'phone' => '',
            'inquiry_type' => 'studio-rental',
            'message' => 'This is a validation test message.',
        ]);

        $this->assertStringEndsWith('/contact#contact-form', $response->headers->get('Location'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        $this->assertStringContainsString('no message was sent', session('status'));
    }

    public function test_contact_form_rejects_invalid_submissions(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'inquiry_type' => 'unknown-type',
            'message' => '',
        ]);

        $this->assertStringEndsWith('/contact', $response->headers->get('Location'));
        $response->assertSessionHasErrors(['name', 'email', 'inquiry_type', 'message']);
    }

    public function test_required_assets_exist_and_pages_do_not_load_external_images(): void
    {
        $this->assertFileExists(public_path('images/propshouse-logo.jpg'));
        $this->assertFileExists(public_path('images/propshouse-logo-original.jpeg'));
        $this->assertFileExists(public_path('build/manifest.json'));

        foreach (['/', '/about', '/services', '/projects', '/projects/project-01', '/organization', '/contact'] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('~<img[^>]+src="https?://(?!localhost|127\.0\.0\.1)~i', $html, "External image found on {$uri}");
        }
    }

    public function test_home_sections_follow_the_required_order_and_link_the_three_business_areas(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $markers = [
            'id="hero-heading"',
            'id="intro-heading"',
            'id="capabilities-heading"',
            'id="projects-heading"',
            'id="highlights-heading"',
            'id="contact-cta-heading"',
        ];

        $previousPosition = -1;

        foreach ($markers as $marker) {
            $position = strpos($html, $marker);

            $this->assertNotFalse($position, "Missing home section marker: {$marker}");
            $this->assertGreaterThan($previousPosition, $position, "Home section out of order: {$marker}");

            $previousPosition = $position;
        }

        $this->assertStringContainsString('href="'.route('about').'"', $html);
        $this->assertStringContainsString('href="'.route('services').'#studio-rental"', $html);
        $this->assertStringContainsString('href="'.route('services').'#property-rental"', $html);
    }

    public function test_contact_inquiry_type_falls_back_to_general_for_an_unknown_or_malformed_service(): void
    {
        foreach (['/contact?service=unknown-service', '/contact?service[]=studio-rental'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('<option value="general" selected>', false)
                ->assertDontSee('<option value="studio-rental" selected>', false)
                ->assertDontSee('<option value="property-rental" selected>', false);
        }
    }
}

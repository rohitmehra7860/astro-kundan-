<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ContentImageVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_service_and_blog_links_render_existing_fallback_images(): void
    {
        $author = User::create([
            'name' => 'Image Check Author',
            'email' => 'images@example.com',
            'password' => bcrypt('password'),
        ]);

        $serviceSlugs = [
            'love-relationship-guidance',
            'marriage-compatibility',
            'kundli-matching',
            'personal-horoscope-consultation',
            'vashikaran-guidance',
            'negative-energy-guidance',
        ];

        foreach ($serviceSlugs as $slug) {
            Service::create([
                'title' => Str::headline($slug),
                'slug' => $slug,
                'description' => 'A test service.',
                'content' => '<p>Service details.</p>',
                'status' => 'published',
                'is_featured' => true,
                'author_id' => $author->id,
            ]);
        }

        $postSlugs = [
            'what-to-expect-astrology-consultation',
            'kundli-matching-compatibility-conversation',
            'thoughtful-relationship-choices',
            'ex-love-back-astrology-guide',
        ];

        foreach ($postSlugs as $slug) {
            Post::create([
                'title' => Str::headline($slug),
                'slug' => $slug,
                'content' => '<p>Article details.</p>',
                'status' => 'published',
                'author_id' => $author->id,
            ]);
        }

        Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'content' => 'Homepage.',
            'status' => 'published',
        ]);
        Page::create([
            'title' => 'Services',
            'slug' => 'services',
            'content' => 'Service listing.',
            'status' => 'published',
        ]);
        Page::create([
            'title' => 'Blog',
            'slug' => 'blog',
            'content' => 'Blog listing.',
            'status' => 'published',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('images/astrologer-hero.jpg'), false);

        $servicesListing = $this->get('/services')->assertOk();
        foreach ($serviceSlugs as $slug) {
            $path = Service::fallbackImagePathFor($slug);
            $this->assertNotNull($path, "No fallback image is configured for service {$slug}.");
            $this->assertFileExists(public_path($path));
            $servicesListing->assertSee(asset($path), false);
            $this->get(route('services.show', $slug))
                ->assertOk()
                ->assertSee(asset($path), false);
        }

        $blogListing = $this->get('/blog')->assertOk();
        foreach ($postSlugs as $slug) {
            $path = Post::fallbackImagePathFor($slug);
            $this->assertNotNull($path, "No fallback image is configured for post {$slug}.");
            $this->assertFileExists(public_path($path));
            $blogListing->assertSee(asset($path), false);
            $this->get(route('web.posts.show', $slug))
                ->assertOk()
                ->assertSee(asset($path), false);
        }

        $sitemap = $this->get('/sitemap.xml')->assertOk();
        foreach ($serviceSlugs as $slug) {
            $sitemap->assertSee(asset(Service::fallbackImagePathFor($slug)), false);
        }
        foreach ($postSlugs as $slug) {
            $sitemap->assertSee(asset(Post::fallbackImagePathFor($slug)), false);
        }
    }

    public function test_admin_service_and_post_screens_show_their_fallback_images(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::create([
            'name' => 'Image Check Admin',
            'email' => 'image-admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        foreach (['love-relationship-guidance', 'marriage-compatibility', 'kundli-matching', 'personal-horoscope-consultation', 'vashikaran-guidance', 'negative-energy-guidance'] as $slug) {
            $service = Service::create([
                'title' => Str::headline($slug),
                'slug' => $slug,
                'description' => 'A test service.',
                'content' => '<p>Service details.</p>',
                'status' => 'published',
                'author_id' => $admin->id,
            ]);
            $imageUrl = asset(Service::fallbackImagePathFor($slug));

            $this->actingAs($admin)
                ->get('/admin/services')
                ->assertOk()
                ->assertSee($imageUrl, false);
            $this->actingAs($admin)
                ->get('/admin/services/' . $service->id . '/edit')
                ->assertOk()
                ->assertSee($imageUrl, false);
        }

        foreach (['what-to-expect-astrology-consultation', 'kundli-matching-compatibility-conversation', 'thoughtful-relationship-choices', 'ex-love-back-astrology-guide'] as $slug) {
            $post = Post::create([
                'title' => Str::headline($slug),
                'slug' => $slug,
                'content' => '<p>Article details.</p>',
                'status' => 'published',
                'author_id' => $admin->id,
            ]);
            $imageUrl = asset(Post::fallbackImagePathFor($slug));

            $this->actingAs($admin)
                ->get('/admin/posts')
                ->assertOk()
                ->assertSee($imageUrl, false);
            $this->actingAs($admin)
                ->get('/admin/posts/' . $post->id . '/edit')
                ->assertOk()
                ->assertSee($imageUrl, false);
        }
    }
}

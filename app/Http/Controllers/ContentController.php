<?php

namespace App\Http\Controllers;

use App\Filament\Pages\ManagePreorderTerms;
use App\Models\Event;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\VideoReel;
use Inertia\Inertia;
use Inertia\Response;

class ContentController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('about', [
            'page' => Setting::get('page_about', []),
        ]);
    }

    public function preorderTerms(): Response
    {
        $defaults = ManagePreorderTerms::defaultSettings();
        $saved = Setting::get('page_preorder_terms', []);
        $page = array_merge($defaults, is_array($saved) ? $saved : []);

        if (($page['is_active'] ?? true) === false) {
            abort(404);
        }

        return Inertia::render('preorder-terms', [
            'page' => $page,
        ]);
    }

    public function wholesale(): Response
    {
        return Inertia::render('wholesale', [
            'page' => Setting::get('page_wholesale', []),
        ]);
    }

    public function roasting(): Response
    {
        return Inertia::render('roasting', [
            'page' => Setting::get('page_roasting', []),
        ]);
    }

    public function machineService(): Response
    {
        return Inertia::render('machine-service', [
            'page' => Setting::get('page_machine_service', []),
        ]);
    }

    public function baristaTraining(): Response
    {
        return Inertia::render('barista-training', [
            'page' => Setting::get('page_barista_training', []),
        ]);
    }

    public function visit(): Response
    {
        return Inertia::render('visit', [
            'page' => Setting::get('page_visit', []),
        ]);
    }

    public function customVisit(string $slug): Response
    {
        $customPages = Setting::get('custom_visit_pages', []);
        $cleanSlug = trim(strtolower($slug), '/');

        $page = collect($customPages)->first(function ($item) use ($cleanSlug) {
            $itemSlug = trim(strtolower($item['slug'] ?? ''), '/');

            return $itemSlug === $cleanSlug && ($item['is_active'] ?? true);
        });

        if (! $page) {
            abort(404);
        }

        return Inertia::render('visit', [
            'page' => $page,
        ]);
    }

    public function blog(): Response
    {
        $pageBlog = Setting::get('page_blog', []);
        $perPage = ! empty($pageBlog['posts_per_page']) ? (int) $pageBlog['posts_per_page'] : 9;
        $posts = Post::articles()->published()->latest('published_at')->paginate($perPage);

        return Inertia::render('blog/index', [
            'posts' => $posts,
            'page' => $pageBlog,
        ]);
    }

    public function blogDetail(string $slug): Response
    {
        $post = Post::articles()->published()->where('slug', $slug)->firstOrFail();
        $relatedPosts = Post::articles()->published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get();

        return Inertia::render('blog/show', [
            'post' => $post,
            'contentHtml' => $post->renderContentHtml(),
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function events(): Response
    {
        $upcoming = Event::upcoming()->get();
        $past = Event::where('starts_at', '<', now())
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '<', now());
            })
            ->latest('starts_at')
            ->take(6)
            ->get();

        return Inertia::render('events/index', [
            'upcoming' => $upcoming,
            'past' => $past,
            'page' => Setting::get('page_events', []),
        ]);
    }

    public function reels(): Response
    {
        return Inertia::render('reels/index', [
            'reels' => VideoReel::active()->ordered()->get(),
        ]);
    }

    public function legal(string $type = 'privacy'): Response
    {
        $titles = [
            'privacy' => 'Kebijakan Privasi / Privacy Policy',
            'terms' => 'Syarat & Ketentuan / Terms & Conditions',
            'refund' => 'Kebijakan Pengembalian & Garansi Kesegaran',
        ];

        return Inertia::render('legal', [
            'type' => $type,
            'title' => $titles[$type] ?? 'Informasi Legal',
        ]);
    }
}

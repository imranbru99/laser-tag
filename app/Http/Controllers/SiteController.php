<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Pulseforge will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'open-play-session' => [
                'title' => 'Open Play Session',
                'summary' => 'Timed arena sessions with scored packs and briefing.',
                'body' => 'Pulseforge assigns arenas by capacity and keeps pack battery status on the session record.',
                'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-arena-buyout' => [
                'title' => 'Private Arena Buyout',
                'summary' => 'Exclusive arena time for teams or family groups.',
                'body' => 'Buyouts lock the arena block so rival parties cannot spill into your window.',
                'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80',
            ],
            'birthday-package' => [
                'title' => 'Birthday Package',
                'summary' => 'Party room, cake table, and arena games in one booking.',
                'body' => 'Birthday packages invoice room time, packs, and add-ons without clipboard math.',
                'image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-team-build' => [
                'title' => 'Corporate Team Build',
                'summary' => 'Facilitated rounds with scoreboards for office teams.',
                'body' => 'Corporate builds include briefing scripts and post-game score exports for HR.',
                'image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1600&q=80',
            ],
            'league-night' => [
                'title' => 'League Night',
                'summary' => 'Standing teams, ranked matches, and season invoices.',
                'body' => 'League nights track standings and dues on the same customer record.',
                'image' => 'https://images.unsplash.com/photo-1538481199705-c710c4ea71b8?auto=format&fit=crop&w=1600&q=80',
            ],
            'gear-rental-add-on' => [
                'title' => 'Gear Rental Add-On',
                'summary' => 'Extra packs, vests, and glow accessories for larger groups.',
                'body' => 'Gear add-ons pull from inventory so stockouts show before check-in.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

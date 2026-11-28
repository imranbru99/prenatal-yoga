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

        return back()->with('success', 'Thanks! Bloomcoil will follow up within one business day.');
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
            'group-prenatal-class' => [
                'title' => 'Group Prenatal Class',
                'summary' => 'Drop-in and pack-based prenatal group classes with prop support.',
                'body' => 'Bloomcoil sequences for trimester comfort, heat awareness, and pelvic floor cues without overpromising medical outcomes.',
                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-prenatal-session' => [
                'title' => 'Private Prenatal Session',
                'summary' => 'One-to-one sessions tailored to mobility limits and due-date timing.',
                'body' => 'Privates document modifications so returning students do not restart from scratch each week.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'partner-breath-workshop' => [
                'title' => 'Partner Breath Workshop',
                'summary' => 'Weekend workshops for partners to practice comfort and breath cues.',
                'body' => 'Workshops produce a short cue card partners can reopen during labor.',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80',
            ],
            'restorative-prenatal' => [
                'title' => 'Restorative Prenatal Flow',
                'summary' => 'Slower restorative classes focused on rest positions and nervous-system downshifts.',
                'body' => 'Ideal for later trimesters when strength flows feel too demanding.',
                'image' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=80',
            ],
            'gentle-return-class' => [
                'title' => 'Gentle Postpartum Return',
                'summary' => 'Postpartum-friendly gentle classes after medical clearance.',
                'body' => 'Return classes emphasize gradual load and rest — not aggressive comebacks.',
                'image' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=1600&q=80',
            ],
            'studio-rental' => [
                'title' => 'Studio Rental for Educators',
                'summary' => 'Hourly studio rental for birth educators and small prenatal groups.',
                'body' => 'Rentals include prop inventory notes and cleanup checklists tracked in ERP.',
                'image' => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

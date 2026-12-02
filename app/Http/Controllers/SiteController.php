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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Menu Manager',
                'category' => 'Restaurant',
                'blurb' => 'Dish, Course, Menu price, Prep minutes, Table, Balance',
                'body' => 'Fableworks records Menu Manager for Menu Manager in Busan.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Menu Manager',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, House account, City, Opened',
                'body' => 'Fableworks records Accounts · Menu Manager for Menu Manager in Busan.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Fableworks',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Issued, Method, Receipt sent, Late fee, Approved',
                'body' => 'Fableworks records Money · Fableworks for Menu Manager in Busan.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Busan',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hourly rate, Phone, Hours this week, Station, Review',
                'body' => 'Fableworks records Crew · Busan for Menu Manager in Busan.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Menu Manager',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Pack quantity, Lead days, Next delivery, Minimum order, Currency',
                'body' => 'Fableworks records Suppliers · Menu Manager for Menu Manager in Busan.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Fableworks',
                'category' => 'Restaurant',
                'blurb' => 'Entry, Owner, Closed, Severity, Witness, Visible to the team',
                'body' => 'Fableworks records Diary · Fableworks for Menu Manager in Busan.',
                'image' => '',
            ],
        ];
    }
}

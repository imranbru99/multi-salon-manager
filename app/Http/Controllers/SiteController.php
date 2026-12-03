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
                'title' => 'Multi Salon Manager',
                'category' => 'Salon and wellness',
                'blurb' => 'Service, Stylist, Retail added, Owner, Due, External reference',
                'body' => 'Quarryfield records Multi Salon Manager for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Multi Salon Manager',
                'category' => 'Salon and wellness',
                'blurb' => 'Account, Contact, Opened, Due, Priority, Window start',
                'body' => 'Quarryfield records Accounts · Multi Salon Manager for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Quarryfield',
                'category' => 'Salon and wellness',
                'blurb' => 'Payer, Due, Paid, Method, Chase on, Late fee',
                'body' => 'Quarryfield records Money · Quarryfield for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Karachi',
                'category' => 'Salon and wellness',
                'blurb' => 'Role title, Hourly rate, Station, Skill, Overtime ok, Crew note',
                'body' => 'Quarryfield records Crew · Karachi for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Multi Salon Manager',
                'category' => 'Salon and wellness',
                'blurb' => 'Item, Last cost, Lead days, Supplier contact, Minimum order, Supply note',
                'body' => 'Quarryfield records Suppliers · Multi Salon Manager for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Quarryfield',
                'category' => 'Salon and wellness',
                'blurb' => 'Location, Closed, Minutes, Visible to the team, Extra note, Happened',
                'body' => 'Quarryfield records Diary · Quarryfield for Multi Salon Manager in Karachi.',
                'image' => '',
            ],
        ];
    }
}

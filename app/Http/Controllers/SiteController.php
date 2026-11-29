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

        return back()->with('success', 'Thanks! Clearaxis will follow up within one business day.');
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
            'workplace-urine-screen' => [
                'title' => 'Workplace Urine Screen',
                'summary' => 'Point-of-care and lab urine screens with custody forms.',
                'body' => 'Clearaxis logs collector notes on the case job.',
                'image' => 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1600&q=80',
            ],
            'oral-fluid-program' => [
                'title' => 'Oral-Fluid Program',
                'summary' => 'Oral-fluid workplace programs with observed collections.',
                'body' => 'Oral-fluid jobs attach kit lots and observation windows.',
                'image' => 'https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80',
            ],
            'confirmatory-lcms' => [
                'title' => 'Confirmatory LC-MS',
                'summary' => 'Confirmation testing after non-negative screens.',
                'body' => 'Confirmatory cases schedule LC-MS runs beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80',
            ],
            'chain-of-custody-collection' => [
                'title' => 'Chain-of-Custody Collection',
                'summary' => 'Documented collections for regulated programs.',
                'body' => 'Custody visits barcode forms and seal numbers.',
                'image' => 'https://images.unsplash.com/photo-1467043237213-65f2da53396f?auto=format&fit=crop&w=1600&q=80',
            ],
            'mro-result-review' => [
                'title' => 'MRO Result Review',
                'summary' => 'Medical review officer pathways for final results.',
                'body' => 'MRO slots publish review windows on the employer file.',
                'image' => 'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?auto=format&fit=crop&w=1600&q=80',
            ],
            'random-pool-scheduling' => [
                'title' => 'Random-Pool Scheduling',
                'summary' => 'Random selection boards for ongoing workplace programs.',
                'body' => 'Random pools attach selection logs and notification ETAs.',
                'image' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

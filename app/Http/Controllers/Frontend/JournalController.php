<?php

namespace App\Http\Controllers\Frontend;

use App\Models\JournalPost;
use Illuminate\View\View;

class JournalController extends SiteController
{
    public function index(): View
    {
        $posts = JournalPost::orderByDesc('featured')->published()->paginate(10);
        abort_if($posts->currentPage() > $posts->lastPage(), 404);

        return view('pages.journal', [...$this->shared('journal.index'), 'posts' => $posts]);
    }

    public function show(string $slug): View
    {
        $post = JournalPost::published()->where('slug', $slug)->firstOrFail();

        return view('pages.article', [...$this->shared('journal.show', $post), 'post' => $post]);
    }
}

@extends('layouts.app')
@section('wf_page','6af2e61b3b32100a4eb857e2')
@section('page_header')
<header class="page-header">
    <div class="container">
        <div class="ph-stack">
            <div class="breadcrumb">
                <div class="tag-dot tag-dot-lime"></div>
                <a href="{{ route('home') }}" class="breadcrumb-link">Home</a>
                <div>/</div>
                <div class="breadcrumb-current">Journal</div>
            </div>
            <div class="ph-row">
                <h1 class="ph-title">{{ $site['journal_heading'] }}<br>{{ $site['journal_accent'] }}</h1>
                <p class="ph-desc">{{ $seo['description'] }}</p>
            </div>
        </div>
    </div>
</header>
@endsection
@section('content')
<section id="insights" class="section">
  <div class="container">
    <div class="journal-stack">
      @if ($posts->isEmpty())
        <p>No articles have been published yet.</p>
      @endif
      @php($featured = $posts->onFirstPage() && $posts->first()?->featured ? $posts->first() : null)
      @if ($featured)
        <a href="{{ route('journal.show',$featured->slug) }}" class="featured-post w-inline-block">
            <div class="featured-media">
                <img src="{{ $featured->mediaUrl('cover') }}" alt="{{ $featured->alt ?: $featured->title }}" class="media-cover">
                <div class="featured-label">Featured</div>
            </div>
            <div class="featured-text">
                <div class="blog-meta">
                    <div class="post-cat">{{ $featured->category }}</div>
                    <div>{{ $featured->published_at->format('F j, Y') }}</div>
                    <div class="blog-read">{{ $featured->readingTime() }} min</div>
                </div>
                <h2 class="featured-title">{{ $featured->title }}</h2>
                <p class="featured-summary">{{ $featured->summary() }}</p>
                <div class="featured-author">
                    @if ($featured->avatar)
                        <img src="{{ $featured->mediaUrl('avatar') }}" alt="" class="meta-avatar">
                    @endif
                    <div class="author-meta">
                        <div class="text-h4">{{ $featured->author }}</div>
                        <div class="text-small">{{ $featured->role }}</div>
                    </div>
                </div>
                <div class="button-primary">Read article</div>
            </div>
        </a>
      @endif
      <div class="journal-grid" role="list">
        @foreach ($posts as $post)
            @continue($post === $featured)
            @include('partials.post-card')
        @endforeach
      </div>
      @if ($posts->hasPages())
        <nav class="journal-pagination" aria-label="Journal pages">
          @if (!$posts->onFirstPage())
            <a href="{{ $posts->previousPageUrl() }}" rel="prev">Previous</a>
          @endif
          <span>{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>
          @if ($posts->hasMorePages())
            <a href="{{ $posts->nextPageUrl() }}" rel="next">Next</a>
          @endif
        </nav>
      @endif
    </div>
  </div>
</section>
@endsection

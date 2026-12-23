@extends('layouts.app')
@section('wf_page','6af22822d27d5d558b7558ef')
@section('content')
<header class="article-header">
  <div class="container">
    <div class="article-head">
      <div class="breadcrumb is-paper">
        <div class="tag-dot tag-dot-lime"></div>
        <a href="{{ route('journal.index') }}" class="breadcrumb-link">Journal</a>
        <div>/</div>
        <div class="breadcrumb-current">{{ $post->category }}</div>
      </div>
      <h1 class="article-title">{{ $post->title }}</h1>
      <div class="article-meta">
        <div class="meta-author">
          @if ($post->avatar)
            <img src="{{ $post->mediaUrl('avatar') }}" alt="" class="meta-avatar">
          @endif
          <div>
            <div class="card-title">{{ $post->author }}</div>
            <div class="founder-role">{{ $post->role }}</div>
          </div>
        </div>
        <div class="meta-divider"></div>
        <div>{{ $post->published_at->format('F j, Y') }}</div>
        <div class="meta-divider"></div>
        <div class="meta-read">
          <img src="{{ asset('assets/images/icon-clock.svg') }}" alt="" width="14" height="14" class="icon-small">
          <div>{{ $post->readingTime() }} min read</div>
        </div>
      </div>
    </div>
  </div>
</header>
<div class="container">
  <div class="article-cover">
    <img src="{{ $post->mediaUrl('cover') }}" alt="{{ $post->alt ?: $post->title }}" class="media-cover">
  </div>
</div>
<section class="article-body">
  <div class="container">
    <div class="article-row">
      <aside class="toc">
        <div class="share-row">
          <div>Share</div>
          <a aria-label="Share on LinkedIn" class="share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($seo['canonical']) }}">in</a>
          <a aria-label="Share on X" class="share-btn" href="https://x.com/intent/tweet?url={{ urlencode($seo['canonical']) }}">X</a>
          <a aria-label="Share by email" class="share-btn" href="mailto:?subject={{ rawurlencode($post->title) }}&amp;body={{ rawurlencode($seo['canonical']) }}">✉</a>
        </div>
      </aside>
      <article class="article-main">
        <div class="post-rich w-richtext">{!! Str::sanitizeHtml($post->body) !!}</div>
        <a class="button-primary" href="{{ route('journal.index') }}">Back to journal</a>
      </article>
    </div>
  </div>
</section>
@endsection

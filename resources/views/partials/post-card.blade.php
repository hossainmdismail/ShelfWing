<div role="listitem" class="blog-item w-dyn-item">
  <a href="{{ route('journal.show',$post->slug) }}" class="blog-card w-inline-block">
    <div class="blog-media">
      <img src="{{ $post->mediaUrl('cover') }}" loading="lazy" alt="{{ $post->alt ?: $post->title }}" class="media-cover">
      <div class="blog-cat">{{ $post->category }}</div>
    </div>
    <div class="blog-body">
      <div class="blog-meta">
        <div>{{ $post->published_at->format('M j, Y') }}</div>
        <div class="blog-read">
          <img src="{{ asset('assets/images/icon-clock.svg') }}" loading="lazy" width="14" height="14" alt="Clock icon showing the time as 2:30 with a round border." class="icon-14"/>
          <div>{{ $post->readingTime() }} min</div>
        </div>
      </div>
      <h3 class="blog-title">{{ $post->title }}</h3>
    </div>
    <div class="show-footer">
      <div class="link-label is-dark">Read article</div>
      <div class="arrow-button is-outline">
        <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
      </div>
    </div>
  </a>
</div>

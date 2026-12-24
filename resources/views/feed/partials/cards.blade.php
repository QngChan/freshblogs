@foreach ($posts as $post)
    <article class="fb-post-card">
        <span class="fb-feed-index">{{ str_pad((string) $post->id, 2, '0', STR_PAD_LEFT) }}</span>
        <span>
            <span class="fb-card-kicker">{{ $post->author->name }} · {{ $post->published_at?->diffForHumans() }}</span>
            <h3><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
            <p>{{ $post->excerpt }}</p>
            <span class="fb-post-card-meta"><span>{{ $post->read_time_minutes }} dk okuma</span><span>{{ $post->comments_count }} yorum</span><span>{{ $post->reactions_count }} beğeni</span>@foreach ($post->categories->take(2) as $category)<span>#{{ $category->name }}</span>@endforeach</span>
        </span>
        <a href="{{ route('posts.show', $post) }}" class="fb-card-arrow" aria-label="{{ $post->title }} yazısını oku">↗</a>
    </article>
@endforeach

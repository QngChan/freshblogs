@foreach ($posts as $post)
    <article class="fb-post-card">
        
        <div class="min-w-0">
            <span class="fb-card-kicker"><a href="{{ route('authors.show', $post->author) }}">{{ $post->author->name }}</a>, {{ $post->published_at?->diffForHumans() }}</span>
            <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <p>{{ $post->excerpt }}</p>
            <span class="fb-post-card-meta">
                <span>{{ $post->read_time_minutes }} dk okuma</span><span>{{ $post->comments_count }} yorum</span><span>{{ $post->reactions_count }} beğeni</span>
                @foreach ($post->categories->take(2) as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}">{{ $category->name }}</a>@endforeach
                @foreach ($post->tags->take(3) as $tag)<a href="{{ route('feed', ['tag' => $tag->slug]) }}">#{{ $tag->name }}</a>@endforeach
            </span>
        </div>
    </article>
@endforeach

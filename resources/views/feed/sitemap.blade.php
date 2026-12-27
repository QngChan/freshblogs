@php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['home', 'feed', 'archive', 'about'] as $page)
    <url><loc>{{ route($page) }}</loc></url>
@endforeach
@foreach ($categories as $category)
    <url><loc>{{ route('feed', ['category' => $category->slug]) }}</loc></url>
@endforeach
@foreach ($posts as $post)
    <url><loc>{{ route('posts.show', $post) }}</loc><lastmod>{{ $post->updated_at?->toAtomString() }}</lastmod></url>
@endforeach
</urlset>

@php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; @endphp
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
<channel>
    <title>{{ \App\Models\SiteSetting::value('site_name') ?: 'Fresh Blogs' }}</title>
    <link>{{ route('home') }}</link>
    <atom:link href="{{ route('rss') }}" rel="self" type="application/rss+xml"/>
    <description>{{ \App\Models\SiteSetting::value('site_tagline') ?: 'Fresh Blogs teknoloji, tasarım ve üretkenlik yazıları' }}</description>
    <language>tr-TR</language>
@foreach ($posts as $post)
    <item>
        <title>{{ $post->title }}</title>
        <link>{{ route('posts.show', $post) }}</link>
        <guid isPermaLink="true">{{ route('posts.show', $post) }}</guid>
        <pubDate>{{ $post->published_at?->toRfc2822String() }}</pubDate>
        <dc:creator>{{ $post->author->name }}</dc:creator>
        <description>{{ $post->excerpt ?: $post->seoDescription() }}</description>
    </item>
@endforeach
</channel>
</rss>

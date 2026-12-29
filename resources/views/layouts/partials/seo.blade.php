@php
    $siteName = \App\Models\SiteSetting::value('site_name') ?: 'Fresh Blogs';
    $defaultDescription = \App\Models\SiteSetting::value('meta_description') ?: 'Teknoloji, tasarım ve üretkenlik üzerine yazıların yayınlandığı, herkesin yazabildiği açık blog.';
    $defaultImage = \App\Models\SiteSetting::value('og_image_path');
    $defaultImage = $defaultImage ? url(\Illuminate\Support\Facades\Storage::disk('public')->url($defaultImage)) : asset('images/og-varsayilan.png');
@endphp
<title>@yield('title', $siteName)</title>
<meta name="description" content="@yield('description', $defaultDescription)">
<meta name="robots" content="@yield('robots', 'index,follow')">
<link rel="canonical" href="@yield('canonical', url()->current())">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="tr_TR">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="@yield('title', $siteName)">
<meta property="og:description" content="@yield('description', $defaultDescription)">
<meta property="og:url" content="@yield('canonical', url()->current())">
<meta property="og:image" content="@yield('og_image', $defaultImage)">
<meta name="twitter:card" content="summary_large_image">
<link rel="alternate" type="application/rss+xml" title="{{ $siteName }} RSS" href="{{ route('rss') }}">
@include('layouts.partials.icons')
@stack('head')

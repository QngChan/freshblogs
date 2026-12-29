@php
    $brandLogo = \App\Models\SiteSetting::value('logo_path');
    $brandName = \App\Models\SiteSetting::value('site_name') ?: 'Fresh Blogs';
@endphp
<img class="fb-brand-logo" src="{{ $brandLogo ? \Illuminate\Support\Facades\Storage::disk('public')->url($brandLogo) : asset('logo.svg') }}" alt="" width="28" height="28"><span>{{ $brandName }}</span>

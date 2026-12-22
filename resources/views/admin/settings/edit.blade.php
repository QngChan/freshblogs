@extends('layouts.admin')

@section('title', 'Site ayarları · Fresh Blogs')

@section('content')
<div><p class="text-sm font-medium text-[#0b6e4f]">Yönetici ayarları</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Site ayarları</h1></div>
<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 max-w-2xl space-y-5 rounded-3xl border border-black/10 bg-white p-6 sm:p-8">@csrf @method('PUT')
    <div><label for="site_name" class="text-sm font-semibold">Site adı</label><input id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="mt-2 min-h-12 w-full rounded-2xl border border-black/10 px-4 outline-none focus:border-[#0b6e4f]">@error('site_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div><label for="site_tagline" class="text-sm font-semibold">Kısa açıklama</label><input id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" required class="mt-2 min-h-12 w-full rounded-2xl border border-black/10 px-4 outline-none focus:border-[#0b6e4f]">@error('site_tagline')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <label class="flex items-start gap-3 rounded-2xl bg-[#f5f5f7] p-4"><input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $settings['maintenance_mode'])) class="mt-1 size-4 accent-[#0b6e4f]"><span><span class="block text-sm font-semibold">Bakım modunu aç</span><span class="mt-1 block text-sm text-[#6e6e73]">Ziyaretçiler bakım ekranını görür. Yönetim ve giriş ekranları açık kalır.</span></span></label>
    <button class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">Ayarları kaydet</button>
</form>
@endsection

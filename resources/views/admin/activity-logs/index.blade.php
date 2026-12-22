@extends('layouts.admin')

@section('title', 'Etkinlik günlüğü · Fresh Blogs')

@section('content')
<div><p class="text-sm font-medium text-[#0b6e4f]">Denetim izi</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Etkinlik günlüğü</h1></div><div class="mt-8 overflow-hidden rounded-3xl border border-black/10 bg-white"><div class="divide-y divide-black/10">@forelse ($logs as $log)<div class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-semibold">{{ $log->description }}</p><p class="mt-1 text-xs text-[#6e6e73]">{{ $log->user?->name ?? 'Sistem' }} · {{ $log->action }} · {{ $log->ip_address ?? 'IP yok' }}</p></div><time class="text-sm text-[#6e6e73]">{{ $log->created_at->format('d.m.Y H:i') }}</time></div>@empty<p class="p-6 text-sm text-[#6e6e73]">Henüz etkinlik kaydı yok.</p>@endforelse</div><div class="p-5">{{ $logs->links() }}</div></div>
@endsection

@extends('layouts.admin')

@section('title', 'Hata kayıtları · Fresh Blogs')

@section('content')
<div><p class="text-sm font-medium text-[#0b6e4f]">Sistem sağlığı</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Hata kayıtları</h1></div><div class="mt-8 grid gap-4 sm:grid-cols-2"><div class="rounded-3xl border border-black/10 bg-white p-5"><p class="text-sm text-[#6e6e73]">Toplam kayıt</p><p class="mt-2 text-3xl font-semibold">{{ number_format($totalCount, 0, ',', '.') }}</p></div><div class="rounded-3xl border border-black/10 bg-white p-5"><p class="text-sm text-[#6e6e73]">Bugünkü kayıt</p><p class="mt-2 text-3xl font-semibold">{{ number_format($todayCount, 0, ',', '.') }}</p></div></div><div class="mt-6 divide-y divide-black/10 rounded-3xl border border-black/10 bg-white">@forelse ($logs as $log)<a href="{{ route('admin.logs.show', $log) }}" class="block p-5 hover:bg-black/[0.02]"><div class="flex flex-wrap justify-between gap-3"><div><p class="font-semibold">{{ $log->message }}</p><p class="mt-1 text-xs text-[#6e6e73]">{{ $log->exception }} · {{ $log->route_name ?: 'route yok' }} · {{ $log->status }}</p></div><time class="text-sm text-[#6e6e73]">{{ $log->created_at?->format('d.m.Y H:i') }}</time></div></a>@empty<p class="p-6 text-sm text-[#6e6e73]">Henüz hata kaydı yok.</p>@endforelse<div class="p-5">{{ $logs->links() }}</div></div>
@endsection

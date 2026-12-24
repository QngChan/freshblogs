@if ($poll)
    <section class="fb-panel mt-8" aria-label="Yazı içi anket">
        <span class="fb-mono-label">Okur sinyali / Anket</span>
        <h2 class="mt-3 text-xl font-normal tracking-[-.04em]">{{ $poll->question }}</h2>
        <form method="POST" action="{{ route('polls.vote', $poll) }}" class="mt-4 grid gap-2">
            @csrf
            @foreach ($poll->options as $option)
                <label class="flex min-h-12 items-center justify-between gap-3 border border-[var(--fb-line)] px-3 py-2 text-sm transition hover:border-[var(--fb-ink)]"><span class="flex items-center gap-3"><input type="radio" name="poll_option_id" value="{{ $option->id }}" @checked($pollVoteOptionId === $option->id) class="accent-[var(--fb-signal-ink)]">{{ $option->label }}</span><span class="font-mono text-[10px] text-[var(--fb-muted)]">{{ $option->votes }} oy</span></label>
            @endforeach
            <button type="submit" class="fb-button fb-button-primary mt-2 w-fit">Oyumu kaydet ↗</button>
        </form>
    </section>
@endif

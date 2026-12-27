@if ($poll)
    @php($totalVotes = $poll->options->sum('votes'))
    <section id="anket" class="fb-panel fb-poll" aria-label="Yazı içi anket">
        <h2>{{ $poll->question }}</h2><p class="fb-page-count">Anket · {{ $totalVotes }} oy</p>
        <form method="POST" action="{{ route('polls.vote', $poll) }}">
            @csrf
            @foreach ($poll->options as $option)
                @php($percent = $totalVotes === 0 ? 0 : (int) round($option->votes / $totalVotes * 100))
                <label class="fb-poll-option" style="--vote: {{ $percent }}%"><span><input type="radio" name="poll_option_id" value="{{ $option->id }}" required @checked($pollVoteOptionId === $option->id) @disabled(! $canVote)>{{ $option->label }}</span><small>%{{ $percent }} · {{ $option->votes }} oy</small></label>
            @endforeach
            @error('poll_option_id')<p class="fb-form-error">{{ $message }}</p>@enderror
            @if ($canVote)
                <button type="submit" class="fb-button fb-button-primary">{{ $pollVoteOptionId === null ? 'Oyumu kaydet' : 'Oyumu değiştir' }}</button>
            @elseif (auth()->guest())
                <a href="{{ route('login') }}" class="fb-button">Oy vermek için giriş yap</a>
            @endif
        </form>
    </section>
@endif

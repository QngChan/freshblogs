<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function vote(Request $request, Poll $poll): RedirectResponse
    {
        abort_unless($poll->post->isPublished(), 404);
        $validated = $request->validate(['poll_option_id' => ['required', 'integer']]);
        $option = $poll->options()->whereKey($validated['poll_option_id'])->firstOrFail();
        $oldVote = PollVote::query()->where('poll_id', $poll->id)->where('user_id', $request->user()->id)->first();

        DB::transaction(function () use ($poll, $option, $request, $oldVote): void {
            if ($oldVote !== null && $oldVote->poll_option_id !== $option->id) {
                PollOption::query()->whereKey($oldVote->poll_option_id)->decrement('votes');
            }
            if ($oldVote?->poll_option_id !== $option->id) {
                $option->increment('votes');
                PollVote::query()->updateOrCreate(['poll_id' => $poll->id, 'user_id' => $request->user()->id], ['poll_option_id' => $option->id]);
            }
        });

        return back()->withFragment('anket')->with('success', 'Anket oyun kaydedildi.');
    }
}

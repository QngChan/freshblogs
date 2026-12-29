<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Kendini takip edemezsin.');

        $follow = Follow::query()->where('user_id', $request->user()->id)->where('followed_user_id', $user->id)->first();

        if ($follow !== null) {
            $follow->delete();
        } else {
            Follow::query()->create(['user_id' => $request->user()->id, 'followed_user_id' => $user->id]);
        }

        return back();
    }
}

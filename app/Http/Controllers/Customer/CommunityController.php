<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Community\Models\CommunityPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CommunityController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()?->id;

        $followingIds = $userId
            ? DB::table('user_follows')->where('follower_id', $userId)->pluck('following_id')->all()
            : [];

        $posts = CommunityPost::with('user:id,name,membership_tier')
            ->latest()
            ->get()
            ->map(function (CommunityPost $post) use ($followingIds) {
                return [
                    'id' => $post->id,
                    'campaign' => $post->campaign,
                    'title' => $post->title,
                    'body' => $post->body,
                    'user' => $post->user,
                    'is_following' => in_array($post->user_id, $followingIds, true),
                ];
            });

        $polls = DB::table('parliament_polls')->where('is_active', true)->get()->map(function ($poll) use ($userId) {
            $options = json_decode($poll->options, true) ?: [];
            $counts = DB::table('parliament_poll_votes')
                ->where('parliament_poll_id', $poll->id)
                ->selectRaw('option_index, COUNT(*) as cnt')
                ->groupBy('option_index')
                ->pluck('cnt', 'option_index')
                ->all();

            $userVote = $userId
                ? DB::table('parliament_poll_votes')->where('parliament_poll_id', $poll->id)->where('user_id', $userId)->value('option_index')
                : null;

            return [
                'id' => $poll->id,
                'question' => $poll->question,
                'topic' => $poll->topic,
                'options' => $options,
                'counts' => $counts,
                'total_votes' => array_sum($counts),
                'user_vote' => $userVote,
            ];
        });

        return Inertia::render('Community', [
            'posts' => $posts,
            'polls' => $polls,
            'campaigns' => [
                'My LTJ Look',
                'Design the Next 45',
                'Campus Fashion League',
                'My City, My Fashion',
                'Fashion Without Borders',
                'Fashion for Humanity',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'campaign' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $data['user_id'] = $request->user()->id;
        CommunityPost::create($data);

        return back()->with('success', 'Your story has been shared with the LTJ Community!');
    }

    public function follow(Request $request, User $user): RedirectResponse
    {
        $followerId = $request->user()->id;
        if ($followerId === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        $exists = DB::table('user_follows')
            ->where('follower_id', $followerId)
            ->where('following_id', $user->id)
            ->exists();

        if ($exists) {
            DB::table('user_follows')
                ->where('follower_id', $followerId)
                ->where('following_id', $user->id)
                ->delete();

            return back()->with('success', "Unfollowed {$user->name}.");
        }

        DB::table('user_follows')->insert([
            'follower_id' => $followerId,
            'following_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Now following {$user->name}!");
    }

    public function votePoll(Request $request, int $poll): RedirectResponse
    {
        $data = $request->validate([
            'option_index' => ['required', 'integer', 'min:0'],
        ]);

        DB::table('parliament_poll_votes')->updateOrInsert(
            ['parliament_poll_id' => $poll, 'user_id' => $request->user()->id],
            ['option_index' => $data['option_index'], 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('success', 'Your Fashion Parliament vote has been recorded!');
    }
}

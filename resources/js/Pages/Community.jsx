import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { MessageSquare, Sparkles, Send, UserPlus, UserCheck, Vote } from 'lucide-react';

export default function Community({ posts = [], polls = [], campaigns = [] }) {
    const { auth } = usePage().props;
    const [campaign, setCampaign] = useState(campaigns[0] || 'My LTJ Look');
    const [title, setTitle] = useState('');
    const [body, setBody] = useState('');

    const submit = (e) => {
        e.preventDefault();
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        router.post('/community', { campaign, title, body }, {
            preserveScroll: true,
            onSuccess: () => {
                setTitle('');
                setBody('');
            },
        });
    };

    const toggleFollow = (userId) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        router.post(`/community/follow/${userId}`, {}, { preserveScroll: true });
    };

    const votePoll = (pollId, optionIndex) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        router.post(`/community/polls/${pollId}/vote`, { option_index: optionIndex }, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="LTJ Community" />

            <div className="max-w-5xl mx-auto px-6 py-16 space-y-12">
                <div>
                    <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E] flex items-center gap-2">
                        <Sparkles className="w-3.5 h-3.5" /> Your Fashion. Your Voice. Your Choice.
                    </span>
                    <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">LTJ Community & Fashion Parliament</h1>
                </div>

                {/* Fashion Parliament Advisory Polls */}
                {polls.length > 0 && (
                    <section className="space-y-4">
                        <h2 className="font-serif text-2xl text-[#F6F2EB] flex items-center gap-2">
                            <Vote className="w-5 h-5 text-[#C8A96E]" /> Fashion Parliament Polls
                        </h2>
                        <div className="grid md:grid-cols-2 gap-5">
                            {polls.map((poll) => (
                                <div key={poll.id} className="rounded-2xl border border-[#C8A96E]/30 bg-white/[0.02] p-6 space-y-4">
                                    <div>
                                        <span className="text-[10px] uppercase tracking-wider text-[#C8A96E]">{poll.topic}</span>
                                        <h3 className="text-base font-medium text-[#F6F2EB] mt-1">{poll.question}</h3>
                                    </div>
                                    <div className="space-y-2.5">
                                        {poll.options.map((opt, idx) => {
                                            const count = Number(poll.counts?.[idx] || 0);
                                            const pct = poll.total_votes > 0 ? Math.round((count / poll.total_votes) * 100) : 0;
                                            const selected = poll.user_vote === idx;
                                            return (
                                                <button
                                                    key={idx}
                                                    type="button"
                                                    onClick={() => votePoll(poll.id, idx)}
                                                    className={`w-full text-left rounded-xl border p-3 transition cursor-pointer ${
                                                        selected ? 'border-[#C8A96E] bg-[#C8A96E]/10' : 'border-white/10 hover:border-white/25'
                                                    }`}
                                                >
                                                    <div className="flex justify-between text-xs mb-1.5">
                                                        <span className="text-[#F6F2EB]">{opt}</span>
                                                        <span className="text-[#C8A96E] font-mono">{pct}% ({count})</span>
                                                    </div>
                                                    <div className="h-1.5 rounded-full bg-white/10 overflow-hidden">
                                                        <div className="h-full bg-[#C8A96E]" style={{ width: `${pct}%` }} />
                                                    </div>
                                                </button>
                                            );
                                        })}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </section>
                )}

                {/* Post Composer */}
                <form onSubmit={submit} className="rounded-2xl border border-[#C8A96E]/30 bg-white/[0.02] p-6 space-y-4">
                    <div className="grid md:grid-cols-2 gap-4">
                        <select
                            value={campaign}
                            onChange={(e) => setCampaign(e.target.value)}
                            className="rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-white"
                        >
                            {campaigns.map((c) => <option key={c} value={c}>{c}</option>)}
                        </select>
                        <input
                            type="text"
                            value={title}
                            onChange={(e) => setTitle(e.target.value)}
                            placeholder="Post title..."
                            className="rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-white"
                            required
                        />
                    </div>
                    <textarea
                        rows={3}
                        value={body}
                        onChange={(e) => setBody(e.target.value)}
                        placeholder="Share your look, feedback, or Fashion Parliament proposal..."
                        className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-white"
                        required
                    />
                    <button
                        type="submit"
                        className="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.16em] cursor-pointer"
                    >
                        <Send className="w-3.5 h-3.5" /> {auth?.user ? 'Publish Post' : 'Sign In to Post'}
                    </button>
                </form>

                {/* Community Feed */}
                <div className="space-y-4">
                    {posts.map((post) => (
                        <div key={post.id} className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                            <div className="flex flex-wrap items-center justify-between gap-2 text-xs mb-2">
                                <span className="px-2.5 py-0.5 rounded-full bg-[#C8A96E]/15 text-[#C8A96E]">{post.campaign}</span>
                                <div className="flex items-center gap-3">
                                    <span className="text-white/55">{post.user?.name} ({post.user?.membership_tier})</span>
                                    {post.user && auth?.user?.id !== post.user.id && (
                                        <button
                                            type="button"
                                            onClick={() => toggleFollow(post.user.id)}
                                            className={`inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10px] uppercase tracking-wider cursor-pointer transition ${
                                                post.is_following
                                                    ? 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300'
                                                    : 'border-white/20 text-white/75 hover:border-[#C8A96E] hover:text-[#C8A96E]'
                                            }`}
                                        >
                                            {post.is_following ? <UserCheck className="w-3 h-3" /> : <UserPlus className="w-3 h-3" />}
                                            {post.is_following ? 'Following' : 'Follow'}
                                        </button>
                                    )}
                                </div>
                            </div>
                            <h2 className="font-serif text-xl text-[#F6F2EB]">{post.title}</h2>
                            <p className="mt-2 text-sm text-white/65 leading-relaxed">{post.body}</p>
                        </div>
                    ))}
                    {posts.length === 0 && (
                        <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-10 text-center text-white/50">
                            <MessageSquare className="w-8 h-8 mx-auto mb-2 text-white/30" />
                            Be the first to share a look or proposal in the Fashion Parliament.
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}

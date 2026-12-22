import { Head, Link, router, usePage } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Award, Palette, Sparkles, ThumbsUp } from 'lucide-react';

export default function Creators({ designs = [] }) {
    const { auth } = usePage().props;
    const isAuthed = Boolean(auth?.user);

    const vote = (designId) => {
        if (!isAuthed) {
            router.visit('/login');
            return;
        }
        router.post(`/creators/${designId}/vote`, {}, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="LTJ Creators & Voting" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E] flex items-center gap-2">
                            <Sparkles className="w-3.5 h-3.5" /> Your Creativity. Your Reward.
                        </span>
                        <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">LTJ Creators Gallery</h1>
                        <p className="mt-2 text-sm text-white/60 max-w-2xl">
                            Vote on upcoming Every 45 community designs. Approved designs earn <strong className="text-[#C8A96E]">2,500 LTJ Points</strong>; production designs earn <strong className="text-[#C8A96E]">10,000 LTJ Points</strong> plus royalty eligibility.
                        </p>
                    </div>
                    <Link
                        href="/studio"
                        className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.16em] hover:bg-[#D8BB84] transition"
                    >
                        <Palette className="w-4 h-4" /> Submit Design
                    </Link>
                </div>

                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {designs.map((design) => (
                        <div key={design.id} className="rounded-2xl border border-white/10 bg-white/[0.02] p-6 flex flex-col justify-between">
                            <div>
                                <div className="flex items-center justify-between text-xs mb-3">
                                    <span className="font-mono text-[#C8A96E]">{design.design_code}</span>
                                    <span className="uppercase tracking-wider text-[10px] px-2.5 py-0.5 rounded-full bg-white/10 text-white/75">
                                        {design.status.replaceAll('_', ' ')}
                                    </span>
                                </div>
                                <h2 className="font-serif text-xl text-[#F6F2EB]">
                                    {design.title || design.base_product?.name}
                                </h2>
                                <p className="text-xs text-white/50 mt-1">
                                    by {design.user?.name} ({design.user?.membership_tier}) · {design.base_product?.sku}
                                </p>

                                {design.customization_payload && (
                                    <div className="mt-4 flex flex-wrap gap-1.5">
                                        {Object.entries(design.customization_payload).map(([k, v]) => (
                                            <span key={k} className="text-[10px] px-2 py-1 rounded bg-[#0A0A0B] border border-white/10 text-white/65">
                                                {k.replaceAll('_', ' ')}: {String(v)}
                                            </span>
                                        ))}
                                    </div>
                                )}
                            </div>

                            <div className="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                                <span className="text-sm font-semibold text-[#C8A96E] flex items-center gap-1.5">
                                    <Award className="w-4 h-4" /> {design.votes_count} votes
                                </span>
                                <button
                                    type="button"
                                    disabled={design.has_voted}
                                    onClick={() => vote(design.id)}
                                    className={`inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer ${
                                        design.has_voted
                                            ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 cursor-default'
                                            : 'bg-[#C8A96E]/15 text-[#C8A96E] border border-[#C8A96E]/40 hover:bg-[#C8A96E] hover:text-[#0A0A0B]'
                                    }`}
                                >
                                    <ThumbsUp className="w-3.5 h-3.5" />
                                    {design.has_voted ? 'Voted' : 'Vote'}
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}

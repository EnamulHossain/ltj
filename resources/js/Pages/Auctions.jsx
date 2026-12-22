import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { Gavel, Clock, Crown } from 'lucide-react';

export default function Auctions({ auctions = [] }) {
    const { auth } = usePage().props;
    const [bids, setBids] = useState({});

    const placeBid = (auction) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        const minBid = Math.max(Number(auction.starting_bid), Number(auction.current_bid)) + 10;
        const bidAmount = Number(bids[auction.id] || minBid);
        router.post(`/auctions/${auction.id}/bid`, { bid_amount: bidAmount }, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="Live Auctions" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="mb-12">
                    <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E] flex items-center gap-2">
                        <Crown className="w-3.5 h-3.5" /> Commercial Engine
                    </span>
                    <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">LTJ Archive Auctions</h1>
                    <p className="mt-2 text-sm text-white/60">
                        Bid on serialized PRESTIGE couture pieces and one-of-one runway archives.
                    </p>
                </div>

                <div className="grid md:grid-cols-2 gap-6">
                    {auctions.map((auction) => {
                        const current = Math.max(Number(auction.starting_bid), Number(auction.current_bid));
                        return (
                            <div key={auction.id} className="rounded-2xl border border-[#C8A96E]/35 bg-gradient-to-br from-[#1A1610] to-[#0B0A08] p-8">
                                <div className="flex items-center justify-between mb-4">
                                    <span className="text-[10px] uppercase tracking-[0.2em] px-2.5 py-1 rounded-full bg-[#C8A96E]/20 text-[#C8A96E]">
                                        {auction.status}
                                    </span>
                                    <span className="text-xs text-white/55 flex items-center gap-1.5">
                                        <Clock className="w-3.5 h-3.5 text-[#C8A96E]" />
                                        Ends {auction.ends_at ? new Date(auction.ends_at).toLocaleDateString() : 'TBD'}
                                    </span>
                                </div>

                                <h2 className="font-serif text-2xl text-[#F6F2EB]">{auction.title}</h2>
                                <p className="text-xs text-white/50 mt-1">{auction.product?.sku} · {auction.product?.name}</p>

                                <div className="my-6 p-4 rounded-xl bg-[#0A0A0B] border border-white/10 flex items-center justify-between">
                                    <div>
                                        <div className="text-[10px] uppercase tracking-wider text-white/45">Current Bid</div>
                                        <div className="text-3xl font-serif text-[#C8A96E]">${current.toLocaleString()}</div>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-[10px] uppercase tracking-wider text-white/45">Starting</div>
                                        <div className="text-sm text-white/75">${Number(auction.starting_bid).toLocaleString()}</div>
                                    </div>
                                </div>

                                {auction.status === 'active' && (
                                    <div className="flex gap-3">
                                        <input
                                            type="number"
                                            min={current + 1}
                                            placeholder={`$${current + 10}`}
                                            value={bids[auction.id] || ''}
                                            onChange={(e) => setBids((p) => ({ ...p, [auction.id]: e.target.value }))}
                                            className="flex-1 rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-white focus:border-[#C8A96E] focus:outline-none"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => placeBid(auction)}
                                            className="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.16em] hover:bg-[#D8BB84] transition cursor-pointer"
                                        >
                                            <Gavel className="w-4 h-4" /> Place Bid
                                        </button>
                                    </div>
                                )}
                            </div>
                        );
                    })}
                </div>
            </div>
        </AppLayout>
    );
}

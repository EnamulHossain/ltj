import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { Award, Coins, HeartHandshake, Sparkles, ShoppingBag, Tag } from 'lucide-react';

export default function Dashboard({ transactions = [], humanityImpacts = [], designs = [], orders = [], bargainOffers = [] }) {
    const { auth, errors } = usePage().props;
    const user = auth?.user;
    const [reofferPrices, setReofferPrices] = useState({});

    const submitReoffer = (offer) => {
        const price = Number(reofferPrices[offer.id] ?? offer.floor_price ?? offer.offered_price);
        router.patch(`/bargains/${offer.id}/reoffer`, { offered_price: price }, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="Member Dashboard" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="mb-10">
                    <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E]">IdentityCRM & Loyalty</span>
                    <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">Welcome back, {user?.name}</h1>
                    <p className="mt-2 text-sm text-white/60">
                        Manage your LTJ Points Wallet, LTJ 365 Anniversary Credits, Bargain Offers, and verified Humanity Impact IDs.
                    </p>
                </div>

                {/* KPI Cards */}
                <div className="grid md:grid-cols-3 gap-6 mb-12">
                    <div className="rounded-2xl border border-[#C8A96E]/35 bg-gradient-to-br from-[#1A150E] to-[#0D0D0E] p-6">
                        <div className="flex items-center justify-between text-[#C8A96E] text-xs uppercase tracking-[0.18em]">
                            <span>LTJ Points Wallet</span>
                            <Coins className="w-4 h-4" />
                        </div>
                        <div className="mt-4 text-4xl font-serif text-[#F6F2EB]">
                            {Number(user?.points_balance || 0).toLocaleString()}
                        </div>
                        <p className="mt-1 text-xs text-white/50">Closed-loop loyalty ledger</p>
                    </div>

                    <div className="rounded-2xl border border-white/15 bg-white/[0.03] p-6">
                        <div className="flex items-center justify-between text-sky-300 text-xs uppercase tracking-[0.18em]">
                            <span>LTJ 365 Tier & Credit</span>
                            <Award className="w-4 h-4" />
                        </div>
                        <div className="mt-4 flex items-baseline gap-3">
                            <span className="text-3xl font-serif text-[#F6F2EB] capitalize">{user?.membership_tier}</span>
                            <span className="text-lg font-medium text-[#C8A96E]">
                                ${Number(user?.anniversary_credit_balance || 0).toFixed(2)}
                            </span>
                        </div>
                        <p className="mt-1 text-xs text-white/50">Annual anniversary credit balance</p>
                    </div>

                    <div className="rounded-2xl border border-emerald-500/30 bg-emerald-950/20 p-6">
                        <div className="flex items-center justify-between text-emerald-300 text-xs uppercase tracking-[0.18em]">
                            <span>Humanity Impacts</span>
                            <HeartHandshake className="w-4 h-4" />
                        </div>
                        <div className="mt-4 text-4xl font-serif text-[#F6F2EB]">{humanityImpacts.length}</div>
                        <p className="mt-1 text-xs text-emerald-200/70">Buy One, Give One contribution IDs</p>
                    </div>
                </div>

                {/* My Bargain Offers */}
                {bargainOffers.length > 0 && (
                    <div className="mb-8 rounded-2xl border border-[#C8A96E]/30 bg-white/[0.02] p-6">
                        <h2 className="font-serif text-2xl text-[#F6F2EB] mb-5 flex items-center gap-2">
                            <Tag className="w-5 h-5 text-[#C8A96E]" /> My Bargain Offers
                        </h2>
                        {errors?.offered_price && (
                            <div className="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2 text-xs text-rose-200">
                                {errors.offered_price}
                            </div>
                        )}
                        <div className="space-y-3">
                            {bargainOffers.map((offer) => {
                                const minAllowed = offer.floor_price ?? 1;
                                const maxAllowed = offer.product ? Number((Number(offer.product.base_price) - 0.01).toFixed(2)) : undefined;
                                return (
                                    <div key={offer.id} className="rounded-xl border border-white/10 bg-[#0A0A0B] p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div>
                                            <div className="flex items-center gap-2">
                                                <span className="font-mono text-xs text-[#C8A96E]">{offer.product?.sku}</span>
                                                <span className="text-[10px] uppercase px-2 py-0.5 rounded-full bg-white/10 text-white/80">
                                                    {offer.status}
                                                </span>
                                                <span className="text-[10px] text-white/45">Attempt #{offer.attempts}</span>
                                            </div>
                                            <div className="text-sm font-medium text-[#F6F2EB] mt-1">{offer.product?.name}</div>
                                            <div className="text-xs text-white/55 mt-0.5">
                                                List: ${Number(offer.product?.base_price || 0).toFixed(2)} · Offered: ${Number(offer.offered_price).toFixed(2)}
                                                {offer.counter_price && ` · Counter: $${Number(offer.counter_price).toFixed(2)}`}
                                            </div>
                                            {offer.rejection_reason && (
                                                <div className="text-xs text-rose-300 mt-1">Seller note: {offer.rejection_reason}</div>
                                            )}
                                        </div>

                                        <div className="flex flex-wrap items-center gap-2">
                                            {offer.is_redeemable && (
                                                <button
                                                    type="button"
                                                    onClick={() => router.post(`/bargains/${offer.id}/add-to-cart`)}
                                                    className="px-4 py-2 rounded-full bg-emerald-400 text-[#0A0A0B] text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                                >
                                                    Add to Bag (${Number(offer.effective_price).toFixed(2)})
                                                </button>
                                            )}

                                            {offer.redeemed_at && (
                                                <span className="text-xs text-emerald-300">Redeemed</span>
                                            )}

                                            {offer.status === 'countered' && offer.counter_price && (
                                                <button
                                                    type="button"
                                                    onClick={() => router.post(`/bargains/${offer.id}/accept-counter`, {}, { preserveScroll: true })}
                                                    className="px-4 py-2 rounded-full bg-emerald-400 text-[#0A0A0B] text-xs font-semibold uppercase tracking-wider cursor-pointer"
                                                >
                                                    Accept ${Number(offer.counter_price).toFixed(2)}
                                                </button>
                                            )}

                                            {['rejected', 'countered'].includes(offer.status) && !offer.redeemed_at && (
                                                <div className="flex items-center gap-2">
                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        min={minAllowed}
                                                        max={maxAllowed}
                                                        value={reofferPrices[offer.id] ?? minAllowed}
                                                        onChange={(e) => setReofferPrices((p) => ({ ...p, [offer.id]: e.target.value }))}
                                                        className="w-28 rounded-lg bg-[#0D0D10] border border-white/15 px-3 py-1.5 text-xs text-[#C8A96E]"
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={() => submitReoffer(offer)}
                                                        className="px-3.5 py-1.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold cursor-pointer"
                                                    >
                                                        Set New Price
                                                    </button>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                )}

                <div className="grid lg:grid-cols-2 gap-8">
                    {/* Humanity Impact IDs */}
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                        <h2 className="font-serif text-2xl text-[#F6F2EB] mb-5 flex items-center gap-2">
                            <HeartHandshake className="w-5 h-5 text-emerald-400" /> Humanity Impact Ledger
                        </h2>
                        <div className="space-y-3">
                            {humanityImpacts.map((impact) => (
                                <div key={impact.id} className="rounded-xl border border-white/10 bg-[#0A0A0B] p-4 flex items-center justify-between gap-4">
                                    <div>
                                        <span className="font-mono text-xs text-emerald-300">{impact.contribution_code}</span>
                                        <div className="text-sm font-medium text-[#F6F2EB] mt-0.5">{impact.donated_item_category}</div>
                                        <div className="text-xs text-white/50">{impact.partner_name} · {impact.territory}</div>
                                    </div>
                                    <span className="text-[10px] uppercase tracking-[0.16em] px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-200">
                                        {impact.status}
                                    </span>
                                </div>
                            ))}
                            {humanityImpacts.length === 0 && (
                                <p className="text-sm text-white/50">No humanity contributions recorded yet.</p>
                            )}
                        </div>
                    </div>

                    {/* Wallet Transactions */}
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                        <h2 className="font-serif text-2xl text-[#F6F2EB] mb-5 flex items-center gap-2">
                            <Sparkles className="w-5 h-5 text-[#C8A96E]" /> Recent Wallet Activity
                        </h2>
                        <div className="space-y-3">
                            {transactions.map((tx) => (
                                <div key={tx.id} className="rounded-xl border border-white/10 bg-[#0A0A0B] p-4 flex items-center justify-between gap-4">
                                    <div>
                                        <div className="text-sm font-medium text-[#F6F2EB]">{tx.reason}</div>
                                        <div className="text-xs text-white/45 uppercase tracking-wider mt-0.5">
                                            {tx.wallet_type.replaceAll('_', ' ')}
                                        </div>
                                    </div>
                                    <span className={`font-semibold text-sm ${tx.type === 'credit' ? 'text-emerald-300' : 'text-rose-300'}`}>
                                        {tx.type === 'credit' ? '+' : '-'}{Number(tx.amount).toLocaleString()}
                                    </span>
                                </div>
                            ))}
                            {transactions.length === 0 && (
                                <p className="text-sm text-white/50">No wallet transactions yet.</p>
                            )}
                        </div>
                    </div>
                </div>

                {/* Orders */}
                <div className="mt-8 rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                    <h2 className="font-serif text-2xl text-[#F6F2EB] mb-5 flex items-center gap-2">
                        <ShoppingBag className="w-5 h-5 text-[#C8A96E]" /> Recent Orders
                    </h2>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="text-[11px] uppercase tracking-[0.16em] text-white/45 border-b border-white/10">
                                <tr>
                                    <th className="py-3 pr-4">Order #</th>
                                    <th className="py-3 pr-4">Type</th>
                                    <th className="py-3 pr-4">Total</th>
                                    <th className="py-3 pr-4">Status</th>
                                    <th className="py-3">Impact ID</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/5">
                                {orders.map((order) => (
                                    <tr key={order.id}>
                                        <td className="py-3 pr-4 font-mono text-xs text-[#C8A96E]">{order.order_number}</td>
                                        <td className="py-3 pr-4 uppercase text-xs text-white/70">{order.order_type}</td>
                                        <td className="py-3 pr-4 text-[#F6F2EB]">${Number(order.total_amount).toFixed(2)}</td>
                                        <td className="py-3 pr-4 uppercase text-xs text-emerald-300">{order.fulfillment_status}</td>
                                        <td className="py-3 font-mono text-xs text-white/60">{order.humanity_contribution_id || '—'}</td>
                                    </tr>
                                ))}
                                {orders.length === 0 && (
                                    <tr>
                                        <td colSpan={5} className="py-6 text-white/50 text-center">No orders yet.</td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}

import { Head, Link, router } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Trash2, ArrowRight, ShoppingBag } from 'lucide-react';

export default function Cart({ items = [], subtotal = 0 }) {
    const updateQty = (id, quantity) => {
        router.patch(`/cart/${id}`, { quantity }, { preserveScroll: true });
    };

    const removeItem = (id) => {
        router.delete(`/cart/${id}`, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="Shopping Bag" />

            <div className="max-w-5xl mx-auto px-6 py-16">
                <h1 className="font-serif text-4xl text-[#F6F2EB] mb-8">Your Shopping Bag</h1>

                {items.length === 0 ? (
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-12 text-center">
                        <ShoppingBag className="w-10 h-10 text-white/30 mx-auto mb-4" />
                        <p className="text-white/60 mb-6">Your bag is currently empty.</p>
                        <Link
                            href="/shop"
                            className="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em]"
                        >
                            Explore Catalog <ArrowRight className="w-4 h-4" />
                        </Link>
                    </div>
                ) : (
                    <div className="grid lg:grid-cols-3 gap-8">
                        <div className="lg:col-span-2 space-y-4">
                            {items.map((item) => (
                                <div key={item.id} className="rounded-2xl border border-white/10 bg-white/[0.02] p-5 flex items-center justify-between gap-4">
                                    <div>
                                        <div className="flex items-center gap-2">
                                            <span className="text-[10px] font-mono uppercase text-[#C8A96E]">{item.product?.sku}</span>
                                            {item.bargain_offer_id && (
                                                <span className="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">
                                                    Bargain Price
                                                </span>
                                            )}
                                        </div>
                                        <h3 className="font-medium text-[#F6F2EB]">{item.product?.name}</h3>
                                        <div className="text-xs text-white/50 mt-0.5">${Number(item.unit_price).toFixed(2)} each</div>
                                    </div>
                                    <div className="flex items-center gap-3">
                                        {item.bargain_offer_id ? (
                                            <span className="rounded-lg bg-[#0A0A0B] border border-white/15 px-3 py-1.5 text-xs text-white/70">
                                                Qty: 1
                                            </span>
                                        ) : (
                                            <select
                                                value={item.quantity}
                                                onChange={(e) => updateQty(item.id, Number(e.target.value))}
                                                className="rounded-lg bg-[#0A0A0B] border border-white/15 px-2.5 py-1.5 text-sm text-white"
                                            >
                                                {[1, 2, 3, 4, 5, 10].map((n) => (
                                                    <option key={n} value={n}>{n}</option>
                                                ))}
                                            </select>
                                        )}
                                        <span className="w-20 text-right font-semibold text-[#F6F2EB]">
                                            ${(Number(item.unit_price) * item.quantity).toFixed(2)}
                                        </span>
                                        <button
                                            type="button"
                                            onClick={() => removeItem(item.id)}
                                            className="p-2 text-white/40 hover:text-rose-400 transition cursor-pointer"
                                        >
                                            <Trash2 className="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="rounded-2xl border border-[#C8A96E]/30 bg-white/[0.03] p-6 h-fit">
                            <h2 className="font-serif text-xl text-[#F6F2EB] mb-4">Order Summary</h2>
                            <div className="flex justify-between text-sm text-white/70 mb-2">
                                <span>Subtotal</span>
                                <span>${Number(subtotal).toFixed(2)}</span>
                            </div>
                            <div className="text-xs text-emerald-300 bg-emerald-500/10 rounded-lg p-3 my-4">
                                Includes 1 Buy One, Give One humanitarian contribution ID at checkout.
                            </div>
                            <Link
                                href="/checkout"
                                className="w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition"
                            >
                                Proceed to Checkout <ArrowRight className="w-4 h-4" />
                            </Link>
                        </div>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}

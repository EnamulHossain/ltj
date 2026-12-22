import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { Crown, Palette, Layers, ShieldCheck, ShoppingBag, Tag, X } from 'lucide-react';

export default function Shop({ products = [], activeTier = 'all' }) {
    const { auth, currency } = usePage().props;
    const rate = currency?.rate || 1;
    const symbol = currency?.symbol || '$';

    const [bargainProduct, setBargainProduct] = useState(null);
    const [offerPrice, setOfferPrice] = useState('');
    const [submitting, setSubmitting] = useState(false);

    const filters = [
        { key: 'all', label: 'All Pieces', href: '/shop' },
        { key: 'fast', label: 'FAST (Every 45)', href: '/shop?tier=fast' },
        { key: 'prestige', label: 'PRESTIGE Legacy', href: '/shop?tier=prestige' },
    ];

    const openBargain = (product) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        setBargainProduct(product);
        setOfferPrice(String(Math.round(Number(product.base_price) * 0.9)));
    };

    const submitOffer = (e) => {
        e.preventDefault();
        if (!bargainProduct) return;
        setSubmitting(true);
        router.post(
            `/products/${bargainProduct.id}/bargain`,
            { offered_price: Number(offerPrice) },
            {
                preserveScroll: true,
                onSuccess: () => setBargainProduct(null),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    return (
        <AppLayout>
            <Head title="Catalog" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E]">Commerce Module</span>
                        <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">Global Catalog</h1>
                        <p className="mt-2 text-sm text-white/60">
                            Browse rapid-drop FAST silhouettes and serialized PRESTIGE couture editions.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        {filters.map((filter) => (
                            <Link
                                key={filter.key}
                                href={filter.href}
                                className={`px-4 py-2 rounded-full text-xs uppercase tracking-[0.16em] border transition ${
                                    activeTier === filter.key
                                        ? 'bg-[#C8A96E] text-[#0A0A0B] border-[#C8A96E] font-semibold'
                                        : 'border-white/15 text-white/70 hover:border-[#C8A96E]/60 hover:text-[#C8A96E]'
                                }`}
                            >
                                {filter.label}
                            </Link>
                        ))}
                    </div>
                </div>

                <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    {products.map((product) => (
                        <div
                            key={product.id}
                            className={`rounded-2xl border p-6 flex flex-col justify-between transition ${
                                product.tier === 'prestige'
                                    ? 'border-[#C8A96E]/40 bg-gradient-to-br from-[#1A1610] to-[#0D0D0E]'
                                    : 'border-white/10 bg-white/[0.02] hover:border-white/25'
                            }`}
                        >
                            <div>
                                <div className="flex items-center justify-between gap-2 mb-5">
                                    <span className="text-[10px] uppercase tracking-[0.2em] px-2.5 py-1 rounded-full bg-white/10 text-white/80">
                                        {product.sku}
                                    </span>
                                    <span
                                        className={`inline-flex items-center gap-1 text-[10px] uppercase tracking-[0.18em] px-2.5 py-1 rounded-full ${
                                            product.tier === 'prestige'
                                                ? 'bg-[#C8A96E]/20 text-[#C8A96E]'
                                                : 'bg-sky-500/15 text-sky-300'
                                        }`}
                                    >
                                        {product.tier === 'prestige' ? <Crown className="w-3 h-3" /> : <Layers className="w-3 h-3" />}
                                        {product.tier}
                                    </span>
                                </div>

                                <h2 className="font-serif text-xl text-[#F6F2EB]">{product.name}</h2>
                                <p className="mt-1 text-xs text-[#C8A96E]/80">{product.collection?.name}</p>
                                <p className="mt-3 text-sm text-white/60 leading-relaxed">{product.description}</p>

                                {product.min_bargain_price && (
                                    <button
                                        type="button"
                                        onClick={() => openBargain(product)}
                                        className="mt-4 inline-flex items-center gap-1.5 text-[11px] text-emerald-300 bg-emerald-500/10 hover:bg-emerald-500/20 px-3 py-1 rounded-md transition cursor-pointer"
                                    >
                                        <Tag className="w-3.5 h-3.5" />
                                        Make an Offer (Bargain Engine)
                                    </button>
                                )}
                            </div>

                            <div className="mt-6 pt-5 border-t border-white/10 flex items-center justify-between gap-2">
                                <div>
                                    <span className="text-xl font-semibold text-[#F6F2EB]">
                                        {symbol}{(Number(product.base_price) * rate).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                                    </span>
                                    <span className="block text-[11px] text-white/45">{product.stock_qty} in stock</span>
                                </div>

                                <div className="flex items-center gap-2">
                                    <button
                                        type="button"
                                        onClick={() => router.post('/cart', { product_id: product.id, quantity: 1 }, { preserveScroll: true })}
                                        className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold hover:bg-[#D8BB84] transition cursor-pointer"
                                    >
                                        <ShoppingBag className="w-3.5 h-3.5" /> Add
                                    </button>
                                    {product.is_customizable && (
                                        <Link
                                            href="/studio"
                                            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#C8A96E]/15 border border-[#C8A96E]/40 text-[#C8A96E] text-xs font-medium hover:bg-[#C8A96E]/25 transition"
                                        >
                                            <Palette className="w-3.5 h-3.5" /> Customize
                                        </Link>
                                    )}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>

            {/* Bargain Engine Modal */}
            {bargainProduct && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-6">
                    <div className="w-full max-w-md rounded-2xl border border-[#C8A96E]/40 bg-[#0D0D10] p-7 relative">
                        <button
                            type="button"
                            onClick={() => setBargainProduct(null)}
                            className="absolute top-4 right-4 text-white/40 hover:text-white cursor-pointer"
                        >
                            <X className="w-5 h-5" />
                        </button>

                        <div className="inline-flex items-center gap-1.5 text-[10px] uppercase tracking-[0.2em] text-[#C8A96E] mb-2">
                            <ShieldCheck className="w-3.5 h-3.5" /> LTJ Bargain Engine
                        </div>
                        <h3 className="font-serif text-2xl text-[#F6F2EB]">{bargainProduct.name}</h3>
                        <p className="text-xs text-white/50 mt-1">
                            List Price: ${Number(bargainProduct.base_price).toFixed(2)} USD
                        </p>

                        <form onSubmit={submitOffer} className="mt-6 space-y-4">
                            <div>
                                <label className="block text-xs uppercase tracking-wider text-white/60 mb-1.5">
                                    Your Offer (USD)
                                </label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="1"
                                    value={offerPrice}
                                    onChange={(e) => setOfferPrice(e.target.value)}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-3 text-lg font-semibold text-[#C8A96E] focus:border-[#C8A96E] focus:outline-none"
                                    required
                                />
                            </div>
                            <button
                                type="submit"
                                disabled={submitting}
                                className="w-full py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                            >
                                {submitting ? 'Submitting Offer...' : 'Submit Offer'}
                            </button>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}

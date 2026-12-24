import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { CheckCircle2, Crown, Layers, Palette, RefreshCw, ShieldCheck, ShoppingBag, Sparkles, Tag, X } from 'lucide-react';

export default function Shop({ products = [], activeTier = 'all', userBargains = {} }) {
    const { auth, currency, errors } = usePage().props;
    const rate = currency?.rate || 1;
    const symbol = currency?.symbol || '$';

    const [bargainProduct, setBargainProduct] = useState(null);
    const [loadingOptions, setLoadingOptions] = useState(false);
    const [modalData, setModalData] = useState(null);
    const [selectedPrice, setSelectedPrice] = useState(null);
    const [customPrice, setCustomPrice] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const [modalError, setModalError] = useState('');

    const filters = [
        { key: 'all', label: 'All Pieces', href: '/shop' },
        { key: 'fast', label: 'FAST (Every 45)', href: '/shop?tier=fast' },
        { key: 'prestige', label: 'PRESTIGE Legacy', href: '/shop?tier=prestige' },
    ];

    const loadBargainModal = async (product) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }

        setBargainProduct(product);
        setModalData(null);
        setSelectedPrice(null);
        setCustomPrice('');
        setModalError('');
        setLoadingOptions(true);

        try {
            const response = await fetch(`/products/${product.id}/bargain-options`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const json = await response.json();
            if (!response.ok) {
                setModalError(json.message || 'Unable to load bargain options.');
            } else {
                setModalData(json);
                if (json.options?.length > 0) {
                    setSelectedPrice(json.options[0].price);
                }
                if (json.floor_price) {
                    setCustomPrice(String(json.floor_price));
                }
            }
        } catch {
            setModalError('Network error loading bargain options.');
        } finally {
            setLoadingOptions(false);
        }
    };

    const submitInitialOffer = (e) => {
        e.preventDefault();
        if (!bargainProduct || selectedPrice === null) return;
        setSubmitting(true);
        setModalError('');

        router.post(
            `/products/${bargainProduct.id}/bargain`,
            { offered_price: Number(selectedPrice) },
            {
                preserveScroll: true,
                onSuccess: () => setBargainProduct(null),
                onError: (errs) => setModalError(errs.offered_price || 'Unable to submit offer.'),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const submitReoffer = (e) => {
        e.preventDefault();
        const activeOffer = modalData?.active_offer;
        if (!activeOffer) return;
        setSubmitting(true);
        setModalError('');

        router.patch(
            `/bargains/${activeOffer.id}/reoffer`,
            { offered_price: Number(customPrice) },
            {
                preserveScroll: true,
                onSuccess: () => setBargainProduct(null),
                onError: (errs) => setModalError(errs.offered_price || 'Unable to update offer price.'),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const acceptCounterOffer = (offerId) => {
        setSubmitting(true);
        router.post(
            `/bargains/${offerId}/accept-counter`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => setBargainProduct(null),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const addBargainToBag = (offerId) => {
        setSubmitting(true);
        router.post(
            `/bargains/${offerId}/add-to-cart`,
            {},
            {
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const renderBargainTrigger = (product) => {
        const offer = userBargains[product.id];

        if (!product.min_bargain_price) {
            return null;
        }

        if (!offer) {
            return (
                <button
                    type="button"
                    onClick={() => loadBargainModal(product)}
                    className="mt-4 inline-flex items-center gap-1.5 text-[11px] text-emerald-300 bg-emerald-500/10 hover:bg-emerald-500/20 px-3 py-1.5 rounded-md transition cursor-pointer"
                >
                    <Tag className="w-3.5 h-3.5" />
                    Bargain with Seller (Up to 10% off)
                </button>
            );
        }

        const badgeMap = {
            pending: {
                cls: 'text-amber-200 bg-amber-500/15 hover:bg-amber-500/25',
                label: `Offer Pending ($${Number(offer.offered_price).toFixed(2)})`,
            },
            countered: {
                cls: 'text-sky-200 bg-sky-500/15 hover:bg-sky-500/25',
                label: `Seller Countered ($${Number(offer.counter_price).toFixed(2)})`,
            },
            rejected: {
                cls: 'text-rose-200 bg-rose-500/15 hover:bg-rose-500/25',
                label: 'Offer Rejected — Set New Price',
            },
            accepted: {
                cls: 'text-emerald-200 bg-emerald-500/20 hover:bg-emerald-500/30',
                label: `Accepted ($${Number(offer.effective_price).toFixed(2)}) — View`,
            },
        };

        const meta = badgeMap[offer.status] || badgeMap.pending;

        return (
            <button
                type="button"
                onClick={() => loadBargainModal(product)}
                className={`mt-4 inline-flex items-center gap-1.5 text-[11px] px-3 py-1.5 rounded-md transition cursor-pointer ${meta.cls}`}
            >
                <Tag className="w-3.5 h-3.5" />
                {meta.label}
            </button>
        );
    };

    const activeOffer = modalData?.active_offer;
    const minAllowed = modalData?.floor_price ?? 1;
    const maxAllowed = modalData ? Number((Number(modalData.base_price) - 0.01).toFixed(2)) : undefined;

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

                                {renderBargainTrigger(product)}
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
                    <div className="w-full max-w-lg rounded-2xl border border-[#C8A96E]/40 bg-[#0D0D10] p-7 relative">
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
                            {modalData && ` · Max 10% Discount Floor: $${Number(modalData.floor_price).toFixed(2)} USD`}
                        </p>

                        {(modalError || errors?.offered_price) && (
                            <div className="mt-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2.5 text-xs text-rose-200">
                                {modalError || errors.offered_price}
                            </div>
                        )}

                        {loadingOptions && (
                            <div className="py-10 text-center text-sm text-white/60">
                                Generating your 3 bargain prices...
                            </div>
                        )}

                        {/* Initial 3 Random Price Picker */}
                        {!loadingOptions && modalData && !activeOffer && (
                            <form onSubmit={submitInitialOffer} className="mt-6 space-y-5">
                                <div>
                                    <div className="flex items-center gap-1.5 text-xs uppercase tracking-wider text-white/65 mb-3">
                                        <Sparkles className="w-3.5 h-3.5 text-[#C8A96E]" />
                                        Pick 1 of 3 Random Offer Prices (Max 10% Off)
                                    </div>
                                    <div className="grid grid-cols-3 gap-3">
                                        {(modalData.options || []).map((opt) => {
                                            const active = Number(selectedPrice) === Number(opt.price);
                                            return (
                                                <button
                                                    key={opt.price}
                                                    type="button"
                                                    onClick={() => setSelectedPrice(opt.price)}
                                                    className={`rounded-xl border p-4 text-center transition cursor-pointer ${
                                                        active
                                                            ? 'border-[#C8A96E] bg-[#C8A96E]/15 text-[#F6F2EB]'
                                                            : 'border-white/15 bg-[#0A0A0B] text-white/80 hover:border-[#C8A96E]/50'
                                                    }`}
                                                >
                                                    <div className="text-lg font-semibold text-[#C8A96E]">
                                                        ${Number(opt.price).toFixed(2)}
                                                    </div>
                                                    <div className="text-[11px] text-emerald-300 mt-1">
                                                        {opt.discount_pct}% off
                                                    </div>
                                                </button>
                                            );
                                        })}
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    disabled={submitting || selectedPrice === null}
                                    className="w-full py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                                >
                                    {submitting ? 'Sending Offer...' : `Send $${Number(selectedPrice || 0).toFixed(2)} Offer to Seller`}
                                </button>
                            </form>
                        )}

                        {/* Pending Offer State */}
                        {!loadingOptions && activeOffer?.status === 'pending' && (
                            <div className="mt-6 rounded-xl border border-amber-500/30 bg-amber-500/10 p-5 space-y-2">
                                <div className="text-xs uppercase tracking-wider text-amber-200">Pending Seller Review</div>
                                <div className="text-2xl font-serif text-[#F6F2EB]">
                                    ${Number(activeOffer.offered_price).toFixed(2)} USD
                                </div>
                                <p className="text-xs text-white/60">
                                    Attempt #{activeOffer.attempts}. If the seller rejects, you can set a new price right here or from your Dashboard.
                                </p>
                            </div>
                        )}

                        {/* Accepted Offer State */}
                        {!loadingOptions && activeOffer?.status === 'accepted' && (
                            <div className="mt-6 space-y-4">
                                <div className="rounded-xl border border-emerald-500/35 bg-emerald-500/10 p-5 space-y-1.5">
                                    <div className="inline-flex items-center gap-1.5 text-xs uppercase tracking-wider text-emerald-300">
                                        <CheckCircle2 className="w-4 h-4" /> Offer Accepted by Seller
                                    </div>
                                    <div className="text-2xl font-serif text-[#F6F2EB]">
                                        ${Number(activeOffer.effective_price).toFixed(2)} USD
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    disabled={submitting}
                                    onClick={() => addBargainToBag(activeOffer.id)}
                                    className="w-full py-3 rounded-full bg-emerald-400 text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-emerald-300 transition cursor-pointer"
                                >
                                    {submitting ? 'Adding...' : `Add to Bag at $${Number(activeOffer.effective_price).toFixed(2)}`}
                                </button>
                            </div>
                        )}

                        {/* Rejected or Countered Offer State -> Customer sets new price */}
                        {!loadingOptions && activeOffer && ['rejected', 'countered'].includes(activeOffer.status) && (
                            <div className="mt-6 space-y-5">
                                <div className={`rounded-xl border p-4 space-y-1 ${
                                    activeOffer.status === 'rejected'
                                        ? 'border-rose-500/30 bg-rose-500/10'
                                        : 'border-sky-500/30 bg-sky-500/10'
                                }`}>
                                    <div className="text-xs uppercase tracking-wider text-white/80">
                                        {activeOffer.status === 'rejected'
                                            ? `Previous Offer Rejected ($${Number(activeOffer.offered_price).toFixed(2)})`
                                            : `Seller Counter-Offer: $${Number(activeOffer.counter_price).toFixed(2)} USD`}
                                    </div>
                                    {activeOffer.rejection_reason && (
                                        <p className="text-xs text-rose-200">Seller note: {activeOffer.rejection_reason}</p>
                                    )}
                                </div>

                                {activeOffer.status === 'countered' && activeOffer.counter_price && (
                                    <button
                                        type="button"
                                        disabled={submitting}
                                        onClick={() => acceptCounterOffer(activeOffer.id)}
                                        className="w-full py-3 rounded-full bg-emerald-400 text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-emerald-300 transition cursor-pointer"
                                    >
                                        Accept Seller Counter (${Number(activeOffer.counter_price).toFixed(2)})
                                    </button>
                                )}

                                <form onSubmit={submitReoffer} className="space-y-3 pt-2 border-t border-white/10">
                                    <label className="block text-xs uppercase tracking-wider text-white/65">
                                        Set a New Offer Price (${Number(minAllowed).toFixed(2)} – ${Number(maxAllowed).toFixed(2)} USD)
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min={minAllowed}
                                        max={maxAllowed}
                                        value={customPrice}
                                        onChange={(e) => setCustomPrice(e.target.value)}
                                        className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-3 text-lg font-semibold text-[#C8A96E] focus:border-[#C8A96E] focus:outline-none"
                                        required
                                    />
                                    <button
                                        type="submit"
                                        disabled={submitting}
                                        className="w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                                    >
                                        <RefreshCw className="w-3.5 h-3.5" />
                                        {submitting ? 'Submitting...' : 'Submit New Price to Seller'}
                                    </button>
                                </form>
                            </div>
                        )}
                    </div>
                </div>
            )}
        </AppLayout>
    );
}

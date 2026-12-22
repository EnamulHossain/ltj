import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { Lock, Palette, Sparkles, ThumbsUp, Send } from 'lucide-react';

export default function Studio({ products = [], recentDesigns = [] }) {
    const { auth } = usePage().props;
    const [selectedId, setSelectedId] = useState(products[0]?.id ?? null);
    const selectedProduct = products.find((p) => p.id === selectedId) || products[0];

    const [selections, setSelections] = useState({});
    const [title, setTitle] = useState('');
    const [submitting, setSubmitting] = useState(false);

    const submitDesign = (e) => {
        e.preventDefault();
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        const payload = {};
        (selectedProduct?.customizable_zones_config || []).forEach((z) => {
            payload[z.zone] = selections[`${selectedProduct.id}_${z.zone}`] || z.options?.[0];
        });
        setSubmitting(true);
        router.post('/studio/submit', {
            base_product_id: selectedProduct.id,
            title: title || `${selectedProduct.name} Concept`,
            customization_payload: payload,
        }, {
            onFinish: () => setSubmitting(false),
        });
    };

    const handleSelect = (zone, value) => {
        setSelections((prev) => ({
            ...prev,
            [`${selectedProduct?.id}_${zone}`]: value,
        }));
    };

    return (
        <AppLayout>
            <Head title="Community Design Studio" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="mb-10">
                    <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E] flex items-center gap-2">
                        <Sparkles className="w-3.5 h-3.5" /> Design Studio Module
                    </span>
                    <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">Community Design Studio</h1>
                    <p className="mt-2 text-sm text-white/60 max-w-2xl">
                        Every LTJ silhouette balances <strong className="text-[#F6F2EB]">Brand-Locked Heritage Layers</strong> (immutable craftsmanship seals) with <strong className="text-[#C8A96E]">Customizable Zones</strong> where creators express their vision.
                    </p>
                </div>

                {/* Product Selector */}
                <div className="flex flex-wrap gap-3 mb-8">
                    {products.map((product) => (
                        <button
                            key={product.id}
                            type="button"
                            onClick={() => setSelectedId(product.id)}
                            className={`px-4 py-2.5 rounded-xl border text-left transition cursor-pointer ${
                                selectedProduct?.id === product.id
                                    ? 'border-[#C8A96E] bg-[#C8A96E]/15 text-[#F6F2EB]'
                                    : 'border-white/10 bg-white/[0.02] text-white/65 hover:border-white/25'
                            }`}
                        >
                            <span className="block text-[10px] uppercase tracking-[0.18em] text-[#C8A96E]">{product.sku}</span>
                            <span className="text-sm font-medium">{product.name}</span>
                        </button>
                    ))}
                </div>

                {selectedProduct && (
                    <div className="grid lg:grid-cols-2 gap-8">
                        {/* Brand-Locked Panel */}
                        <div className="rounded-2xl border border-white/15 bg-white/[0.02] p-6 md:p-8">
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center">
                                        <Lock className="w-4 h-4 text-white/80" />
                                    </div>
                                    <div>
                                        <h2 className="font-serif text-xl text-[#F6F2EB]">Brand-Locked Layers</h2>
                                        <p className="text-xs text-white/50">Protected LTJ DNA · Cannot be altered</p>
                                    </div>
                                </div>
                                <span className="text-[10px] uppercase tracking-[0.18em] px-2.5 py-1 rounded-full bg-white/10 text-white/70">
                                    Immutable
                                </span>
                            </div>

                            <div className="space-y-3">
                                {Object.entries(selectedProduct.brand_locked_config || {}).map(([key, value]) => (
                                    <div
                                        key={key}
                                        className="rounded-xl border border-white/10 bg-[#0A0A0B] p-4 flex items-center justify-between gap-4"
                                    >
                                        <span className="text-xs uppercase tracking-[0.14em] text-white/50">
                                            {key.replaceAll('_', ' ')}
                                        </span>
                                        <span className="text-sm font-medium text-[#F6F2EB] text-right">{value}</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Customizable Zones Panel */}
                        <div className="rounded-2xl border border-[#C8A96E]/35 bg-gradient-to-br from-[#17130D] to-[#0B0B0C] p-6 md:p-8">
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center gap-2.5">
                                    <div className="w-9 h-9 rounded-lg bg-[#C8A96E]/20 flex items-center justify-center">
                                        <Palette className="w-4 h-4 text-[#C8A96E]" />
                                    </div>
                                    <div>
                                        <h2 className="font-serif text-xl text-[#F6F2EB]">Customizable Zones</h2>
                                        <p className="text-xs text-[#C8A96E]/80">Select options for your design submission</p>
                                    </div>
                                </div>
                                <span className="text-[10px] uppercase tracking-[0.18em] px-2.5 py-1 rounded-full bg-[#C8A96E]/20 text-[#C8A96E]">
                                    Editable
                                </span>
                            </div>

                            <div className="space-y-6">
                                {(selectedProduct.customizable_zones_config || []).map((zone) => {
                                    const current = selections[`${selectedProduct.id}_${zone.zone}`] || zone.options?.[0];
                                    const isColor = zone.zone === 'colorway';
                                    return (
                                        <div key={zone.zone}>
                                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-2.5">
                                                {zone.label}
                                            </label>
                                            <div className="flex flex-wrap gap-2">
                                                {(zone.options || []).map((opt) => (
                                                    <button
                                                        key={opt}
                                                        type="button"
                                                        onClick={() => handleSelect(zone.zone, opt)}
                                                        className={`cursor-pointer transition ${
                                                            isColor
                                                                ? `w-9 h-9 rounded-full border-2 ${
                                                                      current === opt ? 'border-[#C8A96E] scale-110' : 'border-white/20'
                                                                  }`
                                                                : `px-3.5 py-2 rounded-lg text-xs border ${
                                                                      current === opt
                                                                          ? 'border-[#C8A96E] bg-[#C8A96E] text-[#0A0A0B] font-semibold'
                                                                          : 'border-white/15 bg-[#0A0A0B] text-white/75 hover:border-[#C8A96E]/50'
                                                                  }`
                                                        }`}
                                                        style={isColor ? { backgroundColor: opt } : undefined}
                                                        title={opt}
                                                    >
                                                        {!isColor && opt}
                                                    </button>
                                                ))}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>

                            <form onSubmit={submitDesign} className="mt-8 pt-6 border-t border-white/10 space-y-3">
                                <label className="block text-xs uppercase tracking-[0.16em] text-white/60">
                                    Design Concept Title
                                </label>
                                <input
                                    type="text"
                                    value={title}
                                    onChange={(e) => setTitle(e.target.value)}
                                    placeholder={`e.g. Midnight ${selectedProduct.name}`}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                    required
                                />
                                <button
                                    type="submit"
                                    disabled={submitting}
                                    className="w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                                >
                                    <Send className="w-3.5 h-3.5" />
                                    {submitting ? 'Submitting...' : (auth?.user ? 'Submit to Community Voting' : 'Sign In to Submit Design')}
                                </button>
                            </form>
                        </div>
                    </div>
                )}

                {/* Recent Community Submissions */}
                <div className="mt-16">
                    <h2 className="font-serif text-2xl text-[#F6F2EB] mb-6">Recent Community Submissions</h2>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                        {recentDesigns.map((design) => (
                            <div key={design.id} className="rounded-xl border border-white/10 bg-white/[0.02] p-5">
                                <div className="flex items-center justify-between text-xs mb-2">
                                    <span className="font-mono text-[#C8A96E]">{design.design_code}</span>
                                    <span className="uppercase tracking-wider text-[10px] px-2 py-0.5 rounded-full bg-white/10 text-white/70">
                                        {design.status.replaceAll('_', ' ')}
                                    </span>
                                </div>
                                <h3 className="font-medium text-[#F6F2EB]">{design.title || design.base_product?.name}</h3>
                                <p className="text-xs text-white/50 mt-1">
                                    by {design.user?.name} · {design.base_product?.sku}
                                </p>
                                <div className="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs text-white/60">
                                    <span className="flex items-center gap-1.5 text-[#C8A96E]">
                                        <ThumbsUp className="w-3.5 h-3.5" /> {design.votes_count} votes
                                    </span>
                                    <span>Tier: {design.user?.membership_tier}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}

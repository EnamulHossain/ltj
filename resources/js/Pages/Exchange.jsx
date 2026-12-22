import { Head, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { Plus, Repeat, ShieldCheck, X } from 'lucide-react';

export default function Exchange({ listings = [], products = [] }) {
    const { auth } = usePage().props;
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState({
        product_id: products[0]?.id || '',
        listing_type: 'resale',
        asking_price: '',
        condition_grade: 'mint',
        description: '',
    });

    const submit = (e) => {
        e.preventDefault();
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        router.post('/exchange', form, {
            preserveScroll: true,
            onSuccess: () => {
                setShowForm(false);
                setForm((p) => ({ ...p, asking_price: '', description: '' }));
            },
        });
    };

    const buyEscrow = (listingId) => {
        if (!auth?.user) {
            router.visit('/login');
            return;
        }
        router.post(`/exchange/${listingId}/purchase`, {}, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="LTJ Exchange — Circular Fashion" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <span className="text-xs uppercase tracking-[0.22em] text-emerald-300 flex items-center gap-2">
                            <Repeat className="w-3.5 h-3.5" /> Fashion Never Dies
                        </span>
                        <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">LTJ Circular Exchange</h1>
                        <p className="mt-2 text-sm text-white/60 max-w-2xl">
                            Verified resale, swap, trade-in, and repair marketplace. Facilitated resales carry a <strong className="text-[#C8A96E]">10% platform commission</strong> with escrow protection.
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={() => (auth?.user ? setShowForm(!showForm) : router.visit('/login'))}
                        className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.16em] cursor-pointer"
                    >
                        {showForm ? <X className="w-4 h-4" /> : <Plus className="w-4 h-4" />}
                        {showForm ? 'Close Form' : 'List an Item'}
                    </button>
                </div>

                {showForm && (
                    <form onSubmit={submit} className="rounded-2xl border border-[#C8A96E]/35 bg-white/[0.03] p-6 mb-10 grid md:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs text-white/60 mb-1">Product</label>
                            <select
                                value={form.product_id}
                                onChange={(e) => setForm((p) => ({ ...p, product_id: e.target.value }))}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-white"
                                required
                            >
                                {products.map((prod) => (
                                    <option key={prod.id} value={prod.id}>{prod.sku} — {prod.name}</option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs text-white/60 mb-1">Listing Type</label>
                            <select
                                value={form.listing_type}
                                onChange={(e) => setForm((p) => ({ ...p, listing_type: e.target.value }))}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-white"
                            >
                                <option value="resale">Resale (10% fee)</option>
                                <option value="swap">Swap</option>
                                <option value="trade_in">Trade-In</option>
                                <option value="repair">Repair Request</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs text-white/60 mb-1">Asking Price (USD)</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                value={form.asking_price}
                                onChange={(e) => setForm((p) => ({ ...p, asking_price: e.target.value }))}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-white"
                            />
                        </div>
                        <div>
                            <label className="block text-xs text-white/60 mb-1">Condition Grade</label>
                            <select
                                value={form.condition_grade}
                                onChange={(e) => setForm((p) => ({ ...p, condition_grade: e.target.value }))}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-white"
                            >
                                <option value="mint">Mint</option>
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="needs_repair">Needs Repair</option>
                            </select>
                        </div>
                        <div className="md:col-span-2">
                            <textarea
                                rows={2}
                                value={form.description}
                                onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}
                                placeholder="Describe garment condition, accessories, or Passport status..."
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-white"
                            />
                        </div>
                        <div className="md:col-span-2 flex justify-end">
                            <button type="submit" className="px-6 py-2.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                Publish Listing
                            </button>
                        </div>
                    </form>
                )}

                <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    {listings.map((item) => (
                        <div key={item.id} className="rounded-2xl border border-white/10 bg-white/[0.02] p-6 flex flex-col justify-between">
                            <div>
                                <div className="flex items-center justify-between mb-4">
                                    <span className="text-[10px] uppercase tracking-[0.18em] px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-200">
                                        {item.listing_type.replaceAll('_', ' ')}
                                    </span>
                                    <span className="text-[10px] uppercase tracking-wider text-white/50">
                                        {item.status.replaceAll('_', ' ')} · {item.condition_grade}
                                    </span>
                                </div>
                                <h2 className="font-serif text-xl text-[#F6F2EB]">{item.product?.name}</h2>
                                <p className="text-xs text-[#C8A96E]/80 mt-0.5">{item.product?.sku} · Seller: {item.seller?.name}</p>
                                <p className="mt-3 text-sm text-white/60">{item.description}</p>
                            </div>

                            <div className="mt-6 pt-4 border-t border-white/10 flex items-center justify-between gap-3">
                                <div>
                                    <span className="text-xl font-semibold text-[#F6F2EB]">
                                        {item.asking_price ? `$${Number(item.asking_price).toFixed(2)}` : 'Swap / Trade'}
                                    </span>
                                    {item.listing_type === 'resale' && item.asking_price && (
                                        <span className="block text-[10px] text-white/45">
                                            10% fee: ${(Number(item.asking_price) * 0.1).toFixed(2)}
                                        </span>
                                    )}
                                </div>

                                {item.status === 'active' && item.listing_type === 'resale' && auth?.user?.id !== item.seller_id ? (
                                    <button
                                        type="button"
                                        onClick={() => buyEscrow(item.id)}
                                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold cursor-pointer"
                                    >
                                        <ShieldCheck className="w-3.5 h-3.5" /> Buy Escrow
                                    </button>
                                ) : (
                                    <span className="inline-flex items-center gap-1 text-xs text-emerald-300">
                                        <ShieldCheck className="w-4 h-4" /> Escrow
                                    </span>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}

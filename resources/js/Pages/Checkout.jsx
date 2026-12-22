import { Head, useForm } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { HeartHandshake, Coins, Award } from 'lucide-react';

export default function Checkout({ items = [], subtotal = 0, maxPointsRedeemable = 0, availableCredit = 0 }) {
    const { data, setData, post, processing } = useForm({
        points_to_redeem: 0,
        use_anniversary_credit: false,
        delivery_mode: 'standard',
        preferred_delivery_date: '',
    });

    const pointsDiscount = Math.min(subtotal, Number(data.points_to_redeem || 0) / 100);
    const afterPoints = Math.max(0, subtotal - pointsDiscount);
    const creditUsed = data.use_anniversary_credit ? Math.min(availableCredit, afterPoints) : 0;
    const total = Math.max(0, afterPoints - creditUsed);

    const submit = (e) => {
        e.preventDefault();
        post('/checkout');
    };

    return (
        <AppLayout>
            <Head title="Checkout" />

            <div className="max-w-4xl mx-auto px-6 py-16">
                <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E]">Atomic Checkout</span>
                <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB] mb-8">Complete Your Order</h1>

                <form onSubmit={submit} className="grid md:grid-cols-2 gap-8">
                    <div className="space-y-6">
                        <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                            <h2 className="font-serif text-xl text-[#F6F2EB] mb-4">Items ({items.length})</h2>
                            <div className="space-y-3">
                                {items.map((item) => (
                                    <div key={item.id} className="flex justify-between text-sm">
                                        <span className="text-white/80">
                                            {item.product?.name} × {item.quantity}
                                        </span>
                                        <span className="text-[#F6F2EB]">
                                            ${(Number(item.unit_price) * item.quantity).toFixed(2)}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="rounded-2xl border border-[#C8A96E]/30 bg-white/[0.02] p-6 space-y-4">
                            <h2 className="font-serif text-xl text-[#F6F2EB] flex items-center gap-2">
                                <Coins className="w-5 h-5 text-[#C8A96E]" /> Redeem Rewards
                            </h2>
                            <div>
                                <label className="block text-xs text-white/60 mb-1">
                                    LTJ Points (100 pts = $1 · Max {maxPointsRedeemable.toLocaleString()} pts)
                                </label>
                                <input
                                    type="number"
                                    min="0"
                                    max={maxPointsRedeemable}
                                    step="100"
                                    value={data.points_to_redeem}
                                    onChange={(e) => setData('points_to_redeem', Math.min(maxPointsRedeemable, Number(e.target.value || 0)))}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2 text-sm text-white"
                                />
                            </div>
                            {availableCredit > 0 && (
                                <label className="flex items-center gap-2.5 text-sm text-white/80 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        checked={data.use_anniversary_credit}
                                        onChange={(e) => setData('use_anniversary_credit', e.target.checked)}
                                    />
                                    <Award className="w-4 h-4 text-sky-300" />
                                    Apply LTJ 365 Credit (${availableCredit.toFixed(2)} available)
                                </label>
                            )}
                        </div>

                        <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6 space-y-4">
                            <h2 className="font-serif text-xl text-[#F6F2EB]">LTJ Delivery · My Fashion Day</h2>
                            <select
                                value={data.delivery_mode}
                                onChange={(e) => setData('delivery_mode', e.target.value)}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-white"
                            >
                                <option value="standard">Standard Regional (2–7 days)</option>
                                <option value="express_24h">Metropolitan Express (24h)</option>
                                <option value="outlet_collection">Outlet Collection (Same Day)</option>
                                <option value="my_fashion_day">My Fashion Day (Scheduled Consolidated)</option>
                            </select>
                            {data.delivery_mode === 'my_fashion_day' && (
                                <div>
                                    <label className="block text-xs text-white/60 mb-1">Preferred Delivery Date</label>
                                    <input
                                        type="date"
                                        value={data.preferred_delivery_date}
                                        onChange={(e) => setData('preferred_delivery_date', e.target.value)}
                                        className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2 text-sm text-white"
                                        required
                                    />
                                </div>
                            )}
                        </div>
                    </div>

                    <div className="rounded-2xl border border-white/15 bg-white/[0.03] p-6 h-fit space-y-4">
                        <h2 className="font-serif text-2xl text-[#F6F2EB]">Payment Summary</h2>
                        <div className="space-y-2 text-sm border-b border-white/10 pb-4">
                            <div className="flex justify-between text-white/70">
                                <span>Subtotal</span>
                                <span>${subtotal.toFixed(2)}</span>
                            </div>
                            {pointsDiscount > 0 && (
                                <div className="flex justify-between text-[#C8A96E]">
                                    <span>LTJ Points ({data.points_to_redeem} pts)</span>
                                    <span>-${pointsDiscount.toFixed(2)}</span>
                                </div>
                            )}
                            {creditUsed > 0 && (
                                <div className="flex justify-between text-sky-300">
                                    <span>LTJ 365 Credit</span>
                                    <span>-${creditUsed.toFixed(2)}</span>
                                </div>
                            )}
                        </div>
                        <div className="flex justify-between text-xl font-semibold text-[#F6F2EB]">
                            <span>Total</span>
                            <span>${total.toFixed(2)}</span>
                        </div>
                        <div className="flex items-start gap-2 rounded-xl bg-emerald-500/10 border border-emerald-500/25 p-3 text-xs text-emerald-200">
                            <HeartHandshake className="w-4 h-4 flex-shrink-0 mt-0.5" />
                            <span>A unique Buy One, Give One contribution ID will be generated immediately for this order.</span>
                        </div>
                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full py-3.5 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                        >
                            {processing ? 'Processing...' : `Place Order ($${total.toFixed(2)})`}
                        </button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}

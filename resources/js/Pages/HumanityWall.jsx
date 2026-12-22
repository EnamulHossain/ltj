import { Head } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Globe2, HeartHandshake, ShieldCheck, CheckCircle2 } from 'lucide-react';

export default function HumanityWall({ totals = {}, territories = [], rules = [] }) {
    return (
        <AppLayout>
            <Head title="Digital Humanity Wall" />

            <div className="max-w-7xl mx-auto px-6 py-16">
                <div className="max-w-3xl mb-12">
                    <span className="text-xs uppercase tracking-[0.22em] text-emerald-300 flex items-center gap-2">
                        <HeartHandshake className="w-4 h-4" /> Buy One, Give One · Verified Ledger
                    </span>
                    <h1 className="mt-2 font-serif text-4xl md:text-5xl text-[#F6F2EB]">
                        You Wear. <span className="text-emerald-300 italic">Someone Else Smiles.</span>
                    </h1>
                    <p className="mt-4 text-sm text-white/65 leading-relaxed">
                        Every eligible LTJ purchase funds a new, locally procured essential garment through verified humanitarian partners. To protect beneficiary privacy and dignity, no beneficiary photographs or personal details are ever required or stored.
                    </p>
                </div>

                {/* Totals */}
                <div className="grid grid-cols-2 md:grid-cols-4 gap-5 mb-12">
                    <div className="rounded-2xl border border-emerald-500/30 bg-emerald-950/20 p-6">
                        <div className="text-xs uppercase tracking-wider text-emerald-300">Total Impacts</div>
                        <div className="mt-2 text-3xl font-serif text-[#F6F2EB]">{totals.all || 0}</div>
                    </div>
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                        <div className="text-xs uppercase tracking-wider text-white/55">Verified</div>
                        <div className="mt-2 text-3xl font-serif text-emerald-300">{totals.verified || 0}</div>
                    </div>
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                        <div className="text-xs uppercase tracking-wider text-white/55">Distributed</div>
                        <div className="mt-2 text-3xl font-serif text-[#F6F2EB]">{totals.distributed || 0}</div>
                    </div>
                    <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6">
                        <div className="text-xs uppercase tracking-wider text-white/55">Active Territories</div>
                        <div className="mt-2 text-3xl font-serif text-[#C8A96E]">{totals.territories || 0}</div>
                    </div>
                </div>

                {/* Territories */}
                <div className="mb-14">
                    <h2 className="font-serif text-2xl text-[#F6F2EB] mb-5 flex items-center gap-2">
                        <Globe2 className="w-5 h-5 text-emerald-400" /> Local Procurement Territories
                    </h2>
                    <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        {territories.map((t) => (
                            <div key={t.id} className="rounded-2xl border border-white/10 bg-white/[0.02] p-5">
                                <div className="flex items-center justify-between mb-2">
                                    <h3 className="font-serif text-xl text-[#F6F2EB]">{t.name}</h3>
                                    <span className="text-[10px] uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-200">
                                        {t.region}
                                    </span>
                                </div>
                                <div className="text-xs text-white/55 flex items-center justify-between pt-3 border-t border-white/10">
                                    <span>{t.impact_count} contributions ({t.verified_count} verified)</span>
                                    <span className="flex items-center gap-1 text-emerald-300">
                                        <CheckCircle2 className="w-3.5 h-3.5" /> {t.partner_count} partner
                                    </span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Donation Rules */}
                <div className="rounded-2xl border border-white/10 bg-white/[0.02] p-6 md:p-8">
                    <div className="flex items-center justify-between mb-5">
                        <h2 className="font-serif text-2xl text-[#F6F2EB] flex items-center gap-2">
                            <ShieldCheck className="w-5 h-5 text-[#C8A96E]" /> Buy One, Give One Category Matrix
                        </h2>
                        <span className="text-[11px] uppercase tracking-wider text-white/45">Planning Estimates</span>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm text-left">
                            <thead className="text-xs uppercase tracking-wider text-white/45 border-b border-white/10">
                                <tr>
                                    <th className="py-3 pr-4">Customer Purchases</th>
                                    <th className="py-3 pr-4">LTJ Donates</th>
                                    <th className="py-3 text-right">Est. Cost Range</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/5">
                                {rules.map((rule) => (
                                    <tr key={rule.id}>
                                        <td className="py-3 pr-4 font-medium text-[#F6F2EB]">{rule.purchased_category}</td>
                                        <td className="py-3 pr-4 text-white/75">{rule.donated_item_category}</td>
                                        <td className="py-3 text-right text-[#C8A96E] font-mono text-xs">
                                            ${Number(rule.estimated_cost_min).toFixed(0)}–${Number(rule.estimated_cost_max).toFixed(0)}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}

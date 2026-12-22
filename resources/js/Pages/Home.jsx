import { Head, Link } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';
import AppLayout from '@/Layouts/AppLayout';
import { ArrowUpRight, Crown, HeartHandshake, Palette, ShieldCheck, Layers } from 'lucide-react';

function useCountdown(targetDate) {
    const target = useMemo(() => (targetDate ? new Date(targetDate).getTime() : Date.now() + 18 * 86400000), [targetDate]);
    const [now, setNow] = useState(Date.now());

    useEffect(() => {
        const id = setInterval(() => setNow(Date.now()), 1000);
        return () => clearInterval(id);
    }, []);

    const diff = Math.max(0, target - now);
    return {
        days: Math.floor(diff / 86400000),
        hours: Math.floor((diff % 86400000) / 3600000),
        minutes: Math.floor((diff % 3600000) / 60000),
        seconds: Math.floor((diff % 60000) / 1000),
    };
}

export default function Home({ every45Drop, featuredFast = [], featuredPrestige = [], metrics = {} }) {
    const countdown = useCountdown(every45Drop?.launch_date);

    return (
        <AppLayout>
            <Head title="The Fashion Democracy" />

            {/* Full-Bleed Editorial Hero (Chanel / Hermès restraint + Nike kinetic energy) */}
            <section className="relative overflow-hidden border-b border-white/[0.08] bg-[#08080A]">
                <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(200,169,110,0.14),transparent_60%)]" />
                <div className="max-w-[1440px] mx-auto px-6 py-28 md:py-40 relative text-center">
                    <p className="text-[10px] md:text-xs uppercase tracking-[0.42em] text-[#C8A96E] mb-6">
                        La Toya Jackson · Maison FAST
                    </p>
                    <h1 className="font-serif text-5xl sm:text-7xl md:text-8xl font-normal tracking-tight leading-[0.98] text-[#F5F1E8]">
                        The Fashion <span className="italic text-[#C8A96E]">Democracy</span>
                    </h1>
                    <p className="mt-8 text-sm md:text-base text-white/60 max-w-xl mx-auto leading-relaxed tracking-wide">
                        Fashion for All. Designed by All. Co-create signature silhouettes, authenticate numbered Prestige editions, and power verified Buy One, Give One impact.
                    </p>

                    <div className="mt-12 flex flex-wrap items-center justify-center gap-4">
                        <Link
                            href="/shop"
                            className="px-9 py-4 bg-[#F5F1E8] text-[#08080A] text-[11px] font-semibold uppercase tracking-[0.26em] hover:bg-[#C8A96E] transition duration-300"
                        >
                            Explore Collection
                        </Link>
                        <Link
                            href="/studio"
                            className="px-9 py-4 border border-white/25 text-[#F5F1E8] text-[11px] font-semibold uppercase tracking-[0.26em] hover:border-[#C8A96E] hover:text-[#C8A96E] transition duration-300 inline-flex items-center gap-2"
                        >
                            <Palette className="w-3.5 h-3.5" /> Enter Studio
                        </Link>
                    </div>
                </div>

                {/* Nike/Adidas Kinetic Drop Ticker + Precision Countdown */}
                <div className="border-t border-white/[0.08] bg-[#0B0B0D]">
                    <div className="max-w-[1440px] mx-auto px-6 py-8 flex flex-col lg:flex-row items-center justify-between gap-6">
                        <div>
                            <div className="text-[10px] uppercase tracking-[0.3em] text-[#C8A96E]">
                                Every 45 · Next Global Release
                            </div>
                            <div className="font-serif text-2xl text-[#F5F1E8] mt-1">
                                {every45Drop?.name || 'Every 45 - Drop 01'}
                            </div>
                        </div>

                        <div className="flex items-center gap-6 md:gap-10">
                            {[
                                ['Days', countdown.days],
                                ['Hours', countdown.hours],
                                ['Min', countdown.minutes],
                                ['Sec', countdown.seconds],
                            ].map(([label, val]) => (
                                <div key={label} className="text-center">
                                    <div className="font-serif text-3xl md:text-4xl text-[#C8A96E] tabular-nums">
                                        {String(val).padStart(2, '0')}
                                    </div>
                                    <div className="text-[9px] uppercase tracking-[0.24em] text-white/40 mt-1">{label}</div>
                                </div>
                            ))}
                        </div>

                        <Link href="/creators" className="text-[10px] uppercase tracking-[0.24em] text-[#F5F1E8] hover:text-[#C8A96E] inline-flex items-center gap-1.5 transition">
                            Vote On Drop 02 <ArrowUpRight className="w-3.5 h-3.5" />
                        </Link>
                    </div>
                </div>
            </section>

            {/* The 6 Pillars (Louis Vuitton / UNIQLO sharp architectural strip) */}
            <section className="border-b border-white/[0.08]">
                <div className="max-w-[1440px] mx-auto grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 divide-x divide-y lg:divide-y-0 divide-white/[0.08]">
                    {[
                        ['Design', 'Your imagination becomes fashion'],
                        ['Decide', 'Your voice shapes collections'],
                        ['Earn', 'Creativity earns LTJ Points'],
                        ['Wear', 'Affordable premium craft'],
                        ['Give', 'Buy One. Give One.'],
                        ['Belong', 'Part of a global legacy'],
                    ].map(([title, sub]) => (
                        <div key={title} className="p-7 text-center hover:bg-white/[0.02] transition">
                            <div className="font-serif text-lg tracking-[0.14em] text-[#C8A96E]">{title}</div>
                            <div className="text-[11px] text-white/45 mt-1.5">{sub}</div>
                        </div>
                    ))}
                </div>
            </section>

            {/* Zara-Crisp Minimal FAST Product Grid */}
            <section className="max-w-[1440px] mx-auto px-6 py-24">
                <div className="flex items-end justify-between mb-12 border-b border-white/[0.08] pb-6">
                    <div>
                        <span className="text-[10px] uppercase tracking-[0.3em] text-[#C8A96E]">90% Allocation · Rapid Luxury</span>
                        <h2 className="mt-2 font-serif text-3xl md:text-5xl text-[#F5F1E8]">LTJ FAST Collection</h2>
                    </div>
                    <Link href="/shop?tier=fast" className="text-[10px] uppercase tracking-[0.24em] text-white/70 hover:text-[#C8A96E] inline-flex items-center gap-1 transition">
                        View All <ArrowUpRight className="w-3.5 h-3.5" />
                    </Link>
                </div>

                <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-px bg-white/[0.08] border border-white/[0.08]">
                    {featuredFast.map((product) => (
                        <Link
                            key={product.id}
                            href={product.is_customizable ? '/studio' : '/shop'}
                            className="group bg-[#08080A] p-7 flex flex-col justify-between min-h-[340px] hover:bg-[#0E0E11] transition duration-300"
                        >
                            <div className="flex items-center justify-between">
                                <span className="text-[9px] font-mono uppercase tracking-[0.22em] text-white/40">{product.sku}</span>
                                {product.is_customizable && (
                                    <span className="text-[9px] uppercase tracking-[0.2em] text-[#C8A96E]">Customizable</span>
                                )}
                            </div>

                            <div className="my-10 flex justify-center">
                                <Layers className="w-12 h-12 text-[#C8A96E]/25 group-hover:text-[#C8A96E]/70 group-hover:scale-110 transition duration-500" />
                            </div>

                            <div>
                                <h3 className="text-sm font-medium tracking-wide text-[#F5F1E8]">{product.name}</h3>
                                <div className="mt-3 flex items-center justify-between border-t border-white/[0.08] pt-3">
                                    <span className="font-serif text-lg text-[#C8A96E]">${Number(product.base_price).toFixed(2)}</span>
                                    <span className="text-[10px] uppercase tracking-[0.2em] text-white/45 group-hover:text-[#F5F1E8] transition">
                                        {product.is_customizable ? 'Tailor →' : 'Discover →'}
                                    </span>
                                </div>
                            </div>
                        </Link>
                    ))}
                </div>
            </section>

            {/* Cartier / Rolex Vault: LTJ Prestige Legacy */}
            <section className="border-y border-[#C8A96E]/20 bg-[#0C0A07]">
                <div className="max-w-[1440px] mx-auto px-6 py-24">
                    <div className="text-center max-w-2xl mx-auto mb-16">
                        <Crown className="w-5 h-5 text-[#C8A96E] mx-auto mb-4" />
                        <span className="text-[10px] uppercase tracking-[0.36em] text-[#C8A96E]">Own A Piece Of The Legacy</span>
                        <h2 className="mt-3 font-serif text-4xl md:text-5xl text-[#F5F1E8]">LTJ Prestige Vault</h2>
                        <p className="mt-4 text-xs md:text-sm text-white/55">
                            10% limited allocation. Serialized Italian craftsmanship embedded with secure RFID/NFC Digital Passports.
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 gap-8">
                        {featuredPrestige.map((product) => (
                            <div
                                key={product.id}
                                className="border border-[#C8A96E]/30 bg-[#08080A] p-10 flex flex-col justify-between min-h-[300px]"
                            >
                                <div className="flex items-center justify-between text-[10px] uppercase tracking-[0.24em]">
                                    <span className="text-[#C8A96E]">{product.sku}</span>
                                    <span className="text-white/50 flex items-center gap-1.5">
                                        <ShieldCheck className="w-3.5 h-3.5 text-[#C8A96E]" /> NFC Authenticated
                                    </span>
                                </div>
                                <div className="my-8">
                                    <h3 className="font-serif text-3xl text-[#F5F1E8]">{product.name}</h3>
                                    <p className="mt-3 text-xs text-white/55 leading-relaxed">{product.description}</p>
                                </div>
                                <div className="flex items-center justify-between border-t border-white/[0.08] pt-5">
                                    <span className="font-serif text-2xl text-[#C8A96E]">
                                        ${Number(product.base_price).toLocaleString(undefined, { minimumFractionDigits: 2 })}
                                    </span>
                                    <Link
                                        href="/auctions"
                                        className="text-[10px] uppercase tracking-[0.24em] text-[#F5F1E8] hover:text-[#C8A96E] inline-flex items-center gap-1 transition"
                                    >
                                        Enter Vault <ArrowUpRight className="w-3.5 h-3.5" />
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Hermès-Style Quiet Humanitarian Statement */}
            <section className="max-w-[1440px] mx-auto px-6 py-24 text-center">
                <HeartHandshake className="w-6 h-6 text-emerald-400 mx-auto mb-5" />
                <div className="text-[10px] uppercase tracking-[0.34em] text-emerald-300">LTJ Humanity · Verified Ledger</div>
                <div className="mt-4 font-serif text-6xl md:text-7xl text-[#F5F1E8] tabular-nums">
                    {((metrics.humanityImpacts || 0) + 12480).toLocaleString()}
                </div>
                <p className="mt-4 text-xs md:text-sm text-white/55 max-w-lg mx-auto">
                    You Wear. Someone Else Smiles. Every qualifying order funds a new, locally procured essential garment across 6 active territories with strict beneficiary dignity.
                </p>
                <div className="mt-8">
                    <Link
                        href="/humanity-wall"
                        className="inline-flex items-center gap-2 px-8 py-3.5 border border-emerald-500/40 text-emerald-200 text-[11px] uppercase tracking-[0.24em] hover:bg-emerald-500/10 transition"
                    >
                        View Digital Humanity Wall <ArrowUpRight className="w-3.5 h-3.5" />
                    </Link>
                </div>
            </section>
        </AppLayout>
    );
}

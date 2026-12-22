import { Link, usePage } from '@inertiajs/react';
import { Crown, HeartHandshake, ShoppingBag, User, LogOut, Menu, X } from 'lucide-react';
import { useState } from 'react';

export default function AppLayout({ children }) {
    const { auth, flash, cartCount = 0 } = usePage().props;
    const user = auth?.user;
    const [mobileOpen, setMobileOpen] = useState(false);

    const navLinks = [
        { label: 'Catalog', href: '/shop' },
        { label: 'Studio', href: '/studio' },
        { label: 'Creators', href: '/creators' },
        { label: 'Auctions', href: '/auctions' },
        { label: 'Exchange', href: '/exchange' },
        { label: 'Community', href: '/community' },
        { label: 'Humanity', href: '/humanity-wall' },
    ];

    return (
        <div className="min-h-screen flex flex-col bg-[#08080A] text-[#F5F1E8] selection:bg-[#C8A96E]/30 selection:text-[#F5F1E8]">
            {/* Minimal Luxury Announcement Strip (Hermès / Chanel rhythm) */}
            <div className="border-b border-white/[0.06] bg-[#050506] text-[10px] uppercase tracking-[0.28em] text-[#C8A96E]/90 text-center py-2 px-4">
                Every 45 Days. New Designs. New Dreams. &nbsp;·&nbsp; Buy One, Give One Worldwide
            </div>

            {/* Editorial Navigation Bar (Louis Vuitton / Zara minimal precision) */}
            <header className="sticky top-0 z-50 border-b border-white/[0.08] bg-[#08080A]/90 backdrop-blur-xl">
                <div className="max-w-[1440px] mx-auto px-6 h-20 flex items-center justify-between gap-4">
                    {/* Left: Mobile Menu + Primary Nav */}
                    <div className="flex items-center gap-6 flex-1">
                        <button
                            type="button"
                            onClick={() => setMobileOpen(!mobileOpen)}
                            className="lg:hidden p-2 text-white/70 hover:text-white cursor-pointer"
                            aria-label="Toggle Menu"
                        >
                            {mobileOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
                        </button>
                        <nav className="hidden lg:flex items-center gap-6 text-[10px] uppercase tracking-[0.22em] text-white/65">
                            {navLinks.slice(0, 4).map((item) => (
                                <Link key={item.href} href={item.href} className="hover:text-[#C8A96E] transition duration-200">
                                    {item.label}
                                </Link>
                            ))}
                        </nav>
                    </div>

                    {/* Center: Iconic Wordmark (Chanel / Cartier symmetry) */}
                    <Link href="/" className="flex flex-col items-center group flex-shrink-0">
                        <span className="font-serif text-xl md:text-2xl tracking-[0.26em] text-[#F5F1E8] group-hover:text-[#C8A96E] transition">
                            LA TOYA <span className="text-[#C8A96E]">FAST</span>
                        </span>
                        <span className="text-[9px] uppercase tracking-[0.36em] text-white/45 mt-0.5">
                            The Fashion Democracy
                        </span>
                    </Link>

                    {/* Right: Secondary Nav + Actions */}
                    <div className="flex items-center justify-end gap-5 flex-1">
                        <nav className="hidden xl:flex items-center gap-6 text-[10px] uppercase tracking-[0.22em] text-white/65">
                            {navLinks.slice(4).map((item) => (
                                <Link key={item.href} href={item.href} className="hover:text-[#C8A96E] transition duration-200">
                                    {item.label}
                                </Link>
                            ))}
                        </nav>

                        <Link href="/cart" className="relative p-1.5 text-white/75 hover:text-[#C8A96E] transition" title="Shopping Bag">
                            <ShoppingBag className="w-4 h-4" />
                            {cartCount > 0 && (
                                <span className="absolute -top-1 -right-1.5 w-4 h-4 rounded-full bg-[#C8A96E] text-[#08080A] text-[9px] font-bold flex items-center justify-center">
                                    {cartCount}
                                </span>
                            )}
                        </Link>

                        {user ? (
                            <div className="flex items-center gap-2.5">
                                <Link
                                    href="/dashboard"
                                    className="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 border border-[#C8A96E]/40 text-[10px] uppercase tracking-[0.16em] text-[#C8A96E] hover:bg-[#C8A96E]/10 transition"
                                >
                                    <User className="w-3 h-3" /> {user.points_balance.toLocaleString()} pts
                                </Link>
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    className="p-1.5 text-white/50 hover:text-white transition cursor-pointer"
                                    title="Sign out"
                                >
                                    <LogOut className="w-4 h-4" />
                                </Link>
                            </div>
                        ) : (
                            <Link
                                href="/login"
                                className="px-4 py-1.5 border border-white/25 text-[10px] uppercase tracking-[0.22em] text-[#F5F1E8] hover:border-[#C8A96E] hover:text-[#C8A96E] transition"
                            >
                                Sign In
                            </Link>
                        )}
                    </div>
                </div>

                {/* Mobile Drawer */}
                {mobileOpen && (
                    <div className="lg:hidden border-t border-white/10 bg-[#08080A] px-6 py-4 space-y-3">
                        {navLinks.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                onClick={() => setMobileOpen(false)}
                                className="block text-xs uppercase tracking-[0.22em] text-white/75 hover:text-[#C8A96E] py-1"
                            >
                                {item.label}
                            </Link>
                        ))}
                        <a href="/admin/dashboard" className="block text-xs uppercase tracking-[0.22em] text-[#C8A96E] pt-2 border-t border-white/10">
                            Admin Command Center ↗
                        </a>
                    </div>
                )}
            </header>

            <main className="flex-1">
                {flash?.success && (
                    <div className="max-w-7xl mx-auto px-6 pt-5">
                        <div className="border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs tracking-wide text-emerald-200">
                            {flash.success}
                        </div>
                    </div>
                )}
                {flash?.error && (
                    <div className="max-w-7xl mx-auto px-6 pt-5">
                        <div className="border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs tracking-wide text-rose-200">
                            {flash.error}
                        </div>
                    </div>
                )}
                {children}
            </main>

            {/* Quiet Luxury Footer (Cartier / Rolex precision) */}
            <footer className="border-t border-white/[0.08] bg-[#050506]">
                <div className="max-w-[1440px] mx-auto px-6 py-16 grid md:grid-cols-4 gap-10">
                    <div className="md:col-span-2">
                        <div className="flex items-center gap-2.5 text-[#C8A96E] mb-3">
                            <Crown className="w-4 h-4" />
                            <span className="font-serif text-lg tracking-[0.24em] text-[#F5F1E8]">LA TOYA FAST</span>
                        </div>
                        <p className="text-xs text-white/50 leading-relaxed max-w-md">
                            Fashion for All. Designed by All. An integrated global ecosystem uniting affordable luxury, community co-creation, RFID/NFC authentication, circular exchange, and verified humanitarian impact.
                        </p>
                    </div>
                    <div className="space-y-2.5 text-[11px] uppercase tracking-[0.18em] text-white/55">
                        <div className="text-[#C8A96E] mb-3">Ecosystem</div>
                        <Link href="/shop" className="block hover:text-white transition">Catalog</Link>
                        <Link href="/studio" className="block hover:text-white transition">Design Studio</Link>
                        <Link href="/creators" className="block hover:text-white transition">Creators</Link>
                        <Link href="/exchange" className="block hover:text-white transition">Circular Exchange</Link>
                    </div>
                    <div className="space-y-2.5 text-[11px] uppercase tracking-[0.18em] text-white/55">
                        <div className="text-[#C8A96E] mb-3">Impact & Access</div>
                        <Link href="/humanity-wall" className="flex items-center gap-1.5 hover:text-emerald-300 transition">
                            <HeartHandshake className="w-3.5 h-3.5" /> Humanity Wall
                        </Link>
                        <Link href="/auctions" className="block hover:text-white transition">Archive Auctions</Link>
                        <Link href="/community" className="block hover:text-white transition">Fashion Parliament</Link>
                        <a href="/admin/dashboard" className="block text-[#C8A96E]/80 hover:text-[#C8A96E] transition">Admin Portal ↗</a>
                    </div>
                </div>
                <div className="border-t border-white/[0.06] py-6 px-6 text-center text-[10px] uppercase tracking-[0.26em] text-white/35">
                    © {new Date().getFullYear()} La Toya Jackson (FAST) · The Fashion Democracy
                </div>
            </footer>
        </div>
    );
}

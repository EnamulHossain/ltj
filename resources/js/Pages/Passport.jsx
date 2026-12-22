import { Head } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { ShieldCheck, Globe2, QrCode, HeartHandshake, User } from 'lucide-react';

export default function Passport({ passport }) {
    return (
        <AppLayout>
            <Head title={`Passport · ${passport.qr_code}`} />

            <div className="max-w-2xl mx-auto px-6 py-16">
                <div className="rounded-2xl border border-[#C8A96E]/40 bg-gradient-to-br from-[#1A1610] to-[#0B0A08] p-8">
                    <div className="flex items-center justify-between mb-6">
                        <span className="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-[#C8A96E]">
                            <QrCode className="w-4 h-4" /> LTJ Digital Passport
                        </span>
                        <span className={`inline-flex items-center gap-1.5 text-xs px-3 py-1 rounded-full ${
                            passport.is_authentic ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300'
                        }`}>
                            <ShieldCheck className="w-3.5 h-3.5" />
                            {passport.is_authentic ? 'Authenticated' : 'Unverified'}
                        </span>
                    </div>

                    <h1 className="font-serif text-3xl text-[#F6F2EB]">{passport.product?.name}</h1>
                    <p className="text-xs font-mono text-[#C8A96E] mt-1">{passport.qr_code} · {passport.product?.sku}</p>

                    <div className="mt-8 space-y-3 text-sm">
                        <div className="rounded-xl bg-[#0A0A0B] border border-white/10 p-4 flex justify-between">
                            <span className="text-white/50 flex items-center gap-2"><Globe2 className="w-4 h-4" /> Origin</span>
                            <span className="text-[#F6F2EB] font-medium">{passport.origin_country}</span>
                        </div>
                        <div className="rounded-xl bg-[#0A0A0B] border border-white/10 p-4 flex justify-between">
                            <span className="text-white/50 flex items-center gap-2"><User className="w-4 h-4" /> Designer</span>
                            <span className="text-[#F6F2EB] font-medium">{passport.designer?.name || 'LTJ Studio'}</span>
                        </div>
                        <div className="rounded-xl bg-[#0A0A0B] border border-white/10 p-4 flex justify-between">
                            <span className="text-white/50">RFID UID</span>
                            <span className="font-mono text-xs text-white/80">{passport.rfid_uid || '—'}</span>
                        </div>
                        <div className="rounded-xl bg-[#0A0A0B] border border-white/10 p-4 flex justify-between">
                            <span className="text-white/50">NFC Token</span>
                            <span className="font-mono text-xs text-white/80">{passport.nfc_token || '—'}</span>
                        </div>
                        {passport.order?.humanity_contribution_id && (
                            <div className="rounded-xl bg-emerald-950/30 border border-emerald-500/30 p-4 flex justify-between">
                                <span className="text-emerald-300 flex items-center gap-2">
                                    <HeartHandshake className="w-4 h-4" /> Humanity Impact
                                </span>
                                <span className="font-mono text-xs text-emerald-200">
                                    {passport.order.humanity_contribution_id}
                                </span>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}

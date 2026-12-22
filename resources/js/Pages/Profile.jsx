import { Head, useForm } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Ruler, UserCheck } from 'lucide-react';

export default function Profile({ profile, measurement }) {
    const { data, setData, put, processing, errors } = useForm({
        name: profile?.name || '',
        phone: profile?.phone || '',
        country: profile?.country || '',
        chest: measurement?.chest || '',
        waist: measurement?.waist || '',
        hips: measurement?.hips || '',
        height: measurement?.height || '',
        fit_preference: measurement?.fit_preference || 'regular',
    });

    const submit = (e) => {
        e.preventDefault();
        put('/profile');
    };

    return (
        <AppLayout>
            <Head title="Profile & Measurements" />

            <div className="max-w-3xl mx-auto px-6 py-16">
                <div className="mb-8">
                    <span className="text-xs uppercase tracking-[0.22em] text-[#C8A96E]">IdentityCRM</span>
                    <h1 className="mt-2 font-serif text-4xl text-[#F6F2EB]">Fashion Profile & Measurements</h1>
                    <p className="mt-2 text-sm text-white/60">
                        Complete your country and height to unlock your one-time <strong className="text-[#C8A96E]">100 LTJ Points</strong> profile bonus.
                    </p>
                </div>

                <form onSubmit={submit} className="rounded-2xl border border-white/15 bg-white/[0.02] p-8 space-y-8">
                    <div>
                        <h2 className="text-sm font-semibold uppercase tracking-[0.16em] text-[#C8A96E] flex items-center gap-2 mb-4">
                            <UserCheck className="w-4 h-4" /> Personal Identity
                        </h2>
                        <div className="grid md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-xs text-white/60 mb-1.5">Full Name</label>
                                <input
                                    type="text"
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                    required
                                />
                                {errors.name && <p className="text-xs text-rose-400 mt-1">{errors.name}</p>}
                            </div>
                            <div>
                                <label className="block text-xs text-white/60 mb-1.5">Phone</label>
                                <input
                                    type="text"
                                    value={data.phone}
                                    onChange={(e) => setData('phone', e.target.value)}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                />
                            </div>
                            <div className="md:col-span-2">
                                <label className="block text-xs text-white/60 mb-1.5">Country</label>
                                <input
                                    type="text"
                                    value={data.country}
                                    onChange={(e) => setData('country', e.target.value)}
                                    className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                />
                            </div>
                        </div>
                    </div>

                    <div className="border-t border-white/10 pt-6">
                        <h2 className="text-sm font-semibold uppercase tracking-[0.16em] text-[#C8A96E] flex items-center gap-2 mb-4">
                            <Ruler className="w-4 h-4" /> Body Measurements (cm)
                        </h2>
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                            {['chest', 'waist', 'hips', 'height'].map((field) => (
                                <div key={field}>
                                    <label className="block text-xs capitalize text-white/60 mb-1.5">{field}</label>
                                    <input
                                        type="number"
                                        step="0.1"
                                        value={data[field]}
                                        onChange={(e) => setData(field, e.target.value)}
                                        className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-3 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                    />
                                </div>
                            ))}
                        </div>
                        <div className="mt-4">
                            <label className="block text-xs text-white/60 mb-1.5">Fit Preference</label>
                            <select
                                value={data.fit_preference}
                                onChange={(e) => setData('fit_preference', e.target.value)}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                            >
                                {['slim', 'tailored', 'regular', 'relaxed', 'oversized'].map((fit) => (
                                    <option key={fit} value={fit}>{fit.charAt(0).toUpperCase() + fit.slice(1)}</option>
                                ))}
                            </select>
                        </div>
                    </div>

                    <div className="flex justify-end pt-2">
                        <button
                            type="submit"
                            disabled={processing}
                            className="px-7 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition cursor-pointer"
                        >
                            {processing ? 'Saving...' : 'Save Fashion Profile'}
                        </button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}

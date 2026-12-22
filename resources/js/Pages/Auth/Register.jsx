import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Crown } from 'lucide-react';

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        country: '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/register');
    };

    return (
        <AppLayout>
            <Head title="Join The Fashion Democracy" />

            <div className="max-w-md mx-auto px-6 py-16">
                <div className="rounded-2xl border border-white/15 bg-white/[0.03] p-8">
                    <div className="flex flex-col items-center text-center mb-8">
                        <div className="w-12 h-12 rounded-full border border-[#C8A96E]/50 bg-[#C8A96E]/10 flex items-center justify-center mb-4">
                            <Crown className="w-5 h-5 text-[#C8A96E]" />
                        </div>
                        <h1 className="font-serif text-3xl text-[#F6F2EB]">Join as LTJ Citizen</h1>
                        <p className="text-xs text-white/55 mt-1">
                            Free membership · Earn 100 LTJ Points when you complete your profile.
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-4">
                        <div>
                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-1.5">Full Name</label>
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
                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-1.5">Email</label>
                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                required
                            />
                            {errors.email && <p className="text-xs text-rose-400 mt-1">{errors.email}</p>}
                        </div>

                        <div>
                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-1.5">Country</label>
                            <input
                                type="text"
                                value={data.country}
                                onChange={(e) => setData('country', e.target.value)}
                                placeholder="e.g. Oman, Bangladesh, UK"
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                            />
                        </div>

                        <div>
                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-1.5">Password</label>
                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                required
                            />
                            {errors.password && <p className="text-xs text-rose-400 mt-1">{errors.password}</p>}
                        </div>

                        <div>
                            <label className="block text-xs uppercase tracking-[0.16em] text-white/60 mb-1.5">Confirm Password</label>
                            <input
                                type="password"
                                value={data.password_confirmation}
                                onChange={(e) => setData('password_confirmation', e.target.value)}
                                className="w-full rounded-xl bg-[#0A0A0B] border border-white/15 px-4 py-2.5 text-sm text-[#F6F2EB] focus:border-[#C8A96E] focus:outline-none"
                                required
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full mt-2 py-3 rounded-full bg-[#C8A96E] text-[#0A0A0B] text-xs font-semibold uppercase tracking-[0.18em] hover:bg-[#D8BB84] transition disabled:opacity-60 cursor-pointer"
                        >
                            {processing ? 'Creating Account...' : 'Create Citizen Account'}
                        </button>
                    </form>

                    <div className="mt-6 pt-5 border-t border-white/10 text-center text-xs text-white/50">
                        Already a member?{' '}
                        <Link href="/login" className="text-[#C8A96E] hover:underline">
                            Sign In
                        </Link>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}

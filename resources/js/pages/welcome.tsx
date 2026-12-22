import { Head, Link } from '@inertiajs/react';
import { ArrowRight, BookOpen, Sparkles } from 'lucide-react';
import { feed, login } from '@/routes';

export default function Welcome() {
    return (
        <>
            <Head title="Fresh Blogs — Fikirlerin taze akışı" />
            <main className="min-h-svh overflow-hidden bg-[#f5f5f7] text-[#1d1d1f] dark:bg-[#101312] dark:text-[#f5f7f5]">
                <nav className="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-6 lg:px-10">
                    <Link href="/" className="flex items-center gap-3 text-sm font-semibold tracking-tight">
                        <span className="flex size-9 items-center justify-center rounded-full bg-[#0b6e4f] text-white shadow-lg shadow-[#0b6e4f]/20">
                            <Sparkles className="size-4" aria-hidden="true" />
                        </span>
                        Fresh Blogs
                    </Link>
                    <div className="flex items-center gap-3">
                        <Link href={feed()} className="hidden rounded-full px-4 py-2 text-sm font-medium text-[#515154] transition hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">
                            Keşfet
                        </Link>
                        <Link href={login()} className="rounded-full bg-[#1d1d1f] px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 dark:bg-white dark:text-[#101312]">
                            Giriş yap
                        </Link>
                    </div>
                </nav>
                <section className="mx-auto grid min-h-[calc(100svh-88px)] w-full max-w-7xl items-center gap-12 px-6 pb-16 pt-10 lg:grid-cols-[1fr_0.85fr] lg:px-10 lg:pb-24">
                    <div className="relative z-10 max-w-2xl">
                        <p className="mb-6 inline-flex items-center gap-2 rounded-full border border-black/10 bg-white/70 px-4 py-2 text-sm font-medium text-[#0b6e4f] backdrop-blur-xl dark:border-white/10 dark:bg-white/5 dark:text-[#63d8b5]"><BookOpen className="size-4" aria-hidden="true" /> Teknoloji, tasarım ve üretkenlik</p>
                        <h1 className="max-w-xl text-5xl leading-[0.98] font-semibold tracking-[-0.06em] sm:text-7xl lg:text-8xl">İyi fikirler,<span className="block text-[#0b6e4f] dark:text-[#63d8b5]">taze bir akışta.</span></h1>
                        <p className="mt-8 max-w-lg text-lg leading-8 text-[#515154] dark:text-[#a9b2ae]">Fresh Blogs, öğrenmek, üretmek ve düşünmek isteyen insanların kısa ve uzun okumalarını bir araya getirir.</p>
                        <div className="mt-10 flex flex-wrap items-center gap-3"><Link href={feed()} className="inline-flex min-h-12 items-center gap-2 rounded-full bg-[#0b6e4f] px-6 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#095d43] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0b6e4f]">Akışı keşfet <ArrowRight className="size-4" aria-hidden="true" /></Link><Link href={login()} className="inline-flex min-h-12 items-center rounded-full border border-black/10 bg-white/70 px-6 text-sm font-semibold transition hover:bg-white dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">Yazmaya başla</Link></div>
                    </div>
                    <div className="relative flex min-h-[360px] items-center justify-center lg:min-h-[540px]" aria-label="Fresh Blogs fikir küresi"><div className="fresh-orbit fresh-orbit-one" /><div className="fresh-orbit fresh-orbit-two" /><div className="fresh-orbit fresh-orbit-three" /><div className="fresh-orbit-core"><Sparkles className="size-12 text-white/90" aria-hidden="true" /></div><span className="absolute bottom-10 rounded-full border border-black/10 bg-white/70 px-4 py-2 text-xs font-medium text-[#515154] backdrop-blur-xl dark:border-white/10 dark:bg-white/5 dark:text-[#a9b2ae]">fikirlerini paylaş</span></div>
                </section>
            </main>
        </>
    );
}

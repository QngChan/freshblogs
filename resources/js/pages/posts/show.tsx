import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Clock3, MessageCircle } from 'lucide-react';
import { feed } from '@/routes';

type Comment = { id: number; body: string; createdAt: string | null; user: { id: number; name: string } };
type Props = { post: { title: string; excerpt: string | null; body: string; readTimeMinutes: number; publishedAt: string | null; author: { name: string }; categories: { name: string; slug: string }[]; comments: Comment[] } };

export default function Show({ post }: Props) {
    return (
        <>
            <Head title={post.title} />
            <main className="min-h-full bg-[#f5f5f7] px-4 py-8 text-[#1d1d1f] dark:bg-[#101312] dark:text-[#f5f7f5] sm:px-6 lg:px-10"><article className="mx-auto max-w-3xl"><Link href={feed()} className="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-[#515154] hover:text-[#0b6e4f] dark:text-[#a9b2ae] dark:hover:text-[#63d8b5]"><ArrowLeft className="size-4" aria-hidden="true" /> Akışa dön</Link><header className="mt-12 border-b border-black/10 pb-8 dark:border-white/10"><div className="flex flex-wrap gap-2">{post.categories.map((category) => <span key={category.slug} className="rounded-full bg-[#0b6e4f]/10 px-3 py-1.5 text-xs font-semibold text-[#0b6e4f] dark:text-[#63d8b5]">{category.name}</span>)}</div><h1 className="mt-5 text-4xl leading-tight font-semibold tracking-[-0.05em] sm:text-6xl">{post.title}</h1>{post.excerpt && <p className="mt-5 text-lg leading-8 text-[#515154] dark:text-[#a9b2ae]">{post.excerpt}</p>}<div className="mt-7 flex flex-wrap items-center gap-4 text-sm text-[#515154] dark:text-[#a9b2ae]"><span className="font-semibold text-[#1d1d1f] dark:text-[#f5f7f5]">{post.author.name}</span><span>{post.publishedAt ? new Date(post.publishedAt).toLocaleDateString('tr-TR') : 'Taslak'}</span><span className="inline-flex items-center gap-1.5"><Clock3 className="size-4" aria-hidden="true" /> {post.readTimeMinutes} dk</span></div></header><div className="mt-10 whitespace-pre-wrap text-lg leading-9 text-[#1d1d1f] dark:text-[#f5f7f5]">{post.body}</div><section className="mt-16 border-t border-black/10 pt-8 dark:border-white/10"><h2 className="flex items-center gap-2 text-xl font-semibold"><MessageCircle className="size-5 text-[#0b6e4f] dark:text-[#63d8b5]" aria-hidden="true" /> Yorumlar ({post.comments.length})</h2><div className="mt-5 grid gap-3">{post.comments.map((comment) => <div key={comment.id} className="rounded-2xl bg-white p-4 dark:bg-white/5"><div className="flex items-center justify-between text-xs font-semibold"><span>{comment.user.name}</span><span className="font-normal text-[#515154] dark:text-[#a9b2ae]">{comment.createdAt}</span></div><p className="mt-2 text-sm leading-6 text-[#515154] dark:text-[#a9b2ae]">{comment.body}</p></div>)}</div></section></article></main>
        </>
    );
}

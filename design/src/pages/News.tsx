import { ArrowRight, CalendarDays, Share2 } from "lucide-react";
import { go, useFakeLoading, useStore } from "../store";
import { NewsCard } from "../components/Cards";
import {
  Breadcrumb,
  Button,
  CardSkeleton,
  EmptyState,
  PageHeader,
  Skeleton,
} from "../components/ui";

export function NewsList() {
  const { news } = useStore();
  const loading = useFakeLoading("news");
  const [first, ...rest] = news;
  return (
    <>
      <PageHeader
        title="ዜና"
        sub="ከግቢ ጉባኤያችን የሚወጡ ወቅታዊ ዜናዎች፣ የበዓላት ዘገባዎችና የአገልግሎት መረጃዎች።"
        crumbs={[{ label: "መነሻ", href: "#/" }, { label: "ዜና" }]}
      />
      <section className="mx-auto max-w-7xl px-5 pt-12 md:px-8">
        {loading ? (
          <div className="grid gap-6 md:grid-cols-3">
            {Array.from({ length: 6 }, (_, k) => (
              <CardSkeleton key={k} />
            ))}
          </div>
        ) : !first ? (
          <EmptyState title="ምንም ዜና የለም" desc="በአሁኑ ጊዜ የተለጠፈ ዜና የለም። ቆይተው ይመለሱ።" />
        ) : (
          <>
            <NewsCard n={first} featured />
            <div className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {rest.map((n) => (
                <NewsCard key={n.id} n={n} />
              ))}
            </div>
          </>
        )}
      </section>
    </>
  );
}

export function NewsDetail({ id }: { id: string }) {
  const { news, notify } = useStore();
  const n = news.find((x) => x.id === id);
  const loading = useFakeLoading("news-" + id, 500);
  if (!n)
    return (
      <div className="mx-auto max-w-3xl px-5 py-24">
        <EmptyState
          title="ዜናው አልተገኘም"
          action={<Button onClick={() => go("/news")}>ወደ ዜናዎች ተመለስ</Button>}
        />
      </div>
    );
  const related = news.filter((x) => x.id !== id).slice(0, 3);
  return (
    <>
      <article className="mx-auto max-w-4xl px-5 pt-10 md:px-8">
        <Breadcrumb
          items={[{ label: "መነሻ", href: "#/" }, { label: "ዜና", href: "#/news" }, { label: n.tag }]}
        />
        <div className="mt-6 flex items-center gap-3 text-sm">
          <span className="rounded-full bg-gold-100 px-3 py-1 font-semibold text-gold-700">
            {n.tag}
          </span>
          <span className="flex items-center gap-1.5 text-neutral-500">
            <CalendarDays className="size-4" /> {n.date}
          </span>
        </div>
        <h1 className="mt-4 font-serif text-3xl leading-tight font-bold text-royal-800 md:text-5xl">
          {n.title}
        </h1>
        <p className="mt-4 text-lg leading-relaxed text-neutral-600">{n.excerpt}</p>
        <div className="mt-8 overflow-hidden rounded-2xl shadow-lift">
          {loading ? (
            <Skeleton className="aspect-[16/9] rounded-none" />
          ) : (
            <img src={n.image} alt={n.title} className="aspect-[16/9] w-full object-cover" />
          )}
        </div>
        <div className="mx-auto mt-10 max-w-2xl space-y-6 text-[17px] leading-[2] text-neutral-800">
          {loading ? (
            <div className="space-y-3">
              {Array.from({ length: 6 }, (_, k) => (
                <Skeleton key={k} className="h-4 w-full" />
              ))}
            </div>
          ) : (
            n.body.map((p, i) => (
              <p
                key={i}
                className={
                  i === 0
                    ? "first-letter:float-left first-letter:mr-2 first-letter:font-serif first-letter:text-6xl first-letter:leading-none first-letter:text-gold-600"
                    : ""
                }
              >
                {p}
              </p>
            ))
          )}
          <div className="flex items-center justify-between border-t border-royal-800/10 pt-6">
            <a
              href="#/news"
              className="inline-flex items-center gap-2 text-sm font-semibold text-royal-800 hover:text-gold-700"
            >
              <ArrowRight className="size-4 rotate-180" /> ወደ ዜናዎች ተመለስ
            </a>
            <Button variant="secondary" size="sm" onClick={() => notify("ማገናኛው ተቀድቷል")}>
              <Share2 className="size-4" /> አጋራ
            </Button>
          </div>
        </div>
      </article>
      <section className="mx-auto mt-20 max-w-7xl px-5 md:px-8">
        <h2 className="font-serif text-2xl font-bold text-royal-800">ተዛማጅ ዜናዎች</h2>
        <div className="mt-6 grid gap-6 md:grid-cols-3">
          {related.map((r) => (
            <NewsCard key={r.id} n={r} />
          ))}
        </div>
      </section>
    </>
  );
}

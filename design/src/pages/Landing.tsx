import { useEffect, useState } from "react";
import { ArrowLeft, BookOpen, ChevronLeft, ChevronRight, Heart, Users } from "lucide-react";
import { ANCESTORS } from "../data";
import { useFakeLoading, useStore } from "../store";
import { CourseCard, NewsCard } from "../components/Cards";
import { AncestorGlyph, Button, CardSkeleton, CrossMark, SectionTitle, cx } from "../components/ui";

function Hero() {
  const { news } = useStore();
  const slides = news.slice(0, 4);
  const [i, setI] = useState(0);
  const [paused, setPaused] = useState(false);

  useEffect(() => {
    if (paused) return;
    const t = setInterval(() => setI((x) => (x + 1) % slides.length), 6500);
    return () => clearInterval(t);
  }, [paused, slides.length]);

  const prev = () => setI((x) => (x - 1 + slides.length) % slides.length);
  const next = () => setI((x) => (x + 1) % slides.length);

  return (
    <section
      className="relative h-[78vh] min-h-[540px] overflow-hidden bg-royal-950 md:h-[70vh] md:min-h-[600px]"
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
    >
      {slides.map((s, idx) => (
        <div
          key={s.id}
          className={cx(
            "absolute inset-0 transition-opacity duration-1000",
            idx === i ? "opacity-100" : "pointer-events-none opacity-0",
          )}
          aria-hidden={idx !== i}
        >
          <img
            src={s.image}
            alt=""
            className={cx("size-full object-cover", idx === i && "animate-ken-burns")}
          />
          <div className="absolute inset-0 bg-gradient-to-r from-royal-950/90 via-royal-950/60 to-royal-950/20" />
          <div className="absolute inset-0 bg-gradient-to-t from-royal-950/80 via-transparent to-royal-950/40" />
        </div>
      ))}
      <CrossMark
        className="absolute top-1/2 -right-20 hidden size-[520px] -translate-y-1/2 text-gold-400/[0.07] lg:block"
        strokeWidth={0.5}
      />

      <div className="relative mx-auto flex h-full max-w-7xl flex-col justify-end px-5 pt-24 pb-36 md:justify-center md:px-8 md:pb-10">
        <div key={i} className="animate-fade-up max-w-2xl">
          <div className="flex items-center gap-3">
            <span className="rounded-full bg-gold-500 px-3 py-1 text-xs font-bold text-royal-950">
              {slides[i].tag}
            </span>
            <span className="text-sm text-white/70">{slides[i].date}</span>
          </div>
          <h1 className="mt-5 font-serif text-[32px] leading-[1.25] font-bold text-white md:text-5xl lg:text-[56px]">
            {slides[i].title}
          </h1>
          <p className="mt-5 max-w-xl text-base leading-relaxed text-white/80 md:text-lg">
            {slides[i].excerpt}
          </p>
          <div className="mt-8 flex flex-wrap gap-3">
            <a href={`#/news/${slides[i].id}`}>
              <Button size="lg">
                ተጨማሪ ያንብቡ <ArrowLeft className="size-4 rotate-180" />
              </Button>
            </a>
            <a href="#/courses">
              <Button size="lg" variant="light">
                ኮርሶችን ይመልከቱ
              </Button>
            </a>
          </div>
        </div>
      </div>

      <div className="absolute inset-x-0 bottom-0">
        <div className="mx-auto flex max-w-7xl items-center justify-between px-5 pb-16 md:px-8">
          <div className="flex items-center gap-2">
            {slides.map((s, idx) => (
              <button
                key={s.id}
                onClick={() => setI(idx)}
                aria-label={`ስላይድ ${idx + 1}`}
                className={cx(
                  "h-1.5 rounded-full transition-all duration-500",
                  idx === i ? "w-10 bg-gold-400" : "w-4 bg-white/40 hover:bg-white/70",
                )}
              />
            ))}
            <span className="mr-3 ml-3 font-serif text-sm text-white/60">
              {String(i + 1).padStart(2, "0")} / {String(slides.length).padStart(2, "0")}
            </span>
          </div>
          <div className="flex gap-2">
            <button
              onClick={prev}
              aria-label="ቀዳሚ"
              className="flex size-11 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/25 backdrop-blur transition hover:bg-gold-500 hover:text-royal-950"
            >
              <ChevronLeft className="size-5" />
            </button>
            <button
              onClick={next}
              aria-label="ቀጣይ"
              className="flex size-11 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/25 backdrop-blur transition hover:bg-gold-500 hover:text-royal-950"
            >
              <ChevronRight className="size-5" />
            </button>
          </div>
        </div>
      </div>
    </section>
  );
}

function Stats() {
  const { courses, families } = useStore();
  const members = families.reduce((a, f) => a + f.members.length, 0);
  const items = [
    { v: `${members}+`, l: "ንቁ አባላት", I: Users },
    { v: courses.filter((c) => c.status !== "closed").length, l: "ንቁ ኮርሶች", I: BookOpen },
    { v: families.length, l: "መንፈሳዊ ቤተሰቦች", I: Heart },
    { v: 8, l: "አያቶች", I: CrossMark as never },
  ];
  return (
    <div className="relative z-10 mx-auto -mt-10 max-w-6xl px-5 md:px-8">
      <div className="grid grid-cols-2 overflow-hidden rounded-2xl bg-white shadow-lift ring-1 ring-royal-800/5 md:grid-cols-4">
        {items.map(({ v, l, I }, idx) => (
          <div
            key={l}
            className={cx(
              "flex items-center gap-3 p-5 md:p-6",
              idx % 2 === 0 && "border-r border-neutral-100",
              idx < 2 && "border-b border-neutral-100 md:border-b-0",
              idx === 1 && "md:border-r",
            )}
          >
            <div className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-gold-100 text-gold-700">
              <I className="size-5" />
            </div>
            <div>
              <div className="font-serif text-2xl font-bold text-royal-800">{v}</div>
              <div className="text-xs text-neutral-500 md:text-sm">{l}</div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default function Landing() {
  const { courses, news, enrolled, role } = useStore();
  const loading = useFakeLoading("landing", 800);
  return (
    <>
      <Hero />
      <Stats />

      <section className="mx-auto max-w-7xl px-5 pt-20 md:px-8 md:pt-24">
        <div className="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
          <SectionTitle
            title="ትምህርቶች"
            sub="በግቢ ጉባኤያችን የሚሰጡ መንፈሳዊ ትምህርቶችና ስልጠናዎች። ለሚመችዎ ኮርስ ይመዝገቡ፤ በእምነትና በዕውቀት ይደጉ።"
          />
          <a
            href="#/courses"
            className="hidden items-center gap-1.5 text-sm font-semibold text-royal-800 hover:text-gold-700 md:inline-flex"
          >
            ሁሉንም ኮርሶች ይመልከቱ <ArrowLeft className="size-4 rotate-180" />
          </a>
        </div>
        <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {loading
            ? Array.from({ length: 6 }, (_, k) => <CardSkeleton key={k} />)
            : courses
                .slice(0, 6)
                .map((c) => (
                  <CourseCard key={c.id} c={c} enrolled={!!role && enrolled.includes(c.id)} />
                ))}
        </div>
        <div className="mt-10 flex justify-center">
          <a href="#/courses">
            <Button variant="secondary" size="lg">
              ሁሉንም ኮርሶች ይመልከቱ <ArrowLeft className="size-4 rotate-180" />
            </Button>
          </a>
        </div>
      </section>

      <section className="mx-auto mt-24 max-w-7xl px-5 md:px-8">
        <div className="relative overflow-hidden rounded-3xl bg-royal-800 px-6 py-12 text-white md:px-14 md:py-16">
          <div className="bg-cross-pattern-light absolute inset-0" />
          <div className="absolute -bottom-32 -left-20 size-96 rounded-full bg-gold-500/20 blur-3xl" />
          <div className="relative grid items-center gap-10 lg:grid-cols-2">
            <div>
              <span className="text-sm font-semibold text-gold-400">የቤተሰብ አደረጃጀት</span>
              <h2 className="mt-3 font-serif text-3xl leading-snug font-bold md:text-4xl">
                በስምንት አያቶች ሥር፣ 64 መንፈሳዊ ቤተሰቦች
              </h2>
              <p className="mt-4 max-w-lg leading-relaxed text-white/70">
                እያንዳንዱ ተማሪ የመንፈስ አባትና እናት፣ ወንድሞችና እህቶች ያሉት ቤተሰብ አለው። የቤተሰብ ዛፋችንን ይቃኙ፤ የራስዎን ቤተሰብ
                ያግኙ።
              </p>
              <a href="#/family" className="mt-8 inline-block">
                <Button size="lg">
                  የቤተሰብ ዛፉን ይቃኙ <ArrowLeft className="size-4 rotate-180" />
                </Button>
              </a>
            </div>
            <div className="grid grid-cols-4 gap-3">
              {ANCESTORS.map((a) => (
                <a
                  key={a.id}
                  href={`#/family/${a.id}`}
                  className="group flex aspect-square flex-col items-center justify-center gap-2 rounded-2xl bg-white/[0.06] p-2 text-center ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950"
                >
                  <AncestorGlyph
                    icon={a.icon}
                    className="size-6 text-gold-400 group-hover:text-royal-950 md:size-7"
                  />
                  <span className="text-[10px] leading-tight font-medium md:text-xs">{a.name}</span>
                </a>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section className="mx-auto max-w-7xl px-5 pt-24 md:px-8">
        <div className="flex items-end justify-between gap-6">
          <SectionTitle title="የቅርብ ጊዜ ዜናዎች" />
          <a
            href="#/news"
            className="inline-flex items-center gap-1.5 text-sm font-semibold text-royal-800 hover:text-gold-700"
          >
            ሁሉም ዜናዎች <ArrowLeft className="size-4 rotate-180" />
          </a>
        </div>
        <div className="mt-10 grid gap-6 md:grid-cols-3">
          {loading
            ? Array.from({ length: 3 }, (_, k) => <CardSkeleton key={k} />)
            : news.slice(1, 4).map((n) => <NewsCard key={n.id} n={n} />)}
        </div>
      </section>
    </>
  );
}

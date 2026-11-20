import { ArrowLeft, CalendarDays, Clock, Heart, Users } from "lucide-react";
import type { Ancestor, Course, Family, Member, NewsItem } from "../data";
import { AncestorGlyph, Avatar, Button, CrossMark, Progress, StatusBadge, cx } from "./ui";

export function CourseCard({ c, enrolled = false }: { c: Course; enrolled?: boolean }) {
  return (
    <article className="group flex flex-col overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-royal-800/[0.04] transition duration-300 hover:-translate-y-1 hover:shadow-lift">
      <a href={`#/course/${c.id}`} className="relative block aspect-[16/10] overflow-hidden">
        <img
          src={c.image}
          alt={c.title}
          loading="lazy"
          className="size-full object-cover transition duration-700 group-hover:scale-105"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-royal-950/50 via-transparent to-transparent" />
        <StatusBadge status={c.status} className="absolute top-3 right-3" />
        {enrolled && (
          <span className="absolute top-3 left-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-st-open shadow-sm">
            ተመዝግበዋል ✓
          </span>
        )}
      </a>
      <div className="flex flex-1 flex-col p-5">
        <h3 className="font-serif text-xl font-bold text-ink transition group-hover:text-royal-800">
          {c.title}
        </h3>
        <p className="line-clamp-2 mt-2 text-sm leading-relaxed text-neutral-600">{c.desc}</p>
        <div className="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-[13px] text-neutral-600">
          <span className="flex items-center gap-1.5">
            <Clock className="size-4 text-gold-600" />
            {c.duration}
          </span>
          <span className="flex items-center gap-1.5">
            <CalendarDays className="size-4 text-gold-600" />
            {c.schedule}
          </span>
        </div>
        <div className="mt-4">
          <div className="mb-1.5 flex items-center justify-between text-[13px]">
            <span className="flex items-center gap-1.5 text-neutral-600">
              <Users className="size-4 text-royal-700" />
              <b className="font-semibold text-ink">
                {c.enrolled}/{c.capacity}
              </b>{" "}
              ተማሪዎች
            </span>
            <span className="text-xs text-neutral-400">
              {Math.round((c.enrolled / c.capacity) * 100)}%
            </span>
          </div>
          <Progress value={c.enrolled} max={c.capacity} />
        </div>
        <div className="mt-auto pt-5">
          <a href={`#/course/${c.id}`} className="block">
            <Button
              variant="secondary"
              className="w-full group-hover:bg-royal-800 group-hover:text-white"
            >
              ዝርዝር ይመልከቱ
              <ArrowLeft className="size-4 rotate-180 transition group-hover:translate-x-0.5" />
            </Button>
          </a>
        </div>
      </div>
    </article>
  );
}

export function NewsCard({ n, featured = false }: { n: NewsItem; featured?: boolean }) {
  return (
    <article
      className={cx(
        "group flex flex-col overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-royal-800/[0.04] transition duration-300 hover:-translate-y-1 hover:shadow-lift",
        featured && "md:flex-row",
      )}
    >
      <a
        href={`#/news/${n.id}`}
        className={cx(
          "relative block overflow-hidden",
          featured ? "aspect-[16/10] md:aspect-auto md:w-3/5" : "aspect-[16/10]",
        )}
      >
        <img
          src={n.image}
          alt={n.title}
          loading="lazy"
          className="size-full object-cover transition duration-700 group-hover:scale-105"
        />
        <span className="absolute top-3 right-3 rounded-full bg-royal-800/85 px-2.5 py-1 text-xs font-medium text-gold-200 backdrop-blur">
          {n.tag}
        </span>
      </a>
      <div className={cx("flex flex-1 flex-col p-5", featured && "md:p-8")}>
        <div className="flex items-center gap-1.5 text-xs font-medium text-gold-700">
          <CalendarDays className="size-3.5" />
          {n.date}
        </div>
        <h3
          className={cx(
            "mt-2 font-serif font-bold leading-snug text-ink transition group-hover:text-royal-800",
            featured ? "text-2xl md:text-3xl" : "text-lg",
          )}
        >
          {n.title}
        </h3>
        <p
          className={cx(
            "mt-2 text-sm leading-relaxed text-neutral-600",
            !featured && "line-clamp-2",
          )}
        >
          {n.excerpt}
        </p>
        <a
          href={`#/news/${n.id}`}
          className="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-royal-800 hover:text-gold-700"
        >
          ተጨማሪ ያንብቡ <ArrowLeft className="size-4 rotate-180 transition group-hover:translate-x-1" />
        </a>
      </div>
    </article>
  );
}

export function AncestorCard({
  a,
  count,
  members,
  onClick,
  mine = false,
}: {
  a: Ancestor;
  count: number;
  members: number;
  onClick?: () => void;
  mine?: boolean;
}) {
  return (
    <button
      onClick={onClick}
      className={cx(
        "group relative flex flex-col items-center overflow-hidden rounded-2xl bg-white p-6 text-center shadow-soft ring-1 transition duration-300 hover:-translate-y-1 hover:shadow-lift",
        mine ? "ring-2 ring-gold-500" : "ring-royal-800/[0.05]",
      )}
    >
      <div className="bg-cross-pattern absolute inset-0 opacity-0 transition group-hover:opacity-100" />
      <CrossMark
        className="absolute -top-6 -right-6 size-24 text-gold-500/10 transition duration-500 group-hover:rotate-45"
        strokeWidth={1}
      />
      {mine && (
        <span className="absolute top-3 left-3 rounded-full bg-gold-500 px-2 py-0.5 text-[11px] font-semibold text-royal-950">
          የእርስዎ
        </span>
      )}
      <div className="relative flex size-20 items-center justify-center rounded-full bg-gradient-to-br from-royal-800 to-royal-600 text-gold-400 shadow-[0_10px_24px_-10px_rgb(26_35_126/0.7)] transition duration-300 group-hover:scale-105">
        <div className="absolute inset-1 rounded-full border border-gold-400/30" />
        <AncestorGlyph icon={a.icon} className="size-9" />
      </div>
      <h3 className="relative mt-5 font-serif text-xl font-bold text-royal-800">{a.name}</h3>
      <p className="relative mt-1 text-xs text-neutral-500">{a.verse}</p>
      <div className="relative mt-4 flex items-center gap-3 text-[13px]">
        <span className="rounded-full bg-gold-100 px-3 py-1 font-semibold text-gold-700">
          {count} ቤተሰቦች
        </span>
        <span className="text-neutral-500">{members} አባላት</span>
      </div>
    </button>
  );
}

export function FamilyCard({ f, mine = false, href }: { f: Family; mine?: boolean; href: string }) {
  return (
    <a
      href={href}
      className={cx(
        "group relative block overflow-hidden rounded-xl bg-white shadow-soft ring-1 transition duration-300 hover:-translate-y-1 hover:shadow-lift",
        mine ? "ring-2 ring-gold-500" : "ring-royal-800/[0.04]",
      )}
    >
      <div className="relative aspect-[16/9] overflow-hidden">
        <img
          src={f.photo}
          alt={f.name}
          loading="lazy"
          className="size-full object-cover transition duration-700 group-hover:scale-105"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-royal-950/85 via-royal-950/20 to-transparent" />
        {mine && (
          <span className="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-gold-500 px-2.5 py-1 text-xs font-semibold text-royal-950 shadow">
            <Heart className="size-3 fill-current" /> የእርስዎ ቤተሰብ
          </span>
        )}
        <h3 className="absolute right-4 bottom-3 left-4 font-serif text-lg font-bold text-white">
          {f.name}
        </h3>
      </div>
      <div className="space-y-2.5 p-4">
        <div className="flex items-center gap-2.5">
          <Avatar name={f.father} src={f.fatherPhoto} size={30} />
          <div className="text-sm">
            <span className="text-neutral-500">አባት፦ </span>
            <span className="font-semibold text-ink">{f.father}</span>
          </div>
        </div>
        <div className="flex items-center gap-2.5">
          <Avatar name={f.mother} src={f.motherPhoto} size={30} />
          <div className="text-sm">
            <span className="text-neutral-500">እናት፦ </span>
            <span className="font-semibold text-ink">{f.mother}</span>
          </div>
        </div>
        <div className="flex items-center justify-between border-t border-neutral-100 pt-3">
          <div className="flex -space-x-2">
            {f.members.slice(0, 4).map((m) => (
              <Avatar key={m.id} name={m.name} size={26} ring />
            ))}
          </div>
          <span className="flex items-center gap-1 text-[13px] font-semibold text-royal-800">
            <Users className="size-4" /> {f.members.length} አባላት
          </span>
        </div>
      </div>
    </a>
  );
}

export function MemberCard({
  m,
  onClick,
  highlight = false,
  role,
}: {
  m: Member;
  onClick?: () => void;
  highlight?: boolean;
  role?: string;
}) {
  return (
    <button
      onClick={onClick}
      className={cx(
        "group flex w-full items-center gap-3 rounded-xl bg-white p-3.5 text-left shadow-soft ring-1 transition hover:-translate-y-0.5 hover:shadow-lift",
        highlight ? "ring-2 ring-gold-500" : "ring-royal-800/[0.04]",
      )}
    >
      <Avatar name={m.name} src={m.photo} size={46} />
      <div className="min-w-0 flex-1 text-left">
        <div className="flex items-center gap-1.5">
          <span className="truncate font-semibold text-ink">{m.name}</span>
          {highlight && (
            <span className="shrink-0 rounded-full bg-gold-100 px-1.5 py-0.5 text-[10px] font-semibold text-gold-700">
              እርስዎ
            </span>
          )}
        </div>
        <div className="truncate text-xs text-neutral-500">
          {role ?? `${m.department} · ${m.year}`}
        </div>
      </div>
    </button>
  );
}

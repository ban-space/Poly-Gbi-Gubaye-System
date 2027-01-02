import { useState } from "react";
import {
  CalendarDays,
  Check,
  CheckCircle2,
  Clock,
  Lock,
  Share2,
  User,
  Users,
} from "lucide-react";
import { go, useFakeLoading, useStore } from "../store";
import { CourseCard } from "../components/Cards";
import {
  Breadcrumb,
  Button,
  EmptyState,
  Modal,
  Progress,
  Skeleton,
  StatusBadge,
  cx,
} from "../components/ui";

export default function CourseDetail({ id }: { id: string }) {
  const { courses, enrolled, enroll, role, announcements, notify } = useStore();
  const c = courses.find((x) => x.id === id);
  const loading = useFakeLoading("course-" + id, 550);
  const [confirm, setConfirm] = useState(false);

  if (!c)
    return (
      <div className="mx-auto max-w-3xl px-5 py-24">
        <EmptyState
          title="ኮርሱ አልተገኘም"
          desc="የፈለጉት ኮርስ ተሰርዟል ወይም አይገኝም።"
          action={<Button onClick={() => go("/courses")}>ወደ ኮርሶች ተመለስ</Button>}
        />
      </div>
    );

  const isEnrolled = !!role && enrolled.includes(c.id);
  const closed = c.status === "closed" || c.enrolled >= c.capacity;
  const pct = Math.round((c.enrolled / c.capacity) * 100);
  const courseNews = announcements.filter((a) => !a.courseId || a.courseId === c.id);

  const onRegister = () => {
    if (!role) {
      notify("ለመመዝገብ መጀመሪያ ይግቡ");
      go("/login");
      return;
    }
    setConfirm(true);
  };

  const info = [
    { I: Clock, l: "የቆይታ ጊዜ", v: c.duration },
    { I: CalendarDays, l: "መርሐ ግብር", v: c.schedule },
    { I: User, l: "መምህር", v: c.instructor },
    { I: Users, l: "የተማሪዎች ብዛት", v: `${c.enrolled}/${c.capacity} ተማሪዎች ተመዝግበዋል` },
  ];

  return (
    <>
      <section className="relative h-[46vh] min-h-[340px] overflow-hidden bg-royal-950">
        <img
          src={c.image}
          alt={c.title}
          className="animate-ken-burns size-full object-cover opacity-80"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-royal-950 via-royal-950/50 to-royal-950/20" />
        <div className="absolute inset-x-0 bottom-0">
          <div className="mx-auto max-w-7xl px-5 pb-20 md:px-8">
            <Breadcrumb
              light
              items={[
                { label: "መነሻ", href: "#/" },
                { label: "ኮርሶች", href: "#/courses" },
                { label: c.title },
              ]}
            />
            <div className="mt-4 flex flex-wrap items-center gap-3">
              <StatusBadge status={c.status} />
              <span className="flex items-center gap-1.5 text-sm text-white/70">
                <CalendarDays className="size-4" /> የሚጀምረው {c.startDate}
              </span>
            </div>
            <h1 className="mt-3 font-serif text-4xl font-bold text-white md:text-6xl">{c.title}</h1>
          </div>
        </div>
      </section>

      <div className="relative z-10 mx-auto -mt-12 grid max-w-7xl gap-8 px-5 md:px-8 lg:grid-cols-3">
        <div className="space-y-8 lg:col-span-2">
          <div className="grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-royal-800/5 shadow-lift ring-1 ring-royal-800/5 md:grid-cols-4">
            {info.map(({ I, l, v }) => (
              <div key={l} className="bg-white p-5">
                <I className="size-5 text-gold-600" />
                <div className="mt-3 text-xs text-neutral-500">{l}</div>
                {loading ? (
                  <Skeleton className="mt-2 h-4 w-3/4" />
                ) : (
                  <div className="mt-1 text-sm leading-snug font-semibold text-ink">{v}</div>
                )}
              </div>
            ))}
          </div>

          <div className="rounded-2xl bg-white p-6 shadow-soft md:p-8">
            <h2 className="font-serif text-2xl font-bold text-royal-800">ስለ ኮርሱ</h2>
            {loading ? (
              <div className="mt-4 space-y-2.5">
                <Skeleton className="h-4 w-full" />
                <Skeleton className="h-4 w-full" />
                <Skeleton className="h-4 w-2/3" />
              </div>
            ) : (
              <p className="mt-4 leading-[1.9] text-neutral-700">{c.longDesc}</p>
            )}
            <div className="mt-6 grid gap-3 sm:grid-cols-2">
              {[
                "በአበው ትውፊት ላይ የተመሠረተ ትምህርት",
                "ልምድ ባላቸው መምህራን የሚሰጥ",
                "የማጠናቀቂያ ምስክር ወረቀት",
                "የቡድን ውይይትና የጸሎት ጊዜ",
              ].map((t) => (
                <div key={t} className="flex items-center gap-2.5 text-sm text-neutral-700">
                  <span className="flex size-6 items-center justify-center rounded-full bg-gold-100 text-gold-700">
                    <Check className="size-3.5" />
                  </span>
                  {t}
                </div>
              ))}
            </div>
          </div>

          {isEnrolled ? (
            <section className="overflow-hidden rounded-2xl bg-white shadow-soft">
              <div className="flex items-center justify-between border-b border-neutral-100 px-5 py-4">
                <h2 className="font-serif text-lg font-bold text-royal-800">ማስታወቂያዎች</h2>
                <span className="rounded-full bg-royal-50 px-2 py-0.5 text-xs font-semibold text-royal-800">
                  {courseNews.length}
                </span>
              </div>
              <div className="p-5 md:p-7">
                {courseNews.length === 0 ? (
                  <EmptyState title="ለዚህ ኮርስ ማስታወቂያ የለም" />
                ) : (
                  <ul className="space-y-4">
                    {courseNews.map((a) => (
                      <li key={a.id} className="rounded-xl border-l-4 border-gold-500 bg-cream/60 p-4">
                        <div className="flex flex-wrap items-center justify-between gap-2">
                          <h4 className="font-semibold text-royal-800">{a.title}</h4>
                          <span className="text-xs text-neutral-500">{a.date}</span>
                        </div>
                        <p className="mt-1.5 text-sm leading-relaxed text-neutral-700">{a.body}</p>
                      </li>
                    ))}
                  </ul>
                )}
              </div>
            </section>
          ) : (
            <div className="flex items-center gap-4 rounded-2xl border border-dashed border-royal-800/20 bg-white/60 p-6">
              <span className="flex size-12 shrink-0 items-center justify-center rounded-full bg-royal-100 text-royal-800">
                <Lock className="size-5" />
              </span>
              <div>
                <div className="font-semibold text-ink">የኮርስ ማስታወቂያዎች</div>
                <p className="text-sm text-neutral-500">ማስታወቂያዎች ለተመዘገቡ ተማሪዎች ብቻ ይታያሉ።</p>
              </div>
            </div>
          )}
        </div>

        <aside className="lg:sticky lg:top-24 lg:self-start">
          <div className="overflow-hidden rounded-2xl bg-white shadow-lift ring-1 ring-royal-800/5">
            <div className="bg-cross-pattern bg-royal-800 p-6 text-white">
              <div className="text-sm text-white/60">የምዝገባ ሁኔታ</div>
              <div className="mt-1 flex items-end gap-2">
                <span className="font-serif text-4xl font-bold">{c.enrolled}</span>
                <span className="pb-1.5 text-white/60">/ {c.capacity} ቦታዎች</span>
              </div>
              <Progress value={c.enrolled} max={c.capacity} className="mt-4 bg-white/15" />
              <div className="mt-2 text-xs text-white/60">
                {closed
                  ? "ሁሉም ቦታዎች ተይዘዋል"
                  : `${c.capacity - c.enrolled} ቦታዎች ቀርተዋል · ${pct}% ተሞልቷል`}
              </div>
            </div>
            <div className="space-y-3 p-6">
              {isEnrolled ? (
                <Button variant="success" size="lg" className="w-full cursor-default">
                  <CheckCircle2 className="size-5" /> ተመዝግበዋል ✓
                </Button>
              ) : closed ? (
                <Button size="lg" disabled className="w-full">
                  <Lock className="size-4" /> ምዝገባ ተዘግቷል
                </Button>
              ) : (
                <Button size="lg" className="w-full" onClick={onRegister}>
                  ለዚህ ኮርስ ይመዝገቡ
                </Button>
              )}
              <Button variant="secondary" className="w-full" onClick={() => notify("ማገናኛው ተቀድቷል")}>
                <Share2 className="size-4" /> አጋራ
              </Button>
              {!role && !closed && (
                <p className="pt-1 text-center text-xs text-neutral-500">ለመመዝገብ መለያ ያስፈልግዎታል</p>
              )}
            </div>
          </div>
        </aside>
      </div>

      <section className="mx-auto mt-20 max-w-7xl px-5 md:px-8">
        <h2 className="font-serif text-2xl font-bold text-royal-800">ሌሎች ኮርሶች</h2>
        <div className="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {courses
            .filter((x) => x.id !== c.id)
            .slice(0, 3)
            .map((x) => (
              <CourseCard key={x.id} c={x} enrolled={!!role && enrolled.includes(x.id)} />
            ))}
        </div>
      </section>

      <Modal open={confirm} onClose={() => setConfirm(false)} title="ምዝገባን ያረጋግጡ">
        <div className="flex gap-4">
          <img src={c.image} alt="" className="size-20 shrink-0 rounded-lg object-cover" />
          <div>
            <div className="font-serif text-lg font-bold">{c.title}</div>
            <div className="mt-1 text-sm text-neutral-500">
              {c.schedule} · {c.duration}
            </div>
            <div className="text-sm text-neutral-500">የሚጀምረው {c.startDate}</div>
          </div>
        </div>
        <p className="mt-5 rounded-lg bg-cream p-3 text-sm leading-relaxed text-neutral-700">
          በዚህ ኮርስ ለመመዝገብ ሲያረጋግጡ በመርሐ ግብሩ መሠረት በመደበኛነት ለመገኘት ቃል ይገባሉ።
        </p>
        <div className="mt-6 flex justify-end gap-3">
          <Button variant="ghost" onClick={() => setConfirm(false)}>
            ተመለስ
          </Button>
          <Button
            onClick={() => {
              enroll(c.id);
              setConfirm(false);
              notify("በተሳካ ሁኔታ ተመዝግበዋል!");
            }}
          >
            አረጋግጥ
          </Button>
        </div>
      </Modal>
    </>
  );
}

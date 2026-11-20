import { useMemo, useState } from "react";
import {
  ArrowLeft,
  BookOpen,
  CalendarDays,
  GraduationCap,
  Heart,
  MapPin,
  Phone,
  UserRound,
  Users,
} from "lucide-react";
import { ANCESTORS, CURRENT_STUDENT, MY_FAMILY_ID, type Member } from "../data";
import { useFakeLoading, useStore } from "../store";
import { MemberCard } from "../components/Cards";
import { MemberModal } from "../components/MemberModal";
import { MemberTable, nameCol } from "../components/MemberTable";
import {
  AncestorGlyph,
  Avatar,
  Breadcrumb,
  Button,
  CrossMark,
  EmptyState,
  SearchBar,
  Select,
  Skeleton,
  StatusBadge,
  cx,
} from "../components/ui";
import { LoginRequired } from "./Family";

export function MyFamily() {
  const { role, families, courses, enrolled } = useStore();
  const [sel, setSel] = useState<Member | null>(null);
  const loading = useFakeLoading("my-family");
  if (!role) return <LoginRequired title="የእኔ ቤተሰብ" />;
  const f = families.find((x) => x.id === MY_FAMILY_ID)!;
  const a = ANCESTORS.find((x) => x.id === f.ancestorId)!;
  const siblings = f.members.filter((m) => m.id !== "me");
  const myCourses = courses.filter((c) => enrolled.includes(c.id));

  return (
    <div className="mx-auto max-w-7xl px-5 pt-8 md:px-8">
      <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
          <p className="text-sm font-medium text-gold-700">ሰላም ለእናንተ ይሁን</p>
          <h1 className="mt-1 font-serif text-3xl font-bold text-royal-800 md:text-4xl">
            እንኳን ደህና መጡ፣ {CURRENT_STUDENT.name.split(" ")[0]}
          </h1>
        </div>
        <Breadcrumb items={[{ label: "መነሻ", href: "#/" }, { label: "የእኔ ቤተሰብ" }]} />
      </div>

      {/* Family hero */}
      <section className="relative mt-8 overflow-hidden rounded-3xl bg-royal-800 text-white shadow-lift">
        <div className="grid lg:grid-cols-5">
          <div className="relative p-7 md:p-10 lg:col-span-3">
            <div className="bg-cross-pattern-light absolute inset-0" />
            <div className="relative">
              <span className="inline-flex items-center gap-1.5 rounded-full bg-gold-500 px-3 py-1 text-xs font-bold text-royal-950">
                <Heart className="size-3 fill-current" /> የእርስዎ ቤተሰብ
              </span>
              <div className="mt-6 flex items-center gap-3 text-white/70">
                <span className="flex size-10 items-center justify-center rounded-full bg-white/10 text-gold-400 ring-1 ring-white/15">
                  <AncestorGlyph icon={a.icon} className="size-5" />
                </span>
                <span className="font-medium">{a.name}</span>
                <ArrowLeft className="size-4 rotate-180 text-gold-400" />
              </div>
              <h2 className="mt-3 font-serif text-4xl font-bold md:text-5xl">{f.name}</h2>
              <div className="mt-8 grid gap-4 sm:grid-cols-2">
                {[
                  { r: "አባት", n: f.father, p: f.fatherPhoto },
                  { r: "እናት", n: f.mother, p: f.motherPhoto },
                ].map((x) => (
                  <div
                    key={x.r}
                    className="flex items-center gap-3 rounded-2xl bg-white/[0.07] p-3 ring-1 ring-white/10"
                  >
                    <div className="rounded-full bg-gradient-to-br from-gold-400 to-gold-700 p-[2px]">
                      <Avatar name={x.n} src={x.p} size={56} />
                    </div>
                    <div>
                      <div className="text-xs text-gold-200">{x.r}</div>
                      <div className="font-semibold">{x.n}</div>
                    </div>
                  </div>
                ))}
              </div>
              <div className="mt-8 flex flex-wrap gap-6 text-sm text-white/70">
                <span className="flex items-center gap-2">
                  <Users className="size-4 text-gold-400" /> {f.members.length} አባላት
                </span>
                <span className="flex items-center gap-2">
                  <CalendarDays className="size-4 text-gold-400" /> የቤተሰብ ጉባኤ፦ ዘወትር ረቡዕ 11፡30
                </span>
                <span className="flex items-center gap-2">
                  <MapPin className="size-4 text-gold-400" /> ብሎክ 12፣ ክፍል 04
                </span>
              </div>
            </div>
          </div>
          <div className="relative min-h-60 lg:col-span-2">
            {loading ? (
              <Skeleton className="absolute inset-0 rounded-none bg-white/10" />
            ) : (
              <img src={f.photo} alt={f.name} className="absolute inset-0 size-full object-cover" />
            )}
            <div className="absolute inset-0 bg-gradient-to-r from-royal-800 via-royal-800/10 to-transparent lg:from-royal-800" />
            <span className="absolute right-4 bottom-4 rounded-full bg-black/40 px-3 py-1 text-xs text-white backdrop-blur">
              የቤተሰብ ፎቶ
            </span>
          </div>
        </div>
      </section>

      <div className="mt-10 grid gap-8 lg:grid-cols-3">
        <section className="lg:col-span-2">
          <div className="flex items-end justify-between">
            <div>
              <h3 className="font-serif text-2xl font-bold text-royal-800">ወንድሞችና እህቶች</h3>
              <p className="text-sm text-neutral-500">{siblings.length} የቤተሰብ አባላት</p>
            </div>
            <a
              href={`#/family/${a.id}/${f.id}`}
              className="text-sm font-semibold text-royal-800 hover:text-gold-700"
            >
              የቤተሰብ ገጽ →
            </a>
          </div>
          <div className="mt-5 grid gap-3 sm:grid-cols-2">
            {loading
              ? Array.from({ length: 6 }, (_, k) => (
                  <Skeleton key={k} className="h-[74px] rounded-xl" />
                ))
              : siblings.map((m) => <MemberCard key={m.id} m={m} onClick={() => setSel(m)} />)}
          </div>
        </section>

        <aside className="space-y-6">
          <div className="rounded-2xl bg-white p-6 shadow-soft">
            <div className="flex items-center gap-4">
              <Avatar name={CURRENT_STUDENT.name} size={60} />
              <div>
                <div className="font-serif text-lg font-bold">{CURRENT_STUDENT.name}</div>
                <div className="text-sm text-neutral-500">{CURRENT_STUDENT.department}</div>
              </div>
            </div>
            <dl className="mt-5 space-y-3 text-sm">
              {[
                [GraduationCap, "ዓመት", CURRENT_STUDENT.year],
                [Phone, "ስልክ", CURRENT_STUDENT.phone],
                [CalendarDays, "የገቡበት", CURRENT_STUDENT.joined],
              ].map(([I, l, v]) => {
                const Icon = I as typeof Phone;
                return (
                  <div key={l as string} className="flex items-center justify-between">
                    <dt className="flex items-center gap-2 text-neutral-500">
                      <Icon className="size-4 text-gold-600" /> {l as string}
                    </dt>
                    <dd className="font-semibold">{v as string}</dd>
                  </div>
                );
              })}
            </dl>
          </div>
          <div className="rounded-2xl bg-white p-6 shadow-soft">
            <h4 className="flex items-center gap-2 font-semibold text-royal-800">
              <BookOpen className="size-4 text-gold-600" /> የእኔ ኮርሶች
            </h4>
            <div className="mt-4 space-y-3">
              {myCourses.length === 0 ? (
                <p className="text-sm text-neutral-500">እስካሁን በምንም ኮርስ አልተመዘገቡም።</p>
              ) : (
                myCourses.map((c) => (
                  <a
                    key={c.id}
                    href={`#/course/${c.id}`}
                    className="flex items-center gap-3 rounded-xl p-2 transition hover:bg-royal-50"
                  >
                    <img src={c.image} alt="" className="size-12 rounded-lg object-cover" />
                    <div className="min-w-0 flex-1">
                      <div className="truncate text-sm font-semibold">{c.title}</div>
                      <StatusBadge status={c.status} soft className="mt-1 scale-90 origin-left" />
                    </div>
                  </a>
                ))
              )}
              <a href="#/courses" className="block">
                <Button variant="secondary" size="sm" className="w-full">
                  ኮርሶችን ያስሱ
                </Button>
              </a>
            </div>
          </div>
        </aside>
      </div>
      <MemberModal m={sel} onClose={() => setSel(null)} />
    </div>
  );
}

export function LeaderDashboard() {
  const { role, families } = useStore();
  const [q, setQ] = useState("");
  const [year, setYear] = useState("");
  const [sel, setSel] = useState<Member | null>(null);
  const loading = useFakeLoading("leader");
  const f = families.find((x) => x.id === MY_FAMILY_ID)!;
  const a = ANCESTORS.find((x) => x.id === f.ancestorId)!;
  const rows = useMemo(
    () =>
      f.members.filter(
        (m) =>
          (!q || m.name.includes(q) || m.phone.includes(q) || m.department.includes(q)) &&
          (!year || m.year === year),
      ),
    [f, q, year],
  );

  if (role !== "leader" && role !== "admin")
    return role ? (
      <div className="mx-auto max-w-xl px-5 py-24">
        <EmptyState
          title="ፈቃድ የለዎትም"
          desc="ይህ ገጽ ለቤተሰብ መሪዎች ብቻ ነው። እንደ መሪ ለመግባት ከመለያዎ ይውጡና እንደገና ይግቡ።"
        />
      </div>
    ) : (
      <LoginRequired title="የመሪ ገጽ" />
    );

  const male = f.members.filter((m) => m.gender === "ወንድ").length;
  const stats = [
    { l: "ጠቅላላ አባላት", v: f.members.length, I: Users },
    { l: "ወንድ", v: male, I: UserRound },
    { l: "ሴት", v: f.members.length - male, I: UserRound },
    { l: "አዲስ ገቢዎች", v: f.members.filter((m) => m.year === "1ኛ ዓመት").length, I: GraduationCap },
  ];

  return (
    <div className="mx-auto max-w-7xl px-5 pt-8 md:px-8">
      <section className="relative overflow-hidden rounded-3xl bg-gradient-to-br from-royal-800 to-royal-950 p-7 text-white shadow-lift md:p-10">
        <div className="bg-cross-pattern-light absolute inset-0" />
        <CrossMark
          className="absolute -top-10 -right-10 size-64 text-gold-500/10"
          strokeWidth={0.6}
        />
        <div className="relative flex flex-col justify-between gap-6 md:flex-row md:items-center">
          <div>
            <span className="rounded-full bg-gold-500/20 px-3 py-1 text-xs font-semibold text-gold-200 ring-1 ring-gold-400/30">
              የመሪ ገጽ
            </span>
            <div className="mt-5 flex items-center gap-2 text-white/70">
              <AncestorGlyph icon={a.icon} className="size-4 text-gold-400" /> {a.name}
            </div>
            <h1 className="mt-1 font-serif text-4xl font-bold md:text-5xl">{f.name}</h1>
            <p className="mt-2 text-white/60">
              አባት፦ {f.father} · እናት፦ {f.mother}
            </p>
          </div>
          <img
            src={f.photo}
            alt=""
            className="hidden h-32 w-52 rounded-2xl object-cover ring-4 ring-white/10 md:block"
          />
        </div>
        <div className="relative mt-8 grid grid-cols-2 gap-3 md:grid-cols-4">
          {stats.map(({ l, v, I }) => (
            <div key={l} className="rounded-2xl bg-white/[0.07] p-4 ring-1 ring-white/10">
              <I className="size-4 text-gold-400" />
              <div className="mt-2 font-serif text-3xl font-bold">{v}</div>
              <div className="text-xs text-white/60">{l}</div>
            </div>
          ))}
        </div>
      </section>

      <section className="mt-10">
        <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
          <div>
            <h2 className="font-serif text-2xl font-bold text-royal-800">የአባላት ዝርዝር</h2>
            <p className="text-sm text-neutral-500">ዝርዝር መረጃ ለማየት አባል ይጫኑ</p>
          </div>
          <div className="flex flex-col gap-3 sm:flex-row">
            <SearchBar
              value={q}
              onChange={setQ}
              placeholder="በስም፣ ስልክ ወይም ዲፓርትመንት ፈልግ..."
              className="sm:w-80"
            />
            <Select value={year} onChange={(e) => setYear(e.target.value)} className="sm:w-40">
              <option value="">ሁሉም ዓመታት</option>
              {["1ኛ ዓመት", "2ኛ ዓመት", "3ኛ ዓመት", "4ኛ ዓመት", "5ኛ ዓመት"].map((y) => (
                <option key={y}>{y}</option>
              ))}
            </Select>
          </div>
        </div>
        <div className="mt-6">
          <MemberTable
            loading={loading}
            rows={rows}
            onRow={setSel}
            empty={<EmptyState title="ምንም አባል አልተገኘም" desc="ፍለጋዎን ወይም ማጣሪያውን ይቀይሩ።" />}
            cols={[
              nameCol,
              {
                key: "phone",
                label: "ስልክ",
                render: (m) => (
                  <span className="font-mono text-[13px] tabular-nums">{m.phone}</span>
                ),
              },
              { key: "dept", label: "ዲፓርትመንት", render: (m) => m.department },
              {
                key: "year",
                label: "ዓመት",
                render: (m) => (
                  <span
                    className={cx(
                      "rounded-full px-2 py-0.5 text-xs font-medium",
                      m.year === "1ኛ ዓመት"
                        ? "bg-gold-100 text-gold-700"
                        : "bg-royal-50 text-royal-800",
                    )}
                  >
                    {m.year}
                  </span>
                ),
              },
              {
                key: "joined",
                label: "የገባ ቀን",
                render: (m) => <span className="text-neutral-500">{m.joined}</span>,
              },
            ]}
          />
        </div>
      </section>
      <MemberModal m={sel} onClose={() => setSel(null)} full />
    </div>
  );
}

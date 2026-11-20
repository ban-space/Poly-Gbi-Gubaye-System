import { useMemo, useState, type FormEvent, type ReactNode } from "react";
import {
  ArrowLeft,
  Bell,
  BookOpen,
  ChevronDown,
  ChevronRight,
  Eye,
  Heart,
  LayoutDashboard,
  LogOut,
  Megaphone,
  Menu,
  Newspaper,
  Pencil,
  Plus,
  Save,
  Search,
  Trash2,
  TrendingUp,
  UserPlus,
  Users,
  X,
} from "lucide-react";
import {
  ANCESTORS,
  CURRENT_STUDENT,
  DEPARTMENTS,
  IMG,
  STATUS_LABEL,
  YEARS,
  type Course,
  type CourseStatus,
  type Member,
} from "../data";
import { go, useFakeLoading, useStore } from "../store";
import { MemberModal } from "../components/MemberModal";
import { MemberTable, nameCol } from "../components/MemberTable";
import {
  AncestorGlyph,
  Avatar,
  Button,
  EmptyState,
  Field,
  FileUpload,
  Input,
  Logo,
  Modal,
  SearchBar,
  Select,
  Skeleton,
  StatusBadge,
  Textarea,
  cx,
} from "../components/ui";

/* ---------------- Layout ---------------- */

const NAV: {
  label: string;
  icon: typeof LayoutDashboard;
  href?: string;
  base: string;
  sub?: { label: string; href: string }[];
}[] = [
  { label: "ዳሽቦርድ", icon: LayoutDashboard, href: "#/admin", base: "/admin" },
  {
    label: "ኮርሶች",
    icon: BookOpen,
    base: "/admin/courses",
    sub: [
      { label: "ሁሉም ኮርሶች", href: "#/admin/courses" },
      { label: "አዲስ ኮርስ ጨምር", href: "#/admin/courses/new" },
    ],
  },
  {
    label: "ዜና",
    icon: Newspaper,
    base: "/admin/news",
    sub: [
      { label: "ሁሉም ዜናዎች", href: "#/admin/news" },
      { label: "አዲስ ዜና ጨምር", href: "#/admin/news/new" },
    ],
  },
  {
    label: "ቤተሰቦች",
    icon: Heart,
    base: "/admin/families",
    sub: [
      { label: "አያቶች", href: "#/admin/families/ancestors" },
      { label: "ቤተሰቦች", href: "#/admin/families" },
      { label: "አባላት", href: "#/admin/families/members" },
    ],
  },
  {
    label: "ተጠቃሚዎች",
    icon: Users,
    base: "/admin/users",
    sub: [
      { label: "ተማሪዎች", href: "#/admin/users/students" },
      { label: "መሪዎች", href: "#/admin/users/leaders" },
    ],
  },
  {
    label: "ማስታወቂያዎች",
    icon: Megaphone,
    href: "#/admin/announcements",
    base: "/admin/announcements",
  },
];

export function AdminSidebar({ path, onNavigate }: { path: string; onNavigate?: () => void }) {
  const { setRole, notify } = useStore();
  const [open, setOpen] = useState<string[]>(() =>
    NAV.filter((n) => n.sub && path.startsWith(n.base)).map((n) => n.label),
  );
  const toggle = (l: string) =>
    setOpen((o) => (o.includes(l) ? o.filter((x) => x !== l) : [...o, l]));
  return (
    <aside className="relative flex h-full w-[264px] flex-col overflow-hidden bg-royal-900 text-white">
      <div className="bg-cross-pattern-light pointer-events-none absolute inset-0" />
      <div className="relative flex h-[72px] items-center border-b border-white/10 px-5">
        <a href="#/">
          <Logo light />
        </a>
      </div>
      <nav className="relative flex-1 space-y-1 overflow-y-auto p-3">
        <div className="px-3 pt-2 pb-2 text-[11px] font-semibold tracking-wider text-white/40">
          ዋና ምናሌ
        </div>
        {NAV.map((n) => {
          const active = n.sub ? path.startsWith(n.base) : path === n.base;
          const isOpen = open.includes(n.label);
          return (
            <div key={n.label}>
              {n.sub ? (
                <button
                  onClick={() => toggle(n.label)}
                  className={cx(
                    "flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition",
                    active ? "text-white" : "text-white/65 hover:bg-white/5 hover:text-white",
                  )}
                >
                  <n.icon className={cx("size-[18px]", active ? "text-gold-400" : "")} />
                  <span className="flex-1 text-left">{n.label}</span>
                  <ChevronDown className={cx("size-4 transition", isOpen && "rotate-180")} />
                </button>
              ) : (
                <a
                  href={n.href}
                  onClick={onNavigate}
                  className={cx(
                    "flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition",
                    active
                      ? "bg-gold-500 text-royal-950 shadow-[0_6px_16px_-6px_rgb(201_162_39/0.8)]"
                      : "text-white/65 hover:bg-white/5 hover:text-white",
                  )}
                >
                  <n.icon className="size-[18px]" />
                  {n.label}
                </a>
              )}
              {n.sub && isOpen && (
                <div className="mt-1 mb-2 ml-[21px] space-y-0.5 border-l border-white/10 pl-3">
                  {n.sub.map((s) => {
                    const sa =
                      "#" + path.split("?")[0] === s.href ||
                      (s.href === "#/admin/courses" && path.startsWith("/admin/courses/edit")) ||
                      (s.href === "#/admin/news" && path.startsWith("/admin/news/edit"));
                    return (
                      <a
                        key={s.href}
                        href={s.href}
                        onClick={onNavigate}
                        className={cx(
                          "block rounded-md px-3 py-2 text-[13px] transition",
                          sa
                            ? "bg-white/10 font-semibold text-gold-200"
                            : "text-white/55 hover:text-white",
                        )}
                      >
                        {s.label}
                      </a>
                    );
                  })}
                </div>
              )}
            </div>
          );
        })}
      </nav>
      <div className="relative border-t border-white/10 p-4">
        <div className="flex items-center gap-3">
          <Avatar name={CURRENT_STUDENT.name} size={38} />
          <div className="min-w-0 flex-1">
            <div className="truncate text-sm font-semibold">{CURRENT_STUDENT.name}</div>
            <div className="text-xs text-gold-200/70">አስተዳዳሪ</div>
          </div>
          <button
            onClick={() => {
              setRole(null);
              notify("በሰላም ወጥተዋል");
              go("/");
            }}
            className="rounded-lg p-2 text-white/60 hover:bg-white/10 hover:text-white"
            aria-label="ውጣ"
            title="ውጣ"
          >
            <LogOut className="size-4" />
          </button>
        </div>
      </div>
    </aside>
  );
}

function AdminShell({
  path,
  title,
  sub,
  actions,
  children,
}: {
  path: string;
  title: string;
  sub?: string;
  actions?: ReactNode;
  children: ReactNode;
}) {
  const [drawer, setDrawer] = useState(false);
  return (
    <div className="flex min-h-screen bg-[#f7f5ef]">
      <div className="sticky top-0 hidden h-screen lg:block">
        <AdminSidebar path={path} />
      </div>
      {drawer && (
        <div className="fixed inset-0 z-50 lg:hidden">
          <div className="absolute inset-0 bg-royal-950/50" onClick={() => setDrawer(false)} />
          <div className="animate-fade-up absolute inset-y-0 left-0">
            <AdminSidebar path={path} onNavigate={() => setDrawer(false)} />
          </div>
        </div>
      )}
      <div className="min-w-0 flex-1">
        <header className="sticky top-0 z-30 flex h-[72px] items-center gap-3 border-b border-royal-800/5 bg-white/85 px-5 backdrop-blur-xl md:px-8">
          <button
            onClick={() => setDrawer(true)}
            className="rounded-lg p-2 text-royal-800 lg:hidden"
            aria-label="ምናሌ"
          >
            <Menu className="size-6" />
          </button>
          <div className="relative hidden max-w-sm flex-1 md:block">
            <Search className="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-neutral-400" />
            <input
              placeholder="በሙሉ ሥርዓቱ ፈልግ..."
              className="h-10 w-full rounded-full bg-royal-50 pr-4 pl-9 text-sm placeholder:text-neutral-400 focus:ring-2 focus:ring-royal-800/15 focus:outline-none"
            />
          </div>
          <div className="flex-1 md:hidden" />
          <a
            href="#/"
            className="hidden text-sm font-medium text-royal-800 hover:text-gold-700 sm:block"
          >
            ድረ ገጹን ይመልከቱ
          </a>
          <button
            className="relative rounded-full p-2.5 text-royal-800 hover:bg-royal-50"
            aria-label="ማሳወቂያዎች"
          >
            <Bell className="size-5" />
            <span className="absolute top-2 right-2 size-2 rounded-full bg-st-closed ring-2 ring-white" />
          </button>
          <Avatar name={CURRENT_STUDENT.name} size={36} />
        </header>
        <main className="px-5 py-8 md:px-8">
          <div className="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
              <h1 className="font-serif text-2xl font-bold text-royal-800 md:text-3xl">{title}</h1>
              {sub && <p className="mt-1 text-sm text-neutral-500">{sub}</p>}
            </div>
            {actions && <div className="flex flex-wrap gap-2">{actions}</div>}
          </div>
          {children}
        </main>
      </div>
    </div>
  );
}

const card = "rounded-2xl bg-white shadow-soft ring-1 ring-royal-800/5";

/* ---------------- Router ---------------- */

export default function Admin({ path }: { path: string }) {
  const seg = path.split("?")[0].split("/").filter(Boolean); // ['admin', ...]
  const [, a, b, c] = seg;
  if (!a) return <Overview path={path} />;
  if (a === "courses") {
    if (b === "new") return <CourseForm path={path} />;
    if (b === "edit" && c) return <CourseForm path={path} id={c} />;
    return <CoursesAdmin path={path} />;
  }
  if (a === "news") {
    if (b === "new") return <NewsForm path={path} />;
    if (b === "edit" && c) return <NewsForm path={path} id={c} />;
    return <NewsAdmin path={path} />;
  }
  if (a === "families") {
    if (b === "ancestors") return <AncestorsAdmin path={path} />;
    if (b === "members") return <StudentsAdmin path={path} title="አባላት" />;
    return <FamiliesAdmin path={path} />;
  }
  if (a === "users") {
    if (b === "leaders") return <LeadersAdmin path={path} />;
    return <StudentsAdmin path={path} title="ተማሪዎች" />;
  }
  if (a === "announcements") return <AnnouncementsAdmin path={path} />;
  return <Overview path={path} />;
}

/* ---------------- Overview ---------------- */

function allMembers(families: ReturnType<typeof useStore>["families"]) {
  return families.flatMap((f) => f.members);
}

function Overview({ path }: { path: string }) {
  const { courses, families } = useStore();
  const loading = useFakeLoading("admin-ov");
  const members = allMembers(families);
  const [sel, setSel] = useState<Member | null>(null);
  const recent = members.filter((m) => m.year === "1ኛ ዓመት").slice(0, 6);
  const stats = [
    { l: "ጠቅላላ ተማሪዎች", v: members.length, d: "+12%", I: Users, tone: "bg-royal-800 text-gold-400" },
    {
      l: "ንቁ ኮርሶች",
      v: courses.filter((c) => c.status === "open" || c.status === "ongoing").length,
      d: `${courses.length} ጠቅላላ`,
      I: BookOpen,
      tone: "bg-gold-500 text-royal-950",
    },
    {
      l: "ጠቅላላ ቤተሰቦች",
      v: families.length,
      d: "8 አያቶች",
      I: Heart,
      tone: "bg-[#e6f0e7] text-st-open",
    },
    { l: "አዲስ ምዝገባዎች", v: 37, d: "በዚህ ሳምንት", I: UserPlus, tone: "bg-[#e3f0fb] text-st-ongoing" },
  ];
  return (
    <AdminShell
      path={path}
      title="ዳሽቦርድ"
      sub="እንኳን ደህና መጡ — የግቢ ጉባኤው አጠቃላይ ሁኔታ"
      actions={
        <>
          <Button variant="secondary" size="sm" onClick={() => go("/admin/news/new")}>
            <Plus className="size-4" /> አዲስ ዜና
          </Button>
          <Button size="sm" onClick={() => go("/admin/courses/new")}>
            <Plus className="size-4" /> አዲስ ኮርስ
          </Button>
        </>
      }
    >
      <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
        {stats.map(({ l, v, d, I, tone }) => (
          <div key={l} className={cx(card, "p-5")}>
            <div className="flex items-start justify-between">
              <span className={cx("flex size-11 items-center justify-center rounded-xl", tone)}>
                <I className="size-5" />
              </span>
              <span className="flex items-center gap-1 rounded-full bg-st-open/10 px-2 py-0.5 text-[11px] font-semibold text-st-open">
                <TrendingUp className="size-3" /> {d}
              </span>
            </div>
            {loading ? (
              <Skeleton className="mt-4 h-8 w-16" />
            ) : (
              <div className="mt-4 font-serif text-3xl font-bold text-ink">{v}</div>
            )}
            <div className="mt-0.5 text-sm text-neutral-500">{l}</div>
          </div>
        ))}
      </div>

      <div className="mt-6 grid gap-6 xl:grid-cols-3">
        <div className={cx(card, "overflow-hidden xl:col-span-2")}>
          <div className="flex items-center justify-between border-b border-neutral-100 p-5">
            <h2 className="font-semibold text-royal-800">የቅርብ ጊዜ ምዝገባዎች</h2>
            <a
              href="#/admin/users/students"
              className="text-sm font-semibold text-gold-700 hover:text-royal-800"
            >
              ሁሉንም ይመልከቱ
            </a>
          </div>
          <div className="divide-y divide-neutral-100">
            {loading
              ? Array.from({ length: 5 }, (_, i) => (
                  <div key={i} className="flex items-center gap-3 p-4">
                    <Skeleton className="size-10 rounded-full" />
                    <Skeleton className="h-4 w-40" />
                  </div>
                ))
              : recent.map((m) => {
                  const f = families.find((x) => x.id === m.familyId);
                  return (
                    <button
                      key={m.id}
                      onClick={() => setSel(m)}
                      className="flex w-full items-center gap-3 px-5 py-3.5 text-left transition hover:bg-gold-100/30"
                    >
                      <Avatar name={m.name} size={40} />
                      <div className="min-w-0 flex-1">
                        <div className="truncate font-semibold">{m.name}</div>
                        <div className="truncate text-xs text-neutral-500">{m.department}</div>
                      </div>
                      <span className="hidden rounded-full bg-royal-50 px-2.5 py-1 text-xs font-medium text-royal-800 md:inline">
                        {f?.name}
                      </span>
                      <span className="w-28 text-right text-xs text-neutral-400">{m.joined}</span>
                    </button>
                  );
                })}
          </div>
        </div>

        <div className="space-y-6">
          <div className={cx(card, "p-5")}>
            <h2 className="font-semibold text-royal-800">ፈጣን ድርጊቶች</h2>
            <div className="mt-4 grid grid-cols-2 gap-3">
              {[
                { l: "አዲስ ኮርስ", I: BookOpen, h: "/admin/courses/new" },
                { l: "አዲስ ዜና", I: Newspaper, h: "/admin/news/new" },
                { l: "ማስታወቂያ", I: Megaphone, h: "/admin/announcements" },
                { l: "ቤተሰቦች", I: Heart, h: "/admin/families" },
              ].map(({ l, I, h }) => (
                <button
                  key={l}
                  onClick={() => go(h)}
                  className="group flex flex-col items-center gap-2 rounded-xl bg-cream/70 p-4 text-sm font-medium text-ink/80 ring-1 ring-gold-500/15 transition hover:bg-royal-800 hover:text-white"
                >
                  <I className="size-5 text-gold-600 group-hover:text-gold-400" />
                  {l}
                </button>
              ))}
            </div>
          </div>
          <div className={cx(card, "p-5")}>
            <h2 className="font-semibold text-royal-800">የኮርሶች ሙሌት</h2>
            <div className="mt-4 space-y-3.5">
              {courses.slice(0, 5).map((c) => {
                const pct = Math.round((c.enrolled / c.capacity) * 100);
                return (
                  <div key={c.id}>
                    <div className="mb-1 flex justify-between text-xs">
                      <span className="font-medium text-ink/80">{c.title}</span>
                      <span className="text-neutral-500">{pct}%</span>
                    </div>
                    <div className="h-2 overflow-hidden rounded-full bg-royal-50">
                      <div
                        className="h-full rounded-full bg-gradient-to-r from-royal-800 to-royal-600"
                        style={{ width: `${pct}%` }}
                      />
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      </div>
      <MemberModal m={sel} onClose={() => setSel(null)} full />
    </AdminShell>
  );
}

/* ---------------- Courses ---------------- */

function ConfirmDelete({
  name,
  onCancel,
  onConfirm,
}: {
  name: string | null;
  onCancel: () => void;
  onConfirm: () => void;
}) {
  return (
    <Modal open={!!name} onClose={onCancel} title="መሰረዝን ያረጋግጡ">
      <div className="flex gap-4">
        <span className="flex size-12 shrink-0 items-center justify-center rounded-full bg-red-50 text-st-closed">
          <Trash2 className="size-5" />
        </span>
        <p className="text-sm leading-relaxed text-neutral-700">
          “<b>{name}</b>”ን መሰረዝ እርግጠኛ ነዎት? ይህ ድርጊት ሊቀለበስ አይችልም።
        </p>
      </div>
      <div className="mt-6 flex justify-end gap-3">
        <Button variant="ghost" onClick={onCancel}>
          ተመለስ
        </Button>
        <Button variant="danger" onClick={onConfirm}>
          <Trash2 className="size-4" /> ሰርዝ
        </Button>
      </div>
    </Modal>
  );
}

function RowActions({
  onView,
  onEdit,
  onDelete,
}: {
  onView?: () => void;
  onEdit: () => void;
  onDelete: () => void;
}) {
  return (
    <div className="flex justify-end gap-1">
      {onView && (
        <button
          onClick={onView}
          className="rounded-lg p-2 text-neutral-500 hover:bg-royal-50 hover:text-royal-800"
          title="ተመልከት"
          aria-label="ተመልከት"
        >
          <Eye className="size-4" />
        </button>
      )}
      <button
        onClick={onEdit}
        className="rounded-lg p-2 text-neutral-500 hover:bg-royal-50 hover:text-royal-800"
        title="አስተካክል"
        aria-label="አስተካክል"
      >
        <Pencil className="size-4" />
      </button>
      <button
        onClick={onDelete}
        className="rounded-lg p-2 text-neutral-500 hover:bg-red-50 hover:text-st-closed"
        title="ሰርዝ"
        aria-label="ሰርዝ"
      >
        <Trash2 className="size-4" />
      </button>
    </div>
  );
}

function CoursesAdmin({ path }: { path: string }) {
  const { courses, setCourses, notify } = useStore();
  const [q, setQ] = useState("");
  const [del, setDel] = useState<Course | null>(null);
  const loading = useFakeLoading("admin-courses");
  const rows = courses.filter((c) => !q || c.title.includes(q));
  return (
    <AdminShell
      path={path}
      title="ሁሉም ኮርሶች"
      sub={`${courses.length} ኮርሶች`}
      actions={
        <Button onClick={() => go("/admin/courses/new")}>
          <Plus className="size-4" /> አዲስ ኮርስ ጨምር
        </Button>
      }
    >
      <div className={cx(card, "overflow-hidden")}>
        <div className="border-b border-neutral-100 p-4">
          <SearchBar value={q} onChange={setQ} placeholder="ኮርስ ፈልግ..." className="md:w-80" />
        </div>
        <div className="overflow-x-auto">
          <table className="w-full min-w-[720px] text-left text-sm">
            <thead>
              <tr className="bg-royal-50/60 text-xs text-neutral-500">
                <th className="px-5 py-3.5 font-semibold">ስም</th>
                <th className="px-5 py-3.5 font-semibold">ሁኔታ</th>
                <th className="px-5 py-3.5 font-semibold">ተማሪዎች</th>
                <th className="px-5 py-3.5 font-semibold">የመጀመሪያ ቀን</th>
                <th className="px-5 py-3.5 text-right font-semibold">ድርጊቶች</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {loading
                ? Array.from({ length: 5 }, (_, i) => (
                    <tr key={i}>
                      <td className="px-5 py-4" colSpan={5}>
                        <Skeleton className="h-8 w-full" />
                      </td>
                    </tr>
                  ))
                : rows.map((c) => (
                    <tr key={c.id} className="transition hover:bg-gold-100/25">
                      <td className="px-5 py-3">
                        <div className="flex items-center gap-3">
                          <img src={c.image} alt="" className="size-11 rounded-lg object-cover" />
                          <div>
                            <div className="font-semibold text-ink">{c.title}</div>
                            <div className="text-xs text-neutral-500">{c.instructor}</div>
                          </div>
                        </div>
                      </td>
                      <td className="px-5 py-3">
                        <StatusBadge status={c.status} soft />
                      </td>
                      <td className="px-5 py-3">
                        <div className="font-semibold tabular-nums">
                          {c.enrolled}/{c.capacity}
                        </div>
                        <div className="mt-1 h-1 w-20 overflow-hidden rounded-full bg-royal-50">
                          <div
                            className="h-full bg-gold-500"
                            style={{ width: `${(c.enrolled / c.capacity) * 100}%` }}
                          />
                        </div>
                      </td>
                      <td className="px-5 py-3 text-neutral-600">{c.startDate}</td>
                      <td className="px-5 py-3">
                        <RowActions
                          onView={() => go(`/course/${c.id}`)}
                          onEdit={() => go(`/admin/courses/edit/${c.id}`)}
                          onDelete={() => setDel(c)}
                        />
                      </td>
                    </tr>
                  ))}
            </tbody>
          </table>
          {!loading && rows.length === 0 && (
            <div className="p-6">
              <EmptyState title="ምንም ኮርስ አልተገኘም" />
            </div>
          )}
        </div>
      </div>
      <ConfirmDelete
        name={del?.title ?? null}
        onCancel={() => setDel(null)}
        onConfirm={() => {
          setCourses((cs) => cs.filter((x) => x.id !== del!.id));
          notify("ኮርሱ ተሰርዟል");
          setDel(null);
        }}
      />
    </AdminShell>
  );
}

function CourseForm({ path, id }: { path: string; id?: string }) {
  const { courses, setCourses, notify } = useStore();
  const existing = courses.find((c) => c.id === id);
  const [f, setF] = useState({
    title: existing?.title ?? "",
    desc: existing?.longDesc ?? "",
    startDate: existing?.startDate ?? "",
    duration: existing?.duration ?? "",
    schedule: existing?.schedule ?? "",
    capacity: String(existing?.capacity ?? ""),
    instructor: existing?.instructor ?? "",
    status: (existing?.status ?? "open") as CourseStatus,
  });
  const [err, setErr] = useState("");
  const set =
    (k: keyof typeof f) =>
    (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) =>
      setF({ ...f, [k]: e.target.value });

  const submit = (e: FormEvent) => {
    e.preventDefault();
    if (!f.title.trim() || !f.desc.trim() || !Number(f.capacity))
      return setErr("እባክዎ ርዕስ፣ መግለጫና የተማሪ ብዛት ያስገቡ");
    const data = {
      title: f.title,
      desc: f.desc.length > 90 ? f.desc.slice(0, 88) + "…" : f.desc,
      longDesc: f.desc,
      startDate: f.startDate || "ያልተወሰነ",
      duration: f.duration || "—",
      schedule: f.schedule || "—",
      capacity: Number(f.capacity),
      instructor: f.instructor || "ያልተመደበ",
      status: f.status,
    };
    if (existing) {
      setCourses((cs) => cs.map((c) => (c.id === existing.id ? { ...c, ...data } : c)));
      notify("ለውጦቹ ተቀምጠዋል");
    } else {
      const base = courses[0];
      setCourses((cs) => [
        { ...base, ...data, id: "c" + Date.now(), enrolled: 0, image: IMG.candle },
        ...cs,
      ]);
      notify("አዲሱ ኮርስ ተፈጥሯል");
    }
    go("/admin/courses");
  };

  return (
    <AdminShell
      path={path}
      title={existing ? "ኮርስ አስተካክል" : "አዲስ ኮርስ ጨምር"}
      sub={existing ? existing.title : "የአዲሱን ኮርስ መረጃ ይሙሉ"}
      actions={<BackBtn to="/admin/courses" />}
    >
      <form onSubmit={submit} className="grid gap-6 xl:grid-cols-3">
        <div className={cx(card, "space-y-5 p-6 xl:col-span-2")}>
          <Field label="የኮርሱ ርዕስ">
            <Input value={f.title} onChange={set("title")} placeholder="ለምሳሌ፦ የመጽሐፍ ቅዱስ ጥናት" />
          </Field>
          <Field label="መግለጫ">
            <Textarea
              value={f.desc}
              onChange={set("desc")}
              placeholder="ስለ ኮርሱ ዝርዝር መግለጫ ይጻፉ..."
              rows={6}
            />
          </Field>
          <div className="grid gap-5 md:grid-cols-2">
            <Field label="የመጀመሪያ ቀን">
              <Input
                value={f.startDate}
                onChange={set("startDate")}
                placeholder="ለምሳሌ፦ ጥቅምት 10, 2017"
              />
            </Field>
            <Field label="የቆይታ ጊዜ">
              <Input value={f.duration} onChange={set("duration")} placeholder="ለምሳሌ፦ 3 ወራት" />
            </Field>
            <Field label="መርሐ ግብር">
              <Input value={f.schedule} onChange={set("schedule")} placeholder="ለምሳሌ፦ ቅዳሜ እና እሁድ" />
            </Field>
            <Field label="የተማሪ ብዛት">
              <Input
                value={f.capacity}
                onChange={set("capacity")}
                type="number"
                min={1}
                placeholder="ለምሳሌ፦ 60"
              />
            </Field>
            <div className="md:col-span-2">
              <Field label="መምህር">
                <Input value={f.instructor} onChange={set("instructor")} placeholder="የመምህሩ ስም" />
              </Field>
            </div>
          </div>
        </div>
        <div className="space-y-6">
          <div className={cx(card, "space-y-5 p-6")}>
            <Field label="ሁኔታ">
              <Select value={f.status} onChange={set("status")}>
                {(Object.keys(STATUS_LABEL) as CourseStatus[]).map((s) => (
                  <option key={s} value={s}>
                    {STATUS_LABEL[s]}
                  </option>
                ))}
              </Select>
            </Field>
            <div className="flex items-center gap-2 text-sm text-neutral-500">
              ቅድመ እይታ፦ <StatusBadge status={f.status} />
            </div>
          </div>
          <div className={cx(card, "p-6")}>
            <Field label="የኮርስ ምስል">
              <FileUpload label="ምስል ይስቀሉ" />
            </Field>
            {existing && (
              <img
                src={existing.image}
                alt=""
                className="mt-4 aspect-video w-full rounded-lg object-cover"
              />
            )}
          </div>
          {err && <p className="rounded-lg bg-red-50 px-3 py-2 text-sm text-st-closed">{err}</p>}
          <div className="flex gap-3">
            <Button
              type="button"
              variant="secondary"
              className="flex-1"
              onClick={() => go("/admin/courses")}
            >
              ሰርዝ
            </Button>
            <Button className="flex-1">
              <Save className="size-4" /> {existing ? "አስቀምጥ" : "ኮርስ ፍጠር"}
            </Button>
          </div>
        </div>
      </form>
    </AdminShell>
  );
}

function BackBtn({ to }: { to: string }) {
  return (
    <Button variant="ghost" size="sm" onClick={() => go(to)}>
      <ArrowLeft className="size-4" /> ተመለስ
    </Button>
  );
}

/* ---------------- News ---------------- */

function NewsAdmin({ path }: { path: string }) {
  const { news, setNews, notify } = useStore();
  const [q, setQ] = useState("");
  const [del, setDel] = useState<{ id: string; title: string } | null>(null);
  const loading = useFakeLoading("admin-news");
  const rows = news.filter((n) => !q || n.title.includes(q));
  return (
    <AdminShell
      path={path}
      title="ሁሉም ዜናዎች"
      sub={`${news.length} ዜናዎች`}
      actions={
        <Button onClick={() => go("/admin/news/new")}>
          <Plus className="size-4" /> አዲስ ዜና ጨምር
        </Button>
      }
    >
      <div className={cx(card, "overflow-hidden")}>
        <div className="border-b border-neutral-100 p-4">
          <SearchBar value={q} onChange={setQ} placeholder="ዜና ፈልግ..." className="md:w-80" />
        </div>
        <div className="overflow-x-auto">
          <table className="w-full min-w-[620px] text-left text-sm">
            <thead>
              <tr className="bg-royal-50/60 text-xs text-neutral-500">
                <th className="px-5 py-3.5 font-semibold">ርዕስ</th>
                <th className="px-5 py-3.5 font-semibold">ቀን</th>
                <th className="px-5 py-3.5 text-right font-semibold">ድርጊቶች</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {loading
                ? Array.from({ length: 5 }, (_, i) => (
                    <tr key={i}>
                      <td className="px-5 py-4" colSpan={3}>
                        <Skeleton className="h-8 w-full" />
                      </td>
                    </tr>
                  ))
                : rows.map((n) => (
                    <tr key={n.id} className="transition hover:bg-gold-100/25">
                      <td className="px-5 py-3">
                        <div className="flex items-center gap-3">
                          <img src={n.image} alt="" className="h-11 w-16 rounded-lg object-cover" />
                          <div className="min-w-0">
                            <div className="max-w-md truncate font-semibold text-ink">
                              {n.title}
                            </div>
                            <span className="text-xs text-gold-700">{n.tag}</span>
                          </div>
                        </div>
                      </td>
                      <td className="px-5 py-3 whitespace-nowrap text-neutral-600">{n.date}</td>
                      <td className="px-5 py-3">
                        <RowActions
                          onView={() => go(`/news/${n.id}`)}
                          onEdit={() => go(`/admin/news/edit/${n.id}`)}
                          onDelete={() => setDel(n)}
                        />
                      </td>
                    </tr>
                  ))}
            </tbody>
          </table>
          {!loading && rows.length === 0 && (
            <div className="p-6">
              <EmptyState title="ምንም ዜና አልተገኘም" />
            </div>
          )}
        </div>
      </div>
      <ConfirmDelete
        name={del?.title ?? null}
        onCancel={() => setDel(null)}
        onConfirm={() => {
          setNews((ns) => ns.filter((x) => x.id !== del!.id));
          notify("ዜናው ተሰርዟል");
          setDel(null);
        }}
      />
    </AdminShell>
  );
}

function RichToolbar() {
  return (
    <div className="flex flex-wrap gap-1 rounded-t-[10px] border border-b-0 border-neutral-200 bg-neutral-50 p-1.5">
      {[
        ["ደ", "font-bold", "ደማቅ"],
        ["ዘ", "italic", "ዘመም"],
        ["ስ", "underline", "ከስር መስመር"],
      ].map(([l, c, t]) => (
        <button
          key={t}
          type="button"
          title={t}
          className={cx("size-8 rounded-md text-sm text-ink/70 hover:bg-white hover:shadow-sm", c)}
        >
          {l}
        </button>
      ))}
      <span className="mx-1 w-px bg-neutral-200" />
      {["ርዕስ", "ዝርዝር", "ጥቅስ", "ማገናኛ", "ምስል"].map((t) => (
        <button
          key={t}
          type="button"
          className="rounded-md px-2.5 text-xs text-ink/70 hover:bg-white hover:shadow-sm"
        >
          {t}
        </button>
      ))}
    </div>
  );
}

function NewsForm({ path, id }: { path: string; id?: string }) {
  const { news, setNews, notify } = useStore();
  const ex = news.find((n) => n.id === id);
  const [f, setF] = useState({
    title: ex?.title ?? "",
    body: ex?.body.join("\n\n") ?? "",
    date: ex?.date ?? "",
    tag: ex?.tag ?? "አገልግሎት",
  });
  const [err, setErr] = useState("");
  const submit = (e: FormEvent) => {
    e.preventDefault();
    if (!f.title.trim() || !f.body.trim()) return setErr("ርዕስና ይዘት ያስፈልጋሉ");
    const body = f.body.split(/\n\s*\n/).filter(Boolean);
    const data = {
      title: f.title,
      body,
      excerpt: body[0].slice(0, 110) + (body[0].length > 110 ? "…" : ""),
      date: f.date || "ዛሬ",
      tag: f.tag,
    };
    if (ex) {
      setNews((ns) => ns.map((n) => (n.id === ex.id ? { ...n, ...data } : n)));
      notify("ዜናው ተዘምኗል");
    } else {
      setNews((ns) => [{ ...data, id: "n" + Date.now(), image: IMG.goldChurch }, ...ns]);
      notify("ዜናው ታትሟል");
    }
    go("/admin/news");
  };
  return (
    <AdminShell
      path={path}
      title={ex ? "ዜና አስተካክል" : "አዲስ ዜና ጨምር"}
      actions={<BackBtn to="/admin/news" />}
    >
      <form onSubmit={submit} className="grid gap-6 xl:grid-cols-3">
        <div className={cx(card, "space-y-5 p-6 xl:col-span-2")}>
          <Field label="ርዕስ">
            <Input
              value={f.title}
              onChange={(e) => setF({ ...f, title: e.target.value })}
              placeholder="የዜናው ርዕስ"
              className="text-lg font-semibold"
            />
          </Field>
          <Field label="ይዘት" hint="አንቀጾችን በባዶ መስመር ይለዩ">
            <RichToolbar />
            <Textarea
              value={f.body}
              onChange={(e) => setF({ ...f, body: e.target.value })}
              placeholder="የዜናውን ሙሉ ጽሑፍ እዚህ ይጻፉ..."
              rows={12}
              className="rounded-t-none"
            />
          </Field>
        </div>
        <div className="space-y-6">
          <div className={cx(card, "space-y-5 p-6")}>
            <Field label="የሚታተምበት ቀን">
              <Input
                value={f.date}
                onChange={(e) => setF({ ...f, date: e.target.value })}
                placeholder="ለምሳሌ፦ ኅዳር 10, 2017"
              />
            </Field>
            <Field label="ምድብ">
              <Select value={f.tag} onChange={(e) => setF({ ...f, tag: e.target.value })}>
                {["አገልግሎት", "በዓላት", "ጉባኤ", "ትምህርት", "በጎ አድራጎት", "ጉዞ"].map((t) => (
                  <option key={t}>{t}</option>
                ))}
              </Select>
            </Field>
            <Field label="ምስል">
              <FileUpload label="የዜና ምስል ይስቀሉ" />
            </Field>
            {ex && (
              <img src={ex.image} alt="" className="aspect-video w-full rounded-lg object-cover" />
            )}
          </div>
          {err && <p className="rounded-lg bg-red-50 px-3 py-2 text-sm text-st-closed">{err}</p>}
          <div className="flex gap-3">
            <Button
              type="button"
              variant="secondary"
              className="flex-1"
              onClick={() => go("/admin/news")}
            >
              ሰርዝ
            </Button>
            <Button className="flex-1">
              <Save className="size-4" /> {ex ? "አስቀምጥ" : "አትም"}
            </Button>
          </div>
        </div>
      </form>
    </AdminShell>
  );
}

/* ---------------- Families ---------------- */

function AncestorsAdmin({ path }: { path: string }) {
  const { families } = useStore();
  return (
    <AdminShell path={path} title="አያቶች" sub="8 አያቶችና በሥራቸው ያሉ ቤተሰቦች">
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {ANCESTORS.map((a) => {
          const fs = families.filter((f) => f.ancestorId === a.id);
          return (
            <button
              key={a.id}
              onClick={() => go(`/admin/families?a=${a.id}`)}
              className={cx(
                card,
                "group p-5 text-left transition hover:-translate-y-0.5 hover:shadow-lift",
              )}
            >
              <div className="flex items-center gap-3">
                <span className="flex size-12 items-center justify-center rounded-xl bg-royal-800 text-gold-400">
                  <AncestorGlyph icon={a.icon} className="size-6" />
                </span>
                <div>
                  <div className="font-serif text-lg font-bold text-royal-800">{a.name}</div>
                  <div className="text-xs text-neutral-500">
                    {fs.length} ቤተሰቦች · {fs.reduce((s, f) => s + f.members.length, 0)} አባላት
                  </div>
                </div>
              </div>
              <div className="mt-4 flex flex-wrap gap-1.5">
                {fs.map((f) => (
                  <span
                    key={f.id}
                    className="rounded-full bg-cream px-2 py-0.5 text-[11px] text-ink/70"
                  >
                    {f.name.replace("ቤተ ", "")}
                  </span>
                ))}
              </div>
            </button>
          );
        })}
      </div>
    </AdminShell>
  );
}

function FamiliesAdmin({ path }: { path: string }) {
  const { families, setFamilies, notify } = useStore();
  const initialA = path.match(/a=([\w-]+)/)?.[1] ?? "melaekt";
  const [openA, setOpenA] = useState<string[]>([initialA]);
  const [selF, setSelF] = useState<string>(families.find((f) => f.ancestorId === initialA)!.id);
  const [selM, setSelM] = useState<Member | null>(null);
  const [q, setQ] = useState("");
  const fam = families.find((f) => f.id === selF)!;
  const [form, setForm] = useState({ name: fam.name, father: fam.father, mother: fam.mother });

  const pick = (id: string) => {
    const f = families.find((x) => x.id === id)!;
    setSelF(id);
    setForm({ name: f.name, father: f.father, mother: f.mother });
  };
  const save = () => {
    setFamilies((fs) => fs.map((f) => (f.id === selF ? { ...f, ...form } : f)));
    notify("የቤተሰቡ መረጃ ተቀምጧል");
  };
  const removeMember = (id: string) => {
    setFamilies((fs) =>
      fs.map((f) => (f.id === selF ? { ...f, members: f.members.filter((m) => m.id !== id) } : f)),
    );
    notify("አባሉ ከቤተሰቡ ተወግዷል");
  };
  const matches = (name: string) => !q || name.includes(q);

  return (
    <AdminShell path={path} title="ቤተሰቦች" sub="አያቶች › ቤተሰቦች › አባላት">
      <div className="grid gap-6 xl:grid-cols-[360px_1fr]">
        <div className={cx(card, "self-start overflow-hidden")}>
          <div className="border-b border-neutral-100 p-4">
            <SearchBar value={q} onChange={setQ} placeholder="ቤተሰብ ፈልግ..." />
          </div>
          <div className="max-h-[70vh] overflow-y-auto p-2">
            {ANCESTORS.map((a) => {
              const fs = families.filter((f) => f.ancestorId === a.id && matches(f.name));
              if (q && fs.length === 0) return null;
              const isOpen = openA.includes(a.id) || !!q;
              return (
                <div key={a.id}>
                  <button
                    onClick={() =>
                      setOpenA((o) =>
                        o.includes(a.id) ? o.filter((x) => x !== a.id) : [...o, a.id],
                      )
                    }
                    className="flex w-full items-center gap-3 rounded-lg px-2.5 py-2.5 text-left hover:bg-royal-50"
                  >
                    <ChevronRight
                      className={cx("size-4 text-neutral-400 transition", isOpen && "rotate-90")}
                    />
                    <span className="flex size-8 items-center justify-center rounded-lg bg-royal-800 text-gold-400">
                      <AncestorGlyph icon={a.icon} className="size-4" />
                    </span>
                    <span className="flex-1 font-semibold text-royal-800">{a.name}</span>
                    <span className="text-xs text-neutral-400">{fs.length}</span>
                  </button>
                  {isOpen && (
                    <div className="relative mb-2 ml-[22px] border-l-2 border-gold-500/25 pl-3">
                      {fs.map((f) => (
                        <button
                          key={f.id}
                          onClick={() => pick(f.id)}
                          className={cx(
                            "relative flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm transition",
                            selF === f.id
                              ? "bg-gold-100 font-semibold text-royal-900"
                              : "text-ink/75 hover:bg-neutral-50",
                          )}
                        >
                          <span className="absolute top-1/2 -left-3 h-px w-3 bg-gold-500/40" />
                          <span className="flex-1">{f.name}</span>
                          <span className="rounded-full bg-white px-1.5 text-[11px] text-neutral-500 ring-1 ring-neutral-200">
                            {f.members.length}
                          </span>
                        </button>
                      ))}
                    </div>
                  )}
                </div>
              );
            })}
          </div>
        </div>

        <div className="space-y-6">
          <div className={cx(card, "overflow-hidden")}>
            <div className="relative h-36">
              <img src={fam.photo} alt="" className="size-full object-cover" />
              <div className="absolute inset-0 bg-gradient-to-t from-royal-950/80 to-transparent" />
              <div className="absolute bottom-4 left-5 text-white">
                <div className="text-xs text-gold-200">
                  {ANCESTORS.find((a) => a.id === fam.ancestorId)?.name}
                </div>
                <div className="font-serif text-2xl font-bold">{fam.name}</div>
              </div>
            </div>
            <div className="grid gap-5 p-6 md:grid-cols-3">
              <Field label="የቤተሰብ ስም">
                <Input
                  value={form.name}
                  onChange={(e) => setForm({ ...form, name: e.target.value })}
                />
              </Field>
              <Field label="አባት">
                <Input
                  value={form.father}
                  onChange={(e) => setForm({ ...form, father: e.target.value })}
                />
              </Field>
              <Field label="እናት">
                <Input
                  value={form.mother}
                  onChange={(e) => setForm({ ...form, mother: e.target.value })}
                />
              </Field>
            </div>
            <div className="flex justify-end border-t border-neutral-100 px-6 py-4">
              <Button onClick={save}>
                <Save className="size-4" /> ለውጦችን አስቀምጥ
              </Button>
            </div>
          </div>

          <div className={cx(card, "overflow-hidden")}>
            <div className="flex items-center justify-between border-b border-neutral-100 p-5">
              <h3 className="font-semibold text-royal-800">አባላት ({fam.members.length})</h3>
              <Button
                variant="secondary"
                size="sm"
                onClick={() => notify("አባል መጨመሪያ ቅጽ በቅርቡ ይዘጋጃል")}
              >
                <UserPlus className="size-4" /> አባል ጨምር
              </Button>
            </div>
            <div className="grid gap-px bg-neutral-100 sm:grid-cols-2">
              {fam.members.map((m) => (
                <div
                  key={m.id}
                  className="group flex items-center gap-3 bg-white p-4 transition hover:bg-gold-100/30"
                >
                  <button
                    onClick={() => setSelM(m)}
                    className="flex min-w-0 flex-1 items-center gap-3 text-left"
                  >
                    <Avatar name={m.name} src={m.photo} size={40} />
                    <div className="min-w-0">
                      <div className="truncate font-semibold">{m.name}</div>
                      <div className="truncate text-xs text-neutral-500">
                        {m.department} · {m.year}
                      </div>
                    </div>
                  </button>
                  <button
                    onClick={() => removeMember(m.id)}
                    className="rounded-lg p-2 text-neutral-300 opacity-0 transition group-hover:opacity-100 hover:bg-red-50 hover:text-st-closed"
                    aria-label="አስወግድ"
                    title="አስወግድ"
                  >
                    <X className="size-4" />
                  </button>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
      <MemberModal m={selM} onClose={() => setSelM(null)} full />
    </AdminShell>
  );
}

/* ---------------- Users ---------------- */

function StudentsAdmin({ path, title }: { path: string; title: string }) {
  const { families } = useStore();
  const [q, setQ] = useState("");
  const [dept, setDept] = useState("");
  const [year, setYear] = useState("");
  const [sel, setSel] = useState<Member | null>(null);
  const loading = useFakeLoading("students-" + title);
  const famName = useMemo(
    () => Object.fromEntries(families.map((f) => [f.id, f.name])),
    [families],
  );
  const all = allMembers(families);
  const rows = all
    .filter(
      (m) =>
        (!q || m.name.includes(q) || m.phone.replace(/\s/g, "").includes(q.replace(/\s/g, ""))) &&
        (!dept || m.department === dept) &&
        (!year || m.year === year),
    )
    .slice(0, 60);
  const total = all.filter(
    (m) =>
      (!q || m.name.includes(q) || m.phone.includes(q)) &&
      (!dept || m.department === dept) &&
      (!year || m.year === year),
  ).length;

  return (
    <AdminShell
      path={path}
      title={title}
      sub={`${all.length} የተመዘገቡ ተማሪዎች`}
      actions={
        <Button variant="secondary" size="sm">
          ዝርዝሩን ላክ
        </Button>
      }
    >
      <div className={cx(card, "mb-4 grid gap-3 p-4 md:grid-cols-[1fr_220px_160px_auto]")}>
        <SearchBar value={q} onChange={setQ} placeholder="በስም ወይም በስልክ ፈልግ..." />
        <Select value={dept} onChange={(e) => setDept(e.target.value)}>
          <option value="">ሁሉም ዲፓርትመንቶች</option>
          {DEPARTMENTS.map((d) => (
            <option key={d}>{d}</option>
          ))}
        </Select>
        <Select value={year} onChange={(e) => setYear(e.target.value)}>
          <option value="">ሁሉም ዓመታት</option>
          {YEARS.map((y) => (
            <option key={y}>{y}</option>
          ))}
        </Select>
        {(q || dept || year) && (
          <Button
            variant="ghost"
            onClick={() => {
              setQ("");
              setDept("");
              setYear("");
            }}
          >
            አጽዳ
          </Button>
        )}
      </div>
      <p className="mb-3 text-sm text-neutral-500">
        {total} ውጤቶች {total > 60 && "· የመጀመሪያዎቹ 60 ታይተዋል"}
      </p>
      <MemberTable
        loading={loading}
        rows={rows}
        onRow={setSel}
        empty={<EmptyState title="ምንም ተማሪ አልተገኘም" desc="ፍለጋዎን ወይም ማጣሪያዎቹን ይቀይሩ።" />}
        cols={[
          {
            key: "photo",
            label: "ፎቶ",
            render: (m) => <Avatar name={m.name} src={m.photo} size={36} />,
            className: "w-16",
          },
          {
            key: "name",
            label: "ሙሉ ስም",
            render: (m) => <span className="font-semibold text-ink">{m.name}</span>,
          },
          {
            key: "phone",
            label: "ስልክ",
            render: (m) => <span className="text-[13px] tabular-nums">{m.phone}</span>,
          },
          { key: "dept", label: "ዲፓርትመንት", render: (m) => m.department },
          { key: "year", label: "ዓመት", render: (m) => m.year },
          {
            key: "fam",
            label: "ቤተሰብ",
            render: (m) => (
              <span className="rounded-full bg-royal-50 px-2 py-0.5 text-xs font-medium text-royal-800">
                {famName[m.familyId]}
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
      <MemberModal m={sel} onClose={() => setSel(null)} full />
    </AdminShell>
  );
}

function LeadersAdmin({ path }: { path: string }) {
  const { families } = useStore();
  const [q, setQ] = useState("");
  const rows = families.filter(
    (f) => !q || f.father.includes(q) || f.mother.includes(q) || f.name.includes(q),
  );
  return (
    <AdminShell path={path} title="መሪዎች" sub={`${families.length * 2} የቤተሰብ አባቶችና እናቶች`}>
      <div className="mb-4">
        <SearchBar value={q} onChange={setQ} placeholder="መሪ ወይም ቤተሰብ ፈልግ..." className="md:w-96" />
      </div>
      {rows.length === 0 ? (
        <EmptyState title="ምንም መሪ አልተገኘም" />
      ) : (
        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
          {rows.map((f) => (
            <div key={f.id} className={cx(card, "p-5")}>
              <div className="flex items-center justify-between">
                <div>
                  <div className="font-serif text-lg font-bold text-royal-800">{f.name}</div>
                  <div className="text-xs text-neutral-500">
                    {ANCESTORS.find((a) => a.id === f.ancestorId)?.name}
                  </div>
                </div>
                <span className="rounded-full bg-gold-100 px-2.5 py-1 text-xs font-semibold text-gold-700">
                  {f.members.length} አባላት
                </span>
              </div>
              <div className="mt-4 space-y-3">
                {[
                  ["አባት", f.father, f.fatherPhoto],
                  ["እናት", f.mother, f.motherPhoto],
                ].map(([r, n, p]) => (
                  <div key={r} className="flex items-center gap-3 rounded-xl bg-cream/60 p-2.5">
                    <Avatar name={n} src={p} size={38} />
                    <div>
                      <div className="text-[11px] text-gold-700">{r}</div>
                      <div className="text-sm font-semibold">{n}</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          ))}
        </div>
      )}
    </AdminShell>
  );
}

/* ---------------- Announcements ---------------- */

function AnnouncementsAdmin({ path }: { path: string }) {
  const { announcements, setAnnouncements, courses, notify } = useStore();
  const [f, setF] = useState({ title: "", body: "", audience: "ሁሉም ተማሪዎች", courseId: "" });
  const submit = (e: FormEvent) => {
    e.preventDefault();
    if (!f.title.trim() || !f.body.trim()) return notify("ርዕስና መልእክት ያስፈልጋሉ");
    setAnnouncements((as) => [
      {
        id: "a" + Date.now(),
        title: f.title,
        body: f.body,
        date: "ዛሬ",
        audience: f.courseId ? courses.find((c) => c.id === f.courseId)!.title : f.audience,
        courseId: f.courseId || undefined,
      },
      ...as,
    ]);
    setF({ title: "", body: "", audience: "ሁሉም ተማሪዎች", courseId: "" });
    notify("ማስታወቂያው ተለጥፏል");
  };
  return (
    <AdminShell path={path} title="ማስታወቂያዎች" sub="ለተማሪዎችና ለኮርስ ተሳታፊዎች ማስታወቂያ ይለጥፉ">
      <div className="grid gap-6 xl:grid-cols-[400px_1fr]">
        <form onSubmit={submit} className={cx(card, "space-y-5 self-start p-6")}>
          <h3 className="font-semibold text-royal-800">አዲስ ማስታወቂያ</h3>
          <Field label="ርዕስ">
            <Input
              value={f.title}
              onChange={(e) => setF({ ...f, title: e.target.value })}
              placeholder="የማስታወቂያው ርዕስ"
            />
          </Field>
          <Field label="መልእክት">
            <Textarea
              value={f.body}
              onChange={(e) => setF({ ...f, body: e.target.value })}
              placeholder="ዝርዝር መልእክት..."
            />
          </Field>
          <Field label="ለማን">
            <Select value={f.courseId} onChange={(e) => setF({ ...f, courseId: e.target.value })}>
              <option value="">ሁሉም ተማሪዎች</option>
              {courses.map((c) => (
                <option key={c.id} value={c.id}>
                  የ“{c.title}” ተማሪዎች
                </option>
              ))}
            </Select>
          </Field>
          <Button className="w-full">
            <Megaphone className="size-4" /> ለጥፍ
          </Button>
        </form>
        <div className="space-y-3">
          {announcements.length === 0 && <EmptyState title="ምንም ማስታወቂያ የለም" />}
          {announcements.map((a) => (
            <div key={a.id} className={cx(card, "flex gap-4 p-5")}>
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-gold-100 text-gold-700">
                <Megaphone className="size-5" />
              </span>
              <div className="min-w-0 flex-1">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <h4 className="font-semibold text-ink">{a.title}</h4>
                  <span className="text-xs text-neutral-400">{a.date}</span>
                </div>
                <p className="mt-1 text-sm leading-relaxed text-neutral-600">{a.body}</p>
                <span className="mt-2 inline-block rounded-full bg-royal-50 px-2 py-0.5 text-[11px] font-medium text-royal-800">
                  {a.audience}
                </span>
              </div>
              <button
                onClick={() => {
                  setAnnouncements((as) => as.filter((x) => x.id !== a.id));
                  notify("ማስታወቂያው ተሰርዟል");
                }}
                className="self-start rounded-lg p-2 text-neutral-400 hover:bg-red-50 hover:text-st-closed"
                aria-label="ሰርዝ"
              >
                <Trash2 className="size-4" />
              </button>
            </div>
          ))}
        </div>
      </div>
    </AdminShell>
  );
}

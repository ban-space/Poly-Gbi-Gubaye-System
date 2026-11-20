import { useState } from "react";
import { Menu, Plus, Trash2, User } from "lucide-react";
import { CURRENT_STUDENT, FAMILIES, type CourseStatus } from "../data";
import { useStore } from "../store";
import { CourseCard, FamilyCard, MemberCard, NewsCard } from "../components/Cards";
import { MobileMenu, Navbar } from "../components/Layout";
import { MemberTable, nameCol } from "../components/MemberTable";
import { AdminSidebar } from "./Admin";
import {
  Breadcrumb,
  Button,
  CardSkeleton,
  CrossMark,
  EmptyState,
  Field,
  FileUpload,
  Input,
  Logo,
  LogoMark,
  Modal,
  PageHeader,
  SearchBar,
  Select,
  Skeleton,
  StatusBadge,
  Textarea,
} from "../components/ui";

function Block({
  title,
  desc,
  children,
}: {
  title: string;
  desc?: string;
  children: React.ReactNode;
}) {
  return (
    <section className="border-t border-royal-800/10 py-12">
      <div className="mb-8 flex items-baseline gap-4">
        <h2 className="font-serif text-2xl font-bold text-royal-800">{title}</h2>
        {desc && <p className="text-sm text-neutral-500">{desc}</p>}
      </div>
      {children}
    </section>
  );
}

const COLORS = [
  {
    group: "ዋና",
    items: [
      ["ንጉሣዊ ሰማያዊ", "#1A237E", "bg-royal-800"],
      ["ጥቁር ሰማያዊ", "#121863", "bg-royal-900"],
      ["መካከለኛ ሰማያዊ", "#3949AB", "bg-royal-600"],
      ["ቀላል ሰማያዊ", "#E8EAF6", "bg-royal-100"],
    ],
  },
  {
    group: "ሁለተኛ",
    items: [
      ["ወርቃማ", "#C9A227", "bg-gold-500"],
      ["ጥቁር ወርቅ", "#9A7414", "bg-gold-700"],
      ["ቀላል ወርቅ", "#EFDFA8", "bg-gold-200"],
      ["ክሬም", "#FFF8E7", "bg-cream"],
    ],
  },
  {
    group: "ሁኔታ",
    items: [
      ["ምዝገባ ክፍት", "#2E7D32", "bg-st-open"],
      ["በቅርብ ይጀምራል", "#F9A825", "bg-st-soon"],
      ["በመካሄድ ላይ", "#1565C0", "bg-st-ongoing"],
      ["ምዝገባ ተዘግቷል", "#C62828", "bg-st-closed"],
    ],
  },
  {
    group: "ጽሑፍ",
    items: [
      ["ጥቁር ጽሑፍ", "#1E1E1E", "bg-ink"],
      ["ነጭ", "#FFFFFF", "bg-white"],
    ],
  },
];

export default function DesignSystem() {
  const { courses, news } = useStore();
  const [modal, setModal] = useState(false);
  const [q, setQ] = useState("");
  const fam = FAMILIES.find((f) => f.id === "melaekt-2")!;

  return (
    <>
      <PageHeader
        title="የዲዛይን ሥርዓት"
        sub="የፖሊ ግቢ ጉባኤ ዲጂታል መድረክ የሚገነባባቸው የፊደል፣ የቀለም እና የክፍሎች መመሪያ።"
        crumbs={[{ label: "መነሻ", href: "#/" }, { label: "የዲዛይን ሥርዓት" }]}
      />
      <div className="mx-auto max-w-7xl px-5 pt-4 md:px-8">
        <Block title="አርማ" desc="መስቀልና መጽሐፍ — እምነትና ዕውቀት">
          <div className="grid gap-4 md:grid-cols-3">
            <div className="flex items-center justify-center rounded-2xl bg-white p-10 shadow-soft">
              <Logo />
            </div>
            <div className="flex items-center justify-center rounded-2xl bg-royal-900 p-10">
              <Logo light />
            </div>
            <div className="flex items-center justify-center gap-6 rounded-2xl bg-cream-dark p-10">
              <LogoMark className="size-16" />
              <CrossMark className="size-16 text-gold-600" />
              <CrossMark className="size-16 text-royal-800" strokeWidth={1} />
            </div>
          </div>
        </Block>

        <Block title="የፊደል መጠኖች" desc="ኖቶ ሰሪፍ ኢትዮፒክ ለርዕሶች · ኖቶ ሳንስ ኢትዮፒክ ለጽሑፍ">
          <div className="divide-y divide-neutral-100 rounded-2xl bg-white px-6 shadow-soft">
            {[
              ["ርዕስ 1", "48 / ደማቅ", "font-serif text-5xl font-bold", "ፖሊ ካምፓስ ግቢ ጉባኤ"],
              ["ርዕስ 2", "36 / ደማቅ", "font-serif text-4xl font-bold", "የመጽሐፍ ቅዱስ ጥናት"],
              ["ርዕስ 3", "24 / ደማቅ", "font-serif text-2xl font-bold", "ቤተ ቅዱስ ሩፋኤል"],
              ["ርዕስ 4", "18 / ከፊል ደማቅ", "text-lg font-semibold", "የቅርብ ጊዜ ምዝገባዎች"],
              [
                "ዋና ጽሑፍ",
                "16 / መደበኛ",
                "text-base leading-relaxed",
                "ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።",
              ],
              [
                "ማብራሪያ",
                "12 / መካከለኛ",
                "text-xs font-medium text-neutral-500",
                "መስከረም 17, 2017 · 3 ደቂቃ ንባብ",
              ],
            ].map(([n, s, c, t]) => (
              <div key={n} className="grid items-baseline gap-2 py-5 md:grid-cols-[160px_1fr]">
                <div>
                  <div className="text-sm font-semibold text-royal-800">{n}</div>
                  <div className="text-xs text-neutral-400">{s}</div>
                </div>
                <div className={c}>{t}</div>
              </div>
            ))}
          </div>
        </Block>

        <Block title="ቀለሞች">
          <div className="space-y-6">
            {COLORS.map((g) => (
              <div key={g.group}>
                <div className="mb-3 text-sm font-semibold text-neutral-500">{g.group}</div>
                <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                  {g.items.map(([n, h, c]) => (
                    <div
                      key={h}
                      className="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-royal-800/5"
                    >
                      <div
                        className={`h-20 ${c} ${h === "#FFFFFF" ? "border-b border-neutral-100" : ""}`}
                      />
                      <div className="p-3">
                        <div className="text-sm font-semibold">{n}</div>
                        <div className="font-mono text-xs text-neutral-500">{h}</div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            ))}
          </div>
        </Block>

        <Block title="አዝራሮች">
          <div className="flex flex-wrap items-center gap-3 rounded-2xl bg-white p-6 shadow-soft">
            <Button>ዋና አዝራር</Button>
            <Button variant="secondary">ሁለተኛ አዝራር</Button>
            <Button variant="blue">ሰማያዊ አዝራር</Button>
            <Button variant="ghost">ቀላል አዝራር</Button>
            <Button disabled>የተሰናከለ</Button>
            <Button variant="danger">
              <Trash2 className="size-4" /> ሰርዝ
            </Button>
            <Button variant="success">ተመዝግበዋል ✓</Button>
          </div>
          <div className="mt-4 flex flex-wrap items-center gap-3 rounded-2xl bg-white p-6 shadow-soft">
            <Button size="sm">
              <Plus className="size-4" /> ትንሽ
            </Button>
            <Button>መካከለኛ</Button>
            <Button size="lg">ትልቅ</Button>
          </div>
        </Block>

        <Block title="የቅጽ ግብዓቶች">
          <div className="grid gap-5 rounded-2xl bg-white p-6 shadow-soft md:grid-cols-2">
            <Field label="ሙሉ ስም">
              <Input placeholder="ሙሉ ስምዎን ያስገቡ" icon={<User className="size-[18px]" />} />
            </Field>
            <Field label="ጾታ">
              <Select defaultValue="">
                <option value="">ጾታ ይምረጡ</option>
                <option>ወንድ</option>
                <option>ሴት</option>
              </Select>
            </Field>
            <Field label="ፍለጋ">
              <SearchBar value={q} onChange={setQ} placeholder="ኮርስ ፈልግ..." />
            </Field>
            <Field label="ስልክ ቁጥር" error="ትክክለኛ ስልክ ቁጥር ያስገቡ">
              <Input defaultValue="0911" className="border-st-closed" />
            </Field>
            <Field label="ፎቶ" optional>
              <FileUpload />
            </Field>
            <Field label="መልእክት">
              <Textarea placeholder="መልእክትዎን ይጻፉ..." rows={3} />
            </Field>
          </div>
        </Block>

        <Block title="የሁኔታ መለያዎች">
          <div className="flex flex-wrap gap-3 rounded-2xl bg-white p-6 shadow-soft">
            {(["open", "soon", "ongoing", "closed"] as CourseStatus[]).map((s) => (
              <StatusBadge key={s} status={s} />
            ))}
          </div>
          <div className="mt-4 flex flex-wrap gap-3 rounded-2xl bg-white p-6 shadow-soft">
            {(["open", "soon", "ongoing", "closed"] as CourseStatus[]).map((s) => (
              <StatusBadge key={s} status={s} soft />
            ))}
          </div>
        </Block>

        <Block title="ካርዶች">
          <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <CourseCard c={courses[0]} />
            <NewsCard n={news[0]} />
            <FamilyCard f={fam} href="#/family/melaekt/melaekt-2" mine />
            <div className="space-y-3">
              <MemberCard m={CURRENT_STUDENT} highlight />
              <MemberCard m={fam.members[1]} />
              <MemberCard m={fam.members[2]} />
            </div>
          </div>
        </Block>

        <Block title="መዳሰሻ" desc="የዴስክቶፕ ምናሌ · የሞባይል ምናሌ · የአስተዳዳሪ የጎን ምናሌ">
          <div className="overflow-hidden rounded-2xl shadow-soft ring-1 ring-royal-800/5">
            <Navbar path="/" />
          </div>
          <div className="mt-6 flex flex-wrap items-start gap-6">
            <div className="w-[375px] max-w-full overflow-hidden rounded-[28px] border-8 border-ink bg-white shadow-lift">
              <div className="flex h-16 items-center justify-between px-5">
                <Logo />
                <Menu className="size-6 text-royal-800" />
              </div>
              <MobileMenu path="/courses" static />
            </div>
            <div className="h-[560px] overflow-hidden rounded-2xl shadow-lift">
              <AdminSidebar path="/admin/courses" />
            </div>
          </div>
        </Block>

        <Block title="ሠንጠረዥ">
          <MemberTable
            rows={fam.members.slice(0, 4)}
            onRow={() => {}}
            cols={[
              nameCol,
              { key: "phone", label: "ስልክ", render: (m) => m.phone },
              { key: "dept", label: "ዲፓርትመንት", render: (m) => m.department },
              { key: "year", label: "ዓመት", render: (m) => m.year },
            ]}
          />
        </Block>

        <Block title="ብቅ ባይ መስኮት">
          <div className="flex flex-col items-start gap-4 md:flex-row">
            <div className="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-lift ring-1 ring-royal-800/5">
              <div className="flex items-center justify-between border-b border-neutral-100 px-5 py-4">
                <h3 className="font-serif text-lg font-bold text-royal-800">ምዝገባን ያረጋግጡ</h3>
              </div>
              <div className="p-5 text-sm text-neutral-600">በዚህ ኮርስ ለመመዝገብ እርግጠኛ ነዎት?</div>
              <div className="flex justify-end gap-3 px-5 pb-5">
                <Button variant="ghost" size="sm">
                  ተመለስ
                </Button>
                <Button size="sm">አረጋግጥ</Button>
              </div>
            </div>
            <Button variant="blue" onClick={() => setModal(true)}>
              ብቅ ባይ መስኮት ክፈት
            </Button>
          </div>
          <Modal open={modal} onClose={() => setModal(false)} title="የናሙና መስኮት">
            <p className="text-sm leading-relaxed text-neutral-600">
              ይህ የብቅ ባይ መስኮት ናሙና ነው። ለመዝጋት ከመስኮቱ ውጪ ይጫኑ ወይም የመዝጊያ ቁልፉን ይጠቀሙ።
            </p>
            <div className="mt-6 flex justify-end">
              <Button onClick={() => setModal(false)}>እሺ</Button>
            </div>
          </Modal>
        </Block>

        <Block title="የዳቦ ፍርፋሪ መንገድ">
          <div className="space-y-4 rounded-2xl bg-white p-6 shadow-soft">
            <Breadcrumb
              items={[
                { label: "መነሻ", href: "#/" },
                { label: "ቤተ መላዕክት", href: "#/family/melaekt" },
                { label: "ቤተ ቅዱስ ሩፋኤል" },
              ]}
            />
            <div className="rounded-xl bg-royal-800 p-4">
              <Breadcrumb
                light
                items={[
                  { label: "መነሻ", href: "#/" },
                  { label: "ኮርሶች", href: "#/courses" },
                  { label: "የግዕዝ ትምህርት" },
                ]}
              />
            </div>
          </div>
        </Block>

        <Block title="የመጫኛና ባዶ ሁኔታዎች">
          <div className="grid gap-6 md:grid-cols-3">
            <CardSkeleton />
            <div className="space-y-3 rounded-xl bg-white p-5 shadow-soft">
              {Array.from({ length: 5 }, (_, i) => (
                <div key={i} className="flex items-center gap-3">
                  <Skeleton className="size-10 rounded-full" />
                  <div className="flex-1 space-y-2">
                    <Skeleton className="h-3.5 w-2/3" />
                    <Skeleton className="h-3 w-1/2" />
                  </div>
                </div>
              ))}
            </div>
            <EmptyState title="ምንም ኮርስ አልተገኘም" desc="ሌላ ቃል ይሞክሩ ወይም ማጣሪያውን ያጽዱ።" />
          </div>
        </Block>
      </div>
    </>
  );
}

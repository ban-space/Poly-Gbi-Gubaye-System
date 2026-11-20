import { useMemo, useState } from "react";
import { ArrowLeft, Heart, Users } from "lucide-react";
import { ANCESTORS, MY_FAMILY_ID, type Member } from "../data";
import { go, useFakeLoading, useStore } from "../store";
import { AncestorCard, FamilyCard, MemberCard } from "../components/Cards";
import { MemberModal } from "../components/MemberModal";
import {
  AncestorGlyph,
  Avatar,
  Breadcrumb,
  Button,
  CardSkeleton,
  CrossMark,
  EmptyState,
  LogoMark,
  PageHeader,
  SearchBar,
  Skeleton,
  cx,
} from "../components/ui";

export function FamilyTree() {
  const { families, role } = useStore();
  const loading = useFakeLoading("tree");
  const myAncestor = families.find((f) => f.id === MY_FAMILY_ID)?.ancestorId;
  return (
    <>
      <PageHeader
        title="የቤተሰብ ዛፍ"
        sub="ግቢ ጉባኤያችን በስምንት አያቶች ሥር በተደራጁ 64 መንፈሳዊ ቤተሰቦች የተዋቀረ ነው። አያት ይምረጡ፤ ቤተሰቦቹን ይቃኙ።"
        crumbs={[{ label: "መነሻ", href: "#/" }, { label: "ቤተሰብ" }]}
      />

      <section className="mx-auto max-w-7xl px-5 pt-14 md:px-8">
        {/* Tree root */}
        <div className="flex flex-col items-center">
          <div className="flex items-center gap-3 rounded-full bg-white py-2 pr-6 pl-2 shadow-lift ring-1 ring-gold-500/30">
            <LogoMark className="size-11" />
            <div>
              <div className="font-serif font-bold text-royal-800">ፖሊ ግቢ ጉባኤ</div>
              <div className="text-xs text-neutral-500">8 አያቶች · {families.length} ቤተሰቦች</div>
            </div>
          </div>
          <div className="h-10 w-px bg-gradient-to-b from-gold-500 to-gold-500/40" />
        </div>

        <div className="relative">
          <div className="absolute top-0 right-[12.5%] left-[12.5%] hidden h-px bg-gold-500/40 lg:block" />
          <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:pt-8">
            {ANCESTORS.map((a, i) => {
              const fams = families.filter((f) => f.ancestorId === a.id);
              return (
                <div
                  key={a.id}
                  className="animate-fade-up relative"
                  style={{ animationDelay: `${i * 50}ms` }}
                >
                  {i < 4 && (
                    <span className="absolute -top-8 left-1/2 hidden h-8 w-px bg-gold-500/40 lg:block" />
                  )}
                  {loading ? (
                    <div className="flex flex-col items-center rounded-2xl bg-white p-6 shadow-soft">
                      <Skeleton className="size-20 rounded-full" />
                      <Skeleton className="mt-5 h-5 w-32" />
                      <Skeleton className="mt-3 h-6 w-28 rounded-full" />
                    </div>
                  ) : (
                    <AncestorCard
                      a={a}
                      count={fams.length}
                      members={fams.reduce((s, f) => s + f.members.length, 0)}
                      mine={!!role && a.id === myAncestor}
                      onClick={() => go(`/family/${a.id}`)}
                    />
                  )}
                </div>
              );
            })}
          </div>
        </div>

        {role && (
          <a
            href="#/my-family"
            className="group mt-12 flex items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-400 p-5 text-royal-950 shadow-lift md:p-6"
          >
            <div className="flex items-center gap-4">
              <span className="flex size-12 items-center justify-center rounded-full bg-royal-800 text-gold-400">
                <Heart className="size-5 fill-current" />
              </span>
              <div>
                <div className="font-serif text-lg font-bold">የእርስዎ ቤተሰብ፦ ቤተ ቅዱስ ሩፋኤል</div>
                <div className="text-sm opacity-75">ቤተ መላዕክት › ቤተ ቅዱስ ሩፋኤል</div>
              </div>
            </div>
            <ArrowLeft className="size-5 rotate-180 transition group-hover:translate-x-1" />
          </a>
        )}
      </section>
    </>
  );
}

export function AncestorView({ aid }: { aid: string }) {
  const { families, role } = useStore();
  const a = ANCESTORS.find((x) => x.id === aid);
  const loading = useFakeLoading("anc-" + aid);
  if (!a) return <NotFound />;
  const fams = families.filter((f) => f.ancestorId === aid);
  return (
    <>
      <PageHeader
        title={a.name}
        sub={`በ${a.name} ሥር የሚገኙ ${fams.length} መንፈሳዊ ቤተሰቦች። ቤተሰብ ይምረጡ፤ አባላቱን ይመልከቱ።`}
        crumbs={[
          { label: "መነሻ", href: "#/" },
          { label: "ቤተሰብ", href: "#/family" },
          { label: a.name },
        ]}
      >
        <div className="mt-6 flex items-center gap-4 text-sm text-white/70">
          <span className="flex size-12 items-center justify-center rounded-full bg-gold-500 text-royal-950">
            <AncestorGlyph icon={a.icon} className="size-6" />
          </span>
          <span>{fams.length} ቤተሰቦች</span>
          <span className="size-1 rounded-full bg-white/40" />
          <span>{fams.reduce((s, f) => s + f.members.length, 0)} አባላት</span>
        </div>
      </PageHeader>

      <div className="border-b border-royal-800/5 bg-white">
        <div className="scrollbar-none mx-auto flex max-w-7xl gap-2 overflow-x-auto px-5 py-3 md:px-8">
          {ANCESTORS.map((x) => (
            <a
              key={x.id}
              href={`#/family/${x.id}`}
              className={cx(
                "flex shrink-0 items-center gap-2 rounded-full px-3.5 py-2 text-sm font-medium transition",
                x.id === aid ? "bg-royal-800 text-white" : "text-ink/70 hover:bg-royal-50",
              )}
            >
              <AncestorGlyph
                icon={x.icon}
                className={cx("size-4", x.id === aid ? "text-gold-400" : "text-gold-600")}
              />
              {x.name}
            </a>
          ))}
        </div>
      </div>

      <section className="mx-auto grid max-w-7xl gap-6 px-5 pt-10 sm:grid-cols-2 md:px-8 lg:grid-cols-4">
        {loading
          ? Array.from({ length: 8 }, (_, k) => <CardSkeleton key={k} />)
          : fams.map((f) => (
              <FamilyCard
                key={f.id}
                f={f}
                mine={!!role && f.id === MY_FAMILY_ID}
                href={`#/family/${aid}/${f.id}`}
              />
            ))}
      </section>
    </>
  );
}

export function FamilyDetail({ aid, fid }: { aid: string; fid: string }) {
  const { families, role } = useStore();
  const f = families.find((x) => x.id === fid);
  const a = ANCESTORS.find((x) => x.id === aid);
  const [q, setQ] = useState("");
  const [sel, setSel] = useState<Member | null>(null);
  const loading = useFakeLoading("fam-" + fid);
  const members = useMemo(
    () => (f ? f.members.filter((m) => !q || m.name.includes(q) || m.department.includes(q)) : []),
    [f, q],
  );
  if (!f || !a) return <NotFound />;
  const mine = !!role && f.id === MY_FAMILY_ID;

  return (
    <>
      <section className="relative h-[44vh] min-h-[340px] overflow-hidden bg-royal-950">
        <img src={f.photo} alt={f.name} className="size-full object-cover opacity-75" />
        <div className="absolute inset-0 bg-gradient-to-t from-royal-950 via-royal-950/40 to-transparent" />
        <div className="absolute inset-x-0 bottom-0 mx-auto max-w-7xl px-5 pb-24 md:px-8">
          <Breadcrumb
            light
            items={[
              { label: "መነሻ", href: "#/" },
              { label: a.name, href: `#/family/${aid}` },
              { label: f.name },
            ]}
          />
          {mine && (
            <span className="mt-4 inline-flex items-center gap-1.5 rounded-full bg-gold-500 px-3 py-1 text-sm font-semibold text-royal-950">
              <Heart className="size-3.5 fill-current" /> የእርስዎ ቤተሰብ
            </span>
          )}
          <h1 className="mt-3 font-serif text-4xl font-bold text-white md:text-6xl">{f.name}</h1>
          <p className="mt-2 flex items-center gap-2 text-white/70">
            <AncestorGlyph icon={a.icon} className="size-4 text-gold-400" /> {a.name}
          </p>
        </div>
      </section>

      <div className="relative z-10 mx-auto -mt-14 max-w-7xl px-5 md:px-8">
        <div className="grid gap-5 md:grid-cols-2">
          {[
            { r: "የመንፈስ አባት", n: f.father, p: f.fatherPhoto },
            { r: "የመንፈስ እናት", n: f.mother, p: f.motherPhoto },
          ].map((x) => (
            <div
              key={x.r}
              className="flex items-center gap-5 rounded-2xl bg-white p-5 shadow-lift ring-1 ring-royal-800/5"
            >
              <div className="rounded-full bg-gradient-to-br from-gold-400 to-gold-700 p-[3px]">
                <Avatar name={x.n} src={x.p} size={84} ring />
              </div>
              <div>
                <div className="text-sm font-medium text-gold-700">{x.r}</div>
                <div className="mt-0.5 font-serif text-2xl font-bold text-royal-800">{x.n}</div>
                <div className="mt-1 text-xs text-neutral-500">የቤተሰብ መሪ</div>
              </div>
            </div>
          ))}
        </div>

        <div className="mt-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
          <div>
            <h2 className="font-serif text-2xl font-bold text-royal-800">የቤተሰቡ አባላት</h2>
            <p className="mt-1 flex items-center gap-1.5 text-sm text-neutral-500">
              <Users className="size-4" /> {f.members.length} አባላት
            </p>
          </div>
          <SearchBar value={q} onChange={setQ} placeholder="አባል ፈልግ..." className="md:w-72" />
        </div>
        <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
          {loading
            ? Array.from({ length: 8 }, (_, k) => (
                <div
                  key={k}
                  className="flex items-center gap-3 rounded-xl bg-white p-3.5 shadow-soft"
                >
                  <Skeleton className="size-12 rounded-full" />
                  <div className="flex-1 space-y-2">
                    <Skeleton className="h-4 w-2/3" />
                    <Skeleton className="h-3 w-full" />
                  </div>
                </div>
              ))
            : members.map((m) => (
                <MemberCard
                  key={m.id}
                  m={m}
                  highlight={mine && m.id === "me"}
                  onClick={() => setSel(m)}
                />
              ))}
        </div>
        {!loading && members.length === 0 && (
          <div className="mt-2">
            <EmptyState title="ምንም አባል አልተገኘም" desc="በፍለጋዎ የሚዛመድ አባል የለም።" />
          </div>
        )}
      </div>
      <MemberModal
        m={sel}
        onClose={() => setSel(null)}
        full={role === "admin" || role === "leader"}
      />
    </>
  );
}

function NotFound() {
  return (
    <div className="mx-auto max-w-3xl px-5 py-24">
      <EmptyState
        title="ቤተሰቡ አልተገኘም"
        action={<Button onClick={() => go("/family")}>ወደ ቤተሰብ ዛፍ ተመለስ</Button>}
      />
    </div>
  );
}

export function LoginRequired({ title = "ይህን ገጽ ለማየት ይግቡ" }: { title?: string }) {
  return (
    <div className="mx-auto max-w-xl px-5 py-24 text-center">
      <div className="mx-auto flex size-20 items-center justify-center rounded-full bg-royal-800 text-gold-400">
        <CrossMark className="size-11" />
      </div>
      <h1 className="mt-6 font-serif text-3xl font-bold text-royal-800">{title}</h1>
      <p className="mt-3 text-neutral-600">ይህ ገጽ ለተመዘገቡ አባላት ብቻ ነው። እባክዎ ወደ መለያዎ ይግቡ።</p>
      <div className="mt-8 flex justify-center gap-3">
        <a href="#/login">
          <Button>ግባ</Button>
        </a>
        <a href="#/signup">
          <Button variant="secondary">ተመዝገብ</Button>
        </a>
      </div>
    </div>
  );
}

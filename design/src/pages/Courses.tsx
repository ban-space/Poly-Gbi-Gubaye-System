import { useMemo, useState } from "react";
import { RotateCcw } from "lucide-react";
import { STATUS_LABEL, type CourseStatus } from "../data";
import { useFakeLoading, useStore } from "../store";
import { CourseCard } from "../components/Cards";
import { Button, CardSkeleton, EmptyState, PageHeader, SearchBar, cx } from "../components/ui";

const FILTERS: ("all" | CourseStatus)[] = ["all", "open", "soon", "ongoing", "closed"];
const DOT: Record<CourseStatus, string> = {
  open: "bg-st-open",
  soon: "bg-st-soon",
  ongoing: "bg-st-ongoing",
  closed: "bg-st-closed",
};
const PAGE = 6;

export default function Courses() {
  const { courses, enrolled, role } = useStore();
  const [filter, setFilter] = useState<"all" | CourseStatus>("all");
  const [q, setQ] = useState("");
  const [shown, setShown] = useState(PAGE);
  const [more, setMore] = useState(false);
  const loading = useFakeLoading("courses");

  const list = useMemo(
    () =>
      courses.filter(
        (c) =>
          (filter === "all" || c.status === filter) &&
          (!q || c.title.includes(q) || c.desc.includes(q) || c.instructor.includes(q)),
      ),
    [courses, filter, q],
  );
  const count = (f: "all" | CourseStatus) =>
    f === "all" ? courses.length : courses.filter((c) => c.status === f).length;

  const loadMore = () => {
    setMore(true);
    setTimeout(() => {
      setShown((s) => s + PAGE);
      setMore(false);
    }, 700);
  };

  return (
    <>
      <PageHeader
        title="ሁሉም ኮርሶች"
        sub="ለመንፈሳዊ ዕድገትዎ የተዘጋጁ ትምህርቶችንና ስልጠናዎችን ያስሱ፣ ያጣሩና ይመዝገቡ።"
        crumbs={[{ label: "መነሻ", href: "#/" }, { label: "ኮርሶች" }]}
      />

      <div className="sticky top-[72px] z-30 border-b border-royal-800/5 bg-cream/90 backdrop-blur-xl">
        <div className="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-4 md:px-8 lg:flex-row lg:items-center lg:justify-between">
          <div className="scrollbar-none -mx-5 flex gap-2 overflow-x-auto px-5 lg:mx-0 lg:px-0">
            {FILTERS.map((f) => (
              <button
                key={f}
                onClick={() => {
                  setFilter(f);
                  setShown(PAGE);
                }}
                className={cx(
                  "flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition",
                  filter === f
                    ? "bg-royal-800 text-white shadow-md"
                    : "bg-white text-ink/70 ring-1 ring-royal-800/10 hover:ring-royal-800/30",
                )}
              >
                {f !== "all" && <span className={cx("size-2 rounded-full", DOT[f])} />}
                {f === "all" ? "ሁሉም" : STATUS_LABEL[f]}
                <span
                  className={cx(
                    "rounded-full px-1.5 text-[11px]",
                    filter === f ? "bg-white/20" : "bg-neutral-100 text-neutral-500",
                  )}
                >
                  {count(f)}
                </span>
              </button>
            ))}
          </div>
          <SearchBar
            value={q}
            onChange={setQ}
            placeholder="ኮርስ ፈልግ..."
            className="w-full lg:w-80"
          />
        </div>
      </div>

      <section className="mx-auto max-w-7xl px-5 pt-10 md:px-8">
        {!loading && list.length > 0 && (
          <p className="mb-6 text-sm text-neutral-500">{list.length} ኮርሶች ተገኝተዋል</p>
        )}
        {loading ? (
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {Array.from({ length: 6 }, (_, k) => (
              <CardSkeleton key={k} />
            ))}
          </div>
        ) : list.length === 0 ? (
          <EmptyState
            title="ምንም ኮርስ አልተገኘም"
            desc="በፍለጋዎ ወይም በመረጡት ማጣሪያ የሚዛመድ ኮርስ የለም። ሌላ ቃል ይሞክሩ ወይም ማጣሪያውን ያጽዱ።"
            action={
              <Button
                variant="secondary"
                onClick={() => {
                  setQ("");
                  setFilter("all");
                }}
              >
                <RotateCcw className="size-4" /> ማጣሪያውን አጽዳ
              </Button>
            }
          />
        ) : (
          <>
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {list.slice(0, shown).map((c) => (
                <CourseCard key={c.id} c={c} enrolled={!!role && enrolled.includes(c.id)} />
              ))}
              {more &&
                Array.from({ length: Math.min(3, list.length - shown) }, (_, k) => (
                  <CardSkeleton key={`s${k}`} />
                ))}
            </div>
            <div className="mt-12 flex flex-col items-center gap-3">
              {shown < list.length ? (
                <Button variant="secondary" size="lg" onClick={loadMore} disabled={more}>
                  {more ? "በመጫን ላይ..." : "ተጨማሪ ጫን"}
                </Button>
              ) : (
                <span className="text-sm text-neutral-400">ሁሉም ኮርሶች ታይተዋል</span>
              )}
              <span className="text-xs text-neutral-400">
                ከ{list.length} ውስጥ {Math.min(shown, list.length)} ታይተዋል
              </span>
            </div>
          </>
        )}
      </section>
    </>
  );
}

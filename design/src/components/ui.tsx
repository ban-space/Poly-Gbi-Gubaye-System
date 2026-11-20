import {
  useEffect,
  useRef,
  useState,
  type ButtonHTMLAttributes,
  type InputHTMLAttributes,
  type ReactNode,
  type SelectHTMLAttributes,
  type TextareaHTMLAttributes,
} from "react";
import {
  BookOpen,
  ChevronDown,
  ChevronLeft,
  Crown,
  Feather,
  Flower2,
  ImagePlus,
  Music,
  ScrollText,
  Search,
  Shield,
  Sun,
  UploadCloud,
  X,
} from "lucide-react";
import { STATUS_LABEL, type AncestorIcon, type CourseStatus } from "../data";

export const cx = (...c: (string | false | null | undefined)[]) => c.filter(Boolean).join(" ");

/* ---------- Ethiopian cross ---------- */

function CrossPaths() {
  return (
    <>
      {[0, 90, 180, 270].map((r) => (
        <g key={r} transform={`rotate(${r} 24 24)`}>
          <path d="M24 17V10.5" />
          <circle cx="24" cy="7" r="2.6" />
          <circle cx="20.2" cy="10" r="1.9" />
          <circle cx="27.8" cy="10" r="1.9" />
        </g>
      ))}
      {[45, 135, 225, 315].map((r) => (
        <g key={r} transform={`rotate(${r} 24 24)`}>
          <path d="M24 16.5v-3" />
          <circle cx="24" cy="11.6" r="1.1" />
        </g>
      ))}
      <path d="M24 16.5 31.5 24 24 31.5 16.5 24Z" />
      <circle cx="24" cy="24" r="2.2" />
    </>
  );
}

export function CrossMark({
  className = "",
  strokeWidth = 1.6,
}: {
  className?: string;
  strokeWidth?: number;
}) {
  return (
    <svg
      viewBox="0 0 48 48"
      className={className}
      fill="none"
      stroke="currentColor"
      strokeWidth={strokeWidth}
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden
    >
      <CrossPaths />
    </svg>
  );
}

export function LogoMark({ className = "size-10" }: { className?: string }) {
  return (
    <svg viewBox="0 0 48 48" className={className} aria-hidden>
      <rect width="48" height="48" rx="12" fill="#1A237E" />
      <rect
        x="2.5"
        y="2.5"
        width="43"
        height="43"
        rx="10"
        fill="none"
        stroke="#C9A227"
        strokeOpacity=".35"
      />
      <g
        transform="translate(24 18.5) scale(.56) translate(-24 -24)"
        fill="none"
        stroke="#E2BE4A"
        strokeWidth="2.6"
        strokeLinecap="round"
        strokeLinejoin="round"
      >
        <CrossPaths />
      </g>
      <path
        d="M9 33.5c5-2.4 10-2.4 15 .6 5-3 10-3 15-.6V40c-5-2.4-10-2.4-15 .6-5-3-10-3-15-.6Z"
        fill="#C9A227"
      />
      <path d="M24 34.1v6.5" stroke="#1A237E" strokeWidth="1.2" />
    </svg>
  );
}

export function Logo({ light = false, compact = false }: { light?: boolean; compact?: boolean }) {
  return (
    <div className="flex items-center gap-2.5">
      <LogoMark className="size-10 shrink-0" />
      {!compact && (
        <div className="leading-tight">
          <div
            className={cx(
              "font-serif text-[17px] font-bold",
              light ? "text-white" : "text-royal-800",
            )}
          >
            ፖሊ ግቢ ጉባኤ
          </div>
          <div
            className={cx(
              "text-[11px] font-medium tracking-wide",
              light ? "text-gold-200/80" : "text-gold-700",
            )}
          >
            ኢ.ኦ.ተ.ቤ.ክ · ፖሊ ካምፓስ
          </div>
        </div>
      )}
    </div>
  );
}

/* ---------- Social icons ---------- */

export const Social = {
  Telegram: (p: { className?: string }) => (
    <svg viewBox="0 0 24 24" fill="currentColor" className={p.className}>
      <path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.7.8l-4.8-3.6-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.5 13.1l-4.7-1.5c-1-.3-1-1 .2-1.5l18.5-7.1c.9-.3 1.6.2 1.4 1.3Z" />
    </svg>
  ),
  Facebook: (p: { className?: string }) => (
    <svg viewBox="0 0 24 24" fill="currentColor" className={p.className}>
      <path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1Z" />
    </svg>
  ),
  YouTube: (p: { className?: string }) => (
    <svg viewBox="0 0 24 24" fill="currentColor" className={p.className}>
      <path d="M22 8.2c-.2-1.5-.9-2.6-2.4-2.8C17.2 5 12 5 12 5s-5.2 0-7.6.4C2.9 5.6 2.2 6.7 2 8.2 1.8 9.6 1.8 12 1.8 12s0 2.4.2 3.8c.2 1.5.9 2.6 2.4 2.8C6.8 19 12 19 12 19s5.2 0 7.6-.4c1.5-.2 2.2-1.3 2.4-2.8.2-1.4.2-3.8.2-3.8s0-2.4-.2-3.8ZM10 15V9l5.2 3L10 15Z" />
    </svg>
  ),
  TikTok: (p: { className?: string }) => (
    <svg viewBox="0 0 24 24" fill="currentColor" className={p.className}>
      <path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a5.7 5.7 0 1 0 4.9 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6Z" />
    </svg>
  ),
};

/* ---------- Badges ---------- */

const STATUS_STYLE: Record<CourseStatus, string> = {
  open: "bg-st-open text-white",
  soon: "bg-st-soon text-ink",
  ongoing: "bg-st-ongoing text-white",
  closed: "bg-st-closed text-white",
};
const STATUS_SOFT: Record<CourseStatus, string> = {
  open: "bg-st-open/10 text-st-open ring-st-open/20",
  soon: "bg-st-soon/15 text-[#8a5a00] ring-st-soon/30",
  ongoing: "bg-st-ongoing/10 text-st-ongoing ring-st-ongoing/20",
  closed: "bg-st-closed/10 text-st-closed ring-st-closed/20",
};

export function StatusBadge({
  status,
  soft = false,
  className = "",
}: {
  status: CourseStatus;
  soft?: boolean;
  className?: string;
}) {
  return (
    <span
      className={cx(
        "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold",
        soft ? cx("ring-1 ring-inset", STATUS_SOFT[status]) : cx("shadow-sm", STATUS_STYLE[status]),
        className,
      )}
    >
      <span
        className={cx(
          "size-1.5 rounded-full",
          soft ? "bg-current" : status === "soon" ? "bg-ink/70" : "bg-white/90",
          (status === "ongoing" || status === "open") && "animate-pulse",
        )}
      />
      {STATUS_LABEL[status]}
    </span>
  );
}

/* ---------- Buttons ---------- */

type Variant = "primary" | "secondary" | "blue" | "ghost" | "danger" | "success" | "light";
const VARIANT: Record<Variant, string> = {
  primary:
    "bg-gold-500 text-royal-950 hover:bg-gold-400 shadow-[0_6px_16px_-6px_rgb(201_162_39/0.7)]",
  secondary:
    "bg-transparent text-royal-800 ring-1 ring-inset ring-royal-800/40 hover:bg-royal-50 hover:ring-royal-800",
  blue: "bg-royal-800 text-white hover:bg-royal-700 shadow-[0_6px_16px_-6px_rgb(26_35_126/0.6)]",
  ghost: "bg-transparent text-royal-800 hover:bg-royal-50",
  danger: "bg-st-closed text-white hover:bg-[#a51f1f]",
  success: "bg-st-open text-white",
  light: "bg-white/10 text-white ring-1 ring-inset ring-white/30 backdrop-blur hover:bg-white/20",
};

export function Button({
  variant = "primary",
  size = "md",
  className = "",
  children,
  ...rest
}: ButtonHTMLAttributes<HTMLButtonElement> & { variant?: Variant; size?: "sm" | "md" | "lg" }) {
  return (
    <button
      {...rest}
      className={cx(
        "inline-flex items-center justify-center gap-2 rounded-[10px] font-semibold transition-all duration-200 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500",
        "disabled:cursor-not-allowed disabled:bg-neutral-200 disabled:text-neutral-500 disabled:shadow-none disabled:ring-0 disabled:active:scale-100",
        size === "sm" && "h-9 px-3.5 text-sm",
        size === "md" && "h-11 px-5 text-[15px]",
        size === "lg" && "h-13 px-7 text-base",
        VARIANT[variant],
        className,
      )}
    >
      {children}
    </button>
  );
}

/* ---------- Avatar ---------- */

const AV_COLORS = [
  "bg-royal-100 text-royal-800",
  "bg-gold-100 text-gold-700",
  "bg-[#e6f0e7] text-st-open",
  "bg-[#fbe9e7] text-[#a03a26]",
  "bg-[#e3f0fb] text-st-ongoing",
  "bg-[#f1e8f7] text-[#6a3b8c]",
];

export function Avatar({
  name,
  src,
  size = 40,
  ring = false,
}: {
  name: string;
  src?: string;
  size?: number;
  ring?: boolean;
}) {
  const idx = [...name].reduce((a, c) => a + c.charCodeAt(0), 0) % AV_COLORS.length;
  const initials = name
    .split(" ")
    .slice(0, 2)
    .map((w) => [...w][0])
    .join("");
  return (
    <div
      className={cx(
        "relative shrink-0 overflow-hidden rounded-full",
        ring && "ring-2 ring-white shadow-md",
        !src && AV_COLORS[idx],
      )}
      style={{ width: size, height: size }}
    >
      {src ? (
        <img src={src} alt={name} className="size-full object-cover" loading="lazy" />
      ) : (
        <span
          className="flex size-full items-center justify-center font-semibold"
          style={{ fontSize: size * 0.36 }}
        >
          {initials}
        </span>
      )}
    </div>
  );
}

/* ---------- Forms ---------- */

export function Field({
  label,
  hint,
  optional,
  children,
  error,
}: {
  label: string;
  hint?: string;
  optional?: boolean;
  children: ReactNode;
  error?: string;
}) {
  return (
    <label className="block">
      <span className="mb-1.5 flex items-center gap-2 text-sm font-semibold text-ink/85">
        {label}
        {optional && (
          <span className="rounded-full bg-neutral-100 px-2 py-0.5 text-[11px] font-medium text-neutral-500">
            አማራጭ
          </span>
        )}
      </span>
      {children}
      {error ? (
        <span className="mt-1 block text-xs text-st-closed">{error}</span>
      ) : (
        hint && <span className="mt-1 block text-xs text-neutral-500">{hint}</span>
      )}
    </label>
  );
}

const inputBase =
  "w-full rounded-[10px] border border-neutral-200 bg-white px-3.5 text-[15px] text-ink placeholder:text-neutral-400 transition focus:border-royal-700 focus:outline-none focus:ring-4 focus:ring-royal-800/10";

export function Input({
  icon,
  className = "",
  ...rest
}: InputHTMLAttributes<HTMLInputElement> & { icon?: ReactNode }) {
  return (
    <div className="relative">
      {icon && (
        <span className="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-neutral-400">
          {icon}
        </span>
      )}
      <input {...rest} className={cx(inputBase, "h-11", icon ? "pl-10" : "", className)} />
    </div>
  );
}

export function Select({
  children,
  className = "",
  ...rest
}: SelectHTMLAttributes<HTMLSelectElement>) {
  return (
    <div className="relative">
      <select {...rest} className={cx(inputBase, "h-11 appearance-none pr-10", className)}>
        {children}
      </select>
      <ChevronDown className="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-neutral-400" />
    </div>
  );
}

export function Textarea({ className = "", ...rest }: TextareaHTMLAttributes<HTMLTextAreaElement>) {
  return (
    <textarea {...rest} className={cx(inputBase, "min-h-28 py-3 leading-relaxed", className)} />
  );
}

export function SearchBar({
  value,
  onChange,
  placeholder = "ፈልግ...",
  className = "",
}: {
  value: string;
  onChange: (v: string) => void;
  placeholder?: string;
  className?: string;
}) {
  return (
    <div className={cx("relative", className)}>
      <Search className="pointer-events-none absolute top-1/2 left-3.5 size-[18px] -translate-y-1/2 text-neutral-400" />
      <input
        value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        className={cx(inputBase, "h-11 pl-10", value && "pr-9")}
      />
      {value && (
        <button
          type="button"
          onClick={() => onChange("")}
          className="absolute top-1/2 right-2.5 -translate-y-1/2 rounded-full p-1 text-neutral-400 hover:bg-neutral-100"
          aria-label="አጽዳ"
        >
          <X className="size-4" />
        </button>
      )}
    </div>
  );
}

export function FileUpload({
  label = "ምስል ይስቀሉ",
  round = false,
}: {
  label?: string;
  round?: boolean;
}) {
  const [preview, setPreview] = useState<string | null>(null);
  const [name, setName] = useState("");
  const ref = useRef<HTMLInputElement>(null);
  return (
    <div
      onClick={() => ref.current?.click()}
      className={cx(
        "group flex cursor-pointer items-center gap-4 rounded-xl border-2 border-dashed border-neutral-200 bg-cream/50 p-4 transition hover:border-gold-500 hover:bg-gold-100/40",
      )}
    >
      <input
        ref={ref}
        type="file"
        accept="image/*"
        className="hidden"
        onChange={(e) => {
          const f = e.target.files?.[0];
          if (f) {
            setPreview(URL.createObjectURL(f));
            setName(f.name);
          }
        }}
      />
      <div
        className={cx(
          "flex size-14 shrink-0 items-center justify-center overflow-hidden bg-white text-gold-600 shadow-soft",
          round ? "rounded-full" : "rounded-lg",
        )}
      >
        {preview ? (
          <img src={preview} alt="" className="size-full object-cover" />
        ) : round ? (
          <ImagePlus className="size-6" />
        ) : (
          <UploadCloud className="size-6" />
        )}
      </div>
      <div className="min-w-0">
        <div className="text-sm font-semibold text-royal-800">{preview ? "ፋይል ተመርጧል" : label}</div>
        <div className="truncate text-xs text-neutral-500">{name || "ለመምረጥ ይጫኑ · እስከ 5 ሜ.ባ"}</div>
      </div>
    </div>
  );
}

/* ---------- Modal ---------- */

export function Modal({
  open,
  onClose,
  title,
  children,
  wide = false,
}: {
  open: boolean;
  onClose: () => void;
  title?: string;
  children: ReactNode;
  wide?: boolean;
}) {
  useEffect(() => {
    if (!open) return;
    const on = (e: KeyboardEvent) => e.key === "Escape" && onClose();
    window.addEventListener("keydown", on);
    document.body.style.overflow = "hidden";
    return () => {
      window.removeEventListener("keydown", on);
      document.body.style.overflow = "";
    };
  }, [open, onClose]);
  if (!open) return null;
  return (
    <div
      className="fixed inset-0 z-[100] flex items-end justify-center p-0 sm:items-center sm:p-6"
      role="dialog"
      aria-modal
    >
      <div className="absolute inset-0 bg-royal-950/50 backdrop-blur-sm" onClick={onClose} />
      <div
        className={cx(
          "animate-fade-up relative max-h-[92vh] w-full overflow-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl",
          wide ? "sm:max-w-2xl" : "sm:max-w-lg",
        )}
      >
        <div className="sticky top-0 z-10 flex items-center justify-between border-b border-neutral-100 bg-white/95 px-5 py-4 backdrop-blur">
          <h3 className="font-serif text-lg font-bold text-royal-800">{title}</h3>
          <button
            onClick={onClose}
            className="rounded-full p-1.5 text-neutral-500 hover:bg-neutral-100"
            aria-label="ዝጋ"
          >
            <X className="size-5" />
          </button>
        </div>
        <div className="p-5">{children}</div>
      </div>
    </div>
  );
}

/* ---------- Breadcrumb ---------- */

export function Breadcrumb({
  items,
  light = false,
}: {
  items: { label: string; href?: string }[];
  light?: boolean;
}) {
  return (
    <nav className="flex flex-wrap items-center gap-1 text-sm">
      {items.map((it, i) => (
        <span key={i} className="flex items-center gap-1">
          {i > 0 && (
            <ChevronLeft
              className={cx("size-3.5 rotate-180", light ? "text-white/40" : "text-neutral-400")}
            />
          )}
          {it.href ? (
            <a
              href={it.href}
              className={cx(
                "rounded px-1 transition",
                light ? "text-white/70 hover:text-white" : "text-neutral-500 hover:text-royal-800",
              )}
            >
              {it.label}
            </a>
          ) : (
            <span className={cx("px-1 font-semibold", light ? "text-gold-200" : "text-royal-800")}>
              {it.label}
            </span>
          )}
        </span>
      ))}
    </nav>
  );
}

/* ---------- Misc ---------- */

export function Skeleton({ className = "" }: { className?: string }) {
  return (
    <div className={cx("relative overflow-hidden rounded-md bg-royal-800/[0.06]", className)}>
      <div className="absolute inset-0 -translate-x-full animate-[shimmer_1.4s_infinite] bg-gradient-to-r from-transparent via-white/70 to-transparent" />
    </div>
  );
}

export function CardSkeleton() {
  return (
    <div className="overflow-hidden rounded-xl bg-white shadow-soft">
      <Skeleton className="aspect-[16/10] rounded-none" />
      <div className="space-y-3 p-5">
        <Skeleton className="h-5 w-2/3" />
        <Skeleton className="h-3.5 w-full" />
        <Skeleton className="h-3.5 w-4/5" />
        <div className="flex gap-3 pt-1">
          <Skeleton className="h-3.5 w-20" />
          <Skeleton className="h-3.5 w-24" />
        </div>
        <Skeleton className="h-2 w-full rounded-full" />
        <Skeleton className="h-10 w-full rounded-lg" />
      </div>
    </div>
  );
}

export function EmptyState({
  title,
  desc,
  action,
}: {
  title: string;
  desc?: string;
  action?: ReactNode;
}) {
  return (
    <div className="flex flex-col items-center justify-center rounded-2xl border border-dashed border-gold-500/40 bg-white/60 px-6 py-16 text-center">
      <div className="relative mb-5 flex size-20 items-center justify-center rounded-full bg-gold-100 text-gold-600">
        <CrossMark className="size-11" strokeWidth={1.4} />
        <span className="absolute -right-1 -bottom-1 flex size-8 items-center justify-center rounded-full bg-white text-neutral-400 shadow-soft">
          <Search className="size-4" />
        </span>
      </div>
      <h3 className="font-serif text-xl font-bold text-royal-800">{title}</h3>
      {desc && <p className="mt-2 max-w-sm text-sm leading-relaxed text-neutral-500">{desc}</p>}
      {action && <div className="mt-6">{action}</div>}
    </div>
  );
}

export function SectionTitle({
  title,
  sub,
  center = false,
  light = false,
}: {
  title: string;
  sub?: string;
  center?: boolean;
  light?: boolean;
}) {
  return (
    <div className={cx(center && "text-center")}>
      <h2
        className={cx(
          "font-serif text-3xl font-bold md:text-4xl",
          light ? "text-white" : "text-royal-800",
        )}
      >
        {title}
      </h2>
      <div className={cx("mt-3 flex items-center gap-2", center && "justify-center")}>
        <span className="h-[3px] w-10 rounded-full bg-gold-500" />
        <CrossMark className="size-4 text-gold-500" strokeWidth={2.4} />
        <span className="h-[3px] w-10 rounded-full bg-gold-500" />
      </div>
      {sub && (
        <p
          className={cx(
            "mt-4 max-w-2xl text-[15px] leading-relaxed",
            center && "mx-auto",
            light ? "text-white/70" : "text-neutral-600",
          )}
        >
          {sub}
        </p>
      )}
    </div>
  );
}

export function Progress({
  value,
  max,
  className = "",
}: {
  value: number;
  max: number;
  className?: string;
}) {
  const pct = Math.min(100, Math.round((value / max) * 100));
  return (
    <div className={cx("h-1.5 w-full overflow-hidden rounded-full bg-royal-800/[0.08]", className)}>
      <div
        className={cx(
          "h-full rounded-full transition-all duration-700",
          pct >= 100
            ? "bg-st-closed"
            : pct > 85
              ? "bg-st-soon"
              : "bg-gradient-to-r from-gold-500 to-gold-400",
        )}
        style={{ width: `${pct}%` }}
      />
    </div>
  );
}

export function AncestorGlyph({
  icon,
  className = "size-7",
}: {
  icon: AncestorIcon;
  className?: string;
}) {
  const map = {
    crown: Crown,
    flower: Flower2,
    book: BookOpen,
    shield: Shield,
    wings: Feather,
    sun: Sun,
    scroll: ScrollText,
    music: Music,
  };
  const I = map[icon];
  return <I className={className} strokeWidth={1.6} />;
}

export function PageHeader({
  title,
  sub,
  crumbs,
  children,
}: {
  title: string;
  sub?: string;
  crumbs?: { label: string; href?: string }[];
  children?: ReactNode;
}) {
  return (
    <section className="relative overflow-hidden bg-royal-800 text-white">
      <div className="bg-cross-pattern-light absolute inset-0" />
      <div className="absolute -top-24 -right-24 size-72 rounded-full bg-gold-500/15 blur-3xl" />
      <CrossMark
        className="absolute top-1/2 right-6 hidden size-56 -translate-y-1/2 text-gold-500/10 md:block"
        strokeWidth={0.8}
      />
      <div className="relative mx-auto max-w-7xl px-5 pt-10 pb-12 md:px-8 md:pt-14 md:pb-16">
        {crumbs && <Breadcrumb items={crumbs} light />}
        <h1 className="mt-4 font-serif text-3xl font-bold md:text-5xl">{title}</h1>
        {sub && (
          <p className="mt-3 max-w-2xl text-[15px] leading-relaxed text-white/70 md:text-base">
            {sub}
          </p>
        )}
        {children}
      </div>
    </section>
  );
}

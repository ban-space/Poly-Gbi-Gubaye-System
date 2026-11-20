import { useEffect, useState } from "react";
import {
  ChevronDown,
  Heart,
  LayoutDashboard,
  LogOut,
  Mail,
  MapPin,
  Menu,
  Phone,
  ShieldCheck,
  Users,
  X,
} from "lucide-react";
import { CURRENT_STUDENT } from "../data";
import { go, useStore } from "../store";
import { Avatar, Button, CrossMark, Logo, Social, cx } from "./ui";

const LINKS = [
  { label: "መነሻ", href: "#/", match: (p: string) => p === "/" },
  { label: "ኮርሶች", href: "#/courses", match: (p: string) => p.startsWith("/course") },
  { label: "ዜና", href: "#/news", match: (p: string) => p.startsWith("/news") },
  { label: "ቤተሰብ", href: "#/family", match: (p: string) => p.startsWith("/family") },
];

const ROLE_LABEL = { student: "ተማሪ", leader: "የቤተሰብ መሪ", admin: "አስተዳዳሪ" } as const;

function useAccountLinks() {
  const { role } = useStore();
  const links = [{ label: "የእኔ ቤተሰብ", href: "#/my-family", icon: Heart }];
  if (role === "leader") links.push({ label: "የመሪ ገጽ", href: "#/leader", icon: Users });
  if (role === "admin")
    links.push({ label: "የአስተዳዳሪ ዳሽቦርድ", href: "#/admin", icon: LayoutDashboard });
  return links;
}

export function Navbar({ path, transparent = false }: { path: string; transparent?: boolean }) {
  const { role, setRole, notify } = useStore();
  const [open, setOpen] = useState(false);
  const [menu, setMenu] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const accountLinks = useAccountLinks();

  useEffect(() => {
    const on = () => setScrolled(window.scrollY > 40);
    on();
    window.addEventListener("scroll", on);
    return () => window.removeEventListener("scroll", on);
  }, []);
  useEffect(() => {
    setOpen(false);
    setMenu(false);
  }, [path]);

  const solid = !transparent || scrolled || open;
  const logout = () => {
    setRole(null);
    notify("በሰላም ወጥተዋል");
    go("/");
  };

  return (
    <header
      className={cx(
        "sticky top-0 z-50 transition-all duration-300",
        solid
          ? "bg-white/90 shadow-[0_1px_0_rgb(26_35_126/0.06),0_8px_24px_-16px_rgb(26_35_126/0.25)] backdrop-blur-xl"
          : "bg-transparent",
        transparent && "-mb-[72px]",
      )}
    >
      <div className="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-4 px-5 md:px-8">
        <a href="#/" aria-label="መነሻ">
          <Logo light={!solid} />
        </a>

        <nav className="hidden items-center gap-1 md:flex">
          {LINKS.map((l) => {
            const active = l.match(path);
            return (
              <a
                key={l.href}
                href={l.href}
                className={cx(
                  "relative rounded-lg px-4 py-2 text-[15px] font-medium transition",
                  solid
                    ? active
                      ? "text-royal-800"
                      : "text-ink/70 hover:text-royal-800"
                    : active
                      ? "text-white"
                      : "text-white/75 hover:text-white",
                )}
              >
                {l.label}
                {active && (
                  <span className="absolute right-4 -bottom-0.5 left-4 h-[2px] rounded-full bg-gold-500" />
                )}
              </a>
            );
          })}
        </nav>

        <div className="hidden items-center gap-2 md:flex">
          {role ? (
            <div className="relative">
              <button
                onClick={() => setMenu((m) => !m)}
                className={cx(
                  "flex items-center gap-2 rounded-full py-1 pr-3 pl-1 transition",
                  solid ? "hover:bg-royal-50" : "hover:bg-white/10",
                )}
              >
                <Avatar name={CURRENT_STUDENT.name} size={36} />
                <div className="text-left leading-tight">
                  <div className={cx("text-sm font-semibold", solid ? "text-ink" : "text-white")}>
                    {CURRENT_STUDENT.name}
                  </div>
                  <div className={cx("text-[11px]", solid ? "text-gold-700" : "text-gold-200")}>
                    {ROLE_LABEL[role]}
                  </div>
                </div>
                <ChevronDown
                  className={cx("size-4", solid ? "text-neutral-400" : "text-white/60")}
                />
              </button>
              {menu && (
                <>
                  <div className="fixed inset-0" onClick={() => setMenu(false)} />
                  <div className="animate-fade-up absolute right-0 mt-2 w-60 overflow-hidden rounded-xl bg-white p-1.5 shadow-lift ring-1 ring-royal-800/5">
                    {accountLinks.map((l) => (
                      <a
                        key={l.href}
                        href={l.href}
                        className="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-ink/80 hover:bg-royal-50 hover:text-royal-800"
                      >
                        <l.icon className="size-4 text-gold-600" /> {l.label}
                      </a>
                    ))}
                    <div className="my-1 border-t border-neutral-100" />
                    <button
                      onClick={logout}
                      className="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-st-closed hover:bg-red-50"
                    >
                      <LogOut className="size-4" /> ውጣ
                    </button>
                  </div>
                </>
              )}
            </div>
          ) : (
            <>
              <a href="#/login">
                <Button
                  variant={solid ? "ghost" : "light"}
                  size="sm"
                  className={cx(!solid && "ring-0 bg-transparent")}
                >
                  ግባ
                </Button>
              </a>
              <a href="#/signup">
                <Button size="sm">ተመዝገብ</Button>
              </a>
            </>
          )}
        </div>

        <button
          onClick={() => setOpen((o) => !o)}
          className={cx("rounded-lg p-2 md:hidden", solid ? "text-royal-800" : "text-white")}
          aria-label="ምናሌ"
        >
          {open ? <X className="size-6" /> : <Menu className="size-6" />}
        </button>
      </div>

      {open && <MobileMenu path={path} onLogout={logout} />}
    </header>
  );
}

export function MobileMenu({
  path,
  onLogout,
  static: isStatic = false,
}: {
  path: string;
  onLogout?: () => void;
  static?: boolean;
}) {
  const { role } = useStore();
  const accountLinks = useAccountLinks();
  return (
    <div
      className={cx(
        "border-t border-neutral-100 bg-white",
        !isStatic && "animate-fade-up md:hidden",
        isStatic && "rounded-b-xl",
      )}
    >
      <nav className="flex flex-col p-4">
        {LINKS.map((l) => (
          <a
            key={l.href}
            href={l.href}
            className={cx(
              "flex items-center justify-between rounded-lg px-3 py-3 text-base font-medium",
              l.match(path) ? "bg-royal-50 text-royal-800" : "text-ink/80",
            )}
          >
            {l.label}
            {l.match(path) && <span className="size-1.5 rounded-full bg-gold-500" />}
          </a>
        ))}
        <div className="my-3 border-t border-neutral-100" />
        {role ? (
          <>
            <div className="flex items-center gap-3 px-3 pb-3">
              <Avatar name={CURRENT_STUDENT.name} size={40} />
              <div>
                <div className="font-semibold">{CURRENT_STUDENT.name}</div>
                <div className="text-xs text-gold-700">{ROLE_LABEL[role]}</div>
              </div>
            </div>
            {accountLinks.map((l) => (
              <a
                key={l.href}
                href={l.href}
                className="flex items-center gap-3 rounded-lg px-3 py-3 text-ink/80"
              >
                <l.icon className="size-4 text-gold-600" /> {l.label}
              </a>
            ))}
            <button
              onClick={onLogout}
              className="flex items-center gap-3 rounded-lg px-3 py-3 text-st-closed"
            >
              <LogOut className="size-4" /> ውጣ
            </button>
          </>
        ) : (
          <div className="grid grid-cols-2 gap-3">
            <a href="#/login">
              <Button variant="secondary" className="w-full">
                ግባ
              </Button>
            </a>
            <a href="#/signup">
              <Button className="w-full">ተመዝገብ</Button>
            </a>
          </div>
        )}
      </nav>
    </div>
  );
}

export function Footer() {
  return (
    <footer className="relative mt-24 overflow-hidden bg-royal-950 text-white">
      <div className="bg-cross-pattern-light absolute inset-0" />
      <div className="h-1 bg-gradient-to-r from-gold-700 via-gold-400 to-gold-700" />
      <div className="relative mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-12 md:px-8">
        <div className="md:col-span-5">
          <Logo light />
          <p className="mt-5 max-w-sm font-serif text-lg leading-relaxed text-gold-200/90">
            “ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።”
          </p>
          <p className="mt-1 text-sm text-white/50">መዝሙረ ዳዊት 133፥1</p>
          <div className="mt-6 flex gap-2.5">
            {[
              { I: Social.Telegram, l: "ቴሌግራም" },
              { I: Social.Facebook, l: "ፌስቡክ" },
              { I: Social.YouTube, l: "ዩቲዩብ" },
              { I: Social.TikTok, l: "ቲክቶክ" },
            ].map(({ I, l }) => (
              <a
                key={l}
                href="#/"
                aria-label={l}
                title={l}
                className="flex size-10 items-center justify-center rounded-full bg-white/[0.07] text-white/80 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-royal-950"
              >
                <I className="size-[18px]" />
              </a>
            ))}
          </div>
        </div>
        <div className="md:col-span-3">
          <h4 className="font-semibold text-gold-400">ፈጣን ማገናኛዎች</h4>
          <ul className="mt-4 space-y-2.5 text-sm text-white/70">
            {[
              ["ኮርሶች", "#/courses"],
              ["ዜና", "#/news"],
              ["ቤተሰብ", "#/family"],
              ["የዲዛይን ሥርዓት", "#/design"],
            ].map(([l, h]) => (
              <li key={h}>
                <a href={h} className="transition hover:text-gold-200">
                  {l}
                </a>
              </li>
            ))}
          </ul>
        </div>
        <div className="md:col-span-4">
          <h4 className="font-semibold text-gold-400">አድራሻ</h4>
          <ul className="mt-4 space-y-3 text-sm text-white/70">
            <li className="flex gap-3">
              <MapPin className="size-4 shrink-0 text-gold-500" /> ፖሊ ካምፓስ፣ ባሕር ዳር ዩኒቨርሲቲ፣ ባሕር ዳር
            </li>
            <li className="flex gap-3">
              <Phone className="size-4 shrink-0 text-gold-500" /> 0918 000 000
            </li>
            <li className="flex gap-3">
              <Mail className="size-4 shrink-0 text-gold-500" /> poly.gibigubae@gmail.com
            </li>
            <li className="flex gap-3">
              <ShieldCheck className="size-4 shrink-0 text-gold-500" /> በማኅበረ ቅዱሳን ግቢ ጉባኤያት ማስተባበሪያ
              ሥር
            </li>
          </ul>
        </div>
      </div>
      <div className="relative border-t border-white/10">
        <div className="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-5 text-xs text-white/50 md:flex-row md:px-8">
          <span>© 2024 ፖሊ ግቢ ጉባኤ። መብቱ በሕግ የተጠበቀ ነው።</span>
          <span className="flex items-center gap-2">
            <CrossMark className="size-4 text-gold-500" strokeWidth={2} /> ኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ
            ክርስቲያን
          </span>
        </div>
      </div>
    </footer>
  );
}

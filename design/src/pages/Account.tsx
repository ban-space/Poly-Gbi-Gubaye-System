import { useState, type FormEvent } from "react";
import { Eye, EyeOff, Loader2, Lock, Phone, User } from "lucide-react";
import { DEPARTMENTS, YEARS } from "../data";
import { go, useStore, type Role } from "../store";
import {
  Button,
  CrossMark,
  Field,
  FileUpload,
  Input,
  Logo,
  Modal,
  Select,
  cx,
} from "../components/ui";

function AuthShell({ children, wide = false }: { children: React.ReactNode; wide?: boolean }) {
  return (
    <div className="relative flex min-h-[calc(100vh-72px)] items-center justify-center overflow-hidden px-5 py-12">
      <div className="bg-cross-pattern absolute inset-0" />
      <CrossMark
        className="pointer-events-none absolute top-1/2 left-1/2 size-[720px] -translate-x-1/2 -translate-y-1/2 text-royal-800/[0.045]"
        strokeWidth={0.6}
      />
      <div className="absolute -top-40 -left-40 size-96 rounded-full bg-gold-400/20 blur-3xl" />
      <div className="absolute -right-40 -bottom-40 size-96 rounded-full bg-royal-600/15 blur-3xl" />
      <div
        className={cx(
          "animate-fade-up relative w-full rounded-2xl bg-white/95 p-7 shadow-lift ring-1 ring-royal-800/5 backdrop-blur md:p-10",
          wide ? "max-w-2xl" : "max-w-md",
        )}
      >
        {children}
      </div>
    </div>
  );
}

function PasswordInput(props: React.InputHTMLAttributes<HTMLInputElement>) {
  const [show, setShow] = useState(false);
  return (
    <div className="relative">
      <Input
        {...props}
        type={show ? "text" : "password"}
        icon={<Lock className="size-[18px]" />}
        className="pr-11"
      />
      <button
        type="button"
        onClick={() => setShow((s) => !s)}
        className="absolute top-1/2 right-3 -translate-y-1/2 text-neutral-400 hover:text-royal-800"
        aria-label={show ? "ደብቅ" : "አሳይ"}
      >
        {show ? <EyeOff className="size-[18px]" /> : <Eye className="size-[18px]" />}
      </button>
    </div>
  );
}

const ROLES: { r: Exclude<Role, null>; l: string; to: string }[] = [
  { r: "student", l: "ተማሪ", to: "/my-family" },
  { r: "leader", l: "የቤተሰብ መሪ", to: "/leader" },
  { r: "admin", l: "አስተዳዳሪ", to: "/admin" },
];

export function Login() {
  const { setRole, notify } = useStore();
  const [id, setId] = useState("");
  const [pw, setPw] = useState("");
  const [role, setR] = useState<Exclude<Role, null>>("student");
  const [err, setErr] = useState("");
  const [busy, setBusy] = useState(false);
  const [forgot, setForgot] = useState(false);

  const submit = (e: FormEvent) => {
    e.preventDefault();
    if (!id.trim() || !pw) return setErr("እባክዎ ስልክ ቁጥር ወይም ኢሜይል እና የይለፍ ቃል ያስገቡ");
    setErr("");
    setBusy(true);
    setTimeout(() => {
      setRole(role);
      notify("እንኳን ደህና መጡ!");
      go(ROLES.find((x) => x.r === role)!.to);
    }, 800);
  };

  return (
    <AuthShell>
      <div className="flex flex-col items-center text-center">
        <Logo />
        <h1 className="mt-7 font-serif text-3xl font-bold text-royal-800">እንኳን ደህና መጡ</h1>
        <p className="mt-2 text-sm text-neutral-500">ወደ መለያዎ ለመግባት መረጃዎን ያስገቡ</p>
      </div>
      <form onSubmit={submit} className="mt-8 space-y-5">
        <div>
          <span className="mb-1.5 block text-sm font-semibold text-ink/85">እንደ</span>
          <div className="grid grid-cols-3 gap-1 rounded-xl bg-royal-50 p-1">
            {ROLES.map((x) => (
              <button
                type="button"
                key={x.r}
                onClick={() => setR(x.r)}
                className={cx(
                  "rounded-lg py-2 text-sm font-medium transition",
                  role === x.r
                    ? "bg-white text-royal-800 shadow-sm"
                    : "text-neutral-500 hover:text-ink",
                )}
              >
                {x.l}
              </button>
            ))}
          </div>
        </div>
        <Field label="ስልክ ቁጥር ወይም ኢሜይል">
          <Input
            value={id}
            onChange={(e) => setId(e.target.value)}
            placeholder="09xx xxx xxx"
            icon={<User className="size-[18px]" />}
          />
        </Field>
        <Field label="የይለፍ ቃል">
          <PasswordInput
            value={pw}
            onChange={(e) => setPw(e.target.value)}
            placeholder="••••••••"
          />
        </Field>
        <div className="flex items-center justify-between text-sm">
          <label className="flex items-center gap-2 text-neutral-600">
            <input type="checkbox" className="size-4 accent-royal-800" defaultChecked /> አስታውሰኝ
          </label>
          <button
            type="button"
            onClick={() => setForgot(true)}
            className="font-semibold text-royal-800 hover:text-gold-700"
          >
            የይለፍ ቃልዎን ረሱ?
          </button>
        </div>
        {err && <p className="rounded-lg bg-red-50 px-3 py-2 text-sm text-st-closed">{err}</p>}
        <Button size="lg" className="w-full" disabled={busy}>
          {busy ? <Loader2 className="size-5 animate-spin" /> : "ግባ"}
        </Button>
      </form>
      <p className="mt-8 border-t border-neutral-100 pt-6 text-center text-sm text-neutral-600">
        አዲስ ተጠቃሚ?{" "}
        <a href="#/signup" className="font-semibold text-royal-800 hover:text-gold-700">
          ተመዝገብ
        </a>
      </p>

      <Modal open={forgot} onClose={() => setForgot(false)} title="የይለፍ ቃል መመለሻ">
        <p className="text-sm text-neutral-600">
          የተመዘገቡበትን ስልክ ቁጥር ያስገቡ። የማረጋገጫ ኮድ በአጭር የጽሑፍ መልእክት ይላክልዎታል።
        </p>
        <div className="mt-5">
          <Field label="ስልክ ቁጥር">
            <Input placeholder="09xx xxx xxx" icon={<Phone className="size-[18px]" />} />
          </Field>
        </div>
        <Button
          className="mt-6 w-full"
          onClick={() => {
            setForgot(false);
            notify("የማረጋገጫ ኮድ ተልኳል");
          }}
        >
          ኮድ ላክ
        </Button>
      </Modal>
    </AuthShell>
  );
}

export function Signup() {
  const { setRole, notify } = useStore();
  const [f, setF] = useState({
    name: "",
    phone: "",
    email: "",
    gender: "",
    dept: "",
    year: "",
    pw: "",
    pw2: "",
  });
  const [errs, setErrs] = useState<Record<string, string>>({});
  const [busy, setBusy] = useState(false);
  const set = (k: keyof typeof f) => (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) =>
    setF({ ...f, [k]: e.target.value });

  const submit = (e: FormEvent) => {
    e.preventDefault();
    const er: Record<string, string> = {};
    if (!f.name.trim()) er.name = "ሙሉ ስም ያስፈልጋል";
    if (!/^0[79]\d{8}$/.test(f.phone.replace(/\s/g, "")))
      er.phone = "ትክክለኛ ስልክ ቁጥር ያስገቡ (ለምሳሌ 0911234567)";
    if (!f.gender) er.gender = "ጾታ ይምረጡ";
    if (!f.dept) er.dept = "ዲፓርትመንት ይምረጡ";
    if (!f.year) er.year = "የትምህርት ዘመን ይምረጡ";
    if (f.pw.length < 6) er.pw = "የይለፍ ቃል ቢያንስ 6 ቁምፊዎች ሊኖሩት ይገባል";
    if (f.pw !== f.pw2) er.pw2 = "የይለፍ ቃሎቹ አይመሳሰሉም";
    setErrs(er);
    if (Object.keys(er).length) return;
    setBusy(true);
    setTimeout(() => {
      setRole("student");
      notify("ምዝገባዎ ተሳክቷል! እንኳን ወደ ቤተሰባችን መጡ");
      go("/my-family");
    }, 900);
  };

  return (
    <AuthShell wide>
      <div className="flex flex-col items-center text-center">
        <Logo />
        <h1 className="mt-7 font-serif text-3xl font-bold text-royal-800">አዲስ መለያ ይፍጠሩ</h1>
        <p className="mt-2 text-sm text-neutral-500">የግቢ ጉባኤያችን አባል ለመሆን የሚከተለውን ቅጽ ይሙሉ</p>
      </div>
      <form onSubmit={submit} className="mt-8 grid gap-5 md:grid-cols-2" noValidate>
        <div className="md:col-span-2">
          <Field label="ሙሉ ስም" error={errs.name}>
            <Input value={f.name} onChange={set("name")} placeholder="ለምሳሌ፦ ሜሮን ተስፋዬ ገብሬ" />
          </Field>
        </div>
        <Field label="ስልክ ቁጥር" error={errs.phone}>
          <Input
            value={f.phone}
            onChange={set("phone")}
            placeholder="09xx xxx xxx"
            inputMode="tel"
          />
        </Field>
        <Field label="ኢሜይል" optional>
          <Input value={f.email} onChange={set("email")} type="email" placeholder="ኢሜይል አድራሻ" />
        </Field>
        <Field label="ጾታ" error={errs.gender}>
          <Select value={f.gender} onChange={set("gender")}>
            <option value="">ጾታ ይምረጡ</option>
            <option>ወንድ</option>
            <option>ሴት</option>
          </Select>
        </Field>
        <Field label="ዲፓርትመንት" error={errs.dept}>
          <Select value={f.dept} onChange={set("dept")}>
            <option value="">ዲፓርትመንት ይምረጡ</option>
            {DEPARTMENTS.map((d) => (
              <option key={d}>{d}</option>
            ))}
          </Select>
        </Field>
        <div className="md:col-span-2">
          <Field label="የትምህርት ዘመን/ዓመት" error={errs.year}>
            <div className="grid grid-cols-5 gap-2">
              {YEARS.map((y) => (
                <button
                  type="button"
                  key={y}
                  onClick={() => setF({ ...f, year: y })}
                  className={cx(
                    "rounded-[10px] py-2.5 text-sm font-medium ring-1 transition",
                    f.year === y
                      ? "bg-royal-800 text-white ring-royal-800"
                      : "bg-white text-ink/70 ring-neutral-200 hover:ring-royal-800/40",
                  )}
                >
                  {y.replace(" ዓመት", "")}
                </button>
              ))}
            </div>
          </Field>
        </div>
        <Field label="የይለፍ ቃል" error={errs.pw}>
          <PasswordInput value={f.pw} onChange={set("pw")} placeholder="ቢያንስ 6 ቁምፊዎች" />
        </Field>
        <Field label="የይለፍ ቃል ያረጋግጡ" error={errs.pw2}>
          <PasswordInput value={f.pw2} onChange={set("pw2")} placeholder="የይለፍ ቃሉን ይድገሙ" />
        </Field>
        <div className="md:col-span-2">
          <Field label="ፎቶ" optional>
            <FileUpload label="የፕሮፋይል ፎቶ ይስቀሉ" round />
          </Field>
        </div>
        <div className="md:col-span-2">
          <Button size="lg" className="w-full" disabled={busy}>
            {busy ? <Loader2 className="size-5 animate-spin" /> : "ተመዝገብ"}
          </Button>
          <p className="mt-6 text-center text-sm text-neutral-600">
            መለያ አለዎት?{" "}
            <a href="#/login" className="font-semibold text-royal-800 hover:text-gold-700">
              ግባ
            </a>
          </p>
        </div>
      </form>
    </AuthShell>
  );
}

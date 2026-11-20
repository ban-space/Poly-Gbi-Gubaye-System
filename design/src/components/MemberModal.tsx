import { BookOpen, CalendarDays, GraduationCap, Heart, Mail, Phone, User } from "lucide-react";
import { ANCESTORS, type Member } from "../data";
import { useStore } from "../store";
import { Avatar, Button, Modal } from "./ui";

/** Student detail popup. `full` reveals contact details (leaders & admins only). */
export function MemberModal({
  m,
  onClose,
  full = false,
}: {
  m: Member | null;
  onClose: () => void;
  full?: boolean;
}) {
  const { families, ancestorsById } = useLookup();
  if (!m) return null;
  const fam = families.find((f) => f.id === m.familyId);
  const rows = [
    { I: User, l: "ሙሉ ስም", v: m.name },
    ...(full ? [{ I: Phone, l: "ስልክ ቁጥር", v: m.phone }] : []),
    ...(full && m.email ? [{ I: Mail, l: "ኢሜይል", v: m.email }] : []),
    { I: BookOpen, l: "ዲፓርትመንት", v: m.department },
    { I: GraduationCap, l: "የትምህርት ዘመን", v: m.year },
    { I: User, l: "ጾታ", v: m.gender },
    { I: Heart, l: "ቤተሰብ", v: fam ? `${ancestorsById[fam.ancestorId]} › ${fam.name}` : "—" },
    ...(full ? [{ I: CalendarDays, l: "የገባ ቀን", v: m.joined }] : []),
  ];
  return (
    <Modal open onClose={onClose} title="የተማሪ ዝርዝር">
      <div className="bg-cross-pattern -mx-5 -mt-5 flex flex-col items-center bg-cream px-5 pt-8 pb-6 text-center">
        <div className="rounded-full bg-gradient-to-br from-gold-400 to-gold-700 p-1">
          <Avatar name={m.name} src={m.photo} size={96} ring />
        </div>
        <h3 className="mt-4 font-serif text-2xl font-bold text-royal-800">{m.name}</h3>
        <p className="text-sm text-neutral-500">
          {m.department} · {m.year}
        </p>
      </div>
      <dl className="mt-5 divide-y divide-neutral-100">
        {rows.map(({ I, l, v }) => (
          <div key={l} className="flex items-center gap-3 py-3">
            <span className="flex size-9 items-center justify-center rounded-lg bg-royal-50 text-royal-800">
              <I className="size-4" />
            </span>
            <dt className="w-28 shrink-0 text-sm text-neutral-500">{l}</dt>
            <dd className="text-sm font-semibold text-ink">{v}</dd>
          </div>
        ))}
      </dl>
      {full && (
        <div className="mt-5 grid grid-cols-2 gap-3">
          <a href={`tel:${m.phone.replace(/\s/g, "")}`}>
            <Button variant="blue" className="w-full">
              <Phone className="size-4" /> ደውል
            </Button>
          </a>
          <Button variant="secondary" onClick={onClose}>
            ዝጋ
          </Button>
        </div>
      )}
    </Modal>
  );
}

const ANC = Object.fromEntries(ANCESTORS.map((a) => [a.id, a.name]));
function useLookup() {
  const { families } = useStore();
  return { families, ancestorsById: ANC };
}

import { ChevronLeft } from "lucide-react";
import type { Member } from "../data";
import { Avatar, Skeleton, cx } from "./ui";

export interface Col {
  key: string;
  label: string;
  render: (m: Member) => React.ReactNode;
  className?: string;
}

export function MemberTable({
  rows,
  cols,
  onRow,
  loading = false,
  empty,
}: {
  rows: Member[];
  cols: Col[];
  onRow: (m: Member) => void;
  loading?: boolean;
  empty?: React.ReactNode;
}) {
  return (
    <>
      {/* desktop */}
      <div className="hidden overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-royal-800/5 md:block">
        <table className="w-full text-left text-sm">
          <thead>
            <tr className="border-b border-neutral-100 bg-royal-50/60 text-xs font-semibold text-neutral-500">
              {cols.map((c) => (
                <th key={c.key} className={cx("px-4 py-3.5 font-semibold", c.className)}>
                  {c.label}
                </th>
              ))}
              <th className="w-10" />
            </tr>
          </thead>
          <tbody className="divide-y divide-neutral-100">
            {loading
              ? Array.from({ length: 6 }, (_, i) => (
                  <tr key={i}>
                    {cols.map((c, k) => (
                      <td key={c.key} className="px-4 py-3.5">
                        {k === 0 ? (
                          <div className="flex items-center gap-3">
                            <Skeleton className="size-9 rounded-full" />
                            <Skeleton className="h-4 w-28" />
                          </div>
                        ) : (
                          <Skeleton className="h-4 w-20" />
                        )}
                      </td>
                    ))}
                    <td />
                  </tr>
                ))
              : rows.map((m) => (
                  <tr
                    key={m.id}
                    onClick={() => onRow(m)}
                    className="group cursor-pointer transition hover:bg-gold-100/40"
                  >
                    {cols.map((c) => (
                      <td key={c.key} className={cx("px-4 py-3 text-ink/80", c.className)}>
                        {c.render(m)}
                      </td>
                    ))}
                    <td className="pr-4 text-neutral-300 group-hover:text-gold-600">
                      <ChevronLeft className="size-4 rotate-180" />
                    </td>
                  </tr>
                ))}
          </tbody>
        </table>
        {!loading && rows.length === 0 && <div className="p-6">{empty}</div>}
      </div>
      {/* mobile */}
      <div className="space-y-3 md:hidden">
        {loading
          ? Array.from({ length: 4 }, (_, i) => <Skeleton key={i} className="h-20 rounded-xl" />)
          : rows.map((m) => (
              <button
                key={m.id}
                onClick={() => onRow(m)}
                className="flex w-full items-center gap-3 rounded-xl bg-white p-3.5 text-left shadow-soft"
              >
                <Avatar name={m.name} src={m.photo} size={44} />
                <div className="min-w-0 flex-1">
                  <div className="truncate font-semibold">{m.name}</div>
                  <div className="truncate text-xs text-neutral-500">
                    {m.phone} · {m.department}
                  </div>
                  <div className="text-xs text-gold-700">{m.year}</div>
                </div>
                <ChevronLeft className="size-4 rotate-180 text-neutral-300" />
              </button>
            ))}
        {!loading && rows.length === 0 && empty}
      </div>
    </>
  );
}

export const nameCol: Col = {
  key: "name",
  label: "ሙሉ ስም",
  render: (m) => (
    <div className="flex items-center gap-3">
      <Avatar name={m.name} src={m.photo} size={36} />
      <div>
        <div className="font-semibold text-ink">{m.name}</div>
        <div className="text-xs text-neutral-400">{m.gender}</div>
      </div>
    </div>
  ),
};

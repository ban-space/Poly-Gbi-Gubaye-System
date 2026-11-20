import { createContext, useContext, useEffect, useState, type ReactNode } from "react";
import {
  ANNOUNCEMENTS,
  COURSES,
  FAMILIES,
  NEWS,
  type Announcement,
  type Course,
  type Family,
  type NewsItem,
} from "./data";

export type Role = "student" | "leader" | "admin" | null;

/* ---------- Hash router ---------- */

function readHash() {
  const h = window.location.hash.replace(/^#/, "");
  return h || "/";
}

export function useRoute() {
  const [path, setPath] = useState(readHash);
  useEffect(() => {
    const on = () => {
      setPath(readHash());
      window.scrollTo({ top: 0, behavior: "instant" as ScrollBehavior });
    };
    window.addEventListener("hashchange", on);
    return () => window.removeEventListener("hashchange", on);
  }, []);
  return path;
}

export const go = (to: string) => {
  window.location.hash = to;
};

/* ---------- App store ---------- */

interface Store {
  role: Role;
  setRole: (r: Role) => void;
  courses: Course[];
  setCourses: React.Dispatch<React.SetStateAction<Course[]>>;
  news: NewsItem[];
  setNews: React.Dispatch<React.SetStateAction<NewsItem[]>>;
  families: Family[];
  setFamilies: React.Dispatch<React.SetStateAction<Family[]>>;
  announcements: Announcement[];
  setAnnouncements: React.Dispatch<React.SetStateAction<Announcement[]>>;
  enrolled: string[];
  enroll: (id: string) => void;
  toast: string | null;
  notify: (msg: string) => void;
}

const Ctx = createContext<Store | null>(null);

export function StoreProvider({ children }: { children: ReactNode }) {
  const [role, setRole] = useState<Role>(null);
  const [courses, setCourses] = useState(COURSES);
  const [news, setNews] = useState(NEWS);
  const [families, setFamilies] = useState(FAMILIES);
  const [announcements, setAnnouncements] = useState(ANNOUNCEMENTS);
  const [enrolled, setEnrolled] = useState<string[]>(["mezmur"]);
  const [toast, setToast] = useState<string | null>(null);

  useEffect(() => {
    if (!toast) return;
    const t = setTimeout(() => setToast(null), 2800);
    return () => clearTimeout(t);
  }, [toast]);

  const enroll = (id: string) => {
    setEnrolled((e) => (e.includes(id) ? e : [...e, id]));
    setCourses((cs) =>
      cs.map((c) => (c.id === id ? { ...c, enrolled: Math.min(c.capacity, c.enrolled + 1) } : c)),
    );
  };

  return (
    <Ctx.Provider
      value={{
        role,
        setRole,
        courses,
        setCourses,
        news,
        setNews,
        families,
        setFamilies,
        announcements,
        setAnnouncements,
        enrolled,
        enroll,
        toast,
        notify: setToast,
      }}
    >
      {children}
    </Ctx.Provider>
  );
}

export function useStore() {
  const s = useContext(Ctx);
  if (!s) throw new Error("store missing");
  return s;
}

/** Simulated network latency so skeleton screens are visible on navigation. */
export function useFakeLoading(key: string, ms = 650) {
  const [loading, setLoading] = useState(true);
  useEffect(() => {
    setLoading(true);
    const t = setTimeout(() => setLoading(false), ms);
    return () => clearTimeout(t);
  }, [key, ms]);
  return loading;
}

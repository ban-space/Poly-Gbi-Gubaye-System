import { CheckCircle2 } from "lucide-react";
import { StoreProvider, useRoute, useStore } from "./store";
import { Footer, Navbar } from "./components/Layout";
import { EmptyState, Button } from "./components/ui";
import Landing from "./pages/Landing";
import Courses from "./pages/Courses";
import CourseDetail from "./pages/CourseDetail";
import { NewsDetail, NewsList } from "./pages/News";
import { AncestorView, FamilyDetail, FamilyTree, LoginRequired } from "./pages/Family";
import { LeaderDashboard, MyFamily } from "./pages/Dashboards";
import { Login, Signup } from "./pages/Account";
import Admin from "./pages/Admin";
import DesignSystem from "./pages/DesignSystem";

function Toast() {
  const { toast } = useStore();
  if (!toast) return null;
  return (
    <div className="fixed inset-x-0 bottom-6 z-[200] flex justify-center px-4">
      <div
        key={toast}
        className="animate-fade-up flex items-center gap-3 rounded-full bg-royal-900 py-3 pr-5 pl-3 text-sm font-medium text-white shadow-2xl ring-1 ring-gold-500/30"
      >
        <CheckCircle2 className="size-5 text-gold-400" />
        {toast}
      </div>
    </div>
  );
}

function Routes() {
  const full = useRoute();
  const { role } = useStore();
  const path = full.split("?")[0];
  const seg = path.split("/").filter(Boolean);

  if (seg[0] === "admin" && role === "admin") return <Admin path={full} />;

  let page: React.ReactNode;
  let transparent = false;
  let footer = true;
  switch (seg[0]) {
    case undefined:
      page = <Landing />;
      transparent = true;
      break;
    case "courses":
      page = <Courses />;
      break;
    case "course":
      page = <CourseDetail id={seg[1]} />;
      break;
    case "news":
      page = seg[1] ? <NewsDetail id={seg[1]} /> : <NewsList />;
      break;
    case "family":
      page = seg[2] ? (
        <FamilyDetail aid={seg[1]} fid={seg[2]} />
      ) : seg[1] ? (
        <AncestorView aid={seg[1]} />
      ) : (
        <FamilyTree />
      );
      break;
    case "my-family":
      page = <MyFamily />;
      break;
    case "leader":
      page = <LeaderDashboard />;
      break;
    case "login":
      page = <Login />;
      footer = false;
      break;
    case "signup":
      page = <Signup />;
      footer = false;
      break;
    case "design":
      page = <DesignSystem />;
      break;
    case "admin":
      page = role ? (
        <div className="mx-auto max-w-xl px-5 py-24">
          <EmptyState
            title="ፈቃድ የለዎትም"
            desc="የአስተዳዳሪ ዳሽቦርድ ለአስተዳዳሪዎች ብቻ ነው። እንደ አስተዳዳሪ ለመግባት ከመለያዎ ይውጡና እንደገና ይግቡ።"
          />
        </div>
      ) : (
        <LoginRequired title="የአስተዳዳሪ ዳሽቦርድ" />
      );
      break;
    default:
      page = (
        <div className="mx-auto max-w-xl px-5 py-24">
          <EmptyState
            title="ገጹ አልተገኘም"
            desc="የፈለጉት ገጽ የለም ወይም ተንቀሳቅሷል።"
            action={
              <a href="#/">
                <Button>ወደ መነሻ ገጽ</Button>
              </a>
            }
          />
        </div>
      );
  }

  return (
    <div className="flex min-h-screen flex-col">
      <Navbar path={path} transparent={transparent} />
      <main className="flex-1">{page}</main>
      {footer && <Footer />}
    </div>
  );
}

export default function App() {
  return (
    <StoreProvider>
      <Routes />
      <Toast />
    </StoreProvider>
  );
}

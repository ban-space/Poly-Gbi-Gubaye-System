export type CourseStatus = "open" | "soon" | "ongoing" | "closed";

export const STATUS_LABEL: Record<CourseStatus, string> = {
  open: "ምዝገባ ክፍት",
  soon: "በቅርብ ይጀምራል",
  ongoing: "በመካሄድ ላይ",
  closed: "ምዝገባ ተዘግቷል",
};

const u = (id: string, w = 1200) =>
  `https://images.unsplash.com/${id}?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=${w}`;

export const IMG = {
  bible: u("photo-1703292227601-d57b5b845c14"),
  candle: u("photo-1542006383803-533e12bdc13b"),
  monk: u("photo-1782283849015-df78517d4765"),
  kebero: u("photo-1787374813571-cba90abd1705"),
  candleMan: u("photo-1768590284565-e9f67a7c4205"),
  dome: u("photo-1784708227096-17b95c01dc50"),
  goldChurch: u("photo-1768383206344-dfeb4a00b18d", 1800),
  whiteChurch: u("photo-1608634013625-19c992625141", 1800),
  students: u("photo-1758270704840-0ac001215b55"),
  pen: u("photo-1608476268330-4d92ca748034"),
  whiteClothes: u("photo-1564101183558-eacfd7e02d4f", 1800),
  lalibela: u("flagged/photo-1572644973628-e9be84915d59", 1800),
  campus: u("photo-1648301033733-44554c74ec50"),
  candle2: u("photo-1708382981950-b4d56654bcaa"),
  // portraits used for family fathers & mothers
  man1: u("photo-1633985918592-c8209975246e", 400),
  woman1: u("photo-1634581585995-1e616054718d", 400),
  man2: u("photo-1779469392752-c53bbf07eb66", 400),
  woman2: u("photo-1597807132214-cd7d59a77714", 400),
  person: u("photo-1768590284178-9a6a32f3a1b5", 400),
};

export interface Lesson {
  title: string;
  date: string;
  done?: boolean;
}
export interface Material {
  name: string;
  size: string;
  kind: "pdf" | "doc" | "audio";
}
export interface Course {
  id: string;
  title: string;
  desc: string;
  longDesc: string;
  image: string;
  status: CourseStatus;
  duration: string;
  schedule: string;
  instructor: string;
  enrolled: number;
  capacity: number;
  startDate: string;
  lessons: Lesson[];
  materials: Material[];
}

const defaultLessons = (topic: string): Lesson[] => [
  { title: `መግቢያ፦ የ${topic} አጠቃላይ እይታ`, date: "መስከረም 18, 2017", done: true },
  { title: "ታሪካዊ ዳራና መሠረታዊ ጽንሰ ሐሳቦች", date: "መስከረም 25, 2017", done: true },
  { title: "የአበው ትውፊትና ትርጓሜ", date: "ጥቅምት 2, 2017", done: true },
  { title: "በተግባር የተደገፈ ጥናት — ክፍል አንድ", date: "ጥቅምት 9, 2017" },
  { title: "በተግባር የተደገፈ ጥናት — ክፍል ሁለት", date: "ጥቅምት 16, 2017" },
  { title: "የቡድን ውይይትና ጥያቄና መልስ", date: "ጥቅምት 23, 2017" },
  { title: "ማጠቃለያና የምዘና ፈተና", date: "ኅዳር 1, 2017" },
];

const defaultMaterials: Material[] = [
  { name: "የትምህርቱ መመሪያ መጽሐፍ", size: "2.4 ሜ.ባ", kind: "pdf" },
  { name: "የሳምንቱ ማስታወሻ — ክፍል 1", size: "860 ኪ.ባ", kind: "pdf" },
  { name: "የንባብ ዝርዝርና ማጣቀሻዎች", size: "310 ኪ.ባ", kind: "doc" },
  { name: "የክፍል ቅጂ ድምጽ", size: "18 ሜ.ባ", kind: "audio" },
];

export const COURSES: Course[] = [
  {
    id: "bible",
    title: "የመጽሐፍ ቅዱስ ጥናት",
    desc: "ብሉይና ሐዲስ ኪዳንን በአበው ትርጓሜ መሠረት በጥልቀት የሚያጠና ሳምንታዊ ጥናት።",
    longDesc:
      "ይህ ትምህርት መጽሐፍ ቅዱስን በኢትዮጵያ ኦርቶዶክስ ተዋሕዶ ቤተ ክርስቲያን የአንድምታ ትርጓሜ ስልት መሠረት ያስተምራል። ተማሪዎች የብሉይና የሐዲስ ኪዳን መጻሕፍትን ታሪካዊ ዳራ፣ ዋና ዋና መልእክቶችንና ለዕለት ተዕለት ሕይወት ያላቸውን ትምህርት ይማራሉ። በየሳምንቱ የቡድን ውይይት፣ የንባብ ተግባርና የጸሎት ጊዜ ይኖራል።",
    image: IMG.bible,
    status: "open",
    duration: "3 ወራት",
    schedule: "ቅዳሜ እና እሁድ",
    instructor: "መምህር ዲ/ን ሄኖክ ኃይሌ",
    enrolled: 45,
    capacity: 60,
    startDate: "ጥቅምት 10, 2017",
    lessons: defaultLessons("መጽሐፍ ቅዱስ"),
    materials: defaultMaterials,
  },
  {
    id: "mezmur",
    title: "የመዝሙር ስልጠና",
    desc: "የያሬዳዊ ዜማ መሠረቶችንና የመዝሙር አገልግሎት ሥርዓትን የሚያስተምር ስልጠና።",
    longDesc:
      "የመዝሙር ስልጠናው በግቢ ጉባኤው የመዝሙር ክፍል ውስጥ ለማገልገል ለሚፈልጉ ተማሪዎች የተዘጋጀ ነው። የድምጽ አጠቃቀም፣ የዜማ ስልቶች (ግዕዝ፣ ዕዝል፣ አራራይ)፣ የመዝሙር ግጥሞች ትርጉምና የአገልግሎት ሥነ ሥርዓት ይሰጣል።",
    image: IMG.kebero,
    status: "ongoing",
    duration: "4 ወራት",
    schedule: "ማክሰኞ እና ሐሙስ",
    instructor: "ሊቀ መዘምራን ዳዊት ተስፋዬ",
    enrolled: 52,
    capacity: 55,
    startDate: "መስከረም 18, 2017",
    lessons: defaultLessons("መዝሙር"),
    materials: defaultMaterials,
  },
  {
    id: "geez",
    title: "የግዕዝ ትምህርት",
    desc: "የግዕዝ ቋንቋን ፊደል፣ ሰዋስውና ንባብ ከመሠረቱ ጀምሮ የሚያስተምር ኮርስ።",
    longDesc:
      "ግዕዝ የቤተ ክርስቲያናችን የሥርዓተ አምልኮ ቋንቋ ነው። ይህ ኮርስ ከፊደልና ከአነባበብ ጀምሮ እስከ ግሶች፣ የስም ዝርዝርና የቅዳሴ ጸሎቶችን ማንበብ ድረስ ደረጃ በደረጃ ያስተምራል።",
    image: IMG.pen,
    status: "soon",
    duration: "6 ወራት",
    schedule: "ረቡዕ እና ዓርብ",
    instructor: "መምህር ኪዳነ ማርያም አለሙ",
    enrolled: 18,
    capacity: 40,
    startDate: "ኅዳር 2, 2017",
    lessons: defaultLessons("ግዕዝ"),
    materials: defaultMaterials,
  },
  {
    id: "timket",
    title: "የጥምቀት ስልጠና",
    desc: "ለጥምቀተ ባሕር በዓል አገልግሎትና ለሥርዓተ ጥምቀት ዝግጅት የሚሰጥ ስልጠና።",
    longDesc:
      "ስልጠናው የጥምቀትን ምሥጢራዊ ትርጉም፣ የበዓሉን ታሪካዊ አመጣጥና በበዓሉ ወቅት ለሚሰጡ አገልግሎቶች (የታቦት አጀብ፣ የሥርዓት አስከባሪነት፣ የመዝሙር አገልግሎት) ተማሪዎችን ያዘጋጃል።",
    image: IMG.whiteClothes,
    status: "open",
    duration: "6 ሳምንታት",
    schedule: "ቅዳሜ",
    instructor: "ቀሲስ ገብረ መድኅን በቀለ",
    enrolled: 31,
    capacity: 80,
    startDate: "ታኅሣሥ 5, 2017",
    lessons: defaultLessons("ጥምቀት"),
    materials: defaultMaterials,
  },
  {
    id: "begena",
    title: "በገና ስልጠና",
    desc: "የበገና አደራደር፣ አመታትና የበገና መዝሙራትን በተግባር የሚያለማምድ ስልጠና።",
    longDesc:
      "በገና የንጉሥ ዳዊት የመዝሙር መሣሪያ ሲሆን በኢትዮጵያ ለዘመናት ለጸሎትና ለተመስጦ አገልግሏል። ስልጠናው የበገና ቅኝት፣ የጣት አመታትና የበገና መዝሙራትን በተግባር ያስተምራል። የበገና መሣሪያ በግቢ ጉባኤው ይቀርባል።",
    image: IMG.candleMan,
    status: "closed",
    duration: "5 ወራት",
    schedule: "ሰኞ እና ረቡዕ",
    instructor: "መምህርት ማህሌት ገብረ ሚካኤል",
    enrolled: 25,
    capacity: 25,
    startDate: "መስከረም 10, 2017",
    lessons: defaultLessons("በገና"),
    materials: defaultMaterials,
  },
  {
    id: "kidase",
    title: "የቅዳሴ ትምህርት",
    desc: "የቅዳሴን ሥርዓት፣ ምሥጢርና ተሳትፎ ለምእመናን በሚገባ ቋንቋ የሚያብራራ ትምህርት።",
    longDesc:
      "ቅዳሴ የቤተ ክርስቲያን የአምልኮ ማዕከል ነው። ይህ ትምህርት የቅዳሴ ክፍሎችን፣ የ14ቱ ቅዳሴያትን ታሪክና በቅዳሴ ጊዜ ምእመናን የሚመልሷቸውን ምላሾች ያስተምራል።",
    image: IMG.dome,
    status: "ongoing",
    duration: "3 ወራት",
    schedule: "እሁድ",
    instructor: "ቀሲስ ዮሐንስ ወልደ ማርያም",
    enrolled: 38,
    capacity: 50,
    startDate: "መስከረም 25, 2017",
    lessons: defaultLessons("ቅዳሴ"),
    materials: defaultMaterials,
  },
  {
    id: "dogma",
    title: "ዶግማና ቀኖና",
    desc: "የተዋሕዶ ሃይማኖት መሠረተ እምነትና የቤተ ክርስቲያን ሕግጋትን የሚያስተምር ኮርስ።",
    longDesc:
      "ኮርሱ ምሥጢረ ሥላሴ፣ ምሥጢረ ሥጋዌ፣ ምሥጢረ ጥምቀት፣ ምሥጢረ ቁርባንና ምሥጢረ ትንሣኤ ሙታንን ጨምሮ አምስቱን አዕማደ ምሥጢራት እና የቤተ ክርስቲያንን ቀኖናዊ ሥርዓት ያብራራል።",
    image: IMG.monk,
    status: "soon",
    duration: "4 ወራት",
    schedule: "ሰኞ እና ሐሙስ",
    instructor: "መምህር ዲ/ን ብሩክ ታደሰ",
    enrolled: 12,
    capacity: 60,
    startDate: "ኅዳር 15, 2017",
    lessons: defaultLessons("ዶግማ"),
    materials: defaultMaterials,
  },
  {
    id: "history",
    title: "የቤተ ክርስቲያን ታሪክ",
    desc: "ከሐዋርያት ዘመን እስከ ዛሬ ያለውን የኢትዮጵያ ቤተ ክርስቲያን ታሪክ የሚዳስስ።",
    longDesc:
      "ከጃንደረባው ጥምቀት ጀምሮ፣ በአብርሃ ወአጽብሐ ዘመን የክርስትና መንግሥታዊ ሃይማኖት መሆን፣ የተስዓቱ ቅዱሳን አገልግሎት፣ የላሊበላ ዘመንና የዘመናችን ቤተ ክርስቲያን ድረስ ያለውን ታሪክ ይዳስሳል።",
    image: IMG.lalibela,
    status: "closed",
    duration: "2 ወራት",
    schedule: "ማክሰኞ",
    instructor: "ዶ/ር መምህር ተክለ ሃይማኖት ደስታ",
    enrolled: 70,
    capacity: 70,
    startDate: "መስከረም 5, 2017",
    lessons: defaultLessons("ታሪክ"),
    materials: defaultMaterials,
  },
  {
    id: "sibket",
    title: "የስብከት ዘዴ",
    desc: "ወንጌልን በግቢና በአካባቢ ለማስተማር የሚያስፈልጉ ክህሎቶችን የሚሰጥ ስልጠና።",
    longDesc:
      "ስልጠናው የስብከት ዝግጅት፣ የመጽሐፍ ቅዱስ ጥቅሶች አጠቃቀም፣ የመድረክ አቀራረብና ለወጣቶች የሚስማማ የማስተማሪያ ዘዴዎችን በተግባር ልምምድ ያስተምራል።",
    image: IMG.students,
    status: "open",
    duration: "2 ወራት",
    schedule: "ዓርብ",
    instructor: "መምህር ምሕረተ አብ ከበደ",
    enrolled: 22,
    capacity: 35,
    startDate: "ጥቅምት 20, 2017",
    lessons: defaultLessons("ስብከት"),
    materials: defaultMaterials,
  },
];

export interface NewsItem {
  id: string;
  title: string;
  excerpt: string;
  body: string[];
  date: string;
  image: string;
  tag: string;
}

export const NEWS: NewsItem[] = [
  {
    id: "meskel",
    title: "የመስቀል ደመራ በዓል በግቢያችን በድምቀት ተከበረ",
    excerpt: "ከ800 በላይ ተማሪዎች በተገኙበት የደመራ ሥነ ሥርዓት በዝማሬና በትምህርተ ወንጌል ታጅቦ ተከብሯል።",
    body: [
      "የፖሊ ካምፓስ ግቢ ጉባኤ የመስቀል ደመራ በዓልን ከ800 በላይ ተማሪዎች፣ መምህራንና የአካባቢው ምእመናን በተገኙበት በድምቀት አክብሯል። በዓሉ በጸሎተ ወንጌል ተጀምሮ በመዝሙር ክፍሉ ያሬዳዊ ዝማሬ ታጅቧል።",
      "በዕለቱ የተላለፈው ትምህርተ ወንጌል ቅድስት ዕሌኒ ንግሥት መስቀሉን ያገኘችበትን ታሪክ በማስታወስ፣ ተማሪዎች መስቀሉን በሕይወታቸው ተሸክመው በትምህርታቸውና በአገልግሎታቸው ብርሃን እንዲሆኑ አሳስቧል።",
      "የግቢ ጉባኤው ሰብሳቢ በዓሉ በሰላም እንዲከበር ላደረጉ የዩኒቨርሲቲው አስተዳደር፣ ለአገልግሎት ክፍሎችና ለበጎ ፈቃደኛ ተማሪዎች ምስጋናቸውን አቅርበዋል።",
    ],
    date: "መስከረም 17, 2017",
    image: IMG.whiteChurch,
    tag: "በዓላት",
  },
  {
    id: "welcome",
    title: "ለአዲስ ገቢ ተማሪዎች የአቀባበል መርሐ ግብር ተካሄደ",
    excerpt: "አዲስ ገቢ ተማሪዎች ከግቢ ጉባኤው አገልግሎቶችና ከቤተሰብ አደረጃጀት ጋር የተዋወቁበት ደማቅ ዝግጅት።",
    body: [
      "ለ2017 ዓ.ም አዲስ ገቢ ተማሪዎች የተዘጋጀው የአቀባበል መርሐ ግብር በዋናው አዳራሽ ተካሂዷል። ተማሪዎቹ ስለ ግቢ ጉባኤው ታሪክ፣ አገልግሎት ክፍሎችና የቤተሰብ አደረጃጀት ገለጻ ተደርጎላቸዋል።",
      "እያንዳንዱ አዲስ ተማሪ ከ64ቱ ቤተሰቦች ወደ አንዱ የሚመደብ ሲሆን፣ በዚያም የመንፈስ አባትና እናት እንዲሁም ወንድሞችና እህቶች ያገኛል።",
    ],
    date: "መስከረም 28, 2017",
    image: IMG.campus,
    tag: "አገልግሎት",
  },
  {
    id: "gubae",
    title: "ዓመታዊ የጸሎትና የንስሐ ጉባኤ ይካሄዳል",
    excerpt: "በታላላቅ መምህራን የሚሰጡ ትምህርቶች፣ የንስሐ አባቶች አገልግሎትና የቅዳሴ ሥርዓት የሚኖሩበት የሦስት ቀናት ጉባኤ።",
    body: [
      "ግቢ ጉባኤያችን ዓመታዊውን የጸሎትና የንስሐ ጉባኤ ከጥቅምት 22 እስከ 24 ቀን 2017 ዓ.ም ያካሂዳል። በጉባኤው ታዋቂ መምህራነ ወንጌል ትምህርት ይሰጣሉ።",
      "የንስሐ አባቶች በጉባኤው ቦታ የሚገኙ ሲሆን፣ ተማሪዎች ለቅዱስ ቁርባን እንዲዘጋጁ ጥሪ ቀርቧል። ሁሉም ተማሪዎች በነጭ ልብስ እንዲገኙ ተጠይቋል።",
    ],
    date: "ጥቅምት 5, 2017",
    image: IMG.candle,
    tag: "ጉባኤ",
  },
  {
    id: "library",
    title: "የግቢ ጉባኤው ቤተ መጻሕፍት ከ500 በላይ አዳዲስ መጻሕፍት ተበረከቱለት",
    excerpt: "በበጎ አድራጊ ምእመናን የተበረከቱ የሃይማኖት፣ የታሪክና የግዕዝ መጻሕፍት ለተማሪዎች ክፍት ሆነዋል።",
    body: [
      "የግቢ ጉባኤው ቤተ መጻሕፍት በበጎ አድራጊ ምእመናንና በቀድሞ ተማሪዎች ከ500 በላይ አዳዲስ መጻሕፍትን ተቀብሏል።",
      "መጻሕፍቱ የመጽሐፍ ቅዱስ ትርጓሜዎች፣ የአበው ድርሳናት፣ የግዕዝ መማሪያዎችና የቤተ ክርስቲያን ታሪክ መጻሕፍትን ያካትታሉ። ቤተ መጻሕፍቱ ከሰኞ እስከ ቅዳሜ ክፍት ነው።",
    ],
    date: "ጥቅምት 12, 2017",
    image: IMG.bible,
    tag: "ትምህርት",
  },
  {
    id: "charity",
    title: "የበጎ አድራጎት ክፍሉ ለ120 ተማሪዎች የትምህርት ቁሳቁስ ድጋፍ አደረገ",
    excerpt: "በአባላት መዋጮ የተሰበሰበው ገንዘብ ለችግረኛ ተማሪዎች የመማሪያ ቁሳቁስና የምግብ ድጋፍ ውሏል።",
    body: [
      "የግቢ ጉባኤው የበጎ አድራጎት ክፍል በአባላት ወርሃዊ መዋጮ የሰበሰበውን ገንዘብ ለ120 ችግረኛ ተማሪዎች የትምህርት ቁሳቁስና የምግብ ድጋፍ አድርጓል።",
      "“ፍቅር ያለ ሥራ የሞተ ነው” በሚል መሪ ቃል የተካሄደው ይህ መርሐ ግብር በየሴሚስተሩ እንደሚቀጥል ተገልጿል።",
    ],
    date: "ጥቅምት 19, 2017",
    image: IMG.candle2,
    tag: "በጎ አድራጎት",
  },
  {
    id: "lalibela",
    title: "የግቢ ጉባኤው አባላት የላሊበላ መንፈሳዊ ጉዞ አደረጉ",
    excerpt: "ከ60 በላይ አባላት በቅዱስ ላሊበላ አብያተ ክርስቲያናት ተገኝተው የጸሎትና የትምህርት ጊዜ አሳልፈዋል።",
    body: [
      "ከ60 በላይ የግቢ ጉባኤው አባላት ለአራት ቀናት በቆየው መንፈሳዊ ጉዞ በቅዱስ ላሊበላ ውቅር አብያተ ክርስቲያናት ተገኝተዋል።",
      "ተሳታፊዎቹ ስለ አብያተ ክርስቲያናቱ ታሪክና ሥነ ሕንጻ ትምህርት ያገኙ ሲሆን በቅዳሴና በማኅሌት ተሳትፈዋል።",
    ],
    date: "ኅዳር 3, 2017",
    image: IMG.lalibela,
    tag: "ጉዞ",
  },
];

export interface Announcement {
  id: string;
  title: string;
  body: string;
  date: string;
  courseId?: string;
  audience: string;
}

export const ANNOUNCEMENTS: Announcement[] = [
  {
    id: "a1",
    title: "የክፍል ቦታ ለውጥ",
    body: "የዚህ ሳምንት ጥናት በአዳራሽ 3 ፈንታ በቤተ መጻሕፍቱ የመሰብሰቢያ ክፍል ይካሄዳል።",
    date: "ጥቅምት 8, 2017",
    audience: "ሁሉም ተማሪዎች",
  },
  {
    id: "a2",
    title: "የአጋማሽ ምዘና",
    body: "የአጋማሽ ምዘና ጥቅምት 23 ይሰጣል። እስከ ክፍል 5 ያሉትን ማስታወሻዎች አንብባችሁ ተዘጋጁ።",
    date: "ጥቅምት 6, 2017",
    audience: "የኮርስ ተማሪዎች",
  },
  {
    id: "a3",
    title: "አዲስ ማስታወሻ ተጭኗል",
    body: "የሳምንቱ ማስታወሻ በፋይሎች ክፍል ውስጥ ተጭኗል። እባካችሁ ከክፍሉ በፊት አውርዳችሁ አንብቡ።",
    date: "ጥቅምት 2, 2017",
    audience: "የኮርስ ተማሪዎች",
  },
];

/* ---------- Families ---------- */

export type AncestorIcon =
  | "crown"
  | "flower"
  | "book"
  | "shield"
  | "wings"
  | "sun"
  | "scroll"
  | "music";

export interface Member {
  id: string;
  name: string;
  gender: "ወንድ" | "ሴት";
  phone: string;
  email?: string;
  department: string;
  year: string;
  joined: string;
  familyId: string;
  photo?: string;
}

export interface Family {
  id: string;
  name: string;
  ancestorId: string;
  father: string;
  mother: string;
  fatherPhoto: string;
  motherPhoto: string;
  photo: string;
  members: Member[];
}

export interface Ancestor {
  id: string;
  name: string;
  icon: AncestorIcon;
  verse: string;
  saints: string[];
}

export const ANCESTORS: Ancestor[] = [
  {
    id: "negestat",
    name: "ቤተ ነገስታት",
    icon: "crown",
    verse: "ቅዱሳን ነገሥታት",
    saints: [
      "ቅዱስ ላሊበላ",
      "አፄ ካሌብ",
      "ቅዱስ ገብረ መስቀል",
      "አብርሃ ወአጽብሐ",
      "ቅዱስ ይምርሐነ ክርስቶስ",
      "ቅዱስ ነአኲቶ ለአብ",
      "አፄ ዘርዐ ያዕቆብ",
      "ቅዱስ ሐርቤ",
    ],
  },
  {
    id: "anst",
    name: "ቤተ ቅዱሳን አንስት",
    icon: "flower",
    verse: "ቅዱሳት አንስት",
    saints: [
      "ቅድስት ማርያም መግደላዊት",
      "ቅድስት አርሴማ",
      "ቅድስት ክርስቶስ ሠምራ",
      "ቅድስት ወለተ ጴጥሮስ",
      "ቅድስት ሐና",
      "ቅድስት ኤልሳቤጥ",
      "ቅድስት ሶፍያ",
      "ቅድስት ፌብሮንያ",
    ],
  },
  {
    id: "hawaryat",
    name: "ቤተ ሐዋርያት",
    icon: "book",
    verse: "ቅዱሳን ሐዋርያት",
    saints: [
      "ቅዱስ ጴጥሮስ",
      "ቅዱስ ጳውሎስ",
      "ቅዱስ ዮሐንስ",
      "ቅዱስ እንድርያስ",
      "ቅዱስ ያዕቆብ",
      "ቅዱስ ፊልጶስ",
      "ቅዱስ ቶማስ",
      "ቅዱስ ማቴዎስ",
    ],
  },
  {
    id: "semaetat",
    name: "ቤተ ሰማዕታት",
    icon: "shield",
    verse: "ቅዱሳን ሰማዕታት",
    saints: [
      "ቅዱስ ጊዮርጊስ",
      "ቅዱስ እስጢፋኖስ",
      "ቅዱስ መርቆሬዎስ",
      "ቅዱስ ቂርቆስ",
      "ቅዱስ ፋሲለደስ",
      "ቅዱስ ቴዎድሮስ",
      "ቅዱስ ፊቅጦር",
      "ቅዱስ ገላውዴዎስ",
    ],
  },
  {
    id: "melaekt",
    name: "ቤተ መላዕክት",
    icon: "wings",
    verse: "ቅዱሳን መላዕክት",
    saints: [
      "ቅዱስ ሚካኤል",
      "ቅዱስ ገብርኤል",
      "ቅዱስ ሩፋኤል",
      "ቅዱስ ዑራኤል",
      "ቅዱስ ፋኑኤል",
      "ቅዱስ ራጉኤል",
      "ቅዱስ ሳቁኤል",
      "ቅዱስ ሱርያል",
    ],
  },
  {
    id: "tsadkan",
    name: "ቤተ ጻድቃን",
    icon: "sun",
    verse: "ቅዱሳን ጻድቃን",
    saints: [
      "አቡነ ተክለ ሃይማኖት",
      "አቡነ ገብረ መንፈስ ቅዱስ",
      "አቡነ አረጋዊ",
      "አቡነ ሳሙኤል",
      "አቡነ ዜና ማርቆስ",
      "አቡነ ኢየሱስ ሞዓ",
      "አቡነ ፊልጶስ",
      "አቡነ መድኃኒነ እግዚእ",
    ],
  },
  {
    id: "nebiyat",
    name: "ቤተ ነቢያት",
    icon: "scroll",
    verse: "ቅዱሳን ነቢያት",
    saints: [
      "ቅዱስ ኤልያስ",
      "ቅዱስ ሙሴ",
      "ቅዱስ ኢሳይያስ",
      "ቅዱስ ዳንኤል",
      "ቅዱስ ዳዊት",
      "ቅዱስ ኤርምያስ",
      "ቅዱስ ሕዝቅኤል",
      "ቅዱስ ሳሙኤል",
    ],
  },
  {
    id: "likawnt",
    name: "ቤተ ሊቃውንት",
    icon: "music",
    verse: "ቅዱሳን ሊቃውንት",
    saints: [
      "ቅዱስ ያሬድ",
      "ቅዱስ አትናቴዎስ",
      "ቅዱስ ቄርሎስ",
      "ቅዱስ ባስልዮስ",
      "ቅዱስ ዮሐንስ አፈወርቅ",
      "ቅዱስ ጎርጎርዮስ",
      "ቅዱስ ኤፍሬም",
      "ቅዱስ ዲዮስቆሮስ",
    ],
  },
];

const MALE = [
  "አቤል",
  "ዮናስ",
  "ሚኪያስ",
  "ናትናኤል",
  "ኤርሚያስ",
  "ዳዊት",
  "ሳሙኤል",
  "ብሩክ",
  "ቢኒያም",
  "ዮሴፍ",
  "ኪሩቤል",
  "ሄኖክ",
  "ፍቅረ ማርያም",
  "አማኑኤል",
  "ይስሐቅ",
  "ቃለ አብ",
  "ገብረ ሥላሴ",
  "ሰሎሞን",
];
const FEMALE = [
  "ሜሮን",
  "ቤተልሔም",
  "ሩት",
  "ሔራን",
  "ማህሌት",
  "ትዕግሥት",
  "ሊድያ",
  "ፀጋ",
  "ብሌን",
  "ኤደን",
  "ሣራ",
  "ቅድስት",
  "ፋሲካ",
  "ሐና",
  "ምሕረት",
  "ሰላማዊት",
  "ዮርዳኖስ",
  "ኪዳነ ምሕረት",
];
const LAST = [
  "ተስፋዬ",
  "ገብረ ሚካኤል",
  "ወልደ ማርያም",
  "አለሙ",
  "በቀለ",
  "ታደሰ",
  "ኃይሉ",
  "ደስታ",
  "መኮንን",
  "ጌታቸው",
  "ሙሉጌታ",
  "አበበ",
  "ከበደ",
  "ተሾመ",
  "ብርሃኑ",
  "ሽፈራው",
];
export const DEPARTMENTS = [
  "ሶፍትዌር ምህንድስና",
  "ኤሌክትሪካል ምህንድስና",
  "ሲቪል ምህንድስና",
  "ሜካኒካል ምህንድስና",
  "ኮምፒውተር ሳይንስ",
  "ኬሚካል ምህንድስና",
  "አርክቴክቸር",
  "የውሃ ሀብት ምህንድስና",
];
export const YEARS = ["1ኛ ዓመት", "2ኛ ዓመት", "3ኛ ዓመት", "4ኛ ዓመት", "5ኛ ዓመት"];
const MONTHS = ["መስከረም", "ጥቅምት", "ኅዳር", "ታኅሣሥ", "ጥር", "የካቲት", "መጋቢት", "ሚያዝያ", "ግንቦት", "ሰኔ"];
const FAMILY_PHOTOS = [
  IMG.campus,
  IMG.whiteClothes,
  IMG.students,
  IMG.goldChurch,
  IMG.whiteChurch,
  IMG.lalibela,
  IMG.candle,
  IMG.dome,
];

function rng(seed: number) {
  let s = seed;
  return () => {
    s = (s * 9301 + 49297) % 233280;
    return s / 233280;
  };
}
const pick = <T>(arr: T[], r: () => number) => arr[Math.floor(r() * arr.length)];

function buildFamilies(): Family[] {
  const fams: Family[] = [];
  ANCESTORS.forEach((a, ai) => {
    a.saints.forEach((saint, fi) => {
      const r = rng(ai * 100 + fi * 7 + 13);
      const id = `${a.id}-${fi}`;
      const count = 8 + Math.floor(r() * 8);
      const members: Member[] = Array.from({ length: count }, (_, mi) => {
        const female = r() > 0.5;
        const name = `${pick(female ? FEMALE : MALE, r)} ${pick(LAST, r)}`;
        const yr = Math.floor(r() * 5);
        return {
          id: `${id}-m${mi}`,
          name,
          gender: female ? "ሴት" : "ወንድ",
          phone: `09${Math.floor(10 + r() * 89)} ${Math.floor(100 + r() * 899)} ${Math.floor(100 + r() * 899)}`,
          department: pick(DEPARTMENTS, r),
          year: YEARS[yr],
          joined: `${pick(MONTHS, r)} ${1 + Math.floor(r() * 28)}, ${2017 - yr}`,
          familyId: id,
        };
      });
      fams.push({
        id,
        name: `ቤተ ${saint}`,
        ancestorId: a.id,
        father: `${pick(MALE, r)} ${pick(LAST, r)}`,
        mother: `${pick(FEMALE, r)} ${pick(LAST, r)}`,
        fatherPhoto: (ai + fi) % 2 ? IMG.man1 : IMG.man2,
        motherPhoto: (ai + fi) % 2 ? IMG.woman1 : IMG.woman2,
        photo: FAMILY_PHOTOS[(ai + fi) % FAMILY_PHOTOS.length],
        members,
      });
    });
  });
  return fams;
}

export const FAMILIES: Family[] = buildFamilies();

/** The demo student belongs to ቤተ ቅዱስ ሩፋኤል under ቤተ መላዕክት. */
export const MY_FAMILY_ID = "melaekt-2";

export const CURRENT_STUDENT: Member = {
  id: "me",
  name: "ሜሮን ተስፋዬ",
  gender: "ሴት",
  phone: "0911 234 567",
  email: "meron@poly.edu.et",
  department: "ሶፍትዌር ምህንድስና",
  year: "3ኛ ዓመት",
  joined: "መስከረም 12, 2015",
  familyId: MY_FAMILY_ID,
};

// Put the demo student inside her family list
{
  const f = FAMILIES.find((x) => x.id === MY_FAMILY_ID)!;
  f.members.unshift(CURRENT_STUDENT);
}

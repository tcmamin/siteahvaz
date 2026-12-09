export type ProjectCategory = 'all' | 'platform' | 'website';

export interface ServiceItem {
  id: string;
  index: string;
  englishLabel: string;
  title: string;
  shortTitle: string;
  description: string;
  deliverables: string[];
  featured?: boolean;
  visualType: 'web' | 'seo' | 'mobile' | 'dev' | 'care';
}

export interface ProjectItem {
  id: string;
  number: string;
  title: string;
  englishBrand: string;
  category: Exclude<ProjectCategory, 'all'>;
  categoryLabel: string;
  location: string;
  year: string;
  summary: string;
  metricLabel: string;
  metricValue: string;
  url: string;
  domain: string;
  theme: 'gold' | 'emerald' | 'indigo' | 'sky';
  highlights: string[];
}

export interface MetricItem {
  id: string;
  label: string;
  value: string;
  caption: string;
  accent?: boolean;
}

export interface ProcessStep {
  number: string;
  title: string;
  description: string;
}

export interface DifferentiatorItem {
  id: string;
  title: string;
  description: string;
}

export interface TestimonialItem {
  id: string;
  quote: string;
  author: string;
  role: string;
  company: string;
  outcome: string;
}

export const STUDIO_CONTACT = {
  brandFa: 'اهواز سایت',
  brandEn: 'AHVAZSITE',
  phoneDisplay: '061-91012391',
  phoneHref: 'tel:06191012391',
  email: 'info@ahvazsite.ir',
  website: 'https://ahvazsite.ir',
  websiteDisplay: 'ahvazsite.ir',
  address: 'اهواز، کیانپارس، نبش خیابان ۱ شرقی',
  workingHours: 'شنبه تا چهارشنبه، ۹ تا ۱۷',
  foundedYear: '۱۳۹۷',
} as const;

export const NAV_LINKS = [
  { href: '/', label: 'صفحه اصلی', page: 'home' as const },
  { href: '/about', label: 'درباره ما', page: 'about' as const },
  { href: '/#services', label: 'خدمات', page: 'home' as const, hash: '#services' },
  { href: '/#works', label: 'پروژه‌ها', page: 'home' as const, hash: '#works' },
  { href: '/contact', label: 'تماس با ما', page: 'contact' as const },
] as const;

export const HERO_PILLARS = [
  {
    id: 'experience',
    title: 'از سال ۱۳۹۷ همراه برندها',
    description: 'هشت سال تجربه مستمر در طراحی و مهندسی محصولات دیجیتال برای کسب‌وکارهای پیشرو.',
  },
  {
    id: 'custom',
    title: 'طراحی اختصاصی و دقیق',
    description: 'معماری رابط کاربری بر پایه استانداردهای جهانی؛ سریع، خوانا و متمایز از قالب‌های تکراری.',
  },
  {
    id: 'reach',
    title: 'اهواز برای تمام ایران',
    description: 'دفتر مرکزی در کیانپارس اهواز با همراهی آنلاین و پایدار مشتریان در سراسر کشور.',
  },
] as const;

export const STUDIO_METRICS: MetricItem[] = [
  {
    id: 'years',
    label: 'سابقه فعالیت',
    value: '+۸',
    caption: 'سال همراهی تخصصی از ۱۳۹۷',
  },
  {
    id: 'projects',
    label: 'پروژه‌های اجرا شده',
    value: '+۱۲۰',
    caption: 'وب‌سایت، فروشگاه و سامانه اختصاصی',
    accent: true,
  },
  {
    id: 'speed',
    label: 'شاخص سرعت و پایداری',
    value: '۹۹.۹٪',
    caption: 'بهینه‌سازی عملکرد و دسترس‌پذیری',
  },
];

export const SERVICES: ServiceItem[] = [
  {
    id: 'web-design',
    index: '۰۱',
    englishLabel: 'Web Design & Platforms',
    title: 'وب‌سایت‌هایی که شخصیت دارند',
    shortTitle: 'طراحی وب‌سایت اختصاصی',
    description:
      'طراحی وب‌سایت شرکتی، فروشگاه اینترنتی و سامانه‌های اختصاصی با هویت بصری منحصربه‌فرد، تجربه کاربری شفاف و آماده رشد.',
    deliverables: ['طراحی UI/UX اختصاصی', 'معماری واکنش‌گرا در تمام نمایشگرها', 'سرعت بارگذاری استاندارد Core Web Vitals'],
    featured: true,
    visualType: 'web',
  },
  {
    id: 'seo',
    index: '۰۲',
    englishLabel: 'Search & SEO',
    title: 'دیده‌شدن در گوگل',
    shortTitle: 'سئو و بهینه‌سازی جستجو',
    description:
      'بهینه‌سازی فنی، ساختار محتوا و استراتژی کلمات کلیدی برای حضور پایدار برند شما در مسیر جستجوی مشتریان واقعی.',
    deliverables: ['سئو تکنیکال و اسکیما', 'تحلیل رقبا و کلمات کلیدی', 'گزارش‌دهی شفاف رشد ورودی ارگانیک'],
    visualType: 'seo',
  },
  {
    id: 'mobile-app',
    index: '۰۳',
    englishLabel: 'Mobile Applications',
    title: 'اپلیکیشن موبایل',
    shortTitle: 'اپلیکیشن موبایل',
    description:
      'ساخت اپلیکیشن‌های روان و سریع برای iOS و اندروید با تمرکز بر سادگی کاربری و پاسخگویی به نیازهای روزمره مشتریان.',
    deliverables: ['رابط کاربری بومی و روان', 'اتصال امن به وب‌سرویس‌ها', 'انتشار و نگهداری نسخه‌ها'],
    visualType: 'mobile',
  },
  {
    id: 'development',
    index: '۰۴',
    englishLabel: 'Custom Software',
    title: 'توسعه نرم‌افزار اختصاصی',
    shortTitle: 'توسعه نرم‌افزار و افزونه',
    description:
      'کدنویسی اختصاصی، توسعه افزونه‌های حرفه‌ای وردپرس، داشبوردهای مدیریتی و ابزارهای هوشمند برای یکپارچه‌سازی فرایندها.',
    deliverables: ['پنل‌های مدیریت اختصاصی', 'اتصال درگاه پرداخت و پیامک', 'معماری ماژولار و توسعه‌پذیر'],
    visualType: 'dev',
  },
  {
    id: 'care-speed',
    index: '۰۵',
    englishLabel: 'Care & Performance',
    title: 'پشتیبانی و سرعت',
    shortTitle: 'پشتیبانی و بهینه‌سازی سرعت',
    description:
      'پایش مداوم، افزایش سرعت بارگذاری، ارتقای امنیت و نگهداری مستمر محصولات دیجیتال برای عملکرد بی‌وقفه کسب‌وکار.',
    deliverables: ['پایش ۲۴ ساعته و بکاپ منظم', 'بهینه‌سازی سرور و کشینگ', 'پشتیبانی فنی مستقیم تیم اهواز سایت'],
    visualType: 'care',
  },
];

export const PROJECTS: ProjectItem[] = [
  {
    id: 'khalilavi-gold',
    number: '۰۱',
    title: 'خلیلاوی گلد',
    englishBrand: 'KHALILAVI GOLD',
    category: 'platform',
    categoryLabel: 'پلتفرم معاملات آنلاین طلا',
    location: 'اهواز، خوزستان',
    year: '۱۴۰۳',
    summary:
      'طراحی و پیاده‌سازی پلتفرم امن خرید و فروش آنلاین طلا با به‌روزرسانی لحظه‌ای مظنه، کیف پول اختصاصی و تجربه کاربری سریع روی موبایل.',
    metricLabel: 'سرعت ثبت سفارش آنلاین',
    metricValue: 'زیر ۱.۴ ثانیه',
    url: 'https://khalilavigold.com/',
    domain: 'khalilavigold.com',
    theme: 'gold',
    highlights: ['احراز هویت سریع کاربران', 'نمایش لحظه‌ای قیمت طلا', 'داشبورد شفاف تراکنش‌ها'],
  },
  {
    id: 'raad-academy',
    number: '۰۲',
    title: 'آکادمی عمران راد',
    englishBrand: 'RAAD CIVIL ACADEMY',
    category: 'platform',
    categoryLabel: 'پلتفرم آموزش تخصصی و فروش دوره',
    location: 'سراسر ایران',
    year: '۱۴۰۳',
    summary:
      'پلتفرم جامع آموزش مهندسی عمران با ساختار دسته‌بندی‌شده دوره‌ها، پنل دانشجویی منظم، پخش ایمن محتوا و سبد خرید بهینه.',
    metricLabel: 'افزایش نرخ تکمیل ثبت‌نام',
    metricValue: '+۶۴٪ در ۶ ماه',
    url: 'https://raadcivilacademy.ir/',
    domain: 'raadcivilacademy.ir',
    theme: 'emerald',
    highlights: ['پنل یادگیری ساختاریافته', 'اتصال مستقیم به درگاه شتاب', 'بهینه‌سازی کامل برای سئو آموزشی'],
  },
  {
    id: 'ahvaz-payamak',
    number: '۰۳',
    title: 'اهواز پیامک',
    englishBrand: 'AHVAZ PAYAMAK',
    category: 'website',
    categoryLabel: 'وب‌سایت خدمات ارتباطی و سامانه پیامک',
    location: 'اهواز، خوزستان',
    year: '۱۴۰۲',
    summary:
      'بازطراحی هویت دیجیتال و وب‌سایت معرفی تعرفه‌ها و وب‌سرویس‌های پیامکی با معماری روشن، مقایسه پلن‌ها و مسیر سریع سفارش.',
    metricLabel: 'رشد درخواست‌های سازمانی',
    metricValue: '+۸۵٪ طی ۴ ماه',
    url: 'https://ahvazpayamak.ir/',
    domain: 'ahvazpayamak.ir',
    theme: 'indigo',
    highlights: ['معرفی شفاف پلن‌ها و API', 'طراحی واکنش‌گرا و سبک', 'بهبود رتبه در کلمات کلیدی منطقه‌ای'],
  },
  {
    id: 'dr-kazemzadeh',
    number: '۰۴',
    title: 'دکتر نادر کاظم‌زاده',
    englishBrand: 'DR. NADER KAZEMZADEH',
    category: 'website',
    categoryLabel: 'وب‌سایت پزشکی و سامانه نوبت‌دهی',
    location: 'کیانپارس، اهواز',
    year: '۱۴۰۳',
    summary:
      'وب‌سایت کلینیک تخصصی دندانپزشکی با فضای بصری آرامش‌بخش، معرفی خدمات درمانی، گالری نتایج و نوبت‌دهی آنلاین بی‌دردسر.',
    metricLabel: 'کاهش تماس‌های دستی نوبت‌گیری',
    metricValue: '−۵۲٪ در ۳ ماه',
    url: 'https://drnaderkazemzadeh.ir/',
    domain: 'drnaderkazemzadeh.ir',
    theme: 'sky',
    highlights: ['نوبت‌دهی آنلاین سه‌مرحله‌ای', 'معرفی شفاف خدمات کلینیک', 'امتیاز عملکرد ۹۷ در موبایل'],
  },
];

export const DIFFERENTIATORS: DifferentiatorItem[] = [
  {
    id: 'architecture',
    title: 'دقت مهندسی در کنار ظرافت بصری',
    description:
      'هر پیکسل، فاصله و تعامل با هدف خوانایی بیشتر و تبدیل بازدیدکننده به مشتری طراحی و پیاده‌سازی می‌شود.',
  },
  {
    id: 'team',
    title: 'تیم یکپارچه طراحی، کدنویسی و سئو',
    description:
      'طراحی رابط کاربری، توسعه فنی و بهینه‌سازی موتور جستجو زیر یک سقف انجام می‌شود تا هیچ جزئیاتی از قلم نیفتد.',
  },
  {
    id: 'partnership',
    title: 'همراهی شفاف پس از تحویل پروژه',
    description:
      'تحویل وب‌سایت پایان کار ما نیست؛ با پشتیبانی مستمر، پایش سرعت و توسعه فازهای بعدی در کنار رشد برند شما می‌مانیم.',
  },
];

export const PROCESS_STEPS: ProcessStep[] = [
  {
    number: '۰۱',
    title: 'گفتگو و شناخت',
    description: 'با اهداف تجاری، مخاطبان هدف و دغدغه‌های برند شما به‌دقت آشنا می‌شویم و نقشه راه واقعی ترسیم می‌کنیم.',
  },
  {
    number: '۰۲',
    title: 'طراحی و ایده‌پردازی',
    description: 'معماری اطلاعات، وایرفریم و رابط کاربری اختصاصی را با استانداردهای روز و هویت برند شما شکل می‌دهیم.',
  },
  {
    number: '۰۳',
    title: 'توسعه و بازبینی',
    description: 'طرح تاییدشده را با کدنویسی تمیز، سریع و امن به محصولی واقعی تبدیل کرده و در تمام نمایشگرها آزمون می‌کنیم.',
  },
  {
    number: '۰۴',
    title: 'راه‌اندازی و همراهی',
    description: 'محصول را روی سرور نهایی مستقر کرده، آموزش‌های لازم را ارائه می‌دهیم و در مسیر توسعه و سئو همراهتان هستیم.',
  },
];

export const TESTIMONIALS: TestimonialItem[] = [
  {
    id: 't1',
    quote:
      'همکاری با تیم اهواز سایت مسیر فروش آنلاین ما را متحول کرد. سرعت بارگذاری و سادگی پنل کاربری باعث شد مشتریان با اطمینان کامل معاملات خود را انجام دهند.',
    author: 'مدیریت مجموعه خلیلاوی گلد',
    role: 'بنیان‌گذار پلتفرم معاملات آنلاین طلا',
    company: 'خلیلاوی گلد',
    outcome: 'راه‌اندازی پلتفرم آنلاین و ثبت سفارش زیر ۱.۴ ثانیه',
  },
  {
    id: 't2',
    quote:
      'نظم در زمان‌بندی، درک عمیق از نیازهای آموزشی و کیفیت بالای پیاده‌سازی فنی باعث شد آکادمی ما بدون دغدغه زیرساخت، روی تولید دوره‌های تخصصی تمرکز کند.',
    author: 'تیم مدیریت آکادمی عمران راد',
    role: 'پلتفرم آموزش تخصصی مهندسی',
    company: 'آکادمی عمران راد',
    outcome: 'رشد ۶۴ درصدی تکمیل ثبت‌نام دانشجویان در شش ماه',
  },
  {
    id: 't3',
    quote:
      'بیماران ما همیشه از سادگی رزرو نوبت و فضای آرام وب‌سایت تعریف می‌کنند. پشتیبانی سریع تیم اهواز سایت خیال ما را از پایداری سایت کاملاً راحت کرده است.',
    author: 'کلینیک دکتر نادر کاظم‌زاده',
    role: 'مجموعه تخصصی دندانپزشکی',
    company: 'کلینیک دکتر کاظم‌زاده',
    outcome: 'کاهش ۵۲ درصدی تماس‌های تکراری نوبت‌دهی',
  },
];

export const PARTNER_MARKS = [
  { id: 'p1', name: 'خلیلاوی گلد', sub: 'KHALILAVI' },
  { id: 'p2', name: 'آکادمی عمران راد', sub: 'RAAD ACADEMY' },
  { id: 'p3', name: 'اهواز پیامک', sub: 'AHVAZ SMS' },
  { id: 'p4', name: 'کلینیک کاظم‌زاده', sub: 'DENTAL CARE' },
  { id: 'p5', name: 'استودیو اهواز سایت', sub: 'SINCE 1397' },
] as const;

import { useEffect, useState, type MouseEvent } from 'react';
import {
  ArrowUpLeft,
  Code2,
  Compass,
  Gauge,
  Globe,
  Layers,
  Search,
  ShoppingBag,
  Smartphone,
  Sparkles,
  TrendingUp,
} from 'lucide-react';
import { HERO_PILLARS } from '../data/studioData';

interface HeroSectionProps {
  onOpenConsult: () => void;
}

type HeroShowcaseMode = 'web' | 'shop' | 'mobile' | 'seo';

interface HeroModeConfig {
  id: HeroShowcaseMode;
  label: string;
  domain: string;
  title: string;
  subtitle: string;
  metricValue: string;
  metricLabel: string;
  floatingTitle: string;
  floatingValue: string;
}

const HERO_MODES: HeroModeConfig[] = [
  {
    id: 'web',
    label: 'طراحی وب',
    domain: 'ahvazsite.ir/studio',
    title: 'رابط کاربری اختصاصی و سریع',
    subtitle: 'معماری تمیز با فونت ایران‌سنس و انطباق کامل در دسکتاپ و موبایل',
    metricValue: '۹۸/۱۰۰',
    metricLabel: 'امتیاز سرعت گوگل',
    floatingTitle: 'سیستم طراحی',
    floatingValue: 'UI / UX اختصاصی',
  },
  {
    id: 'shop',
    label: 'فروشگاه آنلاین',
    domain: 'khalilavigold.com',
    title: 'تجربه خرید روان و مطمئن',
    subtitle: 'تسویه سریع، اتصال مستقیم به درگاه بانکی و داشبورد مدیریت سفارش',
    metricValue: 'زیر ۱.۴ ثانیه',
    metricLabel: 'سرعت ثبت سفارش',
    floatingTitle: 'نرخ تبدیل خرید',
    floatingValue: '+۶۴٪ رشد فروش',
  },
  {
    id: 'mobile',
    label: 'اپلیکیشن موبایل',
    domain: 'app.ahvazsite.ir',
    title: 'نرم‌افزار روان iOS و اندروید',
    subtitle: 'انیمیشن‌های ۶۰ فریم، رابط بومی و اتصال لحظه‌ای به وب‌سرویس‌ها',
    metricValue: '۶۰ فریم',
    metricLabel: 'نرمی پیمایش و تعامل',
    floatingTitle: 'تجربه موبایل',
    floatingValue: 'iOS و Android',
  },
  {
    id: 'seo',
    label: 'سئو و رشد',
    domain: 'google.com/search',
    title: 'جایگاه پایدار در صفحه اول گوگل',
    subtitle: 'ساختار فنی استاندارد، اسکیما و بهینه‌سازی هدفمند برای جذب مشتری',
    metricValue: '+۱۸۴٪',
    metricLabel: 'رشد ورودی ارگانیک',
    floatingTitle: 'رتبه جستجو',
    floatingValue: 'صفحه اول گوگل',
  },
];

const MODE_ICONS = {
  web: Globe,
  shop: ShoppingBag,
  mobile: Smartphone,
  seo: Search,
} as const;

const PILLAR_ICONS = {
  experience: Sparkles,
  custom: Layers,
  reach: Compass,
} as const;

function HeroInteractiveCanvas({ mode }: { mode: HeroModeConfig }) {
  return (
    <div className="relative mx-auto w-full max-w-[560px] pb-8 pt-6">
      {/* Subtle Apple Keynote Ambient Backlight */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -inset-4 rounded-[36px] bg-gradient-to-tr from-[#0071E3]/25 via-[#60A5FA]/10 to-transparent blur-2xl"
      />

      {/* Main macOS Studio Window */}
      <div
        data-testid="hero-live-stage"
        className="relative overflow-hidden rounded-[26px] border border-white/20 bg-[#101318]/90 p-4 shadow-[0_30px_90px_rgba(0,0,0,0.58)] backdrop-blur-2xl sm:p-5"
      >
        {/* Authentic macOS Chrome Bar (LTR so traffic lights sit red-yellow-green on left) */}
        <div
          dir="ltr"
          className="flex items-center justify-between border-b border-white/10 pb-3"
        >
          <div className="flex items-center gap-1.5" aria-hidden="true">
            <span className="h-2.5 w-2.5 rounded-full bg-[#FF5F57]" />
            <span className="h-2.5 w-2.5 rounded-full bg-[#FEBC2E]" />
            <span className="h-2.5 w-2.5 rounded-full bg-[#28C840]" />
          </div>

          <div className="rounded-lg border border-white/10 bg-white/[0.06] px-3.5 py-1 text-[11px] font-medium text-white/80">
            {mode.domain}
          </div>

          <div className="w-10" aria-hidden="true" />
        </div>

        {/* Dynamic Live Preview Body */}
        <div className="mt-4 rounded-[18px] border border-white/10 bg-gradient-to-br from-white/[0.07] via-[#151922]/85 to-[#0B0E14]/95 p-5 pb-6">
          <div className="flex items-start justify-between gap-4">
            <div>
              <p className="text-[11px] font-medium text-[#60A5FA]">
                پیش‌نمایش زنده · {mode.label}
              </p>
              <h2 className="mt-1.5 text-[18px] font-bold leading-[1.45] text-white sm:text-[20px]">
                {mode.title}
              </h2>
              <p className="mt-1.5 text-[12px] leading-[1.8] text-white/70">
                {mode.subtitle}
              </p>
            </div>
          </div>

          {/* Domain-specific Interactive Visual Modules */}
          <div className="mt-5">
            {mode.id === 'web' && (
              <div className="grid grid-cols-12 gap-3">
                <div className="col-span-7 rounded-2xl border border-white/10 bg-black/35 p-3.5">
                  <div className="flex items-center justify-between text-[10px] text-white/60">
                    <span>معماری صفحه اصلی</span>
                    <span dir="ltr">1440px Grid</span>
                  </div>
                  <div className="mt-3 space-y-2">
                    <div className="h-2.5 w-3/4 rounded-full bg-white/85" />
                    <div className="h-2 w-1/2 rounded-full bg-white/30" />
                  </div>
                  <div className="mt-3.5 grid grid-cols-2 gap-2">
                    <div className="rounded-xl bg-[#0071E3] px-2.5 py-2 text-center text-[11px] font-bold text-white">
                      شروع پروژه
                    </div>
                    <div className="rounded-xl border border-white/15 bg-white/[0.05] px-2.5 py-2 text-center text-[11px] text-white/80">
                      نمونه‌کارها
                    </div>
                  </div>
                </div>

                <div className="col-span-5 flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0071E3]/15 p-3.5">
                  <div className="flex items-center justify-between text-[10px] text-[#93C5FD]">
                    <span>کد تمیز</span>
                    <Code2 className="h-3.5 w-3.5" aria-hidden="true" />
                  </div>
                  <div dir="ltr" className="mt-2 space-y-1 font-mono text-[10px] text-white/85">
                    <div>layout: &quot;apple&quot;</div>
                    <div>font: &quot;IRANSans&quot;</div>
                    <div className="text-[#60A5FA]">lcp: &quot;0.8s&quot;</div>
                  </div>
                </div>
              </div>
            )}

            {mode.id === 'shop' && (
              <div className="grid grid-cols-12 gap-3">
                <div className="col-span-7 rounded-2xl border border-amber-300/20 bg-gradient-to-br from-[#2B2314]/80 to-[#14110B]/90 p-3.5">
                  <div className="flex items-center justify-between text-[10px] text-amber-200/90">
                    <span>پلتفرم معاملاتی و فروشگاهی</span>
                    <span>تسویه آنی</span>
                  </div>
                  <div className="mt-2.5 text-[14px] font-bold text-white">
                    خلیلاوی گلد · سفارش آنلاین
                  </div>
                  <div className="mt-3 flex items-center justify-between rounded-xl bg-white/[0.08] px-3 py-2 text-[11px]">
                    <span className="text-white/75">درگاه بانکی امن</span>
                    <span className="font-bold text-amber-300">متصل و فعال</span>
                  </div>
                </div>

                <div className="col-span-5 flex flex-col justify-between rounded-2xl border border-white/10 bg-white/[0.05] p-3.5">
                  <span className="text-[10px] text-white/60">تکمیل سبد خرید</span>
                  <div className="tabular-persian mt-2 text-[22px] font-bold text-white">
                    +۶۴٪
                  </div>
                  <div className="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                    <div className="h-full w-4/5 rounded-full bg-[#0071E3]" />
                  </div>
                </div>
              </div>
            )}

            {mode.id === 'mobile' && (
              <div className="grid grid-cols-12 items-center gap-3">
                <div className="col-span-5 rounded-[20px] border border-white/15 bg-black/60 p-3">
                  <div className="mx-auto mb-2.5 h-1 w-10 rounded-full bg-white/25" />
                  <div className="rounded-xl bg-gradient-to-br from-[#0071E3] to-[#2563EB] p-2.5 text-white">
                    <div className="text-[10px] text-white/80">اپلیکیشن بومی</div>
                    <div className="mt-1 text-[12px] font-bold">داشبورد مشتری</div>
                  </div>
                  <div className="mt-2 grid grid-cols-2 gap-1.5">
                    <div className="h-7 rounded-lg bg-white/10" />
                    <div className="h-7 rounded-lg bg-white/10" />
                  </div>
                </div>

                <div className="col-span-7 space-y-2">
                  <div className="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.05] px-3.5 py-2.5 text-[12px]">
                    <span className="text-white/85">سازگاری iOS و اندروید</span>
                    <span className="font-bold text-[#60A5FA]">۱۰۰٪</span>
                  </div>
                  <div className="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.05] px-3.5 py-2.5 text-[12px]">
                    <span className="text-white/85">نرخ پیمایش رابط کاربری</span>
                    <span className="tabular-persian font-bold text-white">۶۰fps</span>
                  </div>
                </div>
              </div>
            )}

            {mode.id === 'seo' && (
              <div className="grid grid-cols-12 items-end gap-3">
                <div className="col-span-7 rounded-2xl border border-white/10 bg-white/[0.06] p-3.5">
                  <div className="flex items-center gap-2 text-[10px] text-[#60A5FA]">
                    <Search className="h-3 w-3" aria-hidden="true" />
                    <span>نتیجه اول جستجو</span>
                  </div>
                  <div className="mt-2 text-[13px] font-bold text-white">
                    طراحی سایت اختصاصی در اهواز — اهواز سایت
                  </div>
                  <p className="mt-1 text-[11px] text-white/65">
                    ساختار اسکیما، سرعت بالا و سئو تکنیکال استاندارد
                  </p>
                </div>

                <div className="col-span-5 rounded-2xl border border-white/10 bg-black/35 p-3.5">
                  <div className="flex items-center justify-between text-[10px] text-white/60">
                    <span>رشد ورودی</span>
                    <TrendingUp className="h-3.5 w-3.5 text-[#60A5FA]" aria-hidden="true" />
                  </div>
                  <div dir="ltr" className="mt-3 flex h-12 items-end gap-1.5">
                    <div className="h-4 flex-1 rounded-t bg-white/20" />
                    <div className="h-6 flex-1 rounded-t bg-white/30" />
                    <div className="h-8 flex-1 rounded-t bg-[#0071E3]/70" />
                    <div className="h-12 flex-1 rounded-t bg-[#0071E3]" />
                  </div>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Floating Apple Glass Micro-Card 1: Performance Gauge (Bottom-Left, Clear of Inner Content) */}
      <div className="animate-hero-float mt-3 flex items-center justify-between gap-3 rounded-2xl border border-white/20 bg-[#141821]/95 px-4 py-2.5 shadow-[0_18px_40px_rgba(0,0,0,0.45)] backdrop-blur-xl sm:absolute sm:bottom-0 sm:-left-3 sm:z-10 sm:mt-0 sm:w-auto">
        <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#0071E3]/25 text-[#60A5FA]">
          <Gauge className="h-4 w-4" aria-hidden="true" />
        </div>
        <div>
          <div className="tabular-persian text-[15px] font-bold leading-none text-white">
            {mode.metricValue}
          </div>
          <div className="mt-1 text-[11px] text-white/70">{mode.metricLabel}</div>
        </div>
      </div>

      {/* Floating Apple Glass Micro-Card 2: Active Craft Focus (Top-Right, Clear of macOS Dots) */}
      <div className="animate-hero-float-alt hidden items-center gap-2.5 rounded-2xl border border-white/20 bg-white/95 px-3.5 py-2 text-[#1D1D1F] shadow-[0_18px_40px_rgba(0,0,0,0.35)] backdrop-blur-xl sm:absolute sm:-right-3 sm:top-0 sm:z-10 sm:flex">
        <span className="flex h-8 w-8 items-center justify-center rounded-xl bg-[#0071E3] text-white">
          <Sparkles className="h-4 w-4" aria-hidden="true" />
        </span>
        <div>
          <div className="text-[10px] font-medium text-[#6E6E73]">
            {mode.floatingTitle}
          </div>
          <div className="text-[12px] font-bold text-[#1D1D1F]">
            {mode.floatingValue}
          </div>
        </div>
      </div>
    </div>
  );
}

export function HeroSection({ onOpenConsult }: HeroSectionProps) {
  const [activeModeId, setActiveModeId] = useState<HeroShowcaseMode>('web');
  const [userInteracted, setUserInteracted] = useState(false);
  const [spotlight, setSpotlight] = useState({ x: 50, y: 35 });

  useEffect(() => {
    if (userInteracted) return;
    const timer = window.setInterval(() => {
      setActiveModeId((prev) => {
        const idx = HERO_MODES.findIndex((m) => m.id === prev);
        return HERO_MODES[(idx + 1) % HERO_MODES.length].id;
      });
    }, 4800);
    return () => window.clearInterval(timer);
  }, [userInteracted]);

  const activeMode =
    HERO_MODES.find((m) => m.id === activeModeId) ?? HERO_MODES[0];

  const handlePointerMove = (event: MouseEvent<HTMLDivElement>) => {
    const rect = event.currentTarget.getBoundingClientRect();
    const x = ((event.clientX - rect.left) / rect.width) * 100;
    const y = ((event.clientY - rect.top) / rect.height) * 100;
    setSpotlight({ x, y });
  };

  return (
    <section className="relative bg-white">
      {/* Full-bleed Architectural Photographic Hero Container */}
      <div
        onMouseMove={handlePointerMove}
        className="relative overflow-hidden bg-[#080B10] pb-44 pt-28 text-white sm:pb-44 sm:pt-32 lg:pb-48 lg:pt-36"
      >
        <img
          src="/src/assets/images/hero_apple_studio_1795963108860.jpg"
          alt="استودیوی طراحی و مهندسی دیجیتال اهواز سایت"
          referrerPolicy="no-referrer"
          className="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-55"
        />

        {/* Measured Contrast Scrim + Subtle Interactive Apple Studio Spotlight */}
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#070A0F]/85 via-[#090D14]/65 to-[#070A0F]/92"
        />
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 transition-opacity duration-300"
          style={{
            background: `radial-gradient(560px circle at ${spotlight.x}% ${spotlight.y}%, rgba(0, 113, 227, 0.24), transparent 68%)`,
          }}
        />
        {/* Subtle Architectural Grid Overlay */}
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 opacity-[0.14]"
          style={{
            backgroundImage:
              'linear-gradient(to left, rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.08) 1px, transparent 1px)',
            backgroundSize: '72px 72px',
          }}
        />

        <div className="relative mx-auto max-w-[1200px] px-6">
          {/* Lively 2-Column Apple Digital Studio Hero Composition */}
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
            {/* Editorial Copy + Interactive Capability Switcher (Right in RTL) */}
            <div className="lg:col-span-6">
              <p className="text-[13px] font-medium text-[#60A5FA]">
                اهواز سایت · استودیوی طراحی وب، اپلیکیشن و مهندسی دیجیتال
              </p>

              <h1 className="mt-4 text-[clamp(2.2rem,4.4vw,3.75rem)] font-bold leading-[1.28] tracking-tight text-white">
                ایده‌های بزرگ، با یک{' '}
                <span className="bg-gradient-to-l from-[#60A5FA] via-[#93C5FD] to-white bg-clip-text text-transparent">
                  کلیک
                </span>{' '}
                آغاز می‌شوند.
              </h1>

              <p className="mt-5 max-w-xl text-[15px] leading-[1.85] text-white/80 md:text-[16px]">
                ما در اهواز سایت با ترکیب طراحی مینیمال، معماری نرم‌افزاری دقیق و
                تجربه کاربری هوشمند، وب‌سایت‌ها و پلتفرم‌هایی می‌سازیم که ارزش
                ماندگار خلق می‌کنند.
              </p>

              {/* Apple Segmented Glass Control (Live Controls for the Studio Stage) */}
              <div
                role="tablist"
                aria-label="پیش‌نمایش قابلیت‌های استودیو"
                className="mt-7 grid grid-cols-2 gap-1.5 rounded-2xl border border-white/15 bg-white/[0.06] p-1.5 backdrop-blur-xl sm:inline-flex sm:flex-wrap"
              >
                {HERO_MODES.map((item) => {
                  const Icon = MODE_ICONS[item.id];
                  const active = item.id === activeMode.id;
                  return (
                    <button
                      key={item.id}
                      type="button"
                      role="tab"
                      aria-selected={active}
                      onClick={() => {
                        setUserInteracted(true);
                        setActiveModeId(item.id);
                      }}
                      className={`inline-flex min-h-[38px] cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-xl px-3.5 py-2 text-[13px] font-medium transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#60A5FA] ${
                        active
                          ? 'bg-[#0071E3] text-white shadow-[0_6px_20px_rgba(0,113,227,0.4)]'
                          : 'text-white/75 hover:bg-white/[0.08] hover:text-white'
                      }`}
                    >
                      <Icon className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                      <span>{item.label}</span>
                    </button>
                  );
                })}
              </div>

              {/* Spaciaz Hairline + Primary Pill Arrow CTA Row */}
              <div className="mt-8 flex flex-wrap items-center gap-3.5 border-t border-white/15 pt-7">
                <a
                  href="#services"
                  className="group inline-flex min-h-[50px] shrink-0 items-center gap-3 whitespace-nowrap rounded-full bg-white py-1.5 pl-1.5 pr-6 text-[14px] font-bold text-[#1D1D1F] shadow-[0_12px_32px_rgba(0,0,0,0.28)] transition-all duration-200 hover:bg-[#F5F5F7] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                  <span>مشاهده خدمات</span>
                  <span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#0071E3] text-white transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5">
                    <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
                  </span>
                </a>

                <button
                  type="button"
                  onClick={onOpenConsult}
                  className="inline-flex min-h-[50px] shrink-0 cursor-pointer items-center justify-center whitespace-nowrap rounded-full border border-white/25 bg-white/[0.06] px-6 py-2.5 text-[14px] font-medium text-white backdrop-blur-md transition-colors duration-200 hover:border-white/45 hover:bg-white/[0.12]"
                >
                  درخواست مشاوره
                </button>
              </div>
            </div>

            {/* Interactive Apple Digital Studio Showcase (Left in RTL) */}
            <div className="lg:col-span-6">
              <HeroInteractiveCanvas mode={activeMode} />
            </div>
          </div>
        </div>

        {/* Bottom Curved White Transition Arch (Preserved Spaciaz Cutout) */}
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-x-0 bottom-0 h-20 rounded-t-[40px] bg-white sm:h-24 sm:rounded-t-[48px]"
        />
      </div>

      {/* 3 Overlapping Translucent Glass Feature Cards Straddling the Hero Curve */}
      <div className="relative z-10 mx-auto -mt-28 max-w-[1200px] px-6 sm:-mt-36 lg:-mt-40">
        <div className="grid grid-cols-1 gap-5 md:grid-cols-3">
          {HERO_PILLARS.map((pillar) => {
            const Icon = PILLAR_ICONS[pillar.id];
            return (
              <div
                key={pillar.id}
                className="group flex flex-col justify-between rounded-[26px] border border-white/15 bg-[#121418]/85 p-7 text-white shadow-[0_24px_60px_rgba(0,0,0,0.18)] backdrop-blur-2xl transition-all duration-200 hover:-translate-y-1 hover:border-[#60A5FA]/40"
              >
                <div className="flex items-center justify-between border-b border-white/15 pb-5">
                  <div className="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#0071E3]/20 text-[#60A5FA] transition-colors duration-200 group-hover:bg-[#0071E3] group-hover:text-white">
                    <Icon className="h-5 w-5" aria-hidden="true" />
                  </div>
                </div>

                <div className="mt-5">
                  <h2 className="text-[18px] font-bold text-white">
                    {pillar.title}
                  </h2>
                  <p className="mt-2.5 text-[13px] leading-[1.85] text-white/75">
                    {pillar.description}
                  </p>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
}

import { ArrowUpLeft, Award, Layers, ShieldCheck } from 'lucide-react';
import { AboutMetricsSection } from './AboutMetricsSection';
import { ProcessAndValueSection } from './ProcessAndValueSection';
import { STUDIO_CONTACT } from '../data/studioData';
import type { PageId } from '../utils/pageRouter';

interface AboutPageProps {
  onNavigate: (page: PageId, hash?: string) => void;
  onOpenConsult: () => void;
}

const STUDIO_PILLARS = [
  {
    icon: Layers,
    title: 'معماری تمیز و مقیاس‌پذیر',
    description:
      'کدنویسی استاندارد، ساختار ماژولار و سرعت بارگذاری زیر ۱ ثانیه برای رشد بدون دغدغه کسب‌وکار در سال‌های آینده.',
  },
  {
    icon: Award,
    title: 'هویت بصری اختصاصی',
    description:
      'پرهیز از قالب‌های تکراری؛ طراحی رابط کاربری بر پایه تایپوگرافی دقیق ایران‌سنس، کنتراست بالا و حس برند شما.',
  },
  {
    icon: ShieldCheck,
    title: 'پشتیبانی و همراهی واقعی',
    description:
      'از نخستین جلسه شناخت در اهواز تا پایش مداوم عملکرد، امنیت و سئو پس از انتشار در کنار تیم شما می‌مانیم.',
  },
] as const;

export function AboutPage({ onNavigate, onOpenConsult }: AboutPageProps) {
  return (
    <div className="bg-white">
      {/* Editorial Dark Studio Banner with Spaciaz Bottom Arch */}
      <section className="relative overflow-hidden bg-[#080B10] pb-28 pt-32 text-white sm:pb-32 sm:pt-36">
        <img
          src="/src/assets/images/hero_apple_studio_1795963108860.jpg"
          alt="درباره استودیوی طراحی و مهندسی دیجیتال اهواز سایت"
          referrerPolicy="no-referrer"
          className="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-45"
        />
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#070A0F]/85 via-[#090D14]/70 to-[#070A0F]/95"
        />

        <div className="relative mx-auto max-w-[1200px] px-6">
          <nav aria-label="مسیر صفحه" className="flex items-center gap-2 text-[12px] text-white/70">
            <button
              type="button"
              onClick={() => onNavigate('home')}
              className="cursor-pointer transition-colors hover:text-white"
            >
              صفحه اصلی
            </button>
            <span aria-hidden="true">/</span>
            <span className="font-medium text-[#60A5FA]">درباره ما</span>
          </nav>

          <h1 className="mt-5 max-w-3xl text-[clamp(2rem,4.5vw,3.4rem)] font-bold leading-[1.3] tracking-tight text-white">
            استودیویی در قلب اهواز، برای ساخت محصولات دیجیتال در تراز جهانی
          </h1>

          <p className="mt-5 max-w-2xl text-[15px] leading-[1.85] text-white/80 sm:text-[16px]">
            از سال {STUDIO_CONTACT.foundedYear} تا امروز، بیش از ۱۲۰ وب‌سایت، فروشگاه
            اینترنتی و سامانه اختصاصی را با ترکیب ظرافت طراحی و مهندسی دقیق نرم‌افزار
            برای برندهای پیشرو در سراسر ایران طراحی و اجرا کرده‌ایم.
          </p>

          <div className="mt-8 flex flex-wrap items-center gap-3">
            <button
              type="button"
              onClick={() => onNavigate('contact')}
              className="group inline-flex min-h-[48px] cursor-pointer items-center gap-2.5 rounded-full bg-white py-2 pl-2 pr-6 text-[14px] font-bold text-[#1D1D1F] transition-all duration-200 hover:bg-[#F5F5F7]"
            >
              <span>گفتگو درباره پروژه شما</span>
              <span className="flex h-8 w-8 items-center justify-center rounded-full bg-[#1D1D1F] text-white transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5">
                <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
              </span>
            </button>

            <button
              type="button"
              onClick={() => onNavigate('home', '#works')}
              className="inline-flex min-h-[48px] cursor-pointer items-center rounded-full border border-white/25 bg-white/[0.08] px-6 text-[14px] font-medium text-white backdrop-blur-md transition-colors hover:bg-white/[0.16]"
            >
              مشاهده پروژه‌های منتخب
            </button>
          </div>
        </div>

        {/* Bottom Curved White Transition Arch */}
        <div
          aria-hidden="true"
          className="pointer-events-none absolute -bottom-px inset-x-0 overflow-hidden leading-none"
        >
          <svg
            viewBox="0 0 1440 84"
            preserveAspectRatio="none"
            className="block h-[44px] w-full sm:h-[64px]"
          >
            <path
              d="M0,18 Q720,96 1440,18 L1440,84 L0,84 Z"
              fill="#FFFFFF"
            />
          </svg>
        </div>
      </section>

      {/* Core Vision, Mission & Studio Metrics */}
      <AboutMetricsSection />

      {/* Studio Standards Bento */}
      <section className="bg-[#F5F5F7] py-16 md:py-24">
        <div className="mx-auto max-w-[1200px] px-6">
          <div className="max-w-2xl">
            <p className="text-[12px] font-medium text-[#0071E3]">اصول کاری ما</p>
            <h2 className="mt-2 text-[clamp(1.6rem,3vw,2.4rem)] font-bold leading-[1.35] text-[#1D1D1F]">
              چرا برندها ساخت محصول دیجیتال خود را به اهواز سایت می‌سپارند؟
            </h2>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            {STUDIO_PILLARS.map((pillar) => {
              const Icon = pillar.icon;
              return (
                <div
                  key={pillar.title}
                  className="rounded-[24px] border border-black/[0.06] bg-white p-7 shadow-[0_12px_34px_rgba(0,0,0,0.04)]"
                >
                  <div className="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#0071E3]/10 text-[#0071E3]">
                    <Icon className="h-5 w-5" aria-hidden="true" />
                  </div>
                  <h3 className="mt-5 text-[18px] font-bold text-[#1D1D1F]">
                    {pillar.title}
                  </h3>
                  <p className="mt-2.5 text-[14px] leading-[1.85] text-[#6E6E73]">
                    {pillar.description}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* Differentiators & 4-Step Process */}
      <ProcessAndValueSection />

      {/* Final Inline CTA */}
      <section className="bg-white pb-20 pt-4">
        <div className="mx-auto max-w-[1200px] px-6">
          <div className="flex flex-col items-start justify-between gap-6 rounded-[28px] bg-[#1D1D1F] p-8 text-white sm:flex-row sm:items-center sm:p-12">
            <div>
              <h2 className="text-[22px] font-bold sm:text-[26px]">
                آماده ساخت نسخه حرفه‌ای برند خود هستید؟
              </h2>
              <p className="mt-2 text-[14px] text-white/75">
                در یک جلسه مشاوره رایگان، ساختار، زمان‌بندی و برآورد دقیق پروژه شما
                را بررسی می‌کنیم.
              </p>
            </div>
            <button
              type="button"
              onClick={onOpenConsult}
              className="inline-flex min-h-[48px] shrink-0 cursor-pointer items-center gap-2 rounded-full bg-[#0071E3] px-7 text-[14px] font-bold text-white transition-colors hover:bg-[#0077ED]"
            >
              <span>درخواست مشاوره رایگان</span>
              <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
            </button>
          </div>
        </div>
      </section>
    </div>
  );
}

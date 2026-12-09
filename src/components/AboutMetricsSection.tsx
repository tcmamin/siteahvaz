import { Compass, Target } from 'lucide-react';
import { STUDIO_METRICS } from '../data/studioData';

export function AboutMetricsSection() {
  return (
    <section id="about" className="bg-white pb-20 pt-16 md:pb-28 md:pt-24">
      <div className="mx-auto max-w-[1200px] px-6">
        {/* Top Row: Kicker + Massive Editorial Headline + Vision & Mission */}
        <div className="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
          <div className="lg:col-span-3">
            <p className="text-[13px] font-medium text-[#0071E3]">
              درباره اهواز سایت
            </p>
          </div>

          <div className="lg:col-span-9">
            <h2 className="text-[clamp(1.85rem,3.8vw,3.1rem)] font-bold leading-[1.35] tracking-tight text-[#1D1D1F]">
              طراحی و مهندسی محصول دیجیتال، با استاندارد جهانی و درک واقعی از بازار ایران
            </h2>

            <div className="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2">
              <div>
                <div className="flex items-center gap-2.5 text-[16px] font-bold text-[#1D1D1F]">
                  <Compass className="h-5 w-5 text-[#0071E3]" aria-hidden="true" />
                  <h3>چشم‌انداز ما</h3>
                </div>
                <p className="mt-3 text-[14px] leading-[1.85] text-[#6E6E73]">
                  ساخت محصولات وب و موبایلی که از نظر ظرافت تایپوگرافی، سرعت اجرا و
                  سادگی استفاده، هم‌تراز بهترین استودیوهای طراحی دنیا باشند.
                </p>
              </div>

              <div>
                <div className="flex items-center gap-2.5 text-[16px] font-bold text-[#1D1D1F]">
                  <Target className="h-5 w-5 text-[#0071E3]" aria-hidden="true" />
                  <h3>ماموریت ما</h3>
                </div>
                <p className="mt-3 text-[14px] leading-[1.85] text-[#6E6E73]">
                  تبدیل ایده‌های کسب‌وکارهای بلندپرواز در اهواز و سراسر ایران به
                  وب‌سایت‌ها و پلتفرم‌های قابل اتکا، بهینه برای گوگل و سودآور.
                </p>
              </div>
            </div>
          </div>
        </div>

        {/* Bottom Row: Exact Spaciaz 12-Col Bento (6-col Tall Studio Photo + 6-col 2x2 KPI & Craft Photo) */}
        <div className="mt-14 grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-stretch">
          {/* Tall Full-Height Architectural Studio Photo */}
          <div className="relative min-h-[380px] overflow-hidden rounded-[28px] bg-[#1D1D1F] lg:col-span-6 lg:min-h-[500px]">
            <img
              src="/src/assets/images/about_studio_tall_1795963109103.jpg"
              alt="فضای معماری مدرن استودیوی طراحی اهواز سایت"
              referrerPolicy="no-referrer"
              className="h-full w-full object-cover object-center"
            />
          </div>

          {/* 2x2 Bento Grid: 3 Spacious Light Gray KPI Cards + 1 Studio Craft Photo */}
          <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-6">
            {STUDIO_METRICS.map((metric) => (
              <div
                key={metric.id}
                className="flex min-h-[220px] flex-col justify-between rounded-[26px] bg-[#F5F5F7] p-7"
              >
                <div className="border-b border-black/[0.08] pb-3.5 text-[12px] font-medium text-[#6E6E73]">
                  {metric.label}
                </div>

                <div className="mt-8">
                  <div className="tabular-persian text-[44px] font-bold leading-none tracking-tight text-[#1D1D1F] sm:text-[50px]">
                    {metric.value.replace('+', '')}
                    {metric.value.includes('+') && (
                      <span className="text-[#0071E3]">+</span>
                    )}
                  </div>
                  <p className="mt-3 text-[13px] text-[#6E6E73]">
                    {metric.caption}
                  </p>
                </div>
              </div>
            ))}

            {/* 4th Bento Tile: Close-up UI Craft Photography */}
            <div className="relative min-h-[220px] overflow-hidden rounded-[26px] bg-[#1D1D1F]">
              <img
                src="/src/assets/images/about_craft_detail_1795963109777.jpg"
                alt="طراحی رابط کاربری و جزئیات مهندسی در اهواز سایت"
                referrerPolicy="no-referrer"
                className="h-full w-full object-cover object-center"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

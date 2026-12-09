import { Handshake, Layers, ShieldCheck, Star } from 'lucide-react';
import { DIFFERENTIATORS, PROCESS_STEPS } from '../data/studioData';

const DIFF_ICONS = {
  architecture: Layers,
  team: ShieldCheck,
  partnership: Handshake,
} as const;

export function ProcessAndValueSection() {
  return (
    <section id="process" className="bg-white py-20 md:py-28">
      <div className="mx-auto max-w-[1200px] px-6">
        {/* Part 1: Exact Spaciaz "What makes us different" Split with Stepped Notched Photo + 4.9 Glass Box */}
        <div className="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-center">
          {/* Stepped Notched Portrait Photography + Floating 4.9 Rating Card */}
          <div className="relative lg:col-span-5">
            <div className="relative min-h-[440px] overflow-hidden rounded-[28px] bg-[#1D1D1F] sm:min-h-[520px]">
              <img
                src="/src/assets/images/diff_team_collab_1795963111195.jpg"
                alt="تیم طراحی و مهندسی اهواز سایت در حال بررسی پروژه"
                referrerPolicy="no-referrer"
                className="h-full w-full object-cover object-center"
              />

              {/* Signature Spaciaz Stepped Corner Cutout (Top-Left in RTL) */}
              <div
                aria-hidden="true"
                className="pointer-events-none absolute left-0 top-0 h-16 w-40 rounded-br-[30px] bg-white"
              />

              {/* Floating Frosted Glass 4.9 Rating Box (Anchored Bottom) */}
              <div className="absolute bottom-5 right-5 rounded-[22px] border border-white/25 bg-black/55 px-6 py-5 text-white backdrop-blur-2xl">
                <div className="tabular-persian text-[40px] font-bold leading-none text-[#60A5FA]">
                  ۴.۹
                </div>
                <div
                  className="mt-2.5 flex items-center gap-1 text-[#60A5FA]"
                  aria-label="امتیاز ۴.۹ از ۵"
                >
                  <Star className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                  <Star className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                  <Star className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                  <Star className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                  <Star className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                </div>
                <p className="mt-2 text-[12px] font-medium text-white/90">
                  +۱۲۰ کارفرمای راضی در سراسر ایران
                </p>
              </div>
            </div>
          </div>

          {/* Right Editorial Pillar List (Left in RTL) */}
          <div className="lg:col-span-7">
            <p className="text-[13px] font-medium text-[#0071E3]">
              تعهد و تفاوت ما
            </p>
            <h2 className="mt-3 text-[clamp(1.85rem,3.6vw,2.85rem)] font-bold leading-[1.35] tracking-tight text-[#1D1D1F]">
              چه چیزی اهواز سایت را متمایز می‌کند؟
            </h2>
            <p className="mt-3.5 max-w-xl text-[14px] leading-[1.85] text-[#6E6E73]">
              هدف ما فقط ساخت یک وب‌سایت زیبا نیست؛ ما محصولی مهندسی‌شده، سریع و
              ماندگار می‌سازیم که کاربر در چند ثانیه به آن اعتماد کند.
            </p>

            <div className="mt-8 divide-y divide-black/[0.08] border-t border-black/[0.08]">
              {DIFFERENTIATORS.map((item) => {
                const Icon =
                  DIFF_ICONS[item.id as keyof typeof DIFF_ICONS] ?? Layers;
                return (
                  <div
                    key={item.id}
                    className="grid grid-cols-1 gap-4 py-7 sm:grid-cols-12 sm:items-center"
                  >
                    <div className="flex items-center gap-4 sm:col-span-5">
                      <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0071E3]/10 text-[#0071E3]">
                        <Icon className="h-5 w-5" aria-hidden="true" />
                      </span>
                      <h3 className="text-[15px] font-bold leading-[1.5] text-[#1D1D1F]">
                        {item.title}
                      </h3>
                    </div>
                    <p className="text-[13px] leading-[1.85] text-[#6E6E73] sm:col-span-7">
                      {item.description}
                    </p>
                  </div>
                );
              })}
            </div>
          </div>
        </div>

        {/* Part 2: Ahvaz Site 4-Step Editorial Workflow */}
        <div className="mt-20 border-t border-black/[0.08] pt-16">
          <div className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
              <p className="text-[13px] font-medium text-[#0071E3]">
                فرایند همکاری
              </p>
              <h2 className="mt-2 text-[clamp(1.6rem,3vw,2.35rem)] font-bold leading-[1.4] tracking-tight text-[#1D1D1F]">
                از فکر تا اجرا، کنار هم.
              </h2>
            </div>
            <p className="max-w-sm text-[14px] leading-[1.8] text-[#6E6E73]">
              یک مسیر شفاف و مرحله‌بندی‌شده برای تبدیل نیاز کسب‌وکار شما به محصول
              دیجیتال ماندگار.
            </p>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            {PROCESS_STEPS.map((step) => (
              <div
                key={step.number}
                className="flex flex-col justify-between rounded-[26px] bg-[#F5F5F7] p-7"
              >
                <div>
                  <span className="tabular-persian text-[30px] font-bold leading-none text-[#0071E3]">
                    {step.number}
                  </span>
                  <h3 className="mt-4 text-[17px] font-bold text-[#1D1D1F]">
                    {step.title}
                  </h3>
                  <p className="mt-2.5 text-[13px] leading-[1.85] text-[#6E6E73]">
                    {step.description}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

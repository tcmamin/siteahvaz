import type { MouseEvent } from 'react';
import { ArrowUpLeft } from 'lucide-react';
import { NAV_LINKS, STUDIO_CONTACT } from '../data/studioData';
import type { PageId } from '../utils/pageRouter';

interface FooterProps {
  onNavigate: (page: PageId, hash?: string) => void;
  onOpenConsult: () => void;
}

export function Footer({ onNavigate, onOpenConsult }: FooterProps) {
  const handleLinkClick = (
    e: MouseEvent<HTMLAnchorElement>,
    page: PageId,
    hash?: string
  ) => {
    e.preventDefault();
    onNavigate(page, hash);
  };

  return (
    <footer className="relative overflow-hidden bg-[#0A0D12] text-white">
      {/* Full-bleed Twilight Architectural Studio Backdrop (Exact Spaciaz Footer Choreography) */}
      <img
        src="/src/assets/images/footer_twilight_studio_1795963112241.jpg"
        alt="ساختمان استودیوی طراحی در غروب"
        referrerPolicy="no-referrer"
        className="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/75 via-black/65 to-black/90"
      />

      <div className="relative mx-auto max-w-[1240px] px-4 pb-10 pt-20 sm:px-6 md:pt-28">
        {/* Centered Final CTA Block (Spaciaz "Your dream home awaits") */}
        <div className="mx-auto max-w-2xl text-center">
          <h2 className="text-[clamp(2rem,4.5vw,3.5rem)] font-bold leading-[1.3] tracking-tight text-white">
            پروژه دیجیتال شما در انتظار ساخت است
          </h2>
          <p className="mx-auto mt-4 max-w-lg text-[14px] leading-[1.85] text-white/80 sm:text-[15px]">
            چه در حال راه‌اندازی برند جدید باشید و چه قصد بازطراحی محصول فعلی را
            داشته باشید، تیم اهواز سایت آماده تبدیل ایده شما به واقعیت است.
          </p>

          <div className="mt-8 flex justify-center">
            <button
              type="button"
              onClick={onOpenConsult}
              className="group inline-flex min-h-[54px] cursor-pointer items-center gap-3 rounded-full bg-[#0071E3] py-2 pl-2 pr-7 text-[15px] font-bold text-white shadow-[0_14px_38px_rgba(0,113,227,0.38)] transition-all duration-200 hover:bg-[#0077ED] active:scale-[0.98]"
            >
              <span>شروع مشاوره رایگان</span>
              <span className="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#1D1D1F] transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5">
                <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
              </span>
            </button>
          </div>
        </div>

        {/* Floating Rounded Pure-White Footer Card (Exact Spaciaz Bottom Card) */}
        <div className="mt-16 rounded-[28px] bg-white px-7 py-10 text-[#1D1D1F] shadow-[0_28px_80px_rgba(0,0,0,0.32)] sm:px-12 sm:py-12 md:mt-20">
          <div className="grid grid-cols-1 gap-10 md:grid-cols-12">
            {/* Brand Column */}
            <div className="md:col-span-4">
              <a
                href="/"
                onClick={(e) => handleLinkClick(e, 'home')}
                className="inline-flex items-center gap-2.5 text-[19px] font-bold tracking-tight text-[#1D1D1F]"
              >
                <svg
                  viewBox="0 0 32 32"
                  fill="none"
                  aria-hidden="true"
                  className="h-8 w-8 shrink-0"
                >
                  <rect width="32" height="32" rx="9" fill="#1D1D1F" />
                  <path
                    d="M9.5 22.5L16 9.5L22.5 22.5H18.8L16 16.6L13.2 22.5H9.5Z"
                    fill="#FFFFFF"
                  />
                  <circle cx="23.5" cy="9.5" r="3" fill="#0071E3" />
                </svg>
                <span>{STUDIO_CONTACT.brandFa}</span>
              </a>

              <p className="mt-4 max-w-xs text-[13px] leading-[1.85] text-[#6E6E73]">
                استودیوی طراحی وب‌سایت، اپلیکیشن و مهندسی نرم‌افزار در اهواز برای
                کسب‌وکارهای پیشرو در سراسر ایران از سال {STUDIO_CONTACT.foundedYear}.
              </p>
            </div>

            {/* Links Column */}
            <div className="md:col-span-2">
              <h3 className="text-[13px] font-bold text-[#1D1D1F]">دسترسی سریع</h3>
              <ul className="mt-4 space-y-2.5 text-[13px] text-[#6E6E73]">
                {NAV_LINKS.map((link) => {
                  const hash = 'hash' in link ? link.hash : undefined;
                  return (
                    <li key={link.href}>
                      <a
                        href={link.href}
                        onClick={(e) => handleLinkClick(e, link.page, hash)}
                        className="transition-colors hover:text-[#0071E3]"
                      >
                        {link.label}
                      </a>
                    </li>
                  );
                })}
              </ul>
            </div>

            {/* Office Column */}
            <div className="md:col-span-3">
              <h3 className="text-[13px] font-bold text-[#1D1D1F]">دفتر مدیریت</h3>
              <p className="mt-4 text-[13px] leading-[1.85] text-[#6E6E73]">
                {STUDIO_CONTACT.address}
              </p>
              <p className="mt-2 text-[12px] text-[#86868B]">
                {STUDIO_CONTACT.workingHours}
              </p>
            </div>

            {/* Big Contact Column (Spaciaz Signature Bold Phone + Email) */}
            <div className="md:col-span-3">
              <h3 className="text-[13px] font-bold text-[#1D1D1F]">ارتباط مستقیم</h3>
              <div className="mt-4 space-y-2">
                <a
                  href={STUDIO_CONTACT.phoneHref}
                  dir="ltr"
                  className="block text-right text-[22px] font-bold tracking-tight text-[#1D1D1F] transition-colors hover:text-[#0071E3]"
                >
                  {STUDIO_CONTACT.phoneDisplay}
                </a>
                <a
                  href={`mailto:${STUDIO_CONTACT.email}`}
                  dir="ltr"
                  className="block text-right text-[15px] font-medium text-[#1D1D1F]/80 transition-colors hover:text-[#0071E3]"
                >
                  {STUDIO_CONTACT.email}
                </a>
                <a
                  href={STUDIO_CONTACT.website}
                  target="_blank"
                  rel="noopener noreferrer"
                  dir="ltr"
                  className="block pt-1 text-right text-[13px] text-[#6E6E73] transition-colors hover:text-[#1D1D1F]"
                >
                  {STUDIO_CONTACT.websiteDisplay}
                </a>
              </div>
            </div>
          </div>

          <div className="mt-10 flex flex-col justify-between gap-3 border-t border-black/[0.08] pt-6 text-[12px] text-[#86868B] sm:flex-row">
            <span>تمام حقوق برای استودیوی دیجیتال اهواز سایت محفوظ است.</span>
            <span dir="ltr">AHVAZSITE — DIGITAL DESIGN & ENGINEERING</span>
          </div>
        </div>
      </div>
    </footer>
  );
}

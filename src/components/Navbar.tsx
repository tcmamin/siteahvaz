import { useState, type MouseEvent } from 'react';
import { Menu, X } from 'lucide-react';
import { NAV_LINKS, STUDIO_CONTACT } from '../data/studioData';
import type { PageId } from '../utils/pageRouter';

interface NavbarProps {
  currentPage: PageId;
  onNavigate: (page: PageId, hash?: string) => void;
  onOpenConsult: () => void;
}

export function Navbar({
  currentPage,
  onNavigate,
  onOpenConsult,
}: NavbarProps) {
  const [mobileOpen, setMobileOpen] = useState(false);

  const handleLinkClick = (
    e: MouseEvent<HTMLAnchorElement>,
    page: PageId,
    hash?: string
  ) => {
    e.preventDefault();
    setMobileOpen(false);
    onNavigate(page, hash);
  };

  return (
    <header className="fixed inset-x-0 top-3 z-50 px-4 sm:top-4 sm:px-6">
      <div className="mx-auto flex h-14 max-w-[1320px] items-center justify-between gap-8 rounded-full border border-black/[0.06] bg-white/95 px-4 shadow-[0_10px_32px_rgba(0,0,0,0.12)] backdrop-blur-xl sm:h-[62px] sm:px-6">
        {/* Zone 1: Single-line Brand Wordmark */}
        <a
          href="/"
          onClick={(e) => handleLinkClick(e, 'home')}
          className="inline-flex shrink-0 items-center gap-2.5 whitespace-nowrap text-[17px] font-bold tracking-tight text-[#1D1D1F] transition-opacity duration-200 hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0071E3] md:border-l md:border-black/[0.08] md:pl-7"
        >
          <svg
            viewBox="0 0 32 32"
            fill="none"
            aria-hidden="true"
            className="h-7 w-7 shrink-0"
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

        {/* Zone 2: Single-line Navigation Links */}
        <nav
          aria-label="منوی اصلی"
          className="hidden items-center gap-7 md:flex"
        >
          {NAV_LINKS.map((link) => {
            const hash = 'hash' in link ? link.hash : undefined;
            const isActive = !hash && currentPage === link.page;
            return (
              <a
                key={link.href}
                href={link.href}
                aria-current={isActive ? 'page' : undefined}
                onClick={(e) => handleLinkClick(e, link.page, hash)}
                className={`shrink-0 whitespace-nowrap text-[13px] font-medium transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0071E3] ${
                  isActive
                    ? 'font-bold text-[#0071E3]'
                    : 'text-[#1D1D1F]/80 hover:text-[#0071E3]'
                }`}
              >
                {link.label}
              </a>
            );
          })}
        </nav>

        {/* Zone 3: Single Primary Action (+ Mobile Menu Toggle) */}
        <div className="flex shrink-0 items-center gap-2.5">
          <button
            type="button"
            onClick={onOpenConsult}
            className="inline-flex min-h-[38px] shrink-0 cursor-pointer items-center justify-center whitespace-nowrap rounded-full bg-[#0071E3] px-5 py-2 text-[13px] font-medium text-white transition-all duration-200 hover:bg-[#0077ED] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071E3]"
          >
            شروع همکاری
          </button>

          <button
            type="button"
            aria-label={mobileOpen ? 'بستن منو' : 'باز کردن منو'}
            aria-expanded={mobileOpen}
            onClick={() => setMobileOpen((prev) => !prev)}
            className="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-[#1D1D1F] transition-colors duration-200 hover:bg-black/[0.06] md:hidden"
          >
            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
        </div>
      </div>

      {/* Mobile Floating Drawer */}
      {mobileOpen && (
        <div className="mx-auto mt-2 max-w-[1320px] rounded-3xl border border-black/[0.08] bg-white/95 p-4 shadow-[0_20px_50px_rgba(0,0,0,0.18)] backdrop-blur-2xl md:hidden">
          <nav aria-label="منوی موبایل" className="flex flex-col gap-1">
            {NAV_LINKS.map((link) => {
              const hash = 'hash' in link ? link.hash : undefined;
              const isActive = !hash && currentPage === link.page;
              return (
                <a
                  key={link.href}
                  href={link.href}
                  aria-current={isActive ? 'page' : undefined}
                  onClick={(e) => handleLinkClick(e, link.page, hash)}
                  className={`flex min-h-[44px] items-center rounded-2xl px-4 text-[15px] font-medium transition-colors hover:bg-[#F5F5F7] ${
                    isActive ? 'bg-[#F5F5F7] font-bold text-[#0071E3]' : 'text-[#1D1D1F]'
                  }`}
                >
                  {link.label}
                </a>
              );
            })}
          </nav>
        </div>
      )}
    </header>
  );
}

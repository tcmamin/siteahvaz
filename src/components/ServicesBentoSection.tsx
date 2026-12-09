import { useState } from 'react';
import { ArrowUpLeft, Check } from 'lucide-react';
import { SERVICES, type ServiceItem } from '../data/studioData';

interface ServicesBentoSectionProps {
  onSelectServiceForInquiry: (serviceTitle: string) => void;
}

function ServiceArtwork({
  type,
  active,
}: {
  type: ServiceItem['visualType'];
  active: boolean;
}) {
  const frameStroke = active ? 'rgba(255,255,255,0.28)' : 'rgba(29,29,31,0.14)';
  const frameBg = active ? 'rgba(255,255,255,0.12)' : '#F5F5F7';
  const primary = active ? '#FFFFFF' : '#1D1D1F';
  const accent = active ? '#93C5FD' : '#0071E3';

  if (type === 'web') {
    return (
      <svg viewBox="0 0 260 150" className="h-36 w-full max-w-[260px]" aria-hidden="true">
        <g transform="rotate(-5 130 95)">
          <rect x="20" y="18" width="180" height="128" rx="16" fill={frameBg} stroke={frameStroke} strokeWidth="1.5" />
          <circle cx="38" cy="34" r="3.5" fill={frameStroke} />
          <circle cx="50" cy="34" r="3.5" fill={frameStroke} />
          <circle cx="62" cy="34" r="3.5" fill={frameStroke} />
          <rect x="34" y="50" width="152" height="18" rx="6" fill={accent} fillOpacity="0.28" />
          <rect x="34" y="78" width="66" height="52" rx="8" fill={accent} />
          <line x1="112" y1="88" x2="174" y2="88" stroke={primary} strokeWidth="3.5" strokeLinecap="round" />
          <line x1="112" y1="102" x2="162" y2="102" stroke={frameStroke} strokeWidth="3.5" strokeLinecap="round" />
          <line x1="112" y1="116" x2="146" y2="116" stroke={frameStroke} strokeWidth="3.5" strokeLinecap="round" />
        </g>
        <rect x="174" y="42" width="66" height="106" rx="14" fill={active ? '#004E9E' : '#FFFFFF'} stroke={frameStroke} strokeWidth="1.5" />
        <rect x="184" y="56" width="46" height="28" rx="6" fill={accent} />
        <line x1="186" y1="98" x2="224" y2="98" stroke={primary} strokeWidth="3" strokeLinecap="round" />
        <line x1="186" y1="112" x2="214" y2="112" stroke={frameStroke} strokeWidth="3" strokeLinecap="round" />
      </svg>
    );
  }

  if (type === 'seo') {
    return (
      <svg viewBox="0 0 240 140" className="h-36 w-full max-w-[240px]" aria-hidden="true">
        <rect x="28" y="84" width="32" height="54" rx="8" fill={frameStroke} />
        <rect x="74" y="60" width="32" height="78" rx="8" fill={accent} fillOpacity="0.55" />
        <rect x="120" y="34" width="32" height="104" rx="8" fill={accent} />
        <rect x="166" y="16" width="32" height="122" rx="8" fill={primary} fillOpacity={active ? '0.92' : '0.88'} />
        <path
          d="M28 70L88 44L136 48L192 14"
          fill="none"
          stroke={primary}
          strokeWidth="3"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
        <circle cx="192" cy="14" r="5" fill={accent} />
      </svg>
    );
  }

  if (type === 'mobile') {
    return (
      <svg viewBox="0 0 240 140" className="h-36 w-full max-w-[240px]" aria-hidden="true">
        <g transform="rotate(-7 120 80)">
          <rect x="68" y="12" width="104" height="134" rx="22" fill={frameBg} stroke={frameStroke} strokeWidth="1.5" />
          <rect x="104" y="22" width="32" height="4.5" rx="2.25" fill={frameStroke} />
          <rect x="82" y="38" width="76" height="38" rx="10" fill={accent} />
          <rect x="82" y="86" width="34" height="38" rx="8" fill={frameStroke} />
          <rect x="124" y="86" width="34" height="38" rx="8" fill={accent} fillOpacity="0.35" />
        </g>
      </svg>
    );
  }

  if (type === 'dev') {
    return (
      <svg viewBox="0 0 280 140" className="h-36 w-full max-w-[280px]" aria-hidden="true">
        <rect x="20" y="18" width="240" height="118" rx="18" fill={frameBg} stroke={frameStroke} strokeWidth="1.5" />
        <path
          d="M102 58L74 78L102 98M178 58L206 78L178 98M152 46L128 110"
          fill="none"
          stroke={accent}
          strokeWidth="4.5"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
      </svg>
    );
  }

  return (
    <svg viewBox="0 0 280 140" className="h-36 w-full max-w-[280px]" aria-hidden="true">
      <path
        d="M64 118A76 76 0 0 1 216 118"
        fill="none"
        stroke={frameStroke}
        strokeWidth="12"
        strokeLinecap="round"
      />
      <path
        d="M64 118A76 76 0 0 1 196 66"
        fill="none"
        stroke={accent}
        strokeWidth="12"
        strokeLinecap="round"
      />
      <line x1="140" y1="118" x2="184" y2="70" stroke={primary} strokeWidth="5" strokeLinecap="round" />
      <circle cx="140" cy="118" r="8" fill={primary} />
    </svg>
  );
}

export function ServicesBentoSection({
  onSelectServiceForInquiry,
}: ServicesBentoSectionProps) {
  // Default to center card on Row 1 (index 1) echoing Spaciaz's signature highlighted middle service card
  const [selectedId, setSelectedId] = useState<string>(SERVICES[1].id);
  const activeService =
    SERVICES.find((service) => service.id === selectedId) ?? SERVICES[0];

  return (
    <section id="services" className="relative overflow-hidden bg-[#F5F5F7] py-20 md:py-28">
      <div className="relative mx-auto max-w-[1200px] px-6">
        {/* Centered Header matching Spaciaz */}
        <div className="mx-auto max-w-2xl text-center">
          <p className="text-[13px] font-medium text-[#0071E3]">
            خدمات اهواز سایت
          </p>
          <h2 className="mt-3 text-[clamp(1.85rem,3.6vw,3rem)] font-bold leading-[1.35] tracking-tight text-[#1D1D1F]">
            نگاهی کوتاه به خدماتی که ارائه می‌دهیم
          </h2>
        </div>

        {/* Exact Spaciaz 3-Top + 2-Bottom Grid with Signature Top-Left Inverted Corner Notch */}
        <div className="mt-14 grid grid-cols-1 gap-5 md:grid-cols-6">
          {SERVICES.map((service, idx) => {
            const isSelected = service.id === selectedId;
            const spanClass = idx < 3 ? 'md:col-span-2' : 'md:col-span-3';

            return (
              <div key={service.id} className={`relative ${spanClass}`}>
                {/* Floating Circular Arrow Nestled Inside the Corner Notch */}
                <button
                  type="button"
                  aria-label={`انتخاب خدمت ${service.shortTitle}`}
                  onClick={() => setSelectedId(service.id)}
                  className={`absolute left-0 top-0 z-20 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071E3] ${
                    isSelected
                      ? 'bg-[#0071E3] text-white shadow-[0_8px_20px_rgba(0,113,227,0.35)]'
                      : 'bg-white text-[#1D1D1F] ring-1 ring-inset ring-black/[0.08] hover:bg-[#1D1D1F] hover:text-white'
                  }`}
                >
                  <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
                </button>

                <button
                  type="button"
                  aria-pressed={isSelected}
                  onClick={() => setSelectedId(service.id)}
                  className={`group relative flex h-full min-h-[300px] w-full cursor-pointer flex-col justify-between overflow-hidden rounded-[28px] px-7 pb-0 pt-7 text-right transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071E3] ${
                    isSelected
                      ? 'bg-[#0071E3] text-white shadow-[0_20px_48px_rgba(0,113,227,0.22)]'
                      : 'bg-white text-[#1D1D1F] hover:-translate-y-0.5 hover:shadow-[0_14px_34px_rgba(0,0,0,0.06)]'
                  }`}
                >
                  {/* Signature Spaciaz Inverted Corner Cutout Housing (Top-Left in RTL) */}
                  <div
                    aria-hidden="true"
                    className="pointer-events-none absolute left-0 top-0 z-10 h-14 w-14 rounded-br-[24px] bg-[#F5F5F7]"
                  />

                  <div className="pl-14">
                    <span
                      className={`text-[11px] font-medium ${
                        isSelected ? 'text-white/75' : 'text-[#86868B]'
                      }`}
                    >
                      {service.index} · {service.englishLabel}
                    </span>
                    <h3 className="mt-2 text-[21px] font-bold leading-[1.4]">
                      {service.title}
                    </h3>
                    <p
                      className={`mt-2.5 text-[13px] leading-[1.8] ${
                        isSelected ? 'text-white/85' : 'text-[#6E6E73]'
                      }`}
                    >
                      {service.description}
                    </p>
                  </div>

                  {/* Artwork Rising Cleanly From Bottom Edge (Mirroring Spaciaz Architectural Cutouts) */}
                  <div className="mt-6 flex items-end justify-center pt-2 transition-transform duration-300 group-hover:scale-[1.03]">
                    <ServiceArtwork type={service.visualType} active={isSelected} />
                  </div>
                </button>
              </div>
            );
          })}
        </div>

        {/* Interactive Selected Service Action Strip */}
        <div
          data-testid="active-service-panel"
          className="mt-8 flex flex-col justify-between gap-5 rounded-[26px] bg-white px-7 py-6 ring-1 ring-inset ring-black/[0.06] lg:flex-row lg:items-center"
        >
          <div className="space-y-2">
            <div className="flex flex-wrap items-center gap-2 text-[12px] font-medium text-[#0071E3]">
              <span>خدمت انتخاب‌شده</span>
              <span aria-hidden="true">·</span>
              <span>{activeService.shortTitle}</span>
            </div>
            <ul className="flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-[#6E6E73]">
              {activeService.deliverables.map((item) => (
                <li key={item} className="inline-flex items-center gap-2">
                  <Check className="h-4 w-4 shrink-0 text-[#0071E3]" aria-hidden="true" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>

          <button
            type="button"
            onClick={() => onSelectServiceForInquiry(activeService.shortTitle)}
            className="inline-flex min-h-[44px] shrink-0 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#1D1D1F] px-6 py-2.5 text-[13px] font-medium text-white transition-colors duration-200 hover:bg-[#0071E3]"
          >
            <span>درخواست مشاوره برای {activeService.shortTitle}</span>
            <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
          </button>
        </div>
      </div>
    </section>
  );
}

import { useState } from 'react';
import { ChevronLeft, ChevronRight, Quote } from 'lucide-react';
import { PARTNER_MARKS, TESTIMONIALS } from '../data/studioData';
import { getNextCarouselIndex, toPersianDigits } from '../utils/studioLogic';

export function TestimonialsSection() {
  const [index, setIndex] = useState(0);
  const current = TESTIMONIALS[index];

  const handlePrev = () => {
    setIndex((prev) => getNextCarouselIndex(prev, TESTIMONIALS.length, 'prev'));
  };

  const handleNext = () => {
    setIndex((prev) => getNextCarouselIndex(prev, TESTIMONIALS.length, 'next'));
  };

  return (
    <section className="border-t border-black/[0.06] bg-[#F5F5F7] py-20 md:py-28">
      <div className="mx-auto max-w-[1200px] px-6">
        {/* Centered Quote Medallion & Pull-Quote Carousel (Exact Spaciaz Rhythm) */}
        <div className="mx-auto max-w-3xl text-center">
          <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-black/[0.08] bg-white p-2 shadow-sm">
            <div className="flex h-full w-full items-center justify-center rounded-full bg-[#1D1D1F] text-white">
              <Quote className="h-5 w-5" aria-hidden="true" />
            </div>
          </div>

          <div className="mt-9 flex items-center justify-between gap-4 sm:gap-10">
            <button
              type="button"
              onClick={handlePrev}
              aria-label="نظر قبلی"
              className="inline-flex h-12 w-12 shrink-0 cursor-pointer items-center justify-center rounded-full bg-white text-[#1D1D1F] ring-1 ring-inset ring-black/[0.08] transition-all duration-200 hover:bg-[#1D1D1F] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071E3]"
            >
              <ChevronRight className="h-5 w-5" aria-hidden="true" />
            </button>

            <blockquote
              data-testid="testimonial-quote"
              className="text-[20px] font-bold leading-[1.7] text-[#1D1D1F] sm:text-[26px]"
            >
              «{current.quote}»
            </blockquote>

            <button
              type="button"
              onClick={handleNext}
              aria-label="نظر بعدی"
              className="inline-flex h-12 w-12 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#0071E3] text-white shadow-[0_8px_22px_rgba(0,113,227,0.28)] transition-all duration-200 hover:bg-[#0077ED] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071E3]"
            >
              <ChevronLeft className="h-5 w-5" aria-hidden="true" />
            </button>
          </div>

          <div className="mt-8 space-y-1.5">
            <div
              data-testid="testimonial-author"
              className="text-[15px] font-bold text-[#1D1D1F]"
            >
              {current.author}
            </div>
            <div className="text-[13px] text-[#6E6E73]">
              {current.role} · {current.outcome}
            </div>
            <div
              data-testid="testimonial-counter"
              className="tabular-persian pt-2 text-[12px] font-medium text-[#86868B]"
            >
              {toPersianDigits(index + 1)} از {toPersianDigits(TESTIMONIALS.length)}
            </div>
          </div>
        </div>

        {/* Partner Brand Strip (Spaciaz Highlighted Center Tile Rhythm) */}
        <div className="mt-16 border-t border-black/[0.08] pt-12">
          <p className="text-center text-[12px] font-medium text-[#6E6E73]">
            افتخار همراهی با برندها و کسب‌وکارهای پیشرو
          </p>
          <div className="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            {PARTNER_MARKS.map((partner, idx) => {
              const isHighlighted = idx === 2;
              return (
                <div
                  key={partner.id}
                  className={`flex flex-col items-center justify-center rounded-2xl px-4 py-6 text-center transition-colors ${
                    isHighlighted
                      ? 'bg-[#0071E3] text-white shadow-[0_14px_30px_rgba(0,113,227,0.22)]'
                      : 'bg-white text-[#1D1D1F] ring-1 ring-inset ring-black/[0.05]'
                  }`}
                >
                  <span className="text-[14px] font-bold">{partner.name}</span>
                  <span
                    dir="ltr"
                    className={`mt-1 text-[10px] font-medium tracking-widest ${
                      isHighlighted ? 'text-white/80' : 'text-[#86868B]'
                    }`}
                  >
                    {partner.sub}
                  </span>
                </div>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
}

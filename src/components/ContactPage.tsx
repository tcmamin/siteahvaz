import { useState, type FormEvent } from 'react';
import {
  CheckCircle2,
  Clock,
  Mail,
  MapPin,
  Phone,
  Send,
} from 'lucide-react';
import { SERVICES, STUDIO_CONTACT } from '../data/studioData';
import {
  buildMailtoHref,
  validateInquiryForm,
  type InquiryFormData,
} from '../utils/studioLogic';
import type { PageId } from '../utils/pageRouter';

interface ContactPageProps {
  selectedService: string;
  onNavigate: (page: PageId, hash?: string) => void;
}

export function ContactPage({ selectedService, onNavigate }: ContactPageProps) {
  const [form, setForm] = useState<InquiryFormData>({
    name: '',
    contact: '',
    service: selectedService || SERVICES[0].shortTitle,
    message: '',
  });
  const [errorMsg, setErrorMsg] = useState('');
  const [submitted, setSubmitted] = useState(false);
  const [submitting, setSubmitting] = useState(false);

  const handleSubmit = async (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const validation = validateInquiryForm(form);
    if (!validation.valid) {
      const firstError =
        validation.errors.name ||
        validation.errors.contact ||
        validation.errors.message ||
        'لطفاً اطلاعات را بررسی کنید.';
      setErrorMsg(firstError);
      return;
    }

    setErrorMsg('');
    setSubmitting(true);

    const wpConfig = window.AHVAZSITE_WP;
    if (wpConfig?.ajaxUrl && wpConfig?.nonce) {
      try {
        const body = new URLSearchParams({
          action: 'ahvazsite_inquiry',
          nonce: wpConfig.nonce,
          name: form.name,
          contact: form.contact,
          service: form.service,
          brief: form.message,
        });
        await fetch(wpConfig.ajaxUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: body.toString(),
        });
      } catch {
        // Fallback to confirmation view even if mail transport is not configured locally
      }
    }

    setSubmitting(false);
    setSubmitted(true);
  };

  return (
    <div className="bg-white">
      {/* Dark Architectural Header with Bottom Arch */}
      <section className="relative overflow-hidden bg-[#080B10] pb-28 pt-32 text-white sm:pb-32 sm:pt-36">
        <img
          src="/src/assets/images/enquiry_architecture_bg_1795963112313.jpg"
          alt="تماس با استودیوی اهواز سایت"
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
            <span className="font-medium text-[#60A5FA]">تماس با ما</span>
          </nav>

          <h1 className="mt-5 max-w-3xl text-[clamp(2rem,4.5vw,3.4rem)] font-bold leading-[1.3] tracking-tight text-white">
            بیایید درباره ایده و پروژه بعدی شما گفتگو کنیم
          </h1>

          <p className="mt-5 max-w-2xl text-[15px] leading-[1.85] text-white/80 sm:text-[16px]">
            چه برای طراحی یک وب‌سایت اختصاصی، راه‌اندازی فروشگاه آنلاین یا توسعه
            اپلیکیشن و سئو، تیم ما آماده ارائه مشاوره شفاف و فنی به شماست.
          </p>
        </div>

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

      {/* Contact Channels + Full Inquiry Form */}
      <section className="py-16 md:py-24">
        <div className="mx-auto max-w-[1200px] px-6">
          <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {/* Contact Info Cards (Right in RTL) */}
            <div className="space-y-4 lg:col-span-5">
              <div className="rounded-[24px] bg-[#F5F5F7] p-6">
                <div className="flex items-center gap-3">
                  <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0071E3] text-white">
                    <Phone className="h-4 w-4" aria-hidden="true" />
                  </span>
                  <div>
                    <div className="text-[12px] text-[#6E6E73]">تلفن دفتر مرکزی</div>
                    <a
                      href={STUDIO_CONTACT.phoneHref}
                      dir="ltr"
                      className="mt-0.5 block text-[18px] font-bold text-[#1D1D1F] hover:text-[#0071E3]"
                    >
                      {STUDIO_CONTACT.phoneDisplay}
                    </a>
                  </div>
                </div>
              </div>

              <div className="rounded-[24px] bg-[#F5F5F7] p-6">
                <div className="flex items-center gap-3">
                  <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1D1D1F] text-white">
                    <Mail className="h-4 w-4" aria-hidden="true" />
                  </span>
                  <div>
                    <div className="text-[12px] text-[#6E6E73]">ایمیل مستقیم</div>
                    <a
                      href={`mailto:${STUDIO_CONTACT.email}`}
                      dir="ltr"
                      className="mt-0.5 block text-[16px] font-bold text-[#1D1D1F] hover:text-[#0071E3]"
                    >
                      {STUDIO_CONTACT.email}
                    </a>
                  </div>
                </div>
              </div>

              <div className="rounded-[24px] bg-[#F5F5F7] p-6">
                <div className="flex items-start gap-3">
                  <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#1D1D1F] shadow-sm">
                    <MapPin className="h-4 w-4" aria-hidden="true" />
                  </span>
                  <div>
                    <div className="text-[12px] text-[#6E6E73]">نشانی دفتر مدیریت</div>
                    <p className="mt-1 text-[14px] font-medium leading-[1.8] text-[#1D1D1F]">
                      {STUDIO_CONTACT.address}
                    </p>
                  </div>
                </div>
              </div>

              <div className="rounded-[24px] bg-[#F5F5F7] p-6">
                <div className="flex items-start gap-3">
                  <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#1D1D1F] shadow-sm">
                    <Clock className="h-4 w-4" aria-hidden="true" />
                  </span>
                  <div>
                    <div className="text-[12px] text-[#6E6E73]">ساعات پاسخگویی</div>
                    <p className="mt-1 text-[14px] font-medium text-[#1D1D1F]">
                      {STUDIO_CONTACT.workingHours}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            {/* Interactive Consultation Form (Left in RTL) */}
            <div className="lg:col-span-7">
              <div className="rounded-[28px] border border-black/[0.08] bg-white p-7 shadow-[0_24px_70px_rgba(0,0,0,0.08)] sm:p-10">
                {submitted ? (
                  <div className="py-10 text-center">
                    <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#0071E3]/10 text-[#0071E3]">
                      <CheckCircle2 className="h-7 w-7" aria-hidden="true" />
                    </div>
                    <h2 className="mt-5 text-[22px] font-bold text-[#1D1D1F]">
                      درخواست مشاوره شما ثبت شد
                    </h2>
                    <p className="mx-auto mt-2 max-w-md text-[14px] leading-[1.85] text-[#6E6E73]">
                      کارشناسان اهواز سایت در کوتاه‌ترین زمان با شماره یا ایمیل{' '}
                      <span className="font-medium text-[#1D1D1F]">{form.contact}</span>{' '}
                      تماس می‌گیرند.
                    </p>

                    <div className="mt-7 flex flex-wrap justify-center gap-3">
                      <a
                        href={buildMailtoHref(form)}
                        className="inline-flex min-h-[44px] items-center rounded-full bg-[#1D1D1F] px-6 text-[13px] font-medium text-white hover:bg-black"
                      >
                        ارسال مستقیم با ایمیل
                      </a>
                      <button
                        type="button"
                        onClick={() => {
                          setSubmitted(false);
                          setForm({
                            name: '',
                            contact: '',
                            service: SERVICES[0].shortTitle,
                            message: '',
                          });
                        }}
                        className="inline-flex min-h-[44px] cursor-pointer items-center rounded-full border border-black/15 px-6 text-[13px] font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]"
                      >
                        ثبت پیام جدید
                      </button>
                    </div>
                  </div>
                ) : (
                  <form onSubmit={handleSubmit} className="space-y-5" noValidate>
                    <div>
                      <h2 className="text-[22px] font-bold text-[#1D1D1F]">
                        ارسال درخواست مشاوره و برآورد پروژه
                      </h2>
                      <p className="mt-1.5 text-[13px] text-[#6E6E73]">
                        اطلاعات زیر را تکمیل کنید تا پیش از تماس، بررسی اولیه انجام شود.
                      </p>
                    </div>

                    <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                      <div>
                        <label
                          htmlFor="contact-name"
                          className="mb-1.5 block text-[12px] font-medium text-[#1D1D1F]"
                        >
                          نام و نام خانوادگی *
                        </label>
                        <input
                          id="contact-name"
                          type="text"
                          value={form.name}
                          onChange={(e) =>
                            setForm((prev) => ({ ...prev, name: e.target.value }))
                          }
                          placeholder="مثلاً: سارا محمدی"
                          className="min-h-[46px] w-full rounded-xl border border-black/10 bg-[#F5F5F7] px-4 text-[14px] text-[#1D1D1F] placeholder:text-[#86868B] focus:border-[#0071E3] focus:bg-white focus:outline-none"
                        />
                      </div>

                      <div>
                        <label
                          htmlFor="contact-info"
                          className="mb-1.5 block text-[12px] font-medium text-[#1D1D1F]"
                        >
                          شماره تماس یا ایمیل *
                        </label>
                        <input
                          id="contact-info"
                          type="text"
                          dir="ltr"
                          value={form.contact}
                          onChange={(e) =>
                            setForm((prev) => ({ ...prev, contact: e.target.value }))
                          }
                          placeholder="09161234567"
                          className="min-h-[46px] w-full rounded-xl border border-black/10 bg-[#F5F5F7] px-4 text-right text-[14px] text-[#1D1D1F] placeholder:text-[#86868B] focus:border-[#0071E3] focus:bg-white focus:outline-none"
                        />
                      </div>
                    </div>

                    <div>
                      <label
                        htmlFor="contact-service"
                        className="mb-1.5 block text-[12px] font-medium text-[#1D1D1F]"
                      >
                        حوزه پروژه
                      </label>
                      <select
                        id="contact-service"
                        value={form.service}
                        onChange={(e) =>
                          setForm((prev) => ({ ...prev, service: e.target.value }))
                        }
                        className="min-h-[46px] w-full rounded-xl border border-black/10 bg-[#F5F5F7] px-4 text-[14px] text-[#1D1D1F] focus:border-[#0071E3] focus:bg-white focus:outline-none"
                      >
                        {SERVICES.map((svc) => (
                          <option key={svc.id} value={svc.shortTitle}>
                            {svc.shortTitle}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div>
                      <label
                        htmlFor="contact-brief"
                        className="mb-1.5 block text-[12px] font-medium text-[#1D1D1F]"
                      >
                        توضیح کوتاه پروژه *
                      </label>
                      <textarea
                        id="contact-brief"
                        rows={4}
                        value={form.message}
                        onChange={(e) =>
                          setForm((prev) => ({ ...prev, message: e.target.value }))
                        }
                        placeholder="اهداف کسب‌وکار، امکانات مورد نیاز یا لینک وب‌سایت فعلی..."
                        className="w-full rounded-xl border border-black/10 bg-[#F5F5F7] p-4 text-[14px] text-[#1D1D1F] placeholder:text-[#86868B] focus:border-[#0071E3] focus:bg-white focus:outline-none"
                      />
                    </div>

                    {errorMsg && (
                      <p role="alert" className="text-[13px] font-medium text-red-600">
                        {errorMsg}
                      </p>
                    )}

                    <button
                      type="submit"
                      disabled={submitting}
                      className="inline-flex min-h-[50px] w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0071E3] px-7 text-[14px] font-bold text-white shadow-[0_10px_28px_rgba(0,113,227,0.28)] transition-all duration-200 hover:bg-[#0077ED] disabled:opacity-60"
                    >
                      <Send className="h-4 w-4" aria-hidden="true" />
                      <span>{submitting ? 'در حال ارسال...' : 'ثبت درخواست مشاوره'}</span>
                    </button>
                  </form>
                )}
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}

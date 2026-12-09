import { useEffect, useState, type FormEvent } from 'react';
import { ArrowUpLeft, CheckCircle2, Mail, Phone } from 'lucide-react';
import { SERVICES, STUDIO_CONTACT } from '../data/studioData';
import {
  buildMailtoHref,
  validateInquiryForm,
  type InquiryFormData,
  type InquiryValidationErrors,
} from '../utils/studioLogic';

interface ConsultationSectionProps {
  selectedService: string;
}

export function ConsultationSection({
  selectedService,
}: ConsultationSectionProps) {
  const [formData, setFormData] = useState<InquiryFormData>({
    name: '',
    contact: '',
    service: selectedService || SERVICES[0].shortTitle,
    message: '',
  });
  const [errors, setErrors] = useState<InquiryValidationErrors>({});
  const [submittedData, setSubmittedData] = useState<InquiryFormData | null>(
    null
  );

  useEffect(() => {
    if (selectedService) {
      setFormData((prev) => ({ ...prev, service: selectedService }));
      setSubmittedData(null);
    }
  }, [selectedService]);

  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const validation = validateInquiryForm(formData);
    if (!validation.valid) {
      setErrors(validation.errors);
      return;
    }
    setErrors({});
    setSubmittedData({ ...formData });
  };

  const handleReset = () => {
    setSubmittedData(null);
    setErrors({});
    setFormData({
      name: '',
      contact: '',
      service: selectedService || SERVICES[0].shortTitle,
      message: '',
    });
  };

  return (
    <section id="contact" className="bg-white py-20 md:py-28">
      <div className="mx-auto max-w-[1280px] px-4 sm:px-6">
        {/* Exact Spaciaz Quick Enquiry Section: Architectural Photo Frame + Elevated Centered White Glass Card */}
        <div className="relative overflow-hidden rounded-[32px] bg-[#0F131A] px-5 py-14 sm:px-10 md:py-24">
          <img
            src="/src/assets/images/enquiry_architecture_bg_1795963112313.jpg"
            alt="نمای معماری شیشه‌ای مدرن"
            referrerPolicy="no-referrer"
            className="pointer-events-none absolute inset-0 h-full w-full scale-105 object-cover object-center"
          />
          <div
            aria-hidden="true"
            className="pointer-events-none absolute inset-0 bg-black/40"
          />

          <div className="relative mx-auto max-w-[780px] rounded-[28px] border border-white/60 bg-white/[0.97] p-7 text-[#1D1D1F] shadow-[0_28px_90px_rgba(0,0,0,0.34)] backdrop-blur-2xl sm:p-12">
            <div className="text-center">
              <p className="text-[12px] font-medium text-[#0071E3]">
                مشاوره سریع پروژه
              </p>
              <h2 className="mt-2.5 text-[clamp(1.55rem,3vw,2.35rem)] font-bold leading-[1.38] tracking-tight text-[#1D1D1F]">
                مشاوره تخصصی برای طراحی وب‌سایت، اپلیکیشن یا سامانه
              </h2>
            </div>

            {submittedData ? (
              <div
                data-testid="inline-inquiry-confirmation"
                className="mt-8 rounded-[22px] bg-[#F5F5F7] p-7 text-center"
              >
                <CheckCircle2
                  className="mx-auto h-10 w-10 text-[#0071E3]"
                  aria-hidden="true"
                />
                <h3 className="mt-3 text-[18px] font-bold text-[#1D1D1F]">
                  درخواست شما با موفقیت ثبت شد
                </h3>
                <p className="mt-2 text-[14px] leading-[1.85] text-[#6E6E73]">
                  ممنون {submittedData.name} عزیز. درخواست شما برای «
                  {submittedData.service}» ثبت شد و از طریق{' '}
                  <span dir="ltr" className="font-medium text-[#1D1D1F]">
                    {submittedData.contact}
                  </span>{' '}
                  با شما تماس می‌گیریم.
                </p>

                <div className="mt-6 flex flex-wrap items-center justify-center gap-3">
                  <a
                    href={buildMailtoHref(submittedData)}
                    className="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-full bg-[#0071E3] px-5 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#0077ED]"
                  >
                    <Mail className="h-4 w-4" aria-hidden="true" />
                    <span>ارسال مستقیم با ایمیل</span>
                  </a>
                  <button
                    type="button"
                    onClick={handleReset}
                    className="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-full border border-black/15 bg-white px-5 py-2 text-[13px] font-medium text-[#1D1D1F] transition-colors hover:bg-[#F5F5F7]"
                  >
                    ثبت درخواست جدید
                  </button>
                </div>
              </div>
            ) : (
              <form
                onSubmit={handleSubmit}
                noValidate
                className="mt-8 space-y-5"
              >
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label
                      htmlFor="inline-name"
                      className="block text-[12px] font-medium text-[#6E6E73]"
                    >
                      نام و نام خانوادگی *
                    </label>
                    <input
                      id="inline-name"
                      name="name"
                      type="text"
                      value={formData.name}
                      onChange={(e) => {
                        setFormData((prev) => ({ ...prev, name: e.target.value }));
                        if (errors.name) setErrors((prev) => ({ ...prev, name: undefined }));
                      }}
                      placeholder="مثلاً: سارا محمدی"
                      aria-invalid={Boolean(errors.name)}
                      className="mt-1.5 min-h-[48px] w-full rounded-2xl border border-black/[0.06] bg-[#F5F5F7] px-4 py-2.5 text-[14px] text-[#1D1D1F] outline-none transition-colors focus:border-[#0071E3] focus:bg-white"
                    />
                    {errors.name && (
                      <p role="alert" className="mt-1.5 text-[12px] text-[#D70015]">
                        {errors.name}
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="inline-contact"
                      className="block text-[12px] font-medium text-[#6E6E73]"
                    >
                      شماره تماس یا ایمیل *
                    </label>
                    <input
                      id="inline-contact"
                      name="contact"
                      type="text"
                      dir="ltr"
                      value={formData.contact}
                      onChange={(e) => {
                        setFormData((prev) => ({
                          ...prev,
                          contact: e.target.value,
                        }));
                        if (errors.contact)
                          setErrors((prev) => ({ ...prev, contact: undefined }));
                      }}
                      placeholder="09161234567"
                      aria-invalid={Boolean(errors.contact)}
                      className="mt-1.5 min-h-[48px] w-full rounded-2xl border border-black/[0.06] bg-[#F5F5F7] px-4 py-2.5 text-right text-[14px] text-[#1D1D1F] outline-none transition-colors focus:border-[#0071E3] focus:bg-white"
                    />
                    {errors.contact && (
                      <p role="alert" className="mt-1.5 text-[12px] text-[#D70015]">
                        {errors.contact}
                      </p>
                    )}
                  </div>
                </div>

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label
                      htmlFor="inline-service"
                      className="block text-[12px] font-medium text-[#6E6E73]"
                    >
                      حوزه پروژه
                    </label>
                    <select
                      id="inline-service"
                      name="service"
                      value={formData.service}
                      onChange={(e) =>
                        setFormData((prev) => ({ ...prev, service: e.target.value }))
                      }
                      className="mt-1.5 min-h-[48px] w-full rounded-2xl border border-black/[0.06] bg-[#F5F5F7] px-4 py-2.5 text-[14px] text-[#1D1D1F] outline-none transition-colors focus:border-[#0071E3] focus:bg-white"
                    >
                      {SERVICES.map((service) => (
                        <option key={service.id} value={service.shortTitle}>
                          {service.shortTitle}
                        </option>
                      ))}
                    </select>
                  </div>

                  <div>
                    <label
                      htmlFor="inline-message"
                      className="block text-[12px] font-medium text-[#6E6E73]"
                    >
                      توضیح کوتاه پروژه *
                    </label>
                    <input
                      id="inline-message"
                      name="message"
                      type="text"
                      value={formData.message}
                      onChange={(e) => {
                        setFormData((prev) => ({
                          ...prev,
                          message: e.target.value,
                        }));
                        if (errors.message)
                          setErrors((prev) => ({ ...prev, message: undefined }));
                      }}
                      placeholder="طراحی فروشگاه، وب‌سایت شرکتی یا اپلیکیشن..."
                      aria-invalid={Boolean(errors.message)}
                      className="mt-1.5 min-h-[48px] w-full rounded-2xl border border-black/[0.06] bg-[#F5F5F7] px-4 py-2.5 text-[14px] text-[#1D1D1F] outline-none transition-colors focus:border-[#0071E3] focus:bg-white"
                    />
                    {errors.message && (
                      <p role="alert" className="mt-1.5 text-[12px] text-[#D70015]">
                        {errors.message}
                      </p>
                    )}
                  </div>
                </div>

                <div className="flex flex-col items-stretch justify-between gap-4 pt-3 sm:flex-row sm:items-center">
                  <a
                    href={STUDIO_CONTACT.phoneHref}
                    className="inline-flex items-center gap-2 text-[13px] text-[#6E6E73] transition-colors hover:text-[#1D1D1F]"
                  >
                    <Phone className="h-4 w-4 text-[#0071E3]" aria-hidden="true" />
                    <span>تماس مستقیم:</span>
                    <span dir="ltr" className="font-bold text-[#1D1D1F]">
                      {STUDIO_CONTACT.phoneDisplay}
                    </span>
                  </a>

                  {/* Spaciaz Pill Submit Button with Embedded Circular Arrow */}
                  <button
                    type="submit"
                    className="group inline-flex min-h-[50px] cursor-pointer items-center justify-center gap-3 whitespace-nowrap rounded-full bg-[#0071E3] py-1.5 pl-1.5 pr-6 text-[14px] font-bold text-white shadow-[0_10px_28px_rgba(0,113,227,0.28)] transition-all duration-200 hover:bg-[#0077ED] active:scale-[0.98]"
                  >
                    <span>ثبت درخواست مشاوره</span>
                    <span className="flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#1D1D1F] transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:-translate-y-0.5">
                      <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
                    </span>
                  </button>
                </div>
              </form>
            )}
          </div>
        </div>
      </div>
    </section>
  );
}

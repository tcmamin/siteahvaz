import { useEffect, useState, type FormEvent } from 'react';
import { ArrowUpLeft, CheckCircle2, Phone, X } from 'lucide-react';
import { SERVICES, STUDIO_CONTACT } from '../data/studioData';
import {
  buildMailtoHref,
  validateInquiryForm,
  type InquiryFormData,
  type InquiryValidationErrors,
} from '../utils/studioLogic';

interface ConsultationModalProps {
  open: boolean;
  initialService: string;
  onClose: () => void;
}

export function ConsultationModal({
  open,
  initialService,
  onClose,
}: ConsultationModalProps) {
  const [formData, setFormData] = useState<InquiryFormData>({
    name: '',
    contact: '',
    service: initialService || SERVICES[0].shortTitle,
    message: '',
  });
  const [errors, setErrors] = useState<InquiryValidationErrors>({});
  const [submitted, setSubmitted] = useState<InquiryFormData | null>(null);

  useEffect(() => {
    if (!open) return;
    setFormData((prev) => ({
      ...prev,
      service: initialService || prev.service || SERVICES[0].shortTitle,
    }));

    const onKeyDown = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        onClose();
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [open, initialService, onClose]);

  if (!open) return null;

  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const validation = validateInquiryForm(formData);
    if (!validation.valid) {
      setErrors(validation.errors);
      return;
    }
    setErrors({});
    setSubmitted({ ...formData });
  };

  const handleClose = () => {
    setSubmitted(null);
    setErrors({});
    onClose();
  };

  return (
    <div
      role="dialog"
      aria-modal="true"
      aria-labelledby="consult-modal-title"
      className="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-md"
      onClick={(e) => {
        if (e.target === e.currentTarget) handleClose();
      }}
    >
      <div className="relative w-full max-w-lg rounded-[28px] bg-white p-7 text-[#1D1D1F] shadow-[0_32px_90px_rgba(0,0,0,0.35)] sm:p-8">
        <button
          type="button"
          onClick={handleClose}
          aria-label="بستن پنجره مشاوره"
          className="absolute left-5 top-5 inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#F5F5F7] text-[#1D1D1F] transition-colors hover:bg-black/10"
        >
          <X className="h-4 w-4" aria-hidden="true" />
        </button>

        <p className="text-[12px] font-medium text-[#0071E3]">شروع همکاری با اهواز سایت</p>
        <h2
          id="consult-modal-title"
          className="mt-1.5 text-[22px] font-bold text-[#1D1D1F]"
        >
          از ایده‌تان بگویید
        </h2>
        <p className="mt-1.5 text-[13px] leading-[1.8] text-[#6E6E73]">
          اطلاعات زیر را تکمیل کنید تا جلسه مشاوره تخصصی برای شما هماهنگ شود.
        </p>

        {submitted ? (
          <div className="mt-6 rounded-[20px] bg-[#F5F5F7] p-6 text-center">
            <CheckCircle2
              className="mx-auto h-9 w-9 text-[#0071E3]"
              aria-hidden="true"
            />
            <h3 className="mt-3 text-[17px] font-bold text-[#1D1D1F]">
              درخواست شما ثبت شد
            </h3>
            <p className="mt-2 text-[13px] leading-[1.8] text-[#6E6E73]">
              {submitted.name} گرامی، تیم ما برای «{submitted.service}» در اولین فرصت
              با شما تماس می‌گیرد.
            </p>
            <div className="mt-5 flex flex-wrap justify-center gap-3">
              <a
                href={buildMailtoHref(submitted)}
                className="inline-flex min-h-[40px] items-center justify-center rounded-full bg-[#0071E3] px-5 py-2 text-[13px] font-medium text-white hover:bg-[#0077ED]"
              >
                باز کردن ایمیل
              </a>
              <button
                type="button"
                onClick={handleClose}
                className="inline-flex min-h-[40px] cursor-pointer items-center justify-center rounded-full border border-black/15 bg-white px-5 py-2 text-[13px] font-medium text-[#1D1D1F]"
              >
                بستن
              </button>
            </div>
          </div>
        ) : (
          <form onSubmit={handleSubmit} noValidate className="mt-6 space-y-4">
            <div>
              <label
                htmlFor="modal-name"
                className="block text-[12px] font-medium text-[#1D1D1F]"
              >
                نام و نام خانوادگی
              </label>
              <input
                id="modal-name"
                type="text"
                value={formData.name}
                onChange={(e) => {
                  setFormData((prev) => ({ ...prev, name: e.target.value }));
                  if (errors.name) setErrors((prev) => ({ ...prev, name: undefined }));
                }}
                placeholder="نام و نام خانوادگی"
                className="mt-1 min-h-[44px] w-full rounded-xl border border-black/[0.1] bg-[#F5F5F7] px-3.5 py-2 text-[14px] outline-none focus:border-[#0071E3] focus:bg-white"
              />
              {errors.name && (
                <p role="alert" className="mt-1 text-[12px] text-[#D70015]">
                  {errors.name}
                </p>
              )}
            </div>

            <div>
              <label
                htmlFor="modal-contact"
                className="block text-[12px] font-medium text-[#1D1D1F]"
              >
                شماره تماس یا ایمیل
              </label>
              <input
                id="modal-contact"
                type="text"
                dir="ltr"
                value={formData.contact}
                onChange={(e) => {
                  setFormData((prev) => ({ ...prev, contact: e.target.value }));
                  if (errors.contact)
                    setErrors((prev) => ({ ...prev, contact: undefined }));
                }}
                placeholder="09161234567"
                className="mt-1 min-h-[44px] w-full rounded-xl border border-black/[0.1] bg-[#F5F5F7] px-3.5 py-2 text-right text-[14px] outline-none focus:border-[#0071E3] focus:bg-white"
              />
              {errors.contact && (
                <p role="alert" className="mt-1 text-[12px] text-[#D70015]">
                  {errors.contact}
                </p>
              )}
            </div>

            <div>
              <label
                htmlFor="modal-service"
                className="block text-[12px] font-medium text-[#1D1D1F]"
              >
                خدمت مورد نظر
              </label>
              <select
                id="modal-service"
                value={formData.service}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, service: e.target.value }))
                }
                className="mt-1 min-h-[44px] w-full rounded-xl border border-black/[0.1] bg-[#F5F5F7] px-3.5 py-2 text-[14px] outline-none focus:border-[#0071E3] focus:bg-white"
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
                htmlFor="modal-message"
                className="block text-[12px] font-medium text-[#1D1D1F]"
              >
                توضیح کوتاه درباره پروژه
              </label>
              <textarea
                id="modal-message"
                rows={3}
                value={formData.message}
                onChange={(e) => {
                  setFormData((prev) => ({ ...prev, message: e.target.value }));
                  if (errors.message)
                    setErrors((prev) => ({ ...prev, message: undefined }));
                }}
                placeholder="چه چیزی در ذهن دارید؟"
                className="mt-1 w-full rounded-xl border border-black/[0.1] bg-[#F5F5F7] px-3.5 py-2.5 text-[14px] outline-none focus:border-[#0071E3] focus:bg-white"
              />
              {errors.message && (
                <p role="alert" className="mt-1 text-[12px] text-[#D70015]">
                  {errors.message}
                </p>
              )}
            </div>

            <div className="flex flex-col gap-2.5 pt-2 sm:flex-row">
              <button
                type="submit"
                className="inline-flex min-h-[44px] flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0071E3] px-5 py-2.5 text-[14px] font-medium text-white transition-colors hover:bg-[#0077ED]"
              >
                <span>ارسال درخواست</span>
                <ArrowUpLeft className="h-4 w-4" aria-hidden="true" />
              </button>
              <a
                href={STUDIO_CONTACT.phoneHref}
                className="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-[#F5F5F7] px-5 py-2.5 text-[13px] font-medium text-[#1D1D1F] transition-colors hover:bg-black/10"
              >
                <Phone className="h-4 w-4 text-[#0071E3]" aria-hidden="true" />
                <span>تماس مستقیم</span>
              </a>
            </div>
          </form>
        )}
      </div>
    </div>
  );
}

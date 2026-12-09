import type { ProjectCategory, ProjectItem } from '../data/studioData';

export interface InquiryFormData {
  name: string;
  contact: string;
  service: string;
  message: string;
}

export interface InquiryValidationErrors {
  name?: string;
  contact?: string;
  message?: string;
}

export interface InquiryValidationResult {
  valid: boolean;
  errors: InquiryValidationErrors;
}

const PERSIAN_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

export function toPersianDigits(input: string | number): string {
  return String(input).replace(/\d/g, (d) => PERSIAN_DIGITS[Number(d)] ?? d);
}

export function normalizeDigits(input: string): string {
  return input
    .replace(/[۰-۹]/g, (d) => String(d.charCodeAt(0) - 0x06f0))
    .replace(/[٠-٩]/g, (d) => String(d.charCodeAt(0) - 0x0660));
}

export function filterProjects(
  projects: readonly ProjectItem[],
  category: ProjectCategory
): ProjectItem[] {
  if (category === 'all') {
    return [...projects];
  }
  return projects.filter((project) => project.category === category);
}

export function getNextCarouselIndex(
  current: number,
  total: number,
  direction: 'next' | 'prev'
): number {
  if (total <= 0) return 0;
  if (direction === 'next') {
    return (current + 1) % total;
  }
  return (current - 1 + total) % total;
}

export function isValidContact(raw: string): boolean {
  const trimmed = normalizeDigits(raw.trim());
  if (!trimmed) return false;

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  if (emailRegex.test(trimmed)) {
    return true;
  }

  const digitsOnly = trimmed.replace(/[\s\-()+]/g, '');
  const iranianPhoneRegex = /^(?:09\d{9}|989\d{9}|0\d{2}\d{8}|\d{8,11})$/;
  return iranianPhoneRegex.test(digitsOnly);
}

export function validateInquiryForm(data: InquiryFormData): InquiryValidationResult {
  const errors: InquiryValidationErrors = {};

  if (data.name.trim().length < 2) {
    errors.name = 'لطفاً نام و نام خانوادگی خود را وارد کنید.';
  }

  if (!isValidContact(data.contact)) {
    errors.contact = 'لطفاً شماره تماس یا ایمیل معتبر وارد کنید.';
  }

  if (data.message.trim().length < 10) {
    errors.message = 'لطفاً توضیح کوتاهی (حداقل ۱۰ کاراکتر) درباره پروژه بنویسید.';
  }

  return {
    valid: Object.keys(errors).length === 0,
    errors,
  };
}

export function buildMailtoHref(data: InquiryFormData, recipient = 'info@ahvazsite.ir'): string {
  const subject = `درخواست مشاوره — ${data.service || 'پروژه دیجیتال'}`;
  const body = [
    `نام: ${data.name.trim()}`,
    `راه ارتباطی: ${data.contact.trim()}`,
    `خدمت مورد نظر: ${data.service || 'مشاوره عمومی'}`,
    '',
    'توضیحات پروژه:',
    data.message.trim(),
  ].join('\n');

  return `mailto:${recipient}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}

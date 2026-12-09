import test from 'node:test';
import assert from 'node:assert/strict';
import { PROJECTS } from '../data/studioData';
import {
  buildMailtoHref,
  filterProjects,
  getNextCarouselIndex,
  isValidContact,
  normalizeDigits,
  toPersianDigits,
  validateInquiryForm,
} from './studioLogic';

test('filterProjects filters all, platform, and website categories accurately', () => {
  assert.equal(filterProjects(PROJECTS, 'all').length, 4);
  const platforms = filterProjects(PROJECTS, 'platform');
  assert.equal(platforms.length, 2);
  assert.ok(platforms.every((p) => p.category === 'platform'));

  const websites = filterProjects(PROJECTS, 'website');
  assert.equal(websites.length, 2);
  assert.ok(websites.every((p) => p.category === 'website'));
});

test('getNextCarouselIndex wraps cleanly in both directions', () => {
  assert.equal(getNextCarouselIndex(0, 3, 'next'), 1);
  assert.equal(getNextCarouselIndex(2, 3, 'next'), 0);
  assert.equal(getNextCarouselIndex(0, 3, 'prev'), 2);
  assert.equal(getNextCarouselIndex(1, 3, 'prev'), 0);
  assert.equal(getNextCarouselIndex(0, 0, 'next'), 0);
});

test('digit conversion handles Persian and Latin numerals', () => {
  assert.equal(toPersianDigits('2026'), '۲۰۲۶');
  assert.equal(normalizeDigits('۰۹۱۶۱۲۳۴۵۶۷'), '09161234567');
});

test('isValidContact accepts valid Iranian phone numbers and emails and rejects garbage', () => {
  assert.equal(isValidContact('09161234567'), true);
  assert.equal(isValidContact('۰۹۱۶-۱۲۳-۴۵۶۷'), true);
  assert.equal(isValidContact('061-91012391'), true);
  assert.equal(isValidContact('client@example.ir'), true);
  assert.equal(isValidContact(''), false);
  assert.equal(isValidContact('abc'), false);
  assert.equal(isValidContact('12345'), false);
});

test('validateInquiryForm returns localized Persian errors for empty or invalid input', () => {
  const invalid = validateInquiryForm({
    name: ' ',
    contact: 'invalid',
    service: 'طراحی وب‌سایت اختصاصی',
    message: 'سلام',
  });
  assert.equal(invalid.valid, false);
  assert.ok(invalid.errors.name);
  assert.ok(invalid.errors.contact);
  assert.ok(invalid.errors.message);

  const valid = validateInquiryForm({
    name: 'سارا محمدی',
    contact: '۰۹۱۶۱۲۳۴۵۶۷',
    service: 'طراحی وب‌سایت اختصاصی',
    message: 'نیاز به طراحی فروشگاه آنلاین اختصاصی برای برند خود داریم.',
  });
  assert.equal(valid.valid, true);
  assert.deepEqual(valid.errors, {});
});

test('buildMailtoHref encodes subject and body properly', () => {
  const href = buildMailtoHref({
    name: 'علی رضایی',
    contact: 'ali@domain.ir',
    service: 'اپلیکیشن موبایل',
    message: 'طراحی اپلیکیشن فروشگاهی iOS و اندروید',
  });
  assert.ok(href.startsWith('mailto:info@ahvazsite.ir?subject='));
  assert.ok(href.includes('body='));
});

export type PageId = 'home' | 'about' | 'contact';

declare global {
  interface Window {
    AHVAZSITE_WP?: {
      themeUrl?: string;
      siteUrl?: string;
      siteName?: string;
      ajaxUrl?: string;
      nonce?: string;
      pageType?: PageId;
    };
  }
}

export function resolvePageFromLocation(): PageId {
  if (typeof window === 'undefined') return 'home';

  const wpPage = window.AHVAZSITE_WP?.pageType;
  if (wpPage === 'about' || wpPage === 'contact' || wpPage === 'home') {
    return wpPage;
  }

  let pathname = window.location.pathname;
  try {
    pathname = decodeURIComponent(pathname);
  } catch {
    // Keep raw pathname if decoding fails
  }
  const normalized = pathname.replace(/\/+$/, '').toLowerCase();

  if (normalized.endsWith('/about') || normalized.endsWith('/درباره-ما')) {
    return 'about';
  }
  if (normalized.endsWith('/contact') || normalized.endsWith('/تماس-با-ما')) {
    return 'contact';
  }
  return 'home';
}

export function getPagePath(page: PageId): string {
  switch (page) {
    case 'about':
      return '/about';
    case 'contact':
      return '/contact';
    default:
      return '/';
  }
}

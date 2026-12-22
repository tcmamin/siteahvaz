(function () {
  'use strict';
  var menuBtn = document.querySelector('[data-mobile-menu-toggle]');
  var mobileMenu = document.querySelector('[data-mobile-menu]');
  var menuTimer = null;
  function setMobileMenu(open) {
    if (!menuBtn || !mobileMenu) return;
    clearTimeout(menuTimer);
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      mobileMenu.classList.remove('hidden');
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          mobileMenu.classList.add('is-open');
        });
      });
    } else {
      mobileMenu.classList.remove('is-open');
      menuTimer = setTimeout(function () {
        if (!mobileMenu.classList.contains('is-open')) {
          mobileMenu.classList.add('hidden');
        }
      }, 240);
    }
  }
  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', function () {
      var expanded = menuBtn.getAttribute('aria-expanded') === 'true';
      setMobileMenu(!expanded);
    });
    mobileMenu.querySelectorAll('a, button').forEach(function (item) {
      item.addEventListener('click', function () { setMobileMenu(false); });
    });
    document.addEventListener('click', function (e) {
      if (!menuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
        setMobileMenu(false);
      }
    });
  }
  var morphBtn = document.querySelector('[data-morph-cta]');
  if (morphBtn) {
    var slides = {
      cta: morphBtn.querySelector('[data-morph-slide="cta"]'),
      icon: morphBtn.querySelector('[data-morph-slide="icon"]'),
      phone: morphBtn.querySelector('[data-morph-slide="phone"]')
    };
    var widths = {};
    function measureSlideWidth(el) {
      if (!el) return 80;
      el.style.position = 'static';
      el.style.inset = 'auto';
      var w = el.scrollWidth;
      el.style.position = '';
      el.style.inset = '';
      return w;
    }
    function measureWidths() {
      var pad = window.innerWidth >= 640 ? 34 : 26;
      widths.icon = window.innerWidth >= 640 ? 40 : 36;
      widths.cta = Math.ceil(measureSlideWidth(slides.cta) + pad);
      widths.phone = Math.ceil(measureSlideWidth(slides.phone) + pad);
    }
    var morphSteps = [
      { key: 'cta', wait: 3200 },
      { key: 'icon', wait: 850 },
      { key: 'phone', wait: 2600 },
      { key: 'icon', wait: 750 }
    ];
    var morphIdx = 0;
    var morphTimer = null;
    var morphPaused = false;

    function applyMorph(stepKey, prevKey) {
      if (!widths.cta) measureWidths();
      morphBtn.style.width = (widths[stepKey] || widths.cta) + 'px';
      morphBtn.classList.toggle('is-icon-mode', stepKey === 'icon');
      morphBtn.classList.toggle('is-phone-mode', stepKey === 'phone');
      Object.keys(slides).forEach(function (k) {
        var el = slides[k];
        if (!el) return;
        el.classList.remove('is-exit-down');
        if (k === stepKey) {
          el.classList.add('is-active');
        } else {
          if (k === prevKey) el.classList.add('is-exit-down');
          el.classList.remove('is-active');
        }
      });
    }

    function scheduleNextMorph() {
      clearTimeout(morphTimer);
      var current = morphSteps[morphIdx];
      morphTimer = setTimeout(function () {
        if (morphPaused) {
          scheduleNextMorph();
          return;
        }
        var prevKey = current.key;
        morphIdx = (morphIdx + 1) % morphSteps.length;
        applyMorph(morphSteps[morphIdx].key, prevKey);
        scheduleNextMorph();
      }, current.wait);
    }

    measureWidths();
    applyMorph('cta', null);
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      scheduleNextMorph();
    }
    morphBtn.addEventListener('mouseenter', function () { morphPaused = true; });
    morphBtn.addEventListener('mouseleave', function () { morphPaused = false; });
    window.addEventListener('resize', function () {
      measureWidths();
      applyMorph(morphSteps[morphIdx].key, null);
    });
  }

  var heroWrap = document.querySelector('[data-hero-stage-wrap]');
  var heroSpotlight = document.querySelector('[data-hero-spotlight]');
  if (heroWrap && heroSpotlight) {
    heroWrap.addEventListener('mousemove', function (e) {
      var rect = heroWrap.getBoundingClientRect();
      var x = ((e.clientX - rect.left) / rect.width) * 100;
      var y = ((e.clientY - rect.top) / rect.height) * 100;
      heroSpotlight.style.background =
        'radial-gradient(560px circle at ' + x + '% ' + y + '%, rgba(0, 113, 227, 0.24), transparent 68%)';
    });
  }

  var HERO_MODES = {
    web: {
      label: 'طراحی وب',
      domain: 'ahvazsite.ir/studio',
      title: 'رابط کاربری اختصاصی و سریع',
      subtitle: 'معماری تمیز با فونت ایران‌سنس و انطباق کامل در دسکتاپ و موبایل',
      metricValue: '۹۸/۱۰۰',
      metricLabel: 'امتیاز سرعت گوگل',
      floatingTitle: 'سیستم طراحی',
      floatingValue: 'UI / UX اختصاصی'
    },
    shop: {
      label: 'فروشگاه آنلاین',
      domain: 'khalilavigold.com',
      title: 'تجربه خرید امن و بدون اصطکاک',
      subtitle: 'اتصال مستقیم به درگاه‌های بانکی، سبد خرید هوشمند و تسویه زیر ۱.۴ ثانیه',
      metricValue: '+۶۴٪',
      metricLabel: 'نرخ تبدیل خرید',
      floatingTitle: 'وضعیت سفارش',
      floatingValue: 'پرداخت آنی موفق'
    },
    mobile: {
      label: 'اپلیکیشن موبایل',
      domain: 'app.ahvazsite.ir',
      title: 'نرم‌افزار روان iOS و اندروید',
      subtitle: 'طراحی بومی با انیمیشن‌های ۶۰ فریم، اعلان لحظه‌ای و دسترسی آفلاین',
      metricValue: '۹۹.۹٪',
      metricLabel: 'پایداری سرویس',
      floatingTitle: 'پلتفرم هدف',
      floatingValue: 'iOS و Android'
    },
    seo: {
      label: 'سئو و رشد',
      domain: 'google.com/search',
      title: 'جایگاه پایدار در صفحه اول گوگل',
      subtitle: 'سئو تکنیکال، اسکیما استاندارد و معماری محتوا برای جذب مشتری واقعی',
      metricValue: '+۱۸۴٪',
      metricLabel: 'رشد ورودی ارگانیک',
      floatingTitle: 'رتبه کلیدی',
      floatingValue: 'لینک ۱ گوگل'
    }
  };

  var heroTabs = document.querySelectorAll('[data-hero-tab]');
  var heroPanels = document.querySelectorAll('[data-hero-panel]');
  var modeKeys = ['web', 'shop', 'mobile', 'seo'];
  var activeModeIdx = 0;
  var userInteractedHero = false;

  function setHeroMode(modeId) {
    var mode = HERO_MODES[modeId];
    if (!mode) return;
    heroTabs.forEach(function (tab) {
      var active = tab.getAttribute('data-hero-tab') === modeId;
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
      if (active) {
        tab.classList.add('bg-[#0066CC]', 'text-white', 'shadow-[0_6px_18px_rgba(0,102,204,0.3)]');
        tab.classList.remove('text-[#42526E]');
      } else {
        tab.classList.remove('bg-[#0066CC]', 'text-white', 'shadow-[0_6px_18px_rgba(0,102,204,0.3)]');
        tab.classList.add('text-[#42526E]');
      }
    });
    heroPanels.forEach(function (panel) {
      panel.classList.toggle('hidden', panel.getAttribute('data-hero-panel') !== modeId);
    });

    var setTxt = function (sel, val) {
      var el = document.querySelector(sel);
      if (el) el.textContent = val;
    };
    var metricEl = document.querySelector('[data-hero-metric-val]');
    if (metricEl) {
      metricEl.classList.remove('ahv-price-pop');
      void metricEl.offsetWidth;
      metricEl.classList.add('ahv-price-pop');
    }

    setTxt('[data-hero-domain]', mode.domain);
    setTxt('[data-hero-badge]', 'پیش‌نمایش زنده · ' + mode.label);
    setTxt('[data-hero-title]', mode.title);
    setTxt('[data-hero-subtitle]', mode.subtitle);
    setTxt('[data-hero-metric-val]', mode.metricValue);
    setTxt('[data-hero-metric-lbl]', mode.metricLabel);
    setTxt('[data-hero-float-title]', mode.floatingTitle);
    setTxt('[data-hero-float-val]', mode.floatingValue);
  }

  var speedEl = document.querySelector('[data-hero-live-speed]');
  if (speedEl) {
    var speedVals = ['0.7 ثانیه', '0.8 ثانیه', '0.6 ثانیه'];
    var speedIdx = 0;
    setInterval(function () {
      speedIdx = (speedIdx + 1) % speedVals.length;
      speedEl.textContent = speedVals[speedIdx];
    }, 2400);
  }

  if (heroTabs.length) {
    heroTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        userInteractedHero = true;
        setHeroMode(tab.getAttribute('data-hero-tab'));
      });
    });
    setInterval(function () {
      if (userInteractedHero) return;
      activeModeIdx = (activeModeIdx + 1) % modeKeys.length;
      setHeroMode(modeKeys[activeModeIdx]);
    }, 4800);
  }
  var CALC_CONFIG = (window.AHVAZSITE_WP && window.AHVAZSITE_WP.calcConfig) ? window.AHVAZSITE_WP.calcConfig : {
    web: { label: 'طراحی سایت', base: 18, duration: { basic: '۲ تا ۳ هفته کاری', pro: '۳ تا ۵ هفته کاری', enterprise: '۶ تا ۸ هفته کاری' } },
    seo: { label: 'سئو و بهینه‌سازی', base: 12, duration: { basic: 'ماهانه (شروع از ماه اول)', pro: 'پکیج ۳ ماهه رشد سریع', enterprise: 'پکیج ۶ ماهه تسلط بازار' } },
    mobile: { label: 'اپلیکیشن موبایل', base: 38, duration: { basic: '۴ تا ۶ هفته کاری', pro: '۶ تا ۹ هفته کاری', enterprise: '۸ تا ۱۲ هفته کاری' } },
    support: { label: 'پشتیبانی و نگهداری', base: 7, duration: { basic: 'پایش ماهانه', pro: 'پایش و ارتقای فصلی', enterprise: 'پشتیبانی اختصاصی ۲۴/۷' } }
  };
  var REALISTIC_FLOOR = { web: 18, seo: 12, mobile: 38, support: 7 };
  var SERVICE_TIERS = {
    web: {
      basic: { title: 'پایه / شرکتی', desc: 'معرفی برند، خدمات و فرم تماس' },
      pro: { title: 'حرفه‌ای / فروشگاهی', desc: 'فروش آنلاین، درگاه بانکی و پنل مدیریت' },
      enterprise: { title: 'اختصاصی / سازمانی', desc: 'معماری ویژه، وب‌سرویس و یکپارچه‌سازی' }
    },
    seo: {
      basic: { title: 'سئو پایه و محلی', desc: 'سئو تکنیکال و بهینه‌سازی صفحات اصلی' },
      pro: { title: 'رشد رقابتی', desc: 'تولید محتوای هدفمند و لینک‌سازی اصولی' },
      enterprise: { title: 'تسلط کامل بر بازار', desc: 'استراتژی جامع کلمات پول‌ساز و برندینگ' }
    },
    mobile: {
      basic: { title: 'نسخه اولیه (MVP)', desc: 'اپلیکیشن سبک برای تست بازار و استارتاپ' },
      pro: { title: 'فروشگاهی / خدماتی', desc: 'iOS و اندروید متصل به درگاه و اعلان فوری' },
      enterprise: { title: 'پلتفرم سازمانی', desc: 'معماری مقیاس‌پذیر با داشبورد پیشرفته' }
    },
    support: {
      basic: { title: 'نگهداری پایه ماهانه', desc: 'بکاپ منظم، آپدیت هسته و پایش آپتایم' },
      pro: { title: 'پشتیبانی و بهینه‌سازی', desc: 'افزایش سرعت لود، امنیت و رفع باگ فوری' },
      enterprise: { title: 'تیم فنی اختصاصی', desc: 'پشتیبانی SLA اولویت‌دار و توسعه مستمر' }
    }
  };
  var TIER_MULT = {
    basic: { label: 'پایه / شرکتی', mult: 1.0 },
    pro: { label: 'حرفه‌ای / فروشگاهی', mult: 1.5 },
    enterprise: { label: 'اختصاصی / سازمانی', mult: 2.3 }
  };

  var calcState = { service: 'web', tier: 'pro' };

  function toPersianDigits(str) {
    var map = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return String(str).replace(/\d/g, function (d) { return map[Number(d)]; });
  }

  function updateCalculator() {
    var svc = CALC_CONFIG[calcState.service] || CALC_CONFIG.web;
    var baseVal = Math.max(Number(svc.base) || 0, REALISTIC_FLOOR[calcState.service] || 18);
    var tierMap = SERVICE_TIERS[calcState.service] || SERVICE_TIERS.web;
    var tierMeta = tierMap[calcState.tier] || tierMap.pro;
    var tier = TIER_MULT[calcState.tier] || TIER_MULT.pro;

    var addonsSum = 0;
    document.querySelectorAll('[data-calc-addon]:checked').forEach(function (cb) {
      addonsSum += parseFloat(cb.getAttribute('data-calc-addon') || '0');
    });

    var minPrice = Math.round((baseVal * tier.mult + addonsSum) * 10) / 10;
    var maxPrice = Math.round((minPrice + Math.max(5, baseVal * 0.35)) * 10) / 10;

    var titleEl = document.querySelector('[data-calc-summary-title]');
    if (titleEl) titleEl.textContent = svc.label + ' · ' + tierMeta.title;

    var priceEl = document.querySelector('[data-calc-price]');
    if (priceEl) {
      var prevMin = parseFloat(priceEl.getAttribute('data-prev-min') || String(minPrice));
      var prevMax = parseFloat(priceEl.getAttribute('data-prev-max') || String(maxPrice));
      priceEl.setAttribute('data-prev-min', String(minPrice));
      priceEl.setAttribute('data-prev-max', String(maxPrice));
      if (prevMin === minPrice && prevMax === maxPrice) {
        priceEl.textContent =
          toPersianDigits(minPrice) + ' تا ' + toPersianDigits(maxPrice) + ' میلیون تومان';
      } else {
        priceEl.classList.remove('ahv-price-pop');
        void priceEl.offsetWidth;
        priceEl.classList.add('ahv-price-pop');
        var start = performance.now();
        var dur = 260;
        (function step(now) {
          var p = Math.min(1, (now - start) / dur);
          var ease = 1 - Math.pow(1 - p, 3);
          var cMin = Math.round((prevMin + (minPrice - prevMin) * ease) * 10) / 10;
          var cMax = Math.round((prevMax + (maxPrice - prevMax) * ease) * 10) / 10;
          priceEl.textContent =
            toPersianDigits(cMin) + ' تا ' + toPersianDigits(cMax) + ' میلیون تومان';
          if (p < 1) requestAnimationFrame(step);
        })(start);
      }
    }

    var durEl = document.querySelector('[data-calc-duration]');
    if (durEl) durEl.textContent = svc.duration[calcState.tier] || svc.duration.pro;

    document.querySelectorAll('[data-calc-service]').forEach(function (btn) {
      var active = btn.getAttribute('data-calc-service') === calcState.service;
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      if (active) {
        btn.classList.add('bg-[#0066CC]', 'text-white', 'shadow-sm');
        btn.classList.remove('bg-[#F4F8FF]', 'text-[#071933]', 'bg-[#0071E3]');
      } else {
        btn.classList.remove('bg-[#0066CC]', 'bg-[#0071E3]', 'text-white', 'shadow-sm');
        btn.classList.add('bg-[#F4F8FF]', 'text-[#071933]');
      }
    });

    document.querySelectorAll('[data-calc-tier]').forEach(function (btn) {
      var tKey = btn.getAttribute('data-calc-tier');
      var tInfo = tierMap[tKey];
      var tDesc = btn.querySelector('[data-tier-desc]');
      if (tInfo) {
        var tTitle = btn.querySelector('[data-tier-title]');
        if (tTitle) tTitle.textContent = tInfo.title;
        if (tDesc) tDesc.textContent = tInfo.desc;
      }
      var active = tKey === calcState.tier;
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      if (active) {
        btn.classList.add('bg-[#0066CC]', 'text-white', 'shadow-sm');
        btn.classList.remove('bg-[#F4F8FF]', 'text-[#071933]', 'bg-[#0071E3]');
        if (tDesc) {
          tDesc.classList.add('text-white/95');
          tDesc.classList.remove('text-[#42526E]', 'opacity-75', 'opacity-85');
        }
      } else {
        btn.classList.remove('bg-[#0066CC]', 'bg-[#0071E3]', 'text-white', 'shadow-sm');
        btn.classList.add('bg-[#F4F8FF]', 'text-[#071933]');
        if (tDesc) {
          tDesc.classList.add('text-[#42526E]');
          tDesc.classList.remove('text-white/95', 'opacity-75', 'opacity-85');
        }
      }
    });
  }

  document.querySelectorAll('[data-calc-service]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      calcState.service = btn.getAttribute('data-calc-service') || 'web';
      updateCalculator();
    });
  });

  document.querySelectorAll('[data-calc-tier]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      calcState.tier = btn.getAttribute('data-calc-tier') || 'pro';
      updateCalculator();
    });
  });

  document.querySelectorAll('[data-calc-addon]').forEach(function (cb) {
    cb.addEventListener('change', updateCalculator);
  });
  document.querySelectorAll('[data-compact-service]').forEach(function (card) {
    card.addEventListener('click', function () {
      var svcId = card.getAttribute('data-compact-service') || 'web';
      calcState.service = svcId;
      updateCalculator();
      var calcSection = document.getElementById('calculator');
      if (calcSection) calcSection.scrollIntoView({ behavior: 'smooth' });
      var calcCard = document.querySelector('[data-calc-card]');
      if (calcCard) {
        calcCard.classList.remove('ahv-calc-pulse');
        void calcCard.offsetWidth;
        calcCard.classList.add('ahv-calc-pulse');
      }
    });
  });

  var calcSubmit = document.querySelector('[data-calc-submit]');
  if (calcSubmit) {
    calcSubmit.addEventListener('click', function () {
      var svc = CALC_CONFIG[calcState.service] || CALC_CONFIG.web;
      var tier = TIER_MULT[calcState.tier] || TIER_MULT.pro;
      var priceText = (document.querySelector('[data-calc-price]')?.textContent || '').trim();

      var serviceSelect = document.getElementById('inline-service');
      if (serviceSelect) serviceSelect.value = svc.label;

      var briefInput = document.getElementById('inline-brief');
      var briefTxt = 'برآورد ' + svc.label + ' (' + tier.label + ') — ' + priceText;
      if (briefInput) {
        briefInput.value = briefTxt;
      }
      var summary = document.querySelector('[data-wizard-summary]');
      if (summary) summary.textContent = briefTxt;
      if (window.ahvGoWizardStep) window.ahvGoWizardStep(3);

      var contactSection = document.getElementById('contact');
      if (contactSection) contactSection.scrollIntoView({ behavior: 'smooth' });
      var nameInput = document.getElementById('inline-name');
      if (nameInput) setTimeout(function () { nameInput.focus(); }, 450);
    });
  }

  if (document.querySelector('[data-calc-price]')) {
    updateCalculator();
  }
  var inlineBtn = document.querySelector('[data-toggle-inline-form]');
  if (inlineBtn) {
    inlineBtn.addEventListener('click', function () {
      var box = document.getElementById('inline-contact-box');
      if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
      var nameInput = document.getElementById('inline-name');
      if (nameInput) setTimeout(function () { nameInput.focus(); }, 350);
    });
  }
  document.querySelectorAll('[data-faq-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var expanded = btn.getAttribute('aria-expanded') === 'true';
      var body = btn.parentElement.querySelector('[data-faq-body]');
      var icon = btn.querySelector('[data-faq-icon]');
      btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      if (body) body.classList.toggle('is-open', !expanded);
      if (icon) icon.textContent = expanded ? '+' : '−';
    });
  });

  document.querySelectorAll('[data-lp-explorer]').forEach(function (explorer) {
    var tabs = explorer.querySelectorAll('[data-lp-type-tab]');
    var panels = explorer.querySelectorAll('[data-lp-type-panel]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var target = tab.getAttribute('data-lp-type-tab');
        tabs.forEach(function (t) {
          var active = t === tab;
          t.setAttribute('aria-selected', active ? 'true' : 'false');
          t.classList.toggle('is-active', active);
        });
        panels.forEach(function (p) {
          var match = p.getAttribute('data-lp-type-panel') === target;
          p.classList.toggle('is-active', match);
          p.classList.toggle('hidden', !match);
        });
      });
    });
  });

  document.querySelectorAll('[data-lp-select-package]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var pkg = btn.getAttribute('data-lp-select-package') || '';
      var briefInput = document.getElementById('inline-brief');
      if (briefInput && pkg) briefInput.value = pkg;
      var summary = document.querySelector('[data-wizard-summary]');
      if (summary && pkg) summary.textContent = pkg;
      if (window.ahvGoWizardStep) window.ahvGoWizardStep(3);
      var box = document.getElementById('inline-contact-box') || document.getElementById('lp-contact-form');
      if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
      var nameInput = document.getElementById('inline-name');
      if (nameInput) setTimeout(function () { nameInput.focus(); }, 400);
    });
  });

  document.querySelectorAll('[data-lp-device-switch]').forEach(function (sw) {
    var frame = sw.closest('.ahv-lp-hero-frame');
    var btns = sw.querySelectorAll('[data-lp-device]');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var mode = btn.getAttribute('data-lp-device');
        btns.forEach(function (b) {
          var act = b === btn;
          b.classList.toggle('is-active', act);
          b.setAttribute('aria-pressed', act ? 'true' : 'false');
        });
        if (frame) frame.classList.toggle('is-mobile-preview', mode === 'mobile');
      });
    });
  });

  document.querySelectorAll('[data-lp-matcher]').forEach(function (matcher) {
    var goal = 'corporate';
    var tier = 'pro';
    var goalMap = {
      corporate: { tab: 'corporate', label: 'سایت شرکتی و معرفی', time: '۷ تا ۱۰ روز کاری', pkg: 'پلن تجاری / پریمیوم' },
      ecommerce: { tab: 'ecommerce', label: 'فروشگاه اینترنتی', time: '۱۰ تا ۳۰ روز کاری', pkg: 'پلن پریمیوم (حرفه‌ای)' },
      'service-landing': { tab: 'service-landing', label: 'سایت خدماتی و نوبت‌دهی', time: '۱۰ تا ۱۴ روز کاری', pkg: 'پلن تجاری یا پریمیوم' },
      custom: { tab: 'custom', label: 'سامانه و توسعه اختصاصی', time: '۳ تا ۸ هفته کاری', pkg: 'پلن اینترپرایز (سازمانی)' }
    };
    var tierLabels = {
      fast: 'شروع سریع و اقتصادی',
      pro: 'طراحی اختصاصی و سئو',
      custom: 'توسعه و API سفارشی'
    };
    var summaryEl = matcher.querySelector('[data-lp-match-summary]');
    var ctaEl = matcher.querySelector('[data-lp-match-cta]');

    function syncMatcher() {
      var info = goalMap[goal] || goalMap.corporate;
      if (summaryEl) {
        summaryEl.textContent = info.label + ' · ' + info.time + ' · پیشنهاد: ' + info.pkg;
      }
      if (ctaEl) {
        ctaEl.setAttribute('data-lp-select-package', info.label + ' (' + (tierLabels[tier] || '') + ')');
      }
      var targetTab = document.querySelector('[data-lp-type-tab="' + info.tab + '"]');
      if (targetTab) targetTab.click();
    }

    matcher.querySelectorAll('[data-lp-match-goal]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        goal = btn.getAttribute('data-lp-match-goal') || 'corporate';
        matcher.querySelectorAll('[data-lp-match-goal]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        syncMatcher();
      });
    });

    matcher.querySelectorAll('[data-lp-match-tier]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        tier = btn.getAttribute('data-lp-match-tier') || 'pro';
        matcher.querySelectorAll('[data-lp-match-tier]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        syncMatcher();
      });
    });
  });

  document.querySelectorAll('.ahv-lp-steps').forEach(function (wrap) {
    var steps = wrap.querySelectorAll('.ahv-lp-step');
    if (steps.length) steps[0].classList.add('is-active');
    steps.forEach(function (st) {
      function activate() {
        steps.forEach(function (s) { s.classList.toggle('is-active', s === st); });
      }
      st.addEventListener('mouseenter', activate);
      st.addEventListener('click', activate);
    });
  });

  if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.ahv-lp-outcome-card, .ahv-lp-pkg:not(.ahv-lp-pkg-featured)').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
      });
    });
  }

  document.querySelectorAll('[data-lp-wizard]').forEach(function (wiz) {
    var state = { type: 'سایت شرکتی', budget: 'تا ۲۰ میلیون', time: 'عادی (۳ تا ۵ هفته)' };
    var panes = wiz.querySelectorAll('[data-wizard-pane]');
    var navs = wiz.querySelectorAll('[data-wizard-nav]');
    var bar = wiz.querySelector('[data-wizard-bar]');
    var counter = wiz.querySelector('[data-wizard-counter]');
    var summary = wiz.querySelector('[data-wizard-summary]');
    var briefInput = document.getElementById('inline-brief');

    function syncSummary() {
      var txt = state.type + ' · ' + state.budget + ' · ' + state.time;
      if (briefInput) briefInput.value = txt;
      if (summary) summary.textContent = txt;
    }

    function goStep(step) {
      var s = parseInt(step, 10) || 1;
      panes.forEach(function (p) {
        p.classList.toggle('hidden', parseInt(p.getAttribute('data-wizard-pane'), 10) !== s);
      });
      navs.forEach(function (n) {
        var active = parseInt(n.getAttribute('data-wizard-nav'), 10) === s;
        n.classList.toggle('text-[#0066CC]', active);
        n.classList.toggle('text-[#42526E]', !active);
        n.classList.toggle('font-bold', active);
      });
      if (bar) bar.style.width = (s === 1 ? '33.33%' : s === 2 ? '66.66%' : '100%');
      if (counter) counter.textContent = 'گام ' + (s === 1 ? '۱' : s === 2 ? '۲' : '۳') + ' از ۳';
      if (s === 3) {
        var nameEl = document.getElementById('inline-name');
        if (nameEl) setTimeout(function () { nameEl.focus(); }, 150);
      }
    }
    window.ahvGoWizardStep = goStep;

    navs.forEach(function (n) {
      n.addEventListener('click', function () { goStep(n.getAttribute('data-wizard-nav')); });
    });
    wiz.querySelectorAll('[data-wizard-prev], [data-wizard-next]').forEach(function (b) {
      b.addEventListener('click', function () {
        goStep(b.getAttribute('data-wizard-prev') || b.getAttribute('data-wizard-next'));
      });
    });

    wiz.querySelectorAll('[data-wizard-type]').forEach(function (opt) {
      opt.addEventListener('click', function () {
        state.type = opt.getAttribute('data-wizard-type') || 'سایت شرکتی';
        wiz.querySelectorAll('[data-wizard-type]').forEach(function (o) {
          var act = o === opt;
          o.classList.toggle('border-[#0066CC]', act);
          o.classList.toggle('bg-[#F4F8FF]', act);
          o.classList.toggle('border-[#071933]/10', !act);
          o.classList.toggle('bg-[#F7FAFF]', !act);
        });
        syncSummary();
        goStep(2);
      });
    });

    wiz.querySelectorAll('[data-wizard-budget]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.budget = btn.getAttribute('data-wizard-budget') || '';
        wiz.querySelectorAll('[data-wizard-budget]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        syncSummary();
      });
    });

    wiz.querySelectorAll('[data-wizard-time]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.time = btn.getAttribute('data-wizard-time') || '';
        wiz.querySelectorAll('[data-wizard-time]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        syncSummary();
      });
    });
  });

  document.querySelectorAll('[data-lp-faq-wrap]').forEach(function (wrap) {
    var catBtns = wrap.querySelectorAll('[data-faq-cat]');
    var items = wrap.querySelectorAll('[data-faq-item]');
    catBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var cat = btn.getAttribute('data-faq-cat') || 'all';
        catBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        items.forEach(function (it) {
          var show = cat === 'all' || it.getAttribute('data-faq-item-cat') === cat;
          it.classList.toggle('hidden', !show);
        });
      });
    });
  });

  document.querySelectorAll('[data-blog-carousel]').forEach(function (wrap) {
    var track = wrap.querySelector('[data-blog-carousel-track]');
    var prevBtn = wrap.querySelector('[data-blog-carousel-prev]');
    var nextBtn = wrap.querySelector('[data-blog-carousel-next]');
    if (!track) return;

    function enableScroll() {
      if (!track.classList.contains('is-scrollable')) {
        track.classList.add('is-scrollable');
      }
    }

    if ('IntersectionObserver' in window) {
      var bcIo = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            enableScroll();
            bcIo.unobserve(wrap);
          }
        });
      }, { rootMargin: '120px 0px' });
      bcIo.observe(wrap);
    } else {
      enableScroll();
    }

    function getStep() {
      var item = track.querySelector('.ahv-blog-carousel-item');
      return item ? item.getBoundingClientRect().width + 20 : 360;
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        enableScroll();
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        enableScroll();
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
      });
    }
  });

  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var delay = parseInt(entry.target.getAttribute('data-reveal-delay') || '0', 10);
            setTimeout(function () {
              entry.target.classList.add('ahv-revealed');
            }, delay);
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      revealEls.forEach(function (el) {
        var rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.95) {
          el.classList.add('ahv-revealed');
        } else {
          io.observe(el);
        }
      });
    } else {
      revealEls.forEach(function (el) { el.classList.add('ahv-revealed'); });
    }
  }

  var progressBar = document.querySelector('[data-scroll-progress]');
  if (progressBar) {
    var updateProgress = function () {
      var doc = document.documentElement;
      var maxScroll = doc.scrollHeight - window.innerHeight;
      var ratio = maxScroll > 0 ? Math.min(1, Math.max(0, window.scrollY / maxScroll)) : 0;
      progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
    };
    window.addEventListener('scroll', function () { requestAnimationFrame(updateProgress); }, { passive: true });
    updateProgress();
  }

  var heroTilt = document.querySelector('[data-hero-tilt]');
  if (heroTilt && window.matchMedia('(pointer: fine)').matches) {
    heroTilt.addEventListener('mousemove', function (e) {
      var r = heroTilt.getBoundingClientRect();
      var dx = (e.clientX - r.left) / r.width - 0.5;
      var dy = (e.clientY - r.top) / r.height - 0.5;
      heroTilt.style.transform =
        'perspective(1100px) rotateY(' + (dx * 5).toFixed(2) + 'deg) rotateX(' + (-dy * 5).toFixed(2) + 'deg)';
    });
    heroTilt.addEventListener('mouseleave', function () {
      heroTilt.style.transform = 'perspective(1100px) rotateY(0deg) rotateX(0deg)';
    });
  }

  document.querySelectorAll('.ahv-sheen-card').forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
      card.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
    });
  });

  var countEls = document.querySelectorAll('[data-count-target]');
  if (countEls.length && 'IntersectionObserver' in window) {
    var countIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var target = parseFloat(el.getAttribute('data-count-target') || '0');
        var suffix = el.getAttribute('data-count-suffix') || '';
        var isFloat = String(target).indexOf('.') !== -1;
        var t0 = performance.now();
        var dur = 900;
        (function tick(now) {
          var p = Math.min(1, (now - t0) / dur);
          var ease = 1 - Math.pow(1 - p, 3);
          var val = target * ease;
          var formatted = isFloat ? val.toFixed(1) : String(Math.round(val));
          el.textContent = toPersianDigits(formatted) + suffix;
          if (p < 1) requestAnimationFrame(tick);
        })(t0);
        countIo.unobserve(el);
      });
    }, { threshold: 0.35 });
    countEls.forEach(function (el) { countIo.observe(el); });
  }

  var fcBtn = document.querySelector('[data-fastcall-toggle]');
  var fcMenu = document.querySelector('[data-fastcall-menu]');
  var fcTimer = null;
  function setFastCall(open) {
    if (!fcBtn || !fcMenu) return;
    clearTimeout(fcTimer);
    fcBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      fcMenu.classList.remove('hidden');
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          fcMenu.classList.add('is-open');
        });
      });
    } else {
      fcMenu.classList.remove('is-open');
      fcTimer = setTimeout(function () {
        if (!fcMenu.classList.contains('is-open')) {
          fcMenu.classList.add('hidden');
        }
      }, 240);
    }
  }
  if (fcBtn && fcMenu) {
    fcBtn.addEventListener('click', function () {
      var isOpen = fcBtn.getAttribute('aria-expanded') === 'true';
      setFastCall(!isOpen);
    });
    document.addEventListener('click', function (e) {
      if (!fcBtn.contains(e.target) && !fcMenu.contains(e.target)) {
        setFastCall(false);
      }
    });
  }

  var statusEl = document.querySelector('[data-studio-status]');
  if (statusEl) {
    try {
      var tehranHour = Number(new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Tehran', hour: 'numeric', hour12: false }).format(new Date()));
      var tehranDay = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Tehran', weekday: 'short' }).format(new Date());
      var isWorkDay = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed'].indexOf(tehranDay) !== -1;
      statusEl.textContent = (isWorkDay && tehranHour >= 9 && tehranHour < 17) ? '● آنلاین و آماده پاسخگویی' : 'ثبت پیام ۲۴ ساعته';
    } catch (e) {}
  }

  if (window.matchMedia('(pointer: fine)').matches) {
    var clamp = function (v, min, max) { return Math.max(min, Math.min(max, v)); };
    document.querySelectorAll('.ahv-magnetic').forEach(function (el) {
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var x = clamp((e.clientX - r.left - r.width / 2) * 0.14, -5, 5);
        var y = clamp((e.clientY - r.top - r.height / 2) * 0.18, -5, 5);
        el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0)';
      });
      el.addEventListener('mouseleave', function () {
        el.style.transform = '';
      });
    });
  }
  var modal = document.getElementById('ahvazsite-consult-modal');
  var modalTimer = null;
  function openModal() {
    if (!modal) return;
    clearTimeout(modalTimer);
    setFastCall(false);
    setMobileMenu(false);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        modal.classList.add('is-open');
      });
    });
  }
  function closeModal() {
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
    modalTimer = setTimeout(function () {
      if (!modal.classList.contains('is-open')) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
    }, 280);
  }
  document.querySelectorAll('[data-open-consult]').forEach(function (btn) {
    btn.addEventListener('click', openModal);
  });
  document.querySelectorAll('[data-close-consult]').forEach(function (btn) {
    btn.addEventListener('click', closeModal);
  });
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeModal();
    });
  }
  var rcConfig = (window.AHVAZSITE_WP && window.AHVAZSITE_WP.recaptcha) ? window.AHVAZSITE_WP.recaptcha : null;
  var rcScriptPromise = null;
  function loadRecaptchaScript() {
    if (!rcConfig || !rcConfig.enabled || !rcConfig.siteKey) return Promise.resolve(false);
    if (window.grecaptcha && (rcConfig.version === 'v2' ? typeof window.grecaptcha.render === 'function' : typeof window.grecaptcha.execute === 'function')) {
      return Promise.resolve(true);
    }
    if (rcScriptPromise) return rcScriptPromise;
    rcScriptPromise = new Promise(function (resolve) {
      var s = document.createElement('script');
      s.async = true;
      s.defer = true;
      s.src = rcConfig.version === 'v2'
        ? 'https://www.google.com/recaptcha/api.js?render=explicit&hl=fa'
        : ('https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(rcConfig.siteKey));
      s.onload = function () {
        if (window.grecaptcha && window.grecaptcha.ready) {
          window.grecaptcha.ready(function () { resolve(true); });
        } else {
          resolve(true);
        }
      };
      s.onerror = function () { resolve(false); };
      document.head.appendChild(s);
    });
    return rcScriptPromise;
  }

  function ensureV2Widget(form) {
    if (!rcConfig || !rcConfig.enabled || rcConfig.version !== 'v2' || !rcConfig.siteKey) return;
    if (form.dataset.rcWidgetId) return;
    var slot = form.querySelector('[data-rc-v2-slot]');
    if (!slot) {
      slot = document.createElement('div');
      slot.setAttribute('data-rc-v2-slot', '1');
      slot.className = 'my-2 flex justify-center';
      var errNode = form.querySelector('[data-form-error]');
      if (errNode && errNode.parentNode) {
        errNode.parentNode.insertBefore(slot, errNode);
      } else {
        form.appendChild(slot);
      }
    }
    loadRecaptchaScript().then(function (ok) {
      if (!ok || form.dataset.rcWidgetId || !window.grecaptcha || typeof window.grecaptcha.render !== 'function') return;
      try {
        var wid = window.grecaptcha.render(slot, { sitekey: rcConfig.siteKey });
        form.dataset.rcWidgetId = String(wid);
      } catch (err) {}
    });
  }

  function getFormRecaptchaToken(form) {
    if (!rcConfig || !rcConfig.enabled || !rcConfig.siteKey) return Promise.resolve('');
    if (rcConfig.version === 'v2') {
      ensureV2Widget(form);
      if (form.dataset.rcWidgetId && window.grecaptcha && typeof window.grecaptcha.getResponse === 'function') {
        return Promise.resolve(window.grecaptcha.getResponse(Number(form.dataset.rcWidgetId)) || '');
      }
      return Promise.resolve('');
    }
    return loadRecaptchaScript().then(function (ok) {
      if (!ok || !window.grecaptcha || typeof window.grecaptcha.execute !== 'function') return '';
      return new Promise(function (resolve) {
        window.grecaptcha.ready(function () {
          window.grecaptcha.execute(rcConfig.siteKey, { action: 'inquiry_form' })
            .then(function (tok) { resolve(tok || ''); })
            .catch(function () { resolve(''); });
        });
      });
    });
  }

  function normalizeDigits(str) {
    return String(str || '')
      .replace(/[۰-۹]/g, function (d) { return String('۰۱۲۳۴۵۶۷۸۹'.indexOf(d)); })
      .replace(/[٠-٩]/g, function (d) { return String('٠١٢٣٤٥٦٧٨٩'.indexOf(d)); });
  }

  document.querySelectorAll('[data-inquiry-form]').forEach(function (form) {
    var primed = false;
    function primeRecaptcha() {
      if (primed || !rcConfig || !rcConfig.enabled || !rcConfig.siteKey) return;
      primed = true;
      if (rcConfig.version === 'v2') {
        ensureV2Widget(form);
      } else {
        loadRecaptchaScript();
      }
    }
    form.addEventListener('focusin', primeRecaptcha, { passive: true });
    form.addEventListener('pointerdown', primeRecaptcha, { passive: true });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = (form.querySelector('[name="name"]')?.value || '').trim();
      var contact = normalizeDigits((form.querySelector('[name="contact"]')?.value || '').trim());
      var service = (form.querySelector('[name="service"]')?.value || '').trim();
      var brief = (form.querySelector('[name="brief"]')?.value || '').trim();
      var pageUrl = (form.querySelector('[name="page_url"]')?.value || window.location.href || '').trim();
      var pageTitle = (form.querySelector('[name="page_title"]')?.value || document.title || '').trim();
      var hasBriefInput = !!form.querySelector('textarea[name="brief"], input[type="text"][name="brief"]');
      var errEl = form.querySelector('[data-form-error]');
      var submitBtn = form.querySelector('button[type="submit"]');
      var origSubmitText = submitBtn ? submitBtn.textContent : '';

      if (name.length < 2 || contact.length < 5 || (hasBriefInput && brief.length < 5)) {
        if (errEl) {
          errEl.textContent = hasBriefInput
            ? 'لطفاً نام، شماره تماس/ایمیل و توضیح کوتاه پروژه را وارد کنید.'
            : 'لطفاً نام و شماره تماس معتبر وارد کنید.';
          errEl.classList.remove('hidden');
        }
        return;
      }
      if (!brief) {
        brief = pageTitle ? ('درخواست مشاوره از صفحه: ' + pageTitle) : 'درخواست مشاوره سریع';
      }
      if (errEl) errEl.classList.add('hidden');

      var container = form.closest('[data-consult-form-wrap]');
      var successEl = container ? container.parentElement.querySelector('[data-consult-success]') : null;

      if (window.AHVAZSITE_WP && window.AHVAZSITE_WP.ajaxUrl) {
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = 'در حال ثبت درخواست...';
        }
        getFormRecaptchaToken(form).then(function (rcToken) {
          if (rcConfig && rcConfig.enabled && rcConfig.version === 'v2' && !rcToken) {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.textContent = origSubmitText;
            }
            if (errEl) {
              errEl.textContent = 'لطفاً تیک «من ربات نیستم» را بزنید.';
              errEl.classList.remove('hidden');
            }
            return;
          }
          var params = new URLSearchParams({
            action: 'ahvazsite_inquiry',
            nonce: window.AHVAZSITE_WP.nonce || '',
            name: name,
            contact: contact,
            service: service,
            brief: brief,
            page_url: pageUrl,
            page_title: pageTitle,
            recaptcha_token: rcToken || ''
          });
          fetch(window.AHVAZSITE_WP.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
          })
            .then(function (res) {
              return res.json().catch(function () { return {}; }).then(function (data) {
                if (!res.ok || (data && data.success === false)) {
                  var msg = (data && data.data && data.data.message) ? data.data.message : 'خطا در ارسال درخواست. لطفاً مجدداً تلاش کنید.';
                  throw new Error(msg);
                }
                if (container) container.classList.add('hidden');
                if (successEl) successEl.classList.remove('hidden');
              });
            })
            .catch(function (err) {
              if (rcConfig && rcConfig.version === 'v2' && form.dataset.rcWidgetId && window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                try { window.grecaptcha.reset(Number(form.dataset.rcWidgetId)); } catch (e2) {}
              }
              if (errEl) {
                errEl.textContent = (err && err.message) ? err.message : 'خطا در ارسال درخواست. لطفاً مجدداً تلاش کنید.';
                errEl.classList.remove('hidden');
              }
            })
            .finally(function () {
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = origSubmitText;
              }
            });
        });
        return;
      }

      if (container) container.classList.add('hidden');
      if (successEl) successEl.classList.remove('hidden');
    });
  });

  document.querySelectorAll('[data-reset-inquiry]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var successBox = btn.closest('[data-consult-success]');
      var root = successBox ? successBox.parentElement : null;
      var wrap = root ? root.querySelector('[data-consult-form-wrap]') : null;
      var form = wrap ? wrap.querySelector('[data-inquiry-form]') : null;
      if (form) form.reset();
      if (successBox) successBox.classList.add('hidden');
      if (wrap) wrap.classList.remove('hidden');
      if (wrap && wrap.hasAttribute('data-lp-wizard') && window.ahvGoWizardStep) {
        window.ahvGoWizardStep(1);
      }
    });
  });

  var seoToggle = document.querySelector('[data-seo-toggle]');
  var seoBody = document.querySelector('[data-seo-body]');
  var seoFade = document.querySelector('[data-seo-fade]');
  var seoLbl = document.querySelector('[data-seo-toggle-label]');
  var seoIcon = document.querySelector('[data-seo-toggle-icon]');
  if (seoToggle && seoBody) {
    seoToggle.addEventListener('click', function () {
      var expanded = seoToggle.getAttribute('aria-expanded') === 'true';
      if (expanded) {
        seoBody.style.maxHeight = '150px';
        seoToggle.setAttribute('aria-expanded', 'false');
        if (seoFade) seoFade.style.opacity = '1';
        if (seoLbl) seoLbl.textContent = 'مطالعه ادامه مطلب';
        if (seoIcon) seoIcon.textContent = '⌄';
      } else {
        seoBody.style.maxHeight = seoBody.scrollHeight + 'px';
        seoToggle.setAttribute('aria-expanded', 'true');
        if (seoFade) seoFade.style.opacity = '0';
        if (seoLbl) seoLbl.textContent = 'بستن متن';
        if (seoIcon) seoIcon.textContent = '⌃';
      }
    });
  }

  var TIMELINE_DATA = {
    'step1': {
      badge: 'آغاز مسیر در اهواز',
      title: 'تاسیس استودیو و اولین پروژه‌های اختصاصی',
      desc: 'شروع فعالیت تخصصی در کیانپارس اهواز با تمرکز بر طراحی رابط کاربری تمیز و جایگزینی کدنویسی اختصاصی به‌جای قالب‌های آماده.',
      width: '28%'
    },
    'step2': {
      badge: 'توسعه پلتفرم‌های فروشگاهی',
      title: 'ورود به تجارت الکترونیک و سامانه‌های آنلاین',
      desc: 'طراحی و پیاده‌سازی فروشگاه‌های اینترنتی پرسرعت و پلتفرم‌های آموزشی با اتصال مستقیم به درگاه‌های بانکی و پیامکی.',
      width: '55%'
    },
    'step3': {
      badge: 'مهندسی اپلیکیشن و سئو',
      title: 'تکمیل تیم یکپارچه طراحی، موبایل و سئو',
      desc: 'ارائه خدمات سئو تکنیکال و توسعه اپلیکیشن‌های بومی iOS و اندروید در کنار طراحی وب برای رشد چندکاناله مشتریان.',
      width: '78%'
    },
    'step4': {
      badge: 'استاندارد امروز',
      title: 'بیش از ۱۲۰ پروژه موفق در سراسر ایران',
      desc: 'همراهی مستمر با برندهای پیشرو در خوزستان و سراسر کشور با تمرکز بر سرعت زیر یک ثانیه و طراحی اختصاصی.',
      width: '100%'
    }
  };
  var tlTabs = document.querySelectorAll('[data-timeline-tab]');
  if (tlTabs.length) {
    tlTabs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var yr = btn.getAttribute('data-timeline-tab');
        var item = TIMELINE_DATA[yr];
        if (!item) return;
        tlTabs.forEach(function (b) {
          var active = b.getAttribute('data-timeline-tab') === yr;
          b.setAttribute('aria-selected', active ? 'true' : 'false');
          b.classList.toggle('bg-[#0071E3]', active);
          b.classList.toggle('text-white', active);
          b.classList.toggle('font-bold', active);
          b.classList.toggle('shadow-2xs', active);
          b.classList.toggle('text-[#42526E]', !active);
        });
        var bEl = document.querySelector('[data-timeline-badge]');
        var tEl = document.querySelector('[data-timeline-title]');
        var dEl = document.querySelector('[data-timeline-desc]');
        var barEl = document.querySelector('[data-timeline-bar]');
        if (bEl) bEl.textContent = item.badge;
        if (tEl) tEl.textContent = item.title;
        if (dEl) dEl.textContent = item.desc;
        if (barEl) barEl.style.width = item.width;
      });
    });
  }

  document.querySelectorAll('[data-copy-text]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var val = btn.getAttribute('data-copy-text') || '';
      if (!val) return;
      var labelEl = btn.querySelector('[data-copy-label]') || btn;
      var showCopied = function () {
        var orig = labelEl.textContent;
        labelEl.textContent = 'کپی شد ✓';
        setTimeout(function () { labelEl.textContent = orig; }, 1600);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val).then(showCopied).catch(function () {});
      } else {
        try {
          var ta = document.createElement('textarea');
          ta.value = val;
          ta.style.position = 'fixed';
          ta.style.opacity = '0';
          document.body.appendChild(ta);
          ta.select();
          document.execCommand('copy');
          document.body.removeChild(ta);
          showCopied();
        } catch (e) {}
      }
    });
  });
})();

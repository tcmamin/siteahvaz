import { useState } from 'react';
import { ArrowUpLeft, ExternalLink, MapPin } from 'lucide-react';
import {
  PROJECTS,
  type ProjectCategory,
  type ProjectItem,
} from '../data/studioData';
import { filterProjects } from '../utils/studioLogic';

const FILTER_OPTIONS: { id: ProjectCategory; label: string }[] = [
  { id: 'all', label: 'همه پروژه‌ها' },
  { id: 'platform', label: 'پلتفرم‌ها' },
  { id: 'website', label: 'وب‌سایت‌ها' },
];

function ProjectFullBleedStage({ project }: { project: ProjectItem }) {
  const themeStyles: Record<
    ProjectItem['theme'],
    {
      backdrop: string;
      accent: string;
      badge: string;
      headline: string;
      sub: string;
      metricA: string;
      metricB: string;
    }
  > = {
    gold: {
      backdrop: 'from-[#2A2215] via-[#17130D] to-[#0A0908]',
      accent: '#E6C27A',
      badge: 'معاملات آنلاین طلا',
      headline: 'خرید و فروش لحظه‌ای طلا با امنیت بانکی',
      sub: 'مظنه به‌روز · تحویل فیزیکی و کیف پول دیجیتال',
      metricA: 'مظنه لحظه‌ای',
      metricB: 'تسویه آنی',
    },
    emerald: {
      backdrop: 'from-[#0F2C27] via-[#0B1E1B] to-[#071110]',
      accent: '#5EEAD4',
      badge: 'آکادمی مهندسی عمران',
      headline: 'آموزش تخصصی پروژه‌محور برای مهندسان',
      sub: 'دوره‌های ویدیویی · آزمون آنلاین · گواهی معتبر',
      metricA: '+۴۵ دوره تخصصی',
      metricB: 'پنل دانشجویی',
    },
    indigo: {
      backdrop: 'from-[#1F183D] via-[#131024] to-[#090812]',
      accent: '#A78BFA',
      badge: 'زیرساخت ارتباطی و پیامک',
      headline: 'ارسال سریع پیامک خدماتی و وب‌سرویس هوشمند',
      sub: 'اتصال مستقیم API · گزارش تحویل لحظه‌ای',
      metricA: '۹۹.۹٪ پایداری خط',
      metricB: 'وب‌سرویس اختصاصی',
    },
    sky: {
      backdrop: 'from-[#0E2438] via-[#0C1A26] to-[#071018]',
      accent: '#7DD3FC',
      badge: 'کلینیک تخصصی دندانپزشکی',
      headline: 'لبخندی با اطمینان و نوبت‌دهی آنلاین سریع',
      sub: 'معرفی درمان‌های زیبایی · مشاوره و رزرو وقت',
      metricA: 'نوبت‌دهی آنلاین',
      metricB: 'کیانپارس اهواز',
    },
  };

  const t = themeStyles[project.theme];

  return (
    <div
      data-testid="project-stage-preview"
      className={`relative flex h-full min-h-[540px] flex-col justify-between overflow-hidden bg-gradient-to-br ${t.backdrop} p-7 sm:p-12 lg:min-h-[720px] lg:p-14`}
    >
      {/* Subtle architectural architectural grid reflection */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 opacity-20"
        style={{
          backgroundImage:
            'linear-gradient(to left, rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.08) 1px, transparent 1px)',
          backgroundSize: '64px 64px',
        }}
      />

      {/* Top Meta Bar */}
      <div className="relative flex items-center justify-between gap-4">
        <span style={{ color: t.accent }} className="text-[13px] font-medium">
          {t.badge} · {project.year}
        </span>

        <a
          href={project.url}
          target="_blank"
          rel="noopener noreferrer"
          className="inline-flex min-h-[40px] items-center gap-2 rounded-full bg-white px-5 py-2 text-[13px] font-bold text-[#1D1D1F] transition-colors hover:bg-[#F5F5F7]"
        >
          <span>مشاهده وب‌سایت</span>
          <ExternalLink className="h-3.5 w-3.5" aria-hidden="true" />
        </a>
      </div>

      {/* Centerpiece Apple Safari Showcase Frame */}
      <div className="relative my-8 rounded-[26px] border border-white/15 bg-black/55 p-4 shadow-[0_32px_90px_rgba(0,0,0,0.55)] backdrop-blur-2xl sm:p-6">
        <div className="flex items-center justify-between border-b border-white/10 pb-3.5">
          <div className="flex items-center gap-1.5" aria-hidden="true">
            <span className="h-2.5 w-2.5 rounded-full bg-white/30" />
            <span className="h-2.5 w-2.5 rounded-full bg-white/15" />
            <span className="h-2.5 w-2.5 rounded-full bg-white/15" />
          </div>
          <span
            dir="ltr"
            className="rounded-lg bg-white/[0.08] px-3.5 py-1 text-[11px] font-medium text-white/80"
          >
            {project.domain}
          </span>
          <span dir="ltr" className="hidden text-[10px] tracking-widest text-white/45 sm:inline">
            {project.englishBrand}
          </span>
        </div>

        <div className="mt-6">
          <h4 className="max-w-lg text-[23px] font-bold leading-[1.45] text-white sm:text-[28px]">
            {t.headline}
          </h4>
          <p className="mt-2.5 text-[13px] text-white/75">{t.sub}</p>

          <div className="mt-7 grid grid-cols-2 gap-3.5">
            <div className="rounded-2xl border border-white/10 bg-white/[0.06] p-4">
              <div className="text-[11px] text-white/60">ویژگی محوری</div>
              <div className="mt-1.5 text-[15px] font-bold text-white">
                {t.metricA}
              </div>
            </div>
            <div className="rounded-2xl border border-white/10 bg-white/[0.06] p-4">
              <div className="text-[11px] text-white/60">نتیجه کلیدی</div>
              <div
                style={{ color: t.accent }}
                className="tabular-persian mt-1.5 text-[15px] font-bold"
              >
                {project.metricValue}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Bottom Summary + Unboxed Highlights */}
      <div className="relative">
        <p className="max-w-xl text-[14px] leading-[1.85] text-white/80">
          {project.summary}
        </p>
        <div className="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-white/15 pt-4 text-[12px] text-white/65">
          {project.highlights.map((item, idx) => (
            <span key={item} className="inline-flex items-center gap-2">
              {idx > 0 && <span aria-hidden="true">·</span>}
              <span>{item}</span>
            </span>
          ))}
        </div>
      </div>
    </div>
  );
}

export function ProjectsShowcaseSection() {
  const [category, setCategory] = useState<ProjectCategory>('all');
  const filteredProjects = filterProjects(PROJECTS, category);
  const [activeId, setActiveId] = useState<string>(PROJECTS[0].id);

  const activeProject =
    filteredProjects.find((p) => p.id === activeId) ?? filteredProjects[0];

  const handleFilterChange = (nextCategory: ProjectCategory) => {
    setCategory(nextCategory);
    const nextList = filterProjects(PROJECTS, nextCategory);
    if (nextList.length > 0 && !nextList.some((p) => p.id === activeId)) {
      setActiveId(nextList[0].id);
    }
  };

  return (
    <section id="works" className="w-full bg-[#000000] text-white">
      {/* Exact Spaciaz Edge-to-Edge 50/50 Dark Split */}
      <div className="grid grid-cols-1 lg:grid-cols-2">
        {/* Editorial Black Panel (Right Half in RTL) */}
        <div className="flex flex-col justify-between px-6 py-16 sm:px-12 lg:px-16 lg:py-24">
          <div>
            <p className="text-[13px] font-medium text-[#2997FF]">
              پروژه‌های منتخب
            </p>
            <h2 className="mt-3 max-w-md text-[clamp(2rem,3.8vw,3.2rem)] font-bold leading-[1.3] tracking-tight text-white">
              طراحی‌های ماندگار، تجربه‌های واقعی
            </h2>

            {/* Segmented Filter Control */}
            <div
              role="tablist"
              aria-label="فیلتر دسته‌بندی پروژه‌ها"
              className="mt-7 inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/[0.05] p-1"
            >
              {FILTER_OPTIONS.map((option) => {
                const active = category === option.id;
                return (
                  <button
                    key={option.id}
                    type="button"
                    role="tab"
                    aria-selected={active}
                    onClick={() => handleFilterChange(option.id)}
                    className={`min-h-[38px] cursor-pointer whitespace-nowrap rounded-full px-4 py-1.5 text-[13px] font-medium transition-all duration-200 ${
                      active
                        ? 'bg-white text-[#1D1D1F]'
                        : 'text-white/70 hover:text-white'
                    }`}
                  >
                    {option.label}
                  </button>
                );
              })}
            </div>
          </div>

          {/* Spaciaz Giant Outlined Numbered Project Switcher */}
          <div className="mt-12 space-y-4" data-testid="projects-list">
            {filteredProjects.map((project) => {
              const isSelected = project.id === activeProject.id;
              return (
                <button
                  key={project.id}
                  type="button"
                  aria-current={isSelected ? 'true' : undefined}
                  onClick={() => setActiveId(project.id)}
                  className={`group flex w-full cursor-pointer items-center gap-6 border-b pb-5 pt-2 text-right transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2997FF] ${
                    isSelected
                      ? 'border-white/60'
                      : 'border-white/12 opacity-65 hover:opacity-100'
                  }`}
                >
                  <span
                    className={`tabular-persian shrink-0 text-[48px] font-bold leading-none sm:text-[58px] ${
                      isSelected
                        ? 'project-outline-num-active'
                        : 'project-outline-num'
                    }`}
                  >
                    {project.number}
                  </span>

                  <div className="min-w-0 flex-1">
                    <div className="flex items-center gap-1.5 text-[12px] text-[#60A5FA]">
                      <MapPin className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                      <span>{project.location}</span>
                      <span aria-hidden="true">·</span>
                      <span className="text-white/65">{project.metricValue}</span>
                    </div>
                    <h3 className="mt-1.5 text-[20px] font-bold text-white sm:text-[22px]">
                      {project.title}
                    </h3>
                    <p className="mt-0.5 text-[13px] text-white/65">
                      {project.categoryLabel}
                    </p>
                  </div>

                  <span
                    className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition-colors ${
                      isSelected
                        ? 'bg-[#0071E3] text-white'
                        : 'bg-white/[0.08] text-white/70 group-hover:bg-white group-hover:text-[#1D1D1F]'
                    }`}
                    aria-hidden="true"
                  >
                    <ArrowUpLeft className="h-4 w-4" />
                  </span>
                </button>
              );
            })}
          </div>
        </div>

        {/* Full-Bleed Showcase Panel (Left Half in RTL) */}
        <div>
          {activeProject && <ProjectFullBleedStage project={activeProject} />}
        </div>
      </div>
    </section>
  );
}

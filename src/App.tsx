import { useCallback, useEffect, useState } from 'react';
import { Navbar } from './components/Navbar';
import { HeroSection } from './components/HeroSection';
import { AboutMetricsSection } from './components/AboutMetricsSection';
import { ServicesBentoSection } from './components/ServicesBentoSection';
import { ProjectsShowcaseSection } from './components/ProjectsShowcaseSection';
import { ProcessAndValueSection } from './components/ProcessAndValueSection';
import { TestimonialsSection } from './components/TestimonialsSection';
import { ConsultationSection } from './components/ConsultationSection';
import { ConsultationModal } from './components/ConsultationModal';
import { Footer } from './components/Footer';
import { AboutPage } from './components/AboutPage';
import { ContactPage } from './components/ContactPage';
import { SERVICES } from './data/studioData';
import {
  getPagePath,
  resolvePageFromLocation,
  type PageId,
} from './utils/pageRouter';

export default function App() {
  const [currentPage, setCurrentPage] = useState<PageId>(() =>
    resolvePageFromLocation()
  );
  const [consultModalOpen, setConsultModalOpen] = useState(false);
  const [selectedService, setSelectedService] = useState<string>(
    SERVICES[0].shortTitle
  );

  useEffect(() => {
    const onPopState = () => {
      setCurrentPage(resolvePageFromLocation());
    };
    window.addEventListener('popstate', onPopState);
    return () => window.removeEventListener('popstate', onPopState);
  }, []);

  const handleNavigate = useCallback((page: PageId, hash?: string) => {
    const basePath = getPagePath(page);
    const targetUrl = hash ? `${basePath}${hash}` : basePath;
    if (window.location.pathname + window.location.hash !== targetUrl) {
      window.history.pushState({}, '', targetUrl);
    }
    setCurrentPage(page);

    if (hash) {
      const id = hash.replace(/^#/, '');
      window.setTimeout(() => {
        const el = document.getElementById(id);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' });
        }
      }, 60);
    } else {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }, []);

  const handleSelectServiceForInquiry = (serviceTitle: string) => {
    setSelectedService(serviceTitle);
    const contactEl = document.getElementById('contact');
    if (contactEl) {
      contactEl.scrollIntoView({ behavior: 'smooth' });
    } else {
      handleNavigate('contact');
    }
  };

  return (
    <div className="min-h-screen bg-white text-[#1D1D1F]">
      <Navbar
        currentPage={currentPage}
        onNavigate={handleNavigate}
        onOpenConsult={() => setConsultModalOpen(true)}
      />

      <main>
        {currentPage === 'home' && (
          <>
            <HeroSection onOpenConsult={() => setConsultModalOpen(true)} />
            <AboutMetricsSection />
            <ServicesBentoSection
              onSelectServiceForInquiry={handleSelectServiceForInquiry}
            />
            <ProjectsShowcaseSection />
            <ProcessAndValueSection />
            <TestimonialsSection />
            <ConsultationSection selectedService={selectedService} />
          </>
        )}

        {currentPage === 'about' && (
          <AboutPage
            onNavigate={handleNavigate}
            onOpenConsult={() => setConsultModalOpen(true)}
          />
        )}

        {currentPage === 'contact' && (
          <ContactPage
            selectedService={selectedService}
            onNavigate={handleNavigate}
          />
        )}
      </main>

      <Footer
        onNavigate={handleNavigate}
        onOpenConsult={() => setConsultModalOpen(true)}
      />

      <ConsultationModal
        open={consultModalOpen}
        initialService={selectedService}
        onClose={() => setConsultModalOpen(false)}
      />
    </div>
  );
}

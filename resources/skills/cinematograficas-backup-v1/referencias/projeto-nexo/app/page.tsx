import dynamic from "next/dynamic";
import CinematicFilm from "@/components/film/CinematicFilm";
import SiteHeader from "@/components/sections/SiteHeader";
import Solutions from "@/components/sections/Solutions";

// Seções depois do filme: código separado em chunks próprios.
const Manifesto = dynamic(() => import("@/components/sections/Manifesto"));
const Structure = dynamic(() => import("@/components/sections/Structure"));
const TrackingDashboard = dynamic(() => import("@/components/sections/TrackingDashboard"));
const QuoteForm = dynamic(() => import("@/components/sections/QuoteForm"));
const SiteFooter = dynamic(() => import("@/components/sections/SiteFooter"));

export default function Home() {
  return (
    <>
      <SiteHeader />
      <main>
        <CinematicFilm />
        <Solutions />
        <Manifesto />
        <Structure />
        <TrackingDashboard />
        <QuoteForm />
      </main>
      <SiteFooter />
    </>
  );
}

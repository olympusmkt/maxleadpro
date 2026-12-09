// Decide qual experiência servir: filme desktop, filme mobile ou versão estática.

export type FilmMode = "desktop" | "mobile" | "static";

type NavigatorExtras = Navigator & {
  deviceMemory?: number;
  connection?: { saveData?: boolean; effectiveType?: string };
};

export function detectFilmMode(): FilmMode {
  if (typeof window === "undefined") return "desktop";
  const nav = navigator as NavigatorExtras;

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return "static";
  if (nav.connection?.saveData) return "static";
  if (nav.connection?.effectiveType && /(^|-)2g$/.test(nav.connection.effectiveType)) return "static";
  if (typeof nav.deviceMemory === "number" && nav.deviceMemory < 2) return "static";
  if (typeof createImageBitmap !== "function") return "static";

  const portrait = window.innerHeight > window.innerWidth;
  const narrow = window.innerWidth < 820;
  return narrow || (portrait && window.innerWidth < 1100) ? "mobile" : "desktop";
}

export function sequenceBudget(mode: FilmMode) {
  // Bitmaps decodificados: desktop 1600×900 ≈ 5,8 MB cada; mobile 720×1280 ≈ 3,7 MB.
  return mode === "mobile"
    ? { maxDecoded: 14, concurrency: 4, decodeAhead: 8, decodeBehind: 3, fetchAhead: 30, dprCap: 1.5 }
    : { maxDecoded: 24, concurrency: 6, decodeAhead: 12, decodeBehind: 5, fetchAhead: 48, dprCap: 2 };
}

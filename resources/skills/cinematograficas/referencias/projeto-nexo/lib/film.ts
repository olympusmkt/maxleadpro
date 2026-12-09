// Roteiro do filme interativo: capítulos, textos e enquadramento.
// Os textos vivem em HTML sobre o canvas — nunca dentro dos frames.

export type ChapterLayout = "bottom-left" | "left" | "top-right" | "left-hud" | "top-center" | "final";

export type Chapter = {
  id: string;
  index: number;
  label: string;
  title: string;
  subtitle: string;
  frames: [number, number];
  layout: ChapterLayout;
};

export const TOTAL_FRAMES = 360;
export const SCROLL_HEIGHT_VH = 600;

export const CHAPTERS: Chapter[] = [
  { id: "inicio", index: 0, label: "O começo", title: "O mundo não para.", subtitle: "E a sua operação também não pode parar.", frames: [0, 59], layout: "bottom-left" },
  { id: "movimento", index: 1, label: "O movimento", title: "Nós movemos o futuro.", subtitle: "Soluções logísticas conectando negócios em todo o Brasil.", frames: [60, 119], layout: "left" },
  { id: "estrada", index: 2, label: "A estrada", title: "Distâncias não são limites.", subtitle: "São oportunidades de conectar pessoas e empresas.", frames: [120, 179], layout: "top-right" },
  { id: "tecnologia", index: 3, label: "Tecnologia", title: "Inteligência em cada quilômetro.", subtitle: "Visibilidade e controle em cada etapa da operação.", frames: [180, 239], layout: "left-hud" },
  { id: "escala", index: 4, label: "Escala", title: "Logística que conecta o Brasil.", subtitle: "Eficiência operacional para negócios que precisam crescer.", frames: [240, 299], layout: "top-center" },
  { id: "destino", index: 5, label: "O destino", title: "NEXO LOGISTICS", subtitle: "Movemos o que impulsiona o mundo.", frames: [300, 359], layout: "final" },
];

/**
 * Ponto focal da imagem (0–1) por frame, usado no "cover" do canvas quando a
 * tela é mais estreita que o frame (retrato). Mantém o caminhão no centro da
 * composição em cada cena. Ajuste depois de ver o filme real.
 */
// Medido no filme gerado (mesmas chaves de scripts/mobile-track.py).
export const FOCUS_KEYS: { frame: number; x: number; y: number }[] = [
  { frame: 0, x: 0.32, y: 0.5 },
  { frame: 30, x: 0.21, y: 0.5 },
  { frame: 90, x: 0.15, y: 0.5 },
  { frame: 180, x: 0.21, y: 0.5 },
  { frame: 240, x: 0.1, y: 0.5 },
  { frame: 270, x: 0.62, y: 0.5 },
  { frame: 300, x: 0.43, y: 0.5 },
  { frame: 359, x: 0.59, y: 0.55 },
];

export function focusAt(frame: number) {
  for (let k = 0; k < FOCUS_KEYS.length - 1; k++) {
    const a = FOCUS_KEYS[k];
    const b = FOCUS_KEYS[k + 1];
    if (frame >= a.frame && frame <= b.frame) {
      const t = (frame - a.frame) / Math.max(1, b.frame - a.frame);
      const s = t * t * (3 - 2 * t);
      return { x: a.x + (b.x - a.x) * s, y: a.y + (b.y - a.y) * s };
    }
  }
  const last = FOCUS_KEYS[FOCUS_KEYS.length - 1];
  return { x: last.x, y: last.y };
}

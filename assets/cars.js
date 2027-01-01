// Every car is drawn here. The picture is 240 wide and 96 high, and the wheels stand on y = 92.
const dark = (hex, k) => "#" + [1, 3, 5].map((i) => Math.round(parseInt(hex.slice(i, i + 2), 16) * k).toString(16).padStart(2, "0")).join("");
const G = "#bfe3ee", INK = "#26091f";
const wheel = (x, r) => `<g class="wheel" style="transform-origin:${x}px ${92 - r}px"><circle cx="${x}" cy="${92 - r}" r="${r}" fill="${INK}"/><circle cx="${x}" cy="${92 - r}" r="${r * .58}" fill="#e8e2ea"/><path d="M${x - r * .5} ${92 - r}h${r}M${x} ${92 - r * 1.5}v${r}" stroke="${INK}" stroke-width="2.6"/></g>`;
const SHAPES = {
  hatch: { w: [58, 180, 16], body: "M22 78V54Q22 46 32 44L58 20Q62 16 70 16H134Q142 16 148 22L170 44L206 50Q220 53 220 64V78Z", glass: "M66 24H98V43H48ZM105 24H133L154 43H105Z", lines: "M101 22V76" },
  sedan: { w: [56, 186, 16], body: "M10 78V56Q10 50 20 48L52 44L78 22Q82 18 92 18H134Q142 18 150 24L174 45L216 51Q230 54 230 66V78Z", glass: "M88 26H112V44H67ZM119 26H135L158 44H119Z", lines: "M115 24V76" },
  suv: { w: [56, 184, 18], body: "M14 74V42Q14 38 18 36L30 14Q32 10 40 10H134Q142 10 148 16L170 38L212 43Q226 46 226 58V74Z", glass: "M38 18H62V36H28ZM69 18H102V36H69ZM109 18H134L155 36H109Z", lines: "M66 16V72M105 16V72", extra: `<path d="M44 8H128" stroke="${INK}" stroke-width="5" stroke-linecap="round"/>` },
  jeep: { w: [54, 184, 20], body: "M18 70V42H30V12Q30 8 36 8H132Q138 8 140 12L152 40H216Q224 40 224 48V70Z", glass: "M38 16H80V38H38ZM87 16H131L141 38H87Z", lines: "M84 14V68M152 42V68", extra: `<circle cx="14" cy="50" r="17" fill="${INK}"/><circle cx="14" cy="50" r="7" fill="#e8e2ea"/>` },
  van: { w: [50, 190, 16], body: "M10 78V20Q10 10 22 10H146Q156 10 163 18L190 44L220 50Q232 53 232 64V78Z", glass: "M22 18H62V40H22ZM69 18H109V40H69ZM116 18H146L170 40H116Z", lines: "M65 16V76M113 16V76" },
  sport: { w: [54, 188, 16], body: "M8 78V60Q8 54 18 52L56 48L88 32Q94 29 104 29H128Q138 29 148 35L172 50L222 60Q236 64 236 72V78Z", glass: "M98 36H116V50H72ZM122 36H130Q136 36 142 40L157 50H122Z", lines: "M119 34V76", extra: `<path d="M6 42H34M26 42V54" stroke="${INK}" stroke-width="6" stroke-linecap="round"/>` },
};
export function car(body, colour, lights = false) {
  const s = SHAPES[body] || SHAPES.hatch, [a, b, r] = s.w, end = { jeep: 224, suv: 226, van: 232, sport: 234, sedan: 230, hatch: 220 }[body] || 220, y = body === "sport" ? 64 : body === "jeep" || body === "suv" ? 50 : 57;
  return `${lights ? `<path class="beam" d="M${end} ${y}L640 ${y - 50}V${y + 60}Z" fill="#ffe9a8" opacity=".55"/>` : ""}${s.extra || ""}<path d="${s.body}" fill="${colour}"/><clipPath id="c-${body}"><path d="${s.body}"/></clipPath><rect y="66" width="240" height="14" fill="${dark(colour, .74)}" clip-path="url(#c-${body})"/><path d="${s.glass}" fill="${G}"/><path d="${s.lines}" stroke="${dark(colour, .6)}" stroke-width="2.5" fill="none"/>
  ${[a, b].map((x) => `<circle cx="${x}" cy="${92 - r}" r="${r + 5}" fill="${dark(colour, .42)}"/>`).join("")}<ellipse cx="${end - 4}" cy="${y}" rx="5" ry="6" fill="#ffe9a8"/><rect x="${body === "jeep" ? 18 : body === "sport" ? 8 : body === "suv" ? 14 : body === "hatch" ? 22 : 10}" y="${y - 2}" width="6" height="11" rx="2" fill="#c3112b"/>${wheel(a, r)}${wheel(b, r)}`;
}

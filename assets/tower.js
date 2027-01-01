// The tower on the first page: a lift fetches the car you tap and drives it out to you.
import { car } from "./cars.js";
const $ = (s) => document.querySelector(s), { cars, busy, today, shown, longest } = JSON.parse($("#data").textContent);
const svg = $("#tower"), form = $("#choose"), calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
const rupees = (n) => "₹" + Number(n).toLocaleString("en-IN");
let g, lift, out = null, want = null, working = false;

function layout() {
  const { width: W, height: H } = svg.getBoundingClientRect(), wide = innerWidth > 900, rows = Math.max(4, Math.ceil(cars.length / 2));
  const tw = wide ? Math.min(660, W * .47) : W - 32, x = wide ? W - tw - Math.max(24, W * .04) : 16, ground = H - (wide ? 64 : 40), lobby = wide ? 118 : 104, top = wide ? 84 : 24, col = tw / 3, fh = (ground - lobby - top) / rows, k = Math.min((col - 12) / 240, (fh - 13) / 96);
  const spotK = wide ? Math.min(1.9, (x - 60) / 290) : Math.min(1.15, (W - 60) / 240);
  return { W, H, wide, rows, tw, x, ground, lobby, top, col, fh, k, spotK, spotX: wide ? Math.max(40, W * .04) : (W - 240 * spotK) / 2 };
}
const bay = (i) => ({ x: g.x + (i % 2 ? 2 * g.col : 0) + (g.col - 240 * g.k) / 2, y: g.top + (Math.floor(i / 2) + 1) * g.fh - 7 });
const shaftX = () => g.x + g.col + (g.col - 240 * g.k) / 2;
const put = (el, x, y, k) => { el.style.transform = `translate(${x}px,${y - 92 * k}px) scale(${k})`; Object.assign(el, { X: x, Y: y, K: k }); };
function draw() {
  g = layout(); svg.setAttribute("viewBox", `0 0 ${g.W} ${g.H}`);
  const floors = Array.from({ length: g.rows }, (_, r) => `<rect x="${g.x}" y="${g.top + (r + 1) * g.fh - 7}" width="${g.tw}" height="7" fill="#3a1236"/>`).join("");
  svg.innerHTML = `<circle cx="${g.x + g.tw / 2}" cy="${g.ground - 60}" r="${g.tw * .78}" fill="#ff7f5c"/><rect y="${g.ground}" width="${g.W}" height="${g.H}" fill="#3a1236"/><path d="M0 ${g.ground + (g.H - g.ground) / 2}H${g.W}" stroke="#fff3e2" stroke-width="5" stroke-dasharray="44 34"/>
  <rect x="${g.x - 12}" y="${g.top - 16}" width="${g.tw + 24}" height="${g.ground - g.top + 16}" fill="#fff3e2"/><rect x="${g.x}" y="${g.top}" width="${g.tw}" height="${g.ground - g.top - g.lobby}" fill="#ffcdb0"/>
  <rect x="${g.x + g.col}" y="${g.top}" width="${g.col}" height="${g.ground - g.top}" fill="#5a2352"/>${[1, 2].map((i) => `<rect x="${g.x + i * g.col - 4}" y="${g.top - 16}" width="8" height="${g.ground - g.top + 16}" fill="#3a1236"/>`).join("")}${floors}
  <g fill="#3a1236" font-family="Krona" font-size="${g.wide ? 20 : 13}"><text x="${g.x + g.col / 2}" y="${g.ground - g.lobby / 2 + 7}" text-anchor="middle">Car</text><text x="${g.x + 2.5 * g.col}" y="${g.ground - g.lobby / 2 + 7}" text-anchor="middle">Tower</text></g>
  <g id="lift"><path class="cable" stroke="#ffc928" stroke-width="3"/><rect x="${g.x + g.col + 4}" width="${g.col - 8}" height="9" fill="#ffc928"/></g>
  ${cars.map((c, i) => { const b = bay(i); return `<g class="bay" role="button" tabindex="0" data-i="${i}" aria-label="${c.name.replace(/[<>&"]/g, "")}, ${rupees(c.price)} a day"><rect x="${g.x + (i % 2 ? 2 * g.col : 0) + 4}" y="${b.y - g.fh + 7}" width="${g.col - 8}" height="${g.fh - 7}" fill="transparent"/></g>`; }).join("")}
  <g id="cars">${cars.map((c, i) => `<g class="car" data-i="${i}">${car(c.body, c.colour)}</g>`).join("")}</g>`;
  lift = svg.querySelector("#lift"); setLift(g.ground);
  svg.querySelectorAll(".car").forEach((el, i) => { const b = bay(i); out === i ? put(el, g.spotX, g.ground + 12, g.spotK) : put(el, b.x, b.y, g.k); });
}
function setLift(y) { lift.Y = y; lift.querySelector("rect").setAttribute("y", y); lift.querySelector("path").setAttribute("d", `M${g.x + g.col * 1.5} ${g.top}V${y}`); }
const tween = (ms, step) => new Promise((done) => { if (calm) { step(1); return done(); } const t0 = performance.now(); (function f(t) { const u = Math.min(1, Math.max(0, (t - t0) / ms)); step(u < .5 ? 2 * u * u : 1 - (2 - 2 * u) ** 2 / 2); u < 1 ? requestAnimationFrame(f) : done(); })(t0); });
const mix = (a, b, u) => a + (b - a) * u;
function drive(el, x, y, k, ms, withLift) { const a = [el.X, el.Y, el.K]; el.classList.toggle("roll", x !== el.X); return tween(ms, (u) => { put(el, mix(a[0], x, u), mix(a[1], y, u), mix(a[2], k, u)); if (withLift) setLift(el.Y); }).then(() => el.classList.remove("roll")); }
const moveLift = (y) => { const a = lift.Y; return tween(Math.abs(a - y) * .9 + 60, (u) => setLift(mix(a, y, u))); };
async function work() {
  if (working) return; working = true;
  while (want !== out) {
    const els = svg.querySelectorAll(".car");
    if (out !== null) { const el = els[out], b = bay(out); await Promise.all([moveLift(g.ground), drive(el, shaftX(), g.ground, g.k, 620)]); await drive(el, shaftX(), b.y, g.k, 480, true); await drive(el, b.x, b.y, g.k, 260); out = null; }
    const i = want, el = els[i], b = bay(i); el.parentNode.append(el); svg.querySelectorAll(".car"); // the moving car is drawn in front
    await moveLift(b.y); await drive(el, shaftX(), b.y, g.k, 380); await drive(el, shaftX(), g.ground, g.k, 300 + (g.ground - b.y) * 1.3, true); await drive(el, g.spotX, g.ground + 12, g.spotK, 900);
    out = i; const all = [...svg.querySelectorAll(".car")].sort((p, q) => p.dataset.i - q.dataset.i); all.forEach((c) => c.parentNode.append(c));
  }
  working = false;
}
function pick(i) {
  want = i; const c = cars[i]; $("#hello").hidden = true; form.hidden = false; $("#name").textContent = c.name; form.car.value = c.id;
  $("#facts").textContent = `${rupees(c.price)} a day. ${c.fuel}, ${c.gears.toLowerCase()}, ${c.seats} seats.`;
  svg.querySelectorAll(".bay").forEach((b) => b.setAttribute("aria-pressed", +b.dataset.i === i)); first = last = null; calendar(); work();
}
svg.addEventListener("click", (e) => { const b = e.target.closest(".bay"); if (b) pick(+b.dataset.i); });
svg.addEventListener("keydown", (e) => { const b = e.target.closest(".bay"); if (b && (e.key === "Enter" || e.key === " ")) { e.preventDefault(); pick(+b.dataset.i); } });

/* ---------- days: tap the first and the last, or drag across ---------- */
let first = null, last = null, drag = false; const t0 = new Date(today + "T12:00"), box = $("#days"), at = (i) => new Date(t0.getTime() + i * 864e5), iso = (i) => { const d = at(i); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`; };
const taken = (i) => busy.some((b) => +b.car === +cars[want].id && b.a <= iso(i) && b.b >= iso(i));
const ok = (a, b) => { if (b - a + 1 > longest) return false; for (let i = a; i <= b; i++) if (taken(i)) return false; return true; };
function calendar() {
  const lead = (t0.getDay() + 6) % 7;
  box.innerHTML = ["M", "T", "W", "T", "F", "S", "S"].map((d) => `<i>${d}</i>`).join("") + "<span></span>".repeat(lead) + Array.from({ length: shown }, (_, i) => { const d = at(i); return `<button type="button" data-d="${i}" ${taken(i) ? "disabled" : ""} aria-label="${d.toLocaleDateString("en-IN", { weekday: "long", day: "numeric", month: "long" })}${taken(i) ? ", taken" : ""}">${d.getDate() === 1 || i === 0 ? `<small>${d.toLocaleDateString("en-IN", { month: "short" })}</small>` : ""}${d.getDate()}</button>`; }).join(""); paint();
}
function paint() {
  box.querySelectorAll("button").forEach((b) => { const i = +b.dataset.d, on = first !== null && i >= first && i <= last; b.classList.toggle("on", on); b.classList.toggle("a", i === first); b.classList.toggle("z", i === last); b.setAttribute("aria-pressed", on); });
  const n = first === null ? 0 : last - first + 1, go = form.querySelector(".go"); go.disabled = !n; go.textContent = n ? `Book ${n} ${n > 1 ? "days" : "day"}, ${rupees(n * cars[want].price)}` : "Choose your days"; if (n) { form.from.value = iso(first); form.to.value = iso(last); }
}
let start = null, before = null;
box.addEventListener("pointerdown", (e) => { const b = e.target.closest("button:not(:disabled)"); if (!b) return; drag = true; before = [first, last]; start = +b.dataset.d; b.releasePointerCapture?.(e.pointerId); });
box.addEventListener("pointermove", (e) => { if (!drag) return; const b = document.elementFromPoint(e.clientX, e.clientY)?.closest?.("#days button"); if (!b) return; const i = +b.dataset.d, a = Math.min(start, i), z = Math.max(start, i); if (i !== start && ok(a, z)) { [first, last] = [a, z]; paint(); } });
addEventListener("pointerup", () => { drag = false; });
box.addEventListener("click", (e) => { const b = e.target.closest("button"); if (!b) return; const i = +b.dataset.d; if (start !== null && start !== i && e.detail) { start = null; return; } const [f, l] = before || [first, last]; before = null; start = null; if (f !== null && f === l && i > f && ok(f, i)) [first, last] = [f, i]; else first = last = i; paint(); });
let wait, W0 = innerWidth; addEventListener("resize", () => { clearTimeout(wait); wait = setTimeout(() => { if (working || (innerWidth === W0 && innerWidth < 900)) return; W0 = innerWidth; draw(); }, 180); });
draw();

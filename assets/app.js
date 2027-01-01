import { car } from "./cars.js";
const $ = (s, r = document) => r.querySelector(s), all = (s) => document.querySelectorAll(s);
all("svg[data-car]").forEach((s) => { s.setAttribute("viewBox", "0 0 240 96"); if (!s.hasAttribute("role")) s.setAttribute("aria-hidden", "true"); s.innerHTML = car(s.dataset.car, s.dataset.colour, "lights" in s.dataset); });
if ($("#tower")) import("./tower.js");

// The desk: open and close the pop-ups.
addEventListener("click", (e) => { const o = e.target.closest("[data-open]"); if (o) document.getElementById(o.dataset.open).showModal(); if (e.target.closest("[data-close]") || e.target.matches?.("dialog")) e.target.closest("dialog").close(); });

// The desk: paint a new car.
const paint = $("#paint");
if (paint) paint.addEventListener("input", () => { $("#preview").innerHTML = car(paint.body.value, paint.colour.value); });

// The ignition: drag the key round, or use the arrow keys.
const key = $("#key");
if (key) {
  let v = 0, base = null, done = false; const scene = $(".scene");
  const set = (n) => { if (done) return; v = Math.max(0, Math.min(100, n)); key.style.transform = `rotate(${v * .9}deg)`; key.setAttribute("aria-valuenow", Math.round(v)); key.setAttribute("aria-valuetext", v >= 100 ? "Paid" : v > 50 ? "Nearly" : "Off"); scene.style.setProperty("--beam", Math.max(0, (v - 40) / 60)); scene.classList.toggle("shake", v > 45); if (v >= 100) { done = true; scene.classList.add("leave"); setTimeout(() => $("#pay").submit(), matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 1100); } };
  const angle = (e) => { const r = key.parentElement.getBoundingClientRect(); return Math.atan2(e.clientY - r.top - key.offsetTop - key.offsetHeight / 2, e.clientX - r.left - r.width / 2) * 180 / Math.PI; };
  key.addEventListener("pointerdown", (e) => { key.setPointerCapture(e.pointerId); base = { a: angle(e), v }; });
  key.addEventListener("pointermove", (e) => { if (!base) return; let d = angle(e) - base.a; if (d > 180) d -= 360; if (d < -180) d += 360; set(base.v + d / .9); });
  const drop = () => { if (base && !done) { base = null; const f = () => { if (v > 0 && !base && !done) { set(v - 6); requestAnimationFrame(f); } }; f(); } };
  key.addEventListener("pointerup", drop); key.addEventListener("pointercancel", drop);
  key.addEventListener("keydown", (e) => { const d = { ArrowRight: 20, ArrowUp: 20, ArrowLeft: -20, ArrowDown: -20 }[e.key]; if (d) { e.preventDefault(); set(v + d); } });
}

/* =========================================================
   NEN Events page: the rotating event card and the month calendar (hover popup, select → card).
   Data: #nxe-data, written by resources/views/user/events/index.blade.php. Works without GSAP;
   content/home/nx.js (loaded first) adds the section reveals and the Lenis smooth scroll (window.nxLenis).
   ========================================================= */
(function () {
  "use strict";
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const pad = (n) => String(n).padStart(2, "0");
  let D;
  try { D = JSON.parse(document.getElementById("nxe-data").textContent); } catch (e) { return; }
  const EV = Array.isArray(D.events) ? D.events : [];
  const T = D.t || {};
  const AR = D.lang === "ar";
  const LOCALE = AR ? "ar-u-nu-latn" : "en";   // Arabic month and day names, Western digits (as the rest of the site)
  const fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const parse = (s) => { const p = String(s).split("-").map(Number); return new Date(p[0], p[1] - 1, p[2]); };
  EV.forEach((e) => { e.id = String(e.id); e.s = parse(e.start); e.e = parse(e.end || e.start); });
  const byId = new Map(EV.map((e) => [e.id, e]));
  const today = new Date(); today.setHours(0, 0, 0, 0);
  const venueLabel = (e) => (e.venue === "online" ? T.online : T.onsite);
  const scrollToEl = (el) => {
    if (window.nxLenis) window.nxLenis.scrollTo(el, { offset: -24 });
    else el.scrollIntoView({ behavior: "smooth", block: "start" });
  };
  const onScreen = (el) => { const r = el.getBoundingClientRect(); return r.top >= -40 && r.top < window.innerHeight - 160; };

  /* ---------------- rotating card ----------------
     Autoplay: when the red progress line (a CSS animation) finishes, the next card shows. Hover, keyboard focus,
     the pause button and reduced motion all stop that animation, so they stop the rotation too. */
  const spot = $("[data-nxe-spot]");
  const cards = spot ? $$("[data-nxe-card]", spot) : [];
  const dots = spot ? $$("[data-nxe-dot]", spot) : [];
  const countEl = spot && $("[data-nxe-count]", spot);
  const bar = spot && $("[data-nxe-progress]", spot);
  const toggle = spot && $("[data-nxe-toggle]", spot);
  const onChange = [];
  let idx = 0;
  const currentId = () => (cards[idx] ? cards[idx].dataset.id : null);
  const runBar = () => { if (!bar) return; bar.classList.remove("is-run"); void bar.offsetWidth; bar.classList.add("is-run"); };
  function show(i) {
    if (!cards.length) return;
    idx = (i + cards.length) % cards.length;
    cards.forEach((c, j) => {
      const on = j === idx;
      c.classList.toggle("is-active", on);
      c.setAttribute("aria-hidden", String(!on));
      c.inert = !on;   // links in hidden cards can't be tabbed to
    });
    dots.forEach((d, j) => { d.classList.toggle("is-active", j === idx); if (j === idx) d.setAttribute("aria-current", "true"); else d.removeAttribute("aria-current"); });
    if (countEl) countEl.textContent = pad(idx + 1) + " / " + pad(cards.length);
    runBar();
    onChange.forEach((fn) => fn(currentId()));
  }
  const showId = (id) => { const i = cards.findIndex((c) => c.dataset.id === String(id)); if (i >= 0) show(i); return i >= 0; };

  if (spot && cards.length) {
    if (bar) bar.addEventListener("animationend", () => show(idx + 1));
    const prev = $("[data-nxe-prev]", spot), next = $("[data-nxe-next]", spot);
    if (prev) prev.addEventListener("click", () => show(idx - 1));
    if (next) next.addEventListener("click", () => show(idx + 1));
    dots.forEach((d, j) => d.addEventListener("click", () => show(j)));
    spot.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") spot.classList.add("is-paused"); });
    spot.addEventListener("pointerleave", () => spot.classList.remove("is-paused"));
    // keyboard users get time to read and use the buttons (mouse clicks don't hold it: hover already does)
    spot.addEventListener("focusin", (e) => { if (e.target.matches(":focus-visible")) spot.classList.add("is-held"); });
    spot.addEventListener("focusout", (e) => { if (!spot.contains(e.relatedTarget)) spot.classList.remove("is-held"); });
    if (toggle) toggle.addEventListener("click", () => {
      const stop = !spot.classList.contains("is-stopped");
      spot.classList.toggle("is-stopped", stop);
      toggle.setAttribute("aria-pressed", String(stop));
      toggle.setAttribute("aria-label", stop ? T.play : T.pause);
    });
    let x0 = null;   // swipe on touch screens (towards the reading direction = next)
    spot.addEventListener("pointerdown", (e) => { if (e.pointerType !== "mouse") x0 = e.clientX; });
    spot.addEventListener("pointerup", (e) => {
      if (x0 === null) return;
      const dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) show(idx + ((dx < 0) !== AR ? 1 : -1));
    });
    show(0);
  }

  /* ---------------- calendar ---------------- */
  const cal = $("[data-nxe-cal]");
  if (!cal) return;
  const daysEl = $("[data-nxe-days]", cal), monthEl = $("[data-nxe-month]", cal), dowsEl = $("[data-nxe-dows]", cal);
  const listEl = $("[data-nxe-list]", cal), emptyEl = $("[data-nxe-empty]", cal), jumpEl = $("[data-nxe-jump]", cal);
  const fMonth = new Intl.DateTimeFormat(LOCALE, { month: "long", year: "numeric" });
  const fShort = new Intl.DateTimeFormat(LOCALE, { month: "short" });
  const fDow = new Intl.DateTimeFormat(LOCALE, { weekday: "short" });
  const fDowLong = new Intl.DateTimeFormat(LOCALE, { weekday: "long" });
  // weekday headers, Sunday first (4 January 2026 was a Sunday)
  for (let i = 0; i < 7; i++) {
    const d = new Date(2026, 0, 4 + i), s = document.createElement("span");
    s.setAttribute("role", "columnheader");
    s.textContent = fDow.format(d);
    s.title = fDowLong.format(d);
    dowsEl.appendChild(s);
  }

  const ym = (d) => ({ y: d.getFullYear(), m: d.getMonth() });
  const overlaps = (e, y, m) => e.s <= new Date(y, m + 1, 0) && e.e >= new Date(y, m, 1);
  // open on this month if it has an event, else the month of the next event, else of the latest one
  let view = (function () {
    const t = ym(today);
    if (EV.some((e) => overlaps(e, t.y, t.m))) return t;
    const next = EV.filter((e) => e.e >= today).sort((a, b) => a.s - b.s)[0];
    if (next) return ym(next.s);
    const last = EV.slice().sort((a, b) => b.s - a.s)[0];
    return last ? ym(last.s) : t;
  })();

  function chip(e) {
    const b = document.createElement("button");
    b.type = "button";
    b.className = "nxe-chip nxe-chip--" + e.venue + (e.past ? " is-past" : "");
    b.dataset.id = e.id;
    b.setAttribute("aria-label", [e.title, e.date, e.time, venueLabel(e), e.countryName].filter(Boolean).join(", "));
    if (e.country) { const f = document.createElement("span"); f.className = "fi fi-" + e.country; f.setAttribute("aria-hidden", "true"); b.appendChild(f); }
    const t = document.createElement("span"); t.className = "nxe-chip__t"; t.textContent = e.title; t.setAttribute("aria-hidden", "true");
    b.appendChild(t);
    return b;
  }
  function listItem(e) {
    const li = document.createElement("li"), b = document.createElement("button");
    b.type = "button"; b.className = "nxe-li"; b.dataset.id = e.id;
    const date = document.createElement("span"); date.className = "nxe-li__date";
    const day = document.createElement("b"); day.textContent = e.s.getDate();
    const mon = document.createElement("small"); mon.textContent = fShort.format(e.s);
    date.append(day, mon);
    const text = document.createElement("span"); text.className = "nxe-li__text";
    const title = document.createElement("span"); title.className = "nxe-li__title"; title.textContent = e.title;
    const meta = document.createElement("span"); meta.className = "nxe-li__meta"; meta.textContent = [e.date, venueLabel(e), e.countryName].filter(Boolean).join(" · ");
    text.append(title, meta); b.append(date, text); li.appendChild(b);
    return li;
  }

  function render() {
    const { y, m } = view;
    monthEl.textContent = fMonth.format(new Date(y, m, 1));
    daysEl.textContent = "";
    const lead = new Date(y, m, 1).getDay(), dim = new Date(y, m + 1, 0).getDate();
    const total = Math.ceil((lead + dim) / 7) * 7;
    let row;
    for (let i = 0; i < total; i++) {
      if (i % 7 === 0) { row = document.createElement("div"); row.className = "nxe-cal__row"; row.setAttribute("role", "row"); daysEl.appendChild(row); }
      const d = new Date(y, m, 1 - lead + i), other = d.getMonth() !== m;
      const cell = document.createElement("div");
      cell.className = "nxe-day"; cell.setAttribute("role", "gridcell");
      const n = document.createElement("span"); n.className = "nxe-day__n"; n.textContent = d.getDate();
      cell.appendChild(n);
      if (other) cell.classList.add("is-other");
      if (+d === +today) { cell.classList.add("is-today"); cell.setAttribute("aria-current", "date"); }
      if (!other) {
        const evs = EV.filter((e) => d >= e.s && d <= e.e);   // a multi-day event shows on each of its days
        if (evs.length) {
          cell.classList.add("has-ev");
          const w = document.createElement("div"); w.className = "nxe-day__evs";
          evs.forEach((e) => w.appendChild(chip(e)));
          cell.appendChild(w);
        }
      }
      row.appendChild(cell);
    }
    const inMonth = EV.filter((e) => overlaps(e, y, m)).sort((a, b) => a.s - b.s);
    listEl.textContent = "";
    inMonth.forEach((e) => listEl.appendChild(listItem(e)));
    // an empty month offers a jump to the nearest event after it (or before it)
    emptyEl.hidden = inMonth.length > 0;
    if (!inMonth.length) {
      const first = new Date(y, m, 1);
      const after = EV.filter((e) => e.s > first).sort((a, b) => a.s - b.s)[0];
      const before = EV.filter((e) => e.e < first).sort((a, b) => b.s - a.s)[0];
      const target = after || before;
      jumpEl.hidden = !target;
      if (target) { jumpEl.dataset.go = target.id; jumpEl.textContent = (after ? T.nextEvent : T.prevEvent) + ": " + target.date; }
    }
    hidePop();
    mark(currentId());
  }
  function mark(id) {
    $$(".nxe-chip, .nxe-li", cal).forEach((el) => el.classList.toggle("is-active", el.dataset.id === String(id)));
  }
  onChange.push(mark);
  const flash = (id) => $$('.nxe-chip[data-id="' + id + '"]', cal).forEach((c) => { c.classList.remove("is-flash"); void c.offsetWidth; c.classList.add("is-flash"); });
  const goMonth = (k) => { const d = new Date(view.y, view.m + k, 1); view = ym(d); render(); };

  // select an event in the calendar → its card (on phones the card sits above the calendar: bring it into view)
  function choose(id) {
    if (!showId(id)) return;
    hidePop();
    if (spot && !onScreen(spot)) scrollToEl(spot);
  }
  cal.addEventListener("click", (e) => {
    const b = e.target.closest(".nxe-chip, .nxe-li");
    if (b) { choose(b.dataset.id); return; }
    const jump = e.target.closest("[data-nxe-jump]");
    if (jump) { const ev = byId.get(jump.dataset.go); if (ev) { view = ym(ev.s); render(); showId(ev.id); flash(ev.id); } }
  });
  $("[data-nxe-cal-prev]", cal).addEventListener("click", () => goMonth(-1));
  $("[data-nxe-cal-next]", cal).addEventListener("click", () => goMonth(1));
  $("[data-nxe-cal-today]", cal).addEventListener("click", () => { view = ym(today); render(); });

  // "Show on calendar" (card) / "View on calendar" (all events): open that month, show the card, point at the day
  document.addEventListener("click", (e) => {
    const b = e.target.closest("[data-nxe-show]");
    if (!b) return;
    const ev = byId.get(b.getAttribute("data-nxe-show"));
    if (!ev) return;
    view = ym(ev.s); render();
    if (currentId() !== ev.id) showId(ev.id); else mark(ev.id);
    const target = b.closest("[data-nxe-card]") ? cal : ($("#nxe-board") || cal);
    if (!onScreen(target)) scrollToEl(target);
    setTimeout(() => flash(ev.id), 450);
  });

  /* ---------------- hover popup ---------------- */
  const pop = $("[data-nxe-pop]", cal);
  const P = pop && {
    img: $("[data-nxe-pop-img]", pop), status: $("[data-nxe-pop-status]", pop), when: $("[data-nxe-pop-when]", pop),
    title: $("[data-nxe-pop-title]", pop), venue: $("[data-nxe-pop-venue]", pop), flag: $("[data-nxe-pop-flag]", pop),
    country: $("[data-nxe-pop-country]", pop), loc: $("[data-nxe-pop-loc]", pop),
  };
  let popFor = null;
  function openPop(btn) {
    const e = byId.get(btn.dataset.id);
    if (!pop || !e) return;
    popFor = btn;
    P.img.parentElement.hidden = !e.image;
    if (e.image) P.img.src = e.image;
    P.status.className = "nxe-status nxe-status--" + (e.past ? "past" : "next");
    P.status.textContent = e.past ? T.ended : T.upcoming;
    P.when.textContent = [e.date, e.time].filter(Boolean).join(" · ");
    P.title.textContent = e.title;
    P.venue.textContent = venueLabel(e);
    P.flag.className = e.country ? "fi fi-" + e.country : "";
    P.flag.hidden = !e.country;
    P.country.textContent = e.countryName || "";
    P.loc.textContent = e.location || "";
    P.loc.hidden = !e.location;
    // place it above the event (below when there is no room above), kept inside the calendar box
    const c = cal.getBoundingClientRect(), b = btn.getBoundingClientRect();
    const w = pop.offsetWidth, h = pop.offsetHeight;
    const left = Math.max(8, Math.min(b.left + b.width / 2 - c.left - w / 2, c.width - w - 8));
    const below = b.top - h - 14 < 8;
    pop.classList.toggle("is-below", below);
    pop.style.left = left + "px";
    pop.style.top = (below ? b.bottom - c.top + 14 : b.top - c.top - h - 14) + "px";
    pop.style.setProperty("--x", Math.max(16, Math.min(b.left + b.width / 2 - c.left - left, w - 16)) + "px");
    pop.classList.add("is-open");
  }
  function hidePop() { if (pop) pop.classList.remove("is-open"); popFor = null; }
  if (pop) {
    if (fine) {
      daysEl.addEventListener("pointerover", (e) => { const b = e.target.closest(".nxe-chip"); if (b && b !== popFor) openPop(b); });
      daysEl.addEventListener("pointerout", (e) => { const b = e.target.closest(".nxe-chip"); if (b && !b.contains(e.relatedTarget)) hidePop(); });
    }
    daysEl.addEventListener("focusin", (e) => { const b = e.target.closest(".nxe-chip"); if (b && b.matches(":focus-visible")) openPop(b); });
    daysEl.addEventListener("focusout", hidePop);
    window.addEventListener("scroll", () => { if (popFor) hidePop(); }, { passive: true });
    window.addEventListener("resize", hidePop);
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") hidePop(); });
  }

  render();
})();

/* =========================================================
   NEN Store (redesign): cart drawer, quick view, product gallery, category tabs, the store bar's Categories dropdown, filters, cart page and checkout.
   Loaded by resources/views/store/layout.blade.php after content/home/nx.js (motion) and the site's Bootstrap bundle
   (offcanvas / modal). Strings, URLs and the page language come from #nxs-data (written by the layout).
   The cart stays in localStorage "cart" as [{id, name, price, image, quantity}] (the old store's format, so carts
   filled before the redesign still work) plus "names" {en, ar}, so the cart follows the page language.
   ========================================================= */
(function () {
  "use strict";
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  let D;
  try { D = JSON.parse($("#nxs-data").textContent); } catch (e) { return; }
  const T = D.t, LANG = D.lang, KEY = "cart", ADDR = "userAddress";
  const esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const tr = (s, o) => String(s).replace(/:(\w+)/g, (m, k) => (k in o ? o[k] : m));
  const money = (n) => "$" + (Math.round((Number(n) || 0) * 100) / 100).toLocaleString("en-US", { maximumFractionDigits: 2 });
  const icon = (n) => `<svg class="nx-ic" aria-hidden="true"><use href="#nxs-i-${n}"/></svg>`;
  const clampQty = (v) => Math.max(1, Math.min(99, parseInt(v, 10) || 1));
  const bs = window.bootstrap;

  /* ---------------- storage ---------------- */
  const read = (k, fb) => { try { const v = JSON.parse(localStorage.getItem(k)); return v == null ? fb : v; } catch (e) { return fb; } };
  const write = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* private mode: the page still works for this visit */ } };
  let memo = null;   // fallback when localStorage is blocked
  const getCart = () => {
    const raw = read(KEY, memo || []);
    return (Array.isArray(raw) ? raw : []).filter((i) => i && i.id != null)
      .map((i) => ({ ...i, id: String(i.id), price: Number(i.price) || 0, quantity: clampQty(i.quantity) }));
  };
  const setCart = (c) => { memo = c; write(KEY, c); render(); };
  const countOf = (c) => c.reduce((s, i) => s + i.quantity, 0);
  const totalOf = (c) => c.reduce((s, i) => s + i.price * i.quantity, 0);
  const nameOf = (i) => (i.names && i.names[LANG]) || i.name || "";
  const itemsLabel = (n) => (n === 1 ? T.item : tr(T.items, { n }));

  const add = (p, qty) => {
    const c = getCart(), id = String(p.id), ex = c.find((i) => i.id === id);
    if (ex) Object.assign(ex, { quantity: clampQty(ex.quantity + qty), price: Number(p.price) || ex.price, name: p.name || ex.name, names: p.names || ex.names, image: p.image || ex.image });
    else c.push({ id, name: p.name, names: p.names, price: Number(p.price) || 0, image: p.image, quantity: clampQty(qty) });
    setCart(c);
  };
  const change = (id, d) => setCart(getCart().map((i) => (i.id === id ? { ...i, quantity: clampQty(i.quantity + d) } : i)));
  const remove = (id) => setCart(getCart().filter((i) => i.id !== id));

  /* ---------------- live region (screen readers hear "Added to cart") ---------------- */
  const live = document.createElement("p");
  live.className = "visually-hidden"; live.setAttribute("aria-live", "polite");
  document.body.appendChild(live);
  const announce = (msg) => { live.textContent = ""; setTimeout(() => { live.textContent = msg; }, 30); };

  /* ---------------- rendering ---------------- */
  const emptyHTML = () => { const tpl = $("#nxs-empty-tpl"); return tpl ? tpl.innerHTML : ""; };
  const productUrl = (id) => D.urls.product.replace("__ID__", encodeURIComponent(id));
  const row = (i, mode) => {
    const url = productUrl(i.id), name = esc(nameOf(i));
    const img = i.image ? `<img src="${esc(i.image)}" alt="" loading="lazy">` : "";
    if (mode === "summary") {
      return `<li class="nxs-sumrow"><span class="nxs-row__img">${img}</span><span class="nxs-sumrow__name">${name} <b dir="ltr">× ${i.quantity}</b></span><span class="nxs-price" dir="ltr">${money(i.price * i.quantity)}</span></li>`;
    }
    return `<li class="nxs-row" data-id="${esc(i.id)}">
      <a class="nxs-row__img" href="${esc(url)}" tabindex="-1" aria-hidden="true">${img}</a>
      <div class="nxs-row__main">
        <a class="nxs-row__name" href="${esc(url)}">${name}</a>
        <p class="nxs-row__unit"><span dir="ltr">${money(i.price)}</span> ${esc(T.each)}</p>
        <div class="nxs-row__ctrl">
          <div class="nxs-qty nxs-qty--sm" role="group" aria-label="${esc(T.qty)}: ${name}">
            <button type="button" data-nxs-dec="${esc(i.id)}" aria-label="${esc(T.decrease)}" ${i.quantity <= 1 ? "disabled" : ""}>${icon("minus")}</button>
            <output>${i.quantity}</output>
            <button type="button" data-nxs-inc="${esc(i.id)}" aria-label="${esc(T.increase)}" ${i.quantity >= 99 ? "disabled" : ""}>${icon("plus")}</button>
          </div>
          <button type="button" class="nxs-row__rm" data-nxs-remove="${esc(i.id)}" aria-label="${esc(T.remove)}: ${name}">${icon("trash")}<span>${esc(T.remove)}</span></button>
        </div>
      </div>
      <span class="nxs-price nxs-row__line" dir="ltr">${money(i.price * i.quantity)}</span>
    </li>`;
  };
  function render() {
    const c = getCart(), n = countOf(c), filled = c.length > 0;
    $$("[data-nxs-count]").forEach((el) => { el.textContent = n; el.classList.toggle("is-zero", !n); });
    $$("[data-nxs-count-label]").forEach((el) => { el.textContent = n ? itemsLabel(n) : ""; });
    $$("[data-nxs-count-plain]").forEach((el) => { el.textContent = n; });
    $$("[data-nxs-total]").forEach((el) => { el.textContent = money(totalOf(c)); });
    $$("[data-nxs-when]").forEach((el) => { el.hidden = el.dataset.nxsWhen === "filled" ? !filled : filled; });
    $$('[data-nxs-when="empty"]').forEach((el) => { if (!filled && !el.innerHTML.trim()) el.innerHTML = emptyHTML(); });
    $$("[data-nxs-list]").forEach((el) => {
      const mode = el.dataset.nxsList;
      el.innerHTML = filled ? `<ul class="nxs-rows nxs-rows--${mode}">${c.map((i) => row(i, mode)).join("")}</ul>` : (mode === "summary" ? "" : emptyHTML());
    });
  }

  /* ---------------- drawer, quick view ---------------- */
  const drawer = $("#nxs-cart"), quick = $("#nxs-quick");
  const openDrawer = () => { if (bs && drawer) bs.Offcanvas.getOrCreateInstance(drawer).show(); };
  // Lenis (nx.js) keeps scrolling the page under an open drawer / modal: pause it while one is open
  const lenis = (fn) => { if (window.nxLenis) window.nxLenis[fn](); };
  ["show.bs.offcanvas", "show.bs.modal"].forEach((ev) => document.addEventListener(ev, () => lenis("stop")));
  ["hidden.bs.offcanvas", "hidden.bs.modal"].forEach((ev) => document.addEventListener(ev, () => lenis("start")));

  const setGallery = (root, imgs) => {
    const main = $("[data-nxs-gallery-main]", root), thumbs = $("[data-nxs-gallery-thumbs]", root);
    main.classList.toggle("is-logo", !imgs.length);
    main.src = imgs[0] || main.dataset.fallback || "";
    if (!thumbs) return;
    thumbs.innerHTML = imgs.length > 1 ? imgs.map((src, i) => `<button type="button" class="nxs-gallery__thumb${i ? "" : " is-active"}" data-src="${esc(src)}" aria-pressed="${i ? "false" : "true"}"><img src="${esc(src)}" alt=""></button>`).join("") : "";
    thumbs.hidden = imgs.length < 2;
  };
  const openQuick = (p) => {
    if (!quick || !p || !bs) { if (p && p.url) location.href = p.url; return; }
    $("[data-nxs-qv-name]", quick).textContent = (p.names && p.names[LANG]) || p.name;
    $("[data-nxs-qv-cat]", quick).textContent = p.cat || "";
    $("[data-nxs-qv-price]", quick).textContent = money(p.price);
    const desc = $("[data-nxs-qv-desc]", quick); desc.textContent = p.desc || ""; desc.hidden = !p.desc;
    $("[data-nxs-qv-link]", quick).href = p.url;
    $("[data-nxs-qv-product]", quick).setAttribute("data-nxs-product", JSON.stringify(p));
    setGallery(quick, (p.images && p.images.length) ? p.images : (p.image ? [p.image] : []));
    bs.Modal.getOrCreateInstance(quick).show();
  };

  const productOf = (el) => { const h = el.closest("[data-nxs-product]"); if (!h) return null; try { return JSON.parse(h.getAttribute("data-nxs-product")); } catch (e) { return null; } };
  // the button turns dark with a check mark for a moment
  const flash = (btn) => {
    const use = btn.querySelector("use");
    if (use && !btn.__nxsIcon) btn.__nxsIcon = use.getAttribute("href");
    if (use) use.setAttribute("href", "#nxs-i-check");
    btn.classList.add("is-added"); clearTimeout(btn.__nxsT);
    btn.__nxsT = setTimeout(() => { btn.classList.remove("is-added"); if (use) use.setAttribute("href", btn.__nxsIcon); }, 1400);
  };
  const bump = () => $$("[data-nxs-count]").forEach((el) => { el.classList.remove("is-bump"); void el.offsetWidth; el.classList.add("is-bump"); });

  document.addEventListener("click", (e) => {
    const t = e.target.closest("[data-nxs-add], [data-nxs-buy], [data-nxs-quick], [data-nxs-inc], [data-nxs-dec], [data-nxs-remove], [data-nxs-step], .nxs-gallery__thumb");
    if (!t) return;
    if (t.matches("[data-nxs-add], [data-nxs-buy]")) {
      const p = productOf(t); if (!p) return;
      const qEl = t.closest("[data-nxs-product]").querySelector("[data-nxs-qty]");
      add(p, qEl ? clampQty(qEl.value) : 1);
      if (t.hasAttribute("data-nxs-buy")) { location.href = D.urls.checkout; return; }
      flash(t); bump(); announce(T.added);
      const modal = t.closest(".modal");
      if (modal && bs) { modal.addEventListener("hidden.bs.modal", openDrawer, { once: true }); bs.Modal.getOrCreateInstance(modal).hide(); }
      else openDrawer();
    } else if (t.matches("[data-nxs-quick]")) {
      openQuick(productOf(t));
    } else if (t.matches("[data-nxs-inc]")) change(t.dataset.nxsInc, 1);
    else if (t.matches("[data-nxs-dec]")) change(t.dataset.nxsDec, -1);
    else if (t.matches("[data-nxs-remove]")) remove(t.dataset.nxsRemove);
    else if (t.matches("[data-nxs-step]")) {
      const q = t.parentElement.querySelector("[data-nxs-qty]"); if (q) q.value = clampQty(clampQty(q.value) + Number(t.dataset.nxsStep));
    } else {   // gallery thumbnail
      const g = t.closest("[data-nxs-gallery]"), main = $("[data-nxs-gallery-main]", g);
      $$(".nxs-gallery__thumb", g).forEach((b) => { b.classList.toggle("is-active", b === t); b.setAttribute("aria-pressed", String(b === t)); });
      main.classList.remove("is-logo"); main.classList.add("is-swap");
      setTimeout(() => { main.src = t.dataset.src; main.classList.remove("is-swap"); }, 140);
    }
  });
  $$("[data-nxs-qty]").forEach((q) => q.addEventListener("change", () => { q.value = clampQty(q.value); }));
  window.addEventListener("storage", (e) => { if (e.key === KEY) render(); });   // another tab changed the cart

  /* ---------------- store home: category tabs ---------------- */
  $$("[data-nxs-tabs]").forEach((list) => {
    const tabs = $$('[role="tab"]', list);
    const show = (tab, focus) => {
      tabs.forEach((b) => {
        const on = b === tab, panel = document.getElementById(b.getAttribute("aria-controls"));
        b.classList.toggle("is-active", on); b.setAttribute("aria-selected", String(on)); b.tabIndex = on ? 0 : -1;
        if (panel) panel.hidden = !on;
      });
      if (focus) tab.focus();
      if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    };
    tabs.forEach((b, i) => {
      b.tabIndex = b.classList.contains("is-active") ? 0 : -1;
      b.addEventListener("click", () => show(b));
      b.addEventListener("keydown", (e) => {
        const rtl = document.documentElement.dir === "rtl";
        const step = { ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1 }[e.key];
        if (step) { e.preventDefault(); show(tabs[(i + step + tabs.length) % tabs.length], true); }
        else if (e.key === "Home" || e.key === "End") { e.preventDefault(); show(tabs[e.key === "Home" ? 0 : tabs.length - 1], true); }
      });
    });
  });

  /* ---------------- store bar: Categories dropdown ----------------
     The button opens / closes the menu; Down arrow on the button opens it and focuses the current (or first) entry,
     Up / Down / Home / End move between entries, Escape closes it and returns focus to the button. A click or focus
     outside closes it. */
  $$("[data-nxs-dd]").forEach((dd) => {
    const btn = $("[data-nxs-dd-btn]", dd), menu = $("[data-nxs-dd-menu]", dd);
    if (!btn || !menu) return;
    const links = () => $$("a", menu).filter((a) => a.offsetParent !== null);
    const isOpen = () => btn.getAttribute("aria-expanded") === "true";
    let timer;
    const open = (focusEntry) => {
      clearTimeout(timer);
      menu.hidden = false;
      void menu.offsetWidth;   // let the menu render closed first, so it animates open
      dd.classList.add("is-open");
      btn.setAttribute("aria-expanded", "true");
      if (focusEntry) { const l = links(), cur = l.find((a) => a.hasAttribute("aria-current")) || l[0]; if (cur) cur.focus(); }
    };
    const close = (focusBtn) => {
      if (!isOpen()) return;
      dd.classList.remove("is-open");
      btn.setAttribute("aria-expanded", "false");
      timer = setTimeout(() => { menu.hidden = true; }, 220);
      if (focusBtn) btn.focus();
    };
    btn.addEventListener("click", () => (isOpen() ? close() : open()));
    btn.addEventListener("keydown", (e) => { if (e.key === "ArrowDown") { e.preventDefault(); open(true); } });
    menu.addEventListener("keydown", (e) => {
      const l = links(), i = l.indexOf(document.activeElement), n = l.length;
      if (!n) return;
      if (e.key === "ArrowDown" || e.key === "ArrowUp") { e.preventDefault(); l[(i + (e.key === "ArrowDown" ? 1 : -1) + n) % n].focus(); }
      else if (e.key === "Home" || e.key === "End") { e.preventDefault(); l[e.key === "Home" ? 0 : n - 1].focus(); }
    });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape" && isOpen()) close(dd.contains(document.activeElement)); });
    document.addEventListener("click", (e) => { if (!dd.contains(e.target)) close(); });
    dd.addEventListener("focusout", (e) => { if (e.relatedTarget && !dd.contains(e.relatedTarget)) close(); });
  });

  /* ---------------- products list: filters fold on small screens, sort submits the filter form ---------------- */
  const filters = $("[data-nxs-filters]");
  if (filters) {
    const mq = window.matchMedia("(max-width: 991px)");
    const sync = () => { filters.open = !mq.matches; };
    sync();
    if (mq.addEventListener) mq.addEventListener("change", sync);
  }
  $$("[data-nxs-sort]").forEach((s) => s.addEventListener("change", () => {
    const f = s.form; if (!f) return;
    if (f.requestSubmit) f.requestSubmit(); else f.submit();
  }));

  /* ---------------- checkout ---------------- */
  const form = $("[data-nxs-checkout-form]");
  if (form) {
    const field = (k) => form.elements.namedItem(k);
    const placeBtn = $("[data-nxs-place]"), formErr = $("[data-nxs-form-error]");
    const btnLabel = placeBtn ? $("span", placeBtn).textContent : "";
    // details from the last order (old store format: {name, mobile, address, city, ...}); skip the template's dummy one
    const saved = read(ADDR, null);
    if (saved && typeof saved === "object" && !/^jhon /i.test(saved.name || "")) {
      ["name", "mobile", "city", "address"].forEach((k) => { if (saved[k] && field(k)) field(k).value = saved[k]; });
    }
    const setErr = (k, msg) => {
      const el = field(k), out = $(`[data-nxs-err="${k}"]`, form);
      if (el) { el.classList.toggle("is-invalid", !!msg); el.setAttribute("aria-invalid", msg ? "true" : "false"); }
      if (out) out.textContent = msg || "";
    };
    const values = () => ({ name: field("name").value.trim(), mobile: field("mobile").value.trim(), city: field("city").value.trim(), address: field("address").value.trim() });
    const validate = (v) => {
      const bad = [];
      ["name", "mobile", "city", "address"].forEach((k) => { const msg = !v[k] ? T.required : (k === "mobile" && !/^\+?[\d\s\-().]{7,20}$/.test(v[k]) ? T.mobile : ""); setErr(k, msg); if (msg) bad.push(k); });
      return bad;
    };
    ["name", "mobile", "city", "address"].forEach((k) => field(k).addEventListener("input", () => setErr(k, "")));
    const showError = (msg) => { formErr.textContent = msg; formErr.hidden = !msg; };
    let busy = false;
    const done = (id, v) => {
      const box = $("[data-nxs-done]");
      $("[data-nxs-done-title]", box).textContent = tr(T.successTitle, { name: v.name.split(/\s+/)[0] });
      $("[data-nxs-done-text]", box).textContent = tr(T.successText, { id, mobile: v.mobile });
      $("[data-nxs-checkout]").hidden = true;
      $$("[data-nxs-steps] li").forEach((li) => { const s = Number(li.dataset.nxsStepN); li.classList.toggle("is-done", s < 3); li.classList.toggle("is-active", s === 3); if (s === 3) li.setAttribute("aria-current", "step"); else li.removeAttribute("aria-current"); });
      box.hidden = false; box.focus({ preventScroll: true });
      if (window.nxLenis) window.nxLenis.scrollTo(box, { offset: -140 }); else box.scrollIntoView({ block: "center" });
    };
    const place = async () => {
      if (busy) return;
      showError("");
      const v = values(), bad = validate(v);
      if (bad.length) { field(bad[0]).focus(); return; }
      const c = getCart(); if (!c.length) { render(); return; }
      write(ADDR, { name: v.name, mobile: v.mobile, city: v.city, address: v.address });
      busy = true; placeBtn.disabled = true; placeBtn.classList.add("is-busy"); $("span", placeBtn).textContent = T.placing;
      try {
        const token = (document.querySelector('meta[name="csrf-token"]') || {}).content || "";
        const res = await fetch(D.urls.order, {
          method: "POST", credentials: "same-origin",
          headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": token, "X-Requested-With": "XMLHttpRequest" },
          body: JSON.stringify({ name: v.name, mobile: v.mobile, address: `${v.address}, ${v.city}`, products: c.map((i) => ({ id: i.id, quantity: i.quantity })) }),
        });
        const json = await res.json().catch(() => ({}));
        if (res.ok && json.success) { memo = []; write(KEY, []); render(); done(json.order_id, v); return; }
        if (res.status === 422 && json.errors) {
          const keys = Object.keys(json.errors);
          if (keys.some((k) => k.startsWith("products"))) showError(T.invalid);
          ["name", "mobile", "address"].forEach((k) => { if (json.errors[k]) setErr(k, k === "mobile" ? T.mobile : T.required); });
          if (!keys.some((k) => k.startsWith("products")) && !["name", "mobile", "address"].some((k) => json.errors[k])) showError(T.error);
        } else showError(T.error);
      } catch (err) {
        showError(T.error);
      } finally {
        busy = false; placeBtn.disabled = false; placeBtn.classList.remove("is-busy"); $("span", placeBtn).textContent = btnLabel;
      }
    };
    if (placeBtn) placeBtn.addEventListener("click", place);
    form.addEventListener("submit", (e) => { e.preventDefault(); place(); });
  }

  render();
})();

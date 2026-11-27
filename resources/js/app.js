import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatDate,
  formatTime,
  formatDateTime,
  fromNow,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const EV = window.EV || {};

// Service fee on the subtotal (mirrors stores/cart.ts FEE_RATE).
const FEE_RATE = 0.1;
// Cart line key — MUST match React: `${eventId}|${tierId}`.
function lineKey(eventId, tierId) {
  return `${eventId}|${tierId}`;
}

function slugify(title) {
  return (title || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}
function genCode(prefix) {
  return `${prefix}-${Math.floor(100000 + Math.random() * 900000)}`;
}
let seq = 9000;
const nextId = () => ++seq;

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: ev-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('ev-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('ev-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: ev-auth (demo organizador@eventos.com / demo123) ──────
Alpine.store('auth', {
  user: load('ev-auth', { user: null }).user ?? null,

  init() {
    // Sync from the server session (set on the page) on first load if present.
    if (EV.user && !this.user) {
      this.user = EV.user;
    }
    Alpine.effect(() => {
      this.user;
      save('ev-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Cart store — key: ev-cart ───────────────────────────────────────────────
const savedCart = load('ev-cart', { items: [] });
Alpine.store('cart', {
  items: savedCart.items ?? [],

  init() {
    Alpine.effect(() => {
      this.items.map((i) => i.qty);
      save('ev-cart', { items: this.items });
    });
  },

  add(item, qty = 1) {
    const id = lineKey(item.eventId, item.tierId);
    const existing = this.items.find((i) => i.id === id);
    if (existing) {
      existing.qty = Math.min(existing.remaining, existing.qty + qty);
    } else {
      this.items.push({ ...item, id, qty: Math.min(item.remaining, qty) });
    }
  },
  remove(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(id, qty) {
    const item = this.items.find((i) => i.id === id);
    if (item) item.qty = Math.max(1, Math.min(item.remaining, qty));
  },
  increment(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty + 1);
  },
  decrement(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty - 1);
  },
  clear() {
    this.items = [];
  },
  get count() {
    return this.items.reduce((s, i) => s + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((s, i) => s + i.price * i.qty, 0);
  },
  get fee() {
    return Math.round(this.subtotal * FEE_RATE * 100) / 100;
  },
  get total() {
    return this.subtotal + this.fee;
  },
});

// ─── Events store — key: ev-events ───────────────────────────────────────────
// Mirrors events/react stores/events.ts: events / tiers / orders / tickets /
// attendees with the same createEvent / checkout / checkInTicket logic.
const savedEvents = load('ev-events', {});
Alpine.store('events', {
  events: savedEvents.events ?? (EV.events || []),
  tiers: savedEvents.tiers ?? (EV.tiers || []),
  orders: savedEvents.orders ?? (EV.orders || []),
  tickets: savedEvents.tickets ?? (EV.tickets || []),
  attendees: savedEvents.attendees ?? (EV.attendees || []),

  init() {
    Alpine.effect(() => {
      this.events.length;
      this.tiers.length;
      this.orders.length;
      this.tickets.length;
      this.attendees.length;
      save('ev-events', {
        events: this.events,
        tiers: this.tiers,
        orders: this.orders,
        tickets: this.tickets,
        attendees: this.attendees,
      });
    });
  },

  // ── Events ──
  createEvent(data) {
    const id = nextId();
    const event = {
      id,
      slug: data.slug || slugify(data.title) || `evento-${id}`,
      title: data.title,
      category: data.category,
      date: data.date || new Date().toISOString(),
      endDate: data.endDate,
      venue: data.venue || '',
      city: data.city || '',
      address: data.address || '',
      cover: data.cover || (function() { var ids=['1470229722913-7c0e2dbbafd3','1429962714451-bb934ecdc4ec','1506157786151-b8491531f063','1540575467063-178a50c2df87','1492684223066-81342ee5ff30','1514525253161-7a46d19cd819','1516450360452-9312f5e86fc7','1459749411175-04bf5292ceea','1533174072545-7a4b6ad7a6c3','1561489413-985b06da5bee','1488590528505-98d2b5aba04b','1558618666-fcd25c85cd64']; return 'https://images.unsplash.com/photo-'+ids[id%ids.length]+'?w=800&h=480&fit=crop&q=70&auto=format'; })(),
      description: data.description || '',
      organizer: data.organizer || '',
      status: data.status || 'draft',
      featured: data.featured ?? false,
    };
    this.events.unshift(event);
    return event;
  },
  updateEvent(id, patch) {
    const e = this.events.find((x) => x.id === id);
    if (e) Object.assign(e, patch);
  },
  publishEvent(id) {
    this.updateEvent(id, { status: 'published' });
  },
  endEvent(id) {
    this.updateEvent(id, { status: 'ended' });
  },

  // ── Tiers ──
  addTier(eventId, tier) {
    const id = `t${eventId}-${nextId()}`;
    const full = { ...tier, id, eventId, sold: 0 };
    this.tiers.push(full);
    return full;
  },
  updateTier(id, patch) {
    const t = this.tiers.find((x) => x.id === id);
    if (t) Object.assign(t, patch);
  },
  removeTier(id) {
    const i = this.tiers.findIndex((t) => t.id === id);
    if (i !== -1) this.tiers.splice(i, 1);
  },
  tiersForEvent(eventId) {
    return this.tiers.filter((t) => t.eventId === eventId);
  },

  // ── Purchase flow ──
  checkout(payload) {
    const subtotal = payload.items.reduce((s, i) => s + i.price * i.qty, 0);
    const fee = Math.round(subtotal * FEE_RATE * 100) / 100;
    const orderId = `o-${nextId()}`;
    const lines = payload.items.map((i) => ({
      tierId: i.tierId,
      tierName: i.tierName,
      eventId: i.eventId,
      eventTitle: i.eventTitle,
      unitPrice: i.price,
      qty: i.qty,
    }));
    const order = {
      id: orderId,
      code: genCode('EVT'),
      createdAt: new Date().toISOString(),
      buyerName: payload.buyerName,
      buyerEmail: payload.buyerEmail,
      lines,
      subtotal,
      fee,
      total: subtotal + fee,
      payment: payload.payment,
      status: payload.payment === 'boleto' ? 'pending' : 'paid',
    };

    const newTickets = [];
    const newAttendees = [];
    for (const line of lines) {
      for (let q = 0; q < line.qty; q++) {
        const code = `TK${genCode('').replace('-', '')}-${line.eventId}`;
        newTickets.push({
          id: `tk-${nextId()}`,
          code,
          orderId,
          eventId: line.eventId,
          eventTitle: line.eventTitle,
          tierId: line.tierId,
          tierName: line.tierName,
          attendeeName: payload.buyerName,
          attendeeEmail: payload.buyerEmail,
          checkedIn: false,
        });
        newAttendees.push({
          id: nextId(),
          name: payload.buyerName,
          email: payload.buyerEmail,
          eventId: line.eventId,
          ticketCode: code,
          tierName: line.tierName,
          checkedIn: false,
          purchasedAt: order.createdAt,
        });
      }
    }

    // Bump sold counters on the affected tiers.
    const soldByTier = {};
    for (const l of lines) soldByTier[l.tierId] = (soldByTier[l.tierId] ?? 0) + l.qty;
    this.tiers.forEach((t) => {
      if (soldByTier[t.id]) t.sold += soldByTier[t.id];
    });

    this.orders.unshift(order);
    this.tickets.unshift(...newTickets);
    this.attendees.unshift(...newAttendees);
    return { order, tickets: newTickets };
  },

  checkInTicket(code) {
    const trimmed = (code || '').trim().toUpperCase();
    const ticket = this.tickets.find((t) => t.code.toUpperCase() === trimmed);
    if (!ticket) return { ok: false, reason: 'notfound' };
    if (ticket.checkedIn) return { ok: false, ticket, reason: 'already' };
    const when = new Date().toISOString();
    ticket.checkedIn = true;
    ticket.checkedInAt = when;
    this.attendees.forEach((a) => {
      if (a.ticketCode === ticket.code) a.checkedIn = true;
    });
    return { ok: true, ticket };
  },

  // ── Lookups ──
  eventById(id) {
    return this.events.find((e) => e.id === id);
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Mirrors events/react src/data/query.ts + lib/format.ts.
function tierRemaining(t) {
  return Math.max(0, t.total - t.sold);
}
function eventPriceFrom(eventId) {
  const tiers = Alpine.store('events').tiers.filter(
    (t) => t.eventId === eventId && t.active && tierRemaining(t) > 0
  );
  if (tiers.length === 0) return 0;
  return Math.min(...tiers.map((t) => t.price));
}

// Deterministic QR-like SVG (mirrors components/events/QrCode.tsx).
function qrSvg(value, size = 132, extraClass = '') {
  const cells = 21;
  const cell = size / cells;
  function bit(x, y) {
    let h = 2166136261;
    const s = `${value}:${x},${y}`;
    for (let i = 0; i < s.length; i++) {
      h ^= s.charCodeAt(i);
      h = Math.imul(h, 16777619);
    }
    return ((h >>> 0) & 1) === 1;
  }
  const corners = [
    [0, 0],
    [cells - 7, 0],
    [0, cells - 7],
  ];
  const inFinder = (x, y) => corners.some(([cx, cy]) => x >= cx && x < cx + 7 && y >= cy && y < cy + 7);
  let rects = '';
  for (let y = 0; y < cells; y++) {
    for (let x = 0; x < cells; x++) {
      if (inFinder(x, y)) continue;
      if (bit(x, y)) rects += `<rect x="${x * cell}" y="${y * cell}" width="${cell}" height="${cell}" fill="currentColor"/>`;
    }
  }
  const finder = (cx, cy) =>
    `<rect x="${cx * cell}" y="${cy * cell}" width="${7 * cell}" height="${7 * cell}" fill="currentColor"/>` +
    `<rect x="${(cx + 1) * cell}" y="${(cy + 1) * cell}" width="${5 * cell}" height="${5 * cell}" fill="#fff"/>` +
    `<rect x="${(cx + 2) * cell}" y="${(cy + 2) * cell}" width="${3 * cell}" height="${3 * cell}" fill="currentColor"/>`;
  return `<svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}" role="img" aria-label="QR ${value}" class="text-gray-900 ${extraClass}"><rect width="${size}" height="${size}" fill="#fff"/>${rects}${finder(0, 0)}${finder(cells - 7, 0)}${finder(0, cells - 7)}</svg>`;
}

window.evHelpers = {
  FEE_RATE,
  lineKey,
  tierRemaining,
  eventPriceFrom,
  qrSvg,
  slugify,
  categories: () => EV.categories || ['show', 'teatro', 'curso', 'esporte', 'festa'],
  cities: () => EV.cities || [],
  demoBuyer: () => EV.demoBuyer || { name: 'Visitante Demo', email: 'organizador@eventos.com' },
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
  // Visual metadata per category (mirrors components/events/category.ts).
  categoryMeta: {
    show: { icon: 'music', color: 'brand' },
    teatro: { icon: 'theater-masks', color: 'error' },
    curso: { icon: 'file-text', color: 'success' },
    esporte: { icon: 'trophy', color: 'warning' },
    festa: { icon: 'party', color: 'gray' },
  },

  // Event filtering / search (mirrors query.ts).
  searchEvents(list, query) {
    const q = (query || '').trim().toLowerCase();
    if (!q) return list;
    return list.filter(
      (e) =>
        e.title.toLowerCase().includes(q) ||
        e.venue.toLowerCase().includes(q) ||
        e.city.toLowerCase().includes(q) ||
        e.organizer.toLowerCase().includes(q)
    );
  },
  filterEvents(list, f) {
    let out = list;
    if (f.query) out = this.searchEvents(out, f.query);
    if (f.category) out = out.filter((e) => e.category === f.category);
    if (f.city) out = out.filter((e) => e.city === f.city);
    if (f.fromDate) {
      const from = new Date(f.fromDate).getTime();
      out = out.filter((e) => new Date(e.date).getTime() >= from);
    }
    return out;
  },
  publishedEvents(list) {
    return list.filter((e) => e.status === 'published');
  },
  upcomingEvents(list, limit = 6) {
    const now = Date.now();
    return this.publishedEvents(list)
      .filter((e) => new Date(e.date).getTime() >= now)
      .sort((a, b) => +new Date(a.date) - +new Date(b.date))
      .slice(0, limit);
  },
  featuredEvents(list) {
    return this.publishedEvents(list).filter((e) => e.featured);
  },
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();

// International site: tiny, dependency-free JS. Everything works without it.

// Mobile menu
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.getElementById('site-menu');
if (toggle && menu) {
    toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!open));
        menu.classList.toggle('hidden', open);
    });
}

// Header shadow after scrolling
const header = document.querySelector('.site-header');
if (header) {
    const onScroll = () => header.setAttribute('data-scrolled', String(window.scrollY > 8));
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Contact form: time-on-page spam check + prevent double submit
const form = document.querySelector('form[data-enquiry]');
if (form) {
    const started = form.querySelector('input[name="started_at"]');
    if (started && !started.value) started.value = String(Math.floor(Date.now() / 1000));
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.textContent = 'Sending…';
        }
    });
}

// Analytics events for the main CTAs (only if GA4 is loaded)
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-cta]');
    if (link && typeof window.gtag === 'function') {
        window.gtag('event', 'cta_click', { cta: link.dataset.cta, page: location.pathname });
    }
});

// Booking page: show free slots in the visitor's own time zone
const bookingForm = document.querySelector('form[data-booking]');
const slotData = document.getElementById('booking-slots');
if (bookingForm && slotData) {
    const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Asia/Karachi';
    const allSlots = JSON.parse(slotData.textContent || '[]').map((s) => new Date(s));
    // Hide slots in the middle of the visitor's night (before 7am or from 10pm their time)
    const hourIn = new Intl.DateTimeFormat('en-GB', { timeZone: tz, hour: '2-digit', hour12: false });
    const daytime = allSlots.filter((d) => { const h = parseInt(hourIn.format(d), 10) % 24; return h >= 7 && h < 22; });
    const slots = daytime.length ? daytime : allSlots;
    const select = bookingForm.querySelector('select[name="slot"]');
    const picker = bookingForm.querySelector('[data-picker]');
    const daysEl = bookingForm.querySelector('[data-days]');
    const timesEl = bookingForm.querySelector('[data-times]');
    const summary = bookingForm.querySelector('[data-summary]');
    bookingForm.querySelector('[data-tz-input]').value = tz;
    bookingForm.querySelector('[data-tz-label]').textContent = `Times are shown in your time zone (${tz.replace(/_/g, ' ')}).`;

    const dayKey = new Intl.DateTimeFormat('en-CA', { timeZone: tz, year: 'numeric', month: '2-digit', day: '2-digit' });
    const dayLabel = new Intl.DateTimeFormat('en-GB', { timeZone: tz, weekday: 'short', day: 'numeric', month: 'short' });
    const timeLabel = new Intl.DateTimeFormat('en-US', { timeZone: tz, hour: 'numeric', minute: '2-digit' });
    const fullLabel = new Intl.DateTimeFormat('en-GB', { timeZone: tz, weekday: 'long', day: 'numeric', month: 'long', hour: 'numeric', minute: '2-digit', hour12: true });

    const byDay = new Map();
    slots.forEach((d) => {
        const k = dayKey.format(d);
        if (!byDay.has(k)) byDay.set(k, []);
        byDay.get(k).push(d);
    });

    const btnBase = 'rounded-xl border px-3 py-2.5 text-sm font-semibold transition';
    const off = 'border-line bg-white text-ink hover:border-gold';
    const on = 'border-ink bg-ink text-white';

    const choose = (d, btn) => {
        select.value = d.toISOString().replace('.000Z', 'Z');
        timesEl.querySelectorAll('button').forEach((b) => { b.className = `${btnBase} ${off}`; b.setAttribute('aria-pressed', 'false'); });
        btn.className = `${btnBase} ${on}`;
        btn.setAttribute('aria-pressed', 'true');
        summary.textContent = `Selected: ${fullLabel.format(d)}`;
        summary.classList.remove('hidden');
    };

    const showDay = (key, dayBtn) => {
        daysEl.querySelectorAll('button').forEach((b) => { b.className = `${btnBase} shrink-0 ${off}`; b.setAttribute('aria-pressed', 'false'); });
        dayBtn.className = `${btnBase} shrink-0 ${on}`;
        dayBtn.setAttribute('aria-pressed', 'true');
        timesEl.innerHTML = '';
        byDay.get(key).forEach((d) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = `${btnBase} ${off}`;
            b.textContent = timeLabel.format(d);
            b.setAttribute('aria-pressed', 'false');
            b.addEventListener('click', () => choose(d, b));
            timesEl.appendChild(b);
        });
    };

    let first = true;
    byDay.forEach((list, key) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = `${btnBase} shrink-0 ${off}`;
        b.setAttribute('aria-pressed', 'false');
        b.textContent = dayLabel.format(list[0]);
        b.addEventListener('click', () => showDay(key, b));
        daysEl.appendChild(b);
        if (first) { showDay(key, b); first = false; }
    });

    picker.classList.remove('hidden');
    bookingForm.querySelector('[data-fallback]').classList.add('hidden');

    bookingForm.addEventListener('submit', (e) => {
        if (!select.value) {
            e.preventDefault();
            summary.textContent = 'Please choose a day and time first.';
            summary.classList.remove('hidden');
            summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
}

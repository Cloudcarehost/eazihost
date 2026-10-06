import assert from 'node:assert/strict';
import fs from 'node:fs';
import test from 'node:test';

const source = fs.readFileSync(new URL('../../resources/views/modern/hosting/partials/collection-plans.blade.php', import.meta.url), 'utf8');
const cycles = [
    { code: 'monthly', name: '1 Month', months: 1 },
    { code: 'annually', name: '12 Months', months: 12 },
    { code: 'triennially', name: '36 Months', months: 36 },
];
const plan = {
    slug: 'starter', pay_type: 'recurring', product_url: '/checkout',
    prices: { monthly: 150, annually: 1200, triennially: 3000 },
    monthly_equivalents: { monthly: 150, annually: 100, triennially: 83.33 },
    discounts: {}, standard_period_prices: {}, save_labels: {},
};

function element(dataset = {}) {
    const classes = new Set();
    return {
        dataset, textContent: '', attributes: {},
        classList: {
            add(...names) { names.forEach(name => classes.add(name)); },
            remove(...names) { names.forEach(name => classes.delete(name)); },
            toggle(name, enabled) { enabled ? classes.add(name) : classes.delete(name); },
            contains(name) { return classes.has(name); },
        },
        setAttribute(name, value) { this.attributes[name] = value; },
    };
}

function mount() {
    const listeners = {};
    const buttons = cycles.map(cycle => element({ period: cycle.code, months: cycle.months }));
    const price = element();
    const total = element();
    const card = element({ plan: 'starter' });
    const fields = { '.plan-price': price, '.plan-total': total, 'a[href]': {} };
    card.querySelector = selector => fields[selector] || null;
    card.parentElement = { appendChild() {} };
    card.remove = () => {};
    const document = {
        addEventListener(name, callback) { listeners[name] = callback; },
        getElementById() { return null; },
        querySelectorAll(selector) {
            if (selector.startsWith('.billing-btn')) return buttons;
            if (selector.startsWith('.plan-card')) return [card];
            return [];
        },
    };
    let resolveApi;
    const pending = new Promise(resolve => { resolveApi = resolve; });
    const script = source.replace(/^<script>|<\/script>\s*$/g, '')
        .replace(/const collectionSlug = @json[^\n]+;/, 'const collectionSlug = "shared-hosting";')
        .replace(/const apiUrl = @json[^\n]+;/, 'const apiUrl = "/api/plans";')
        .replace(/let plans = @json[^\n]+;/, `let plans = ${JSON.stringify([plan])};`)
        .replace(/let currency = @json[^\n]+;/, 'let currency = { symbol: "$", decimal_places: 2 };')
        .replace(/let billingCycles = @json[^\n]+;/, `let billingCycles = ${JSON.stringify(cycles)};`);
    new Function('document', 'window', 'localStorage', 'fetch', 'setTimeout', script)(
        document, {}, { getItem: () => null }, () => pending, callback => callback(),
    );
    listeners.DOMContentLoaded();
    return {
        buttons, price, total,
        click(code) {
            const button = buttons.find(item => item.dataset.period === code);
            listeners.click({ target: { closest: () => button } });
        },
        async load(available = cycles) {
            resolveApi({ ok: true, json: async () => ({
                plans: [plan], currency: { symbol: '₹', decimal_places: 2 },
                billing_cycles: available,
                // A stale configured default must not force a shorter cycle.
                default_billing_cycle: cycles[0],
            }) });
            await new Promise(resolve => setImmediate(resolve));
        },
    };
}

test('longest is selected on initial render and after API loading; shorter cycles remain usable', async () => {
    const page = mount();
    assert.equal(page.price.textContent, '$83.33');
    assert.equal(page.buttons[2].attributes['aria-pressed'], 'true');
    await page.load();
    assert.equal(page.price.textContent, '₹83.33');
    assert.equal(page.buttons[2].attributes['aria-pressed'], 'true');
    page.click('monthly');
    assert.equal(page.price.textContent, '₹150.00');
    assert.equal(page.total.textContent, '₹150.00 billed monthly');
    assert.equal(page.buttons[0].attributes['aria-pressed'], 'true');
    assert.equal(page.buttons[2].attributes['aria-pressed'], 'false');
});

test('API response preserves a customer selection made while loading', async () => {
    const page = mount();
    page.click('annually');
    await page.load();
    assert.equal(page.price.textContent, '₹100.00');
    assert.equal(page.buttons[1].attributes['aria-pressed'], 'true');
    assert.equal(page.buttons[2].attributes['aria-pressed'], 'false');
});

test('falls back to the longest remaining cycle when a selected cycle becomes unavailable', async () => {
    const page = mount();
    page.click('triennially');
    await page.load(cycles.slice(0, 2));
    assert.equal(page.price.textContent, '₹100.00');
    assert.equal(page.buttons[1].attributes['aria-pressed'], 'true');
    assert.equal(page.buttons[2].classList.contains('hidden'), true);
});

test('homepage selects longest initially and preserves a shorter choice across API loading', async () => {
    const template = fs.readFileSync(new URL('../../resources/views/user/home.blade.php', import.meta.url), 'utf8');
    const marker = template.indexOf('HOMEPAGE PLAN RENDERING');
    const start = template.lastIndexOf('<script>', marker) + '<script>'.length;
    const end = template.indexOf('</script>', marker);
    const script = template.slice(start, end)
        .replace(/const apiUrl =[\s\S]*?;/, 'const apiUrl = "/api/plans";')
        .replace(/let currentPlans = @json[^\n]+;/, `let currentPlans = ${JSON.stringify([plan])};`)
        .replace(/let currentCurrency = @json[^\n]+;/, 'let currentCurrency = { code: "USD", symbol: "$" };')
        .replace(/let currentBillingCycles = @json[^\n]+;/, `let currentBillingCycles = ${JSON.stringify(cycles)};`);
    let ready;
    const buttons = cycles.map(cycle => {
        const button = element({ period: cycle.code, months: cycle.months });
        button.addEventListener = (event, callback) => { button[event] = callback; };
        return button;
    });
    const price = element();
    const total = element();
    const original = element();
    const card = element({ plan: 'starter' });
    card.querySelector = selector => ({ '.plan-price': price, '.plan-total': total, '.original-price': original }[selector] || null);
    const document = {
        addEventListener(event, callback) { ready = callback; },
        getElementById() { return { innerHTML: '' }; },
        querySelector() { return null; },
        querySelectorAll(selector) {
            if (selector === '.billing-btn') return buttons;
            if (selector === '.plan-card') return [card];
            return [];
        },
    };
    let resolveApi;
    const pending = new Promise(resolve => { resolveApi = resolve; });
    new Function('document', 'window', 'localStorage', 'fetch', script)(document,
        { cchCurrencyReady: Promise.resolve('INR') }, { getItem: () => 'INR' }, () => pending);
    ready();
    assert.equal(price.textContent, '$83.33');
    assert.equal(buttons[2].attributes['aria-pressed'], 'true');
    buttons[1].click.call(buttons[1]);
    assert.equal(price.textContent, '$100.00');
    resolveApi({ ok: true, json: async () => ({
        plans: [plan], currency: { code: 'INR', symbol: '₹' }, billing_cycles: cycles,
    }) });
    await new Promise(resolve => setImmediate(resolve));
    assert.equal(price.textContent, '₹100.00');
    assert.equal(buttons[1].attributes['aria-pressed'], 'true');
    buttons[0].click.call(buttons[0]);
    assert.equal(price.textContent, '₹150.00');
});

test('WordPress initialization respects the server-marked default instead of forcing annually', () => {
    const template = fs.readFileSync(new URL('../../resources/views/hosting/wordpress.blade.php', import.meta.url), 'utf8');
    const start = template.indexOf('        const defaultBillingButton =');
    const end = template.indexOf('</script>', start);
    const buttons = cycles.map(cycle => ({ dataset: {
        period: cycle.code, defaultBillingCycle: cycle.months === 36 ? 'true' : undefined,
    } }));
    let selected;
    new Function('billingBtns', 'updatePrices', template.slice(start, end))(buttons, period => { selected = period; });
    assert.equal(selected, 'triennially');
});

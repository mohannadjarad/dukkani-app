import './bootstrap';
import './push';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

const fontFamily = 'Tajawal, system-ui, sans-serif';

// Currency metadata is injected by the layout (partials/money-script).
function moneyMeta() {
    return window.DukkaniMoney || { symbol: 'د.أ', decimals: 3 };
}

function currencyAmount(value, decimals = null) {
    const meta = moneyMeta();
    const digits = decimals === null ? meta.decimals : decimals;

    return `${Number(value || 0).toFixed(digits)} ${meta.symbol}`;
}

function chartPalette() {
    const dark = document.documentElement.classList.contains('dark');
    const palette = {
        dark,
        text: dark ? '#a08d7e' : '#9a8877',
        grid: dark ? 'rgba(55, 45, 37, 0.85)' : 'rgba(233, 222, 206, 0.7)',
        tooltip: dark ? '#28211c' : '#2a1c15',
        surface: dark ? '#1d1814' : '#fffdf9',
        brand: dark ? '#c9724e' : '#b25c38',
        brandRgb: dark ? '201, 114, 78' : '178, 92, 56',
        idleBar: dark ? '#3f332a' : '#e7d8c8',
    };

    // The dashboard injects the store's own colours when the owner picked one.
    return { ...palette, ...(window.DukkaniPalette?.[dark ? 'dark' : 'light'] ?? {}) };
}

function chartDefaults() {
    Chart.defaults.font.family = fontFamily;
    Chart.defaults.color = chartPalette().text;
}

chartDefaults();

// Remember each payload so charts can be repainted when the theme flips.
function mountChart(canvas, type, payload) {
    canvas.dataset.dukkaniChart = type;
    canvas.__dukkaniPayload = payload;
}

function revenueChart(canvas, payload) {
    if (!canvas) {
        return;
    }

    const palette = chartPalette();
    mountChart(canvas, 'revenueChart', payload);
    Chart.getChart(canvas)?.destroy();

    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 280);
    gradient.addColorStop(0, `rgba(${palette.brandRgb}, 0.24)`);
    gradient.addColorStop(0.65, `rgba(${palette.brandRgb}, 0.06)`);
    gradient.addColorStop(1, `rgba(${palette.brandRgb}, 0)`);

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: payload.labels,
            datasets: [
                {
                    data: payload.values,
                    borderColor: palette.brand,
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.42,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: palette.surface,
                    pointHoverBorderColor: palette.brand,
                    pointHoverBorderWidth: 2.5,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    rtl: true,
                    textDirection: 'rtl',
                    backgroundColor: palette.tooltip,
                    titleFont: { family: fontFamily, weight: '700', size: 12 },
                    bodyFont: { family: fontFamily, size: 12 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => currencyAmount(context.parsed.y),
                    },
                },
            },
            scales: {
                x: {
                    reverse: true,
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: palette.text,
                        font: { family: fontFamily, size: 11 },
                        maxRotation: 0,
                        autoSkipPadding: 14,
                        align: 'inner',
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: palette.grid },
                    border: { display: false },
                    ticks: {
                        color: palette.text,
                        font: { family: fontFamily, size: 11 },
                        padding: 8,
                        callback: (value) => currencyAmount(value),
                    },
                },
            },
        },
    });
}

function doughnutChart(canvas, payload) {
    if (!canvas) {
        return;
    }

    const palette = chartPalette();
    mountChart(canvas, 'doughnutChart', payload);
    Chart.getChart(canvas)?.destroy();

    const unit = payload.unit ? ` ${payload.unit}` : '';

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: payload.labels,
            datasets: [
                {
                    data: payload.values,
                    backgroundColor: payload.colors,
                    borderColor: palette.surface,
                    borderWidth: 3,
                    hoverOffset: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    rtl: true,
                    textDirection: 'rtl',
                    backgroundColor: palette.tooltip,
                    titleFont: { family: fontFamily, weight: '700', size: 12 },
                    bodyFont: { family: fontFamily, size: 12 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => `${context.label}: ${context.parsed}${unit}`,
                    },
                },
            },
        },
    });
}

function barChart(canvas, payload) {
    if (!canvas) {
        return;
    }

    const palette = chartPalette();
    mountChart(canvas, 'barChart', payload);
    Chart.getChart(canvas)?.destroy();

    const unit = payload.unit ? ` ${payload.unit}` : '';
    const bars = (payload.colors || [palette.brand]).map((color) => (color === '#e7d8c8' ? palette.idleBar : color));

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: payload.labels,
            datasets: [
                {
                    data: payload.values,
                    backgroundColor: bars,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 34,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    rtl: true,
                    textDirection: 'rtl',
                    backgroundColor: palette.tooltip,
                    titleFont: { family: fontFamily, weight: '700', size: 12 },
                    bodyFont: { family: fontFamily, size: 12 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: (context) => `${context.parsed.y}${unit}`,
                    },
                },
            },
            scales: {
                x: {
                    reverse: true,
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: palette.text,
                        font: { family: fontFamily, size: 11 },
                        maxRotation: 0,
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: palette.grid },
                    border: { display: false },
                    ticks: {
                        color: palette.text,
                        font: { family: fontFamily, size: 11 },
                        padding: 8,
                        precision: 0,
                    },
                },
            },
        },
    });
}

window.Dukkani = { revenueChart, doughnutChart, barChart };

document.addEventListener('dukkani:theme', () => {
    chartDefaults();

    document.querySelectorAll('canvas[data-dukkani-chart]').forEach((canvas) => {
        const render = window.Dukkani[canvas.dataset.dukkaniChart];

        if (render && canvas.__dukkaniPayload) {
            render(canvas, canvas.__dukkaniPayload);
        }
    });
});

function money(value) {
    const meta = moneyMeta();
    const amount = Number(value || 0) / 1000;

    return amount.toLocaleString('en-US', {
        minimumFractionDigits: meta.decimals,
        maximumFractionDigits: meta.decimals,
    }) + ' ' + meta.symbol;
}

function productForm(config) {
    return {
        qty: 1,
        notes: '',
        base: Number(config.base || 0),
        options: config.options || [],
        deltas: config.deltas || {},
        selected: config.selected || {},
        soldOut: Boolean(config.soldOut),
        maxQuantity: Math.max(1, Number(config.maxQuantity || 20)),

        get unit() {
            let total = this.base;

            for (const [optionId, valueId] of Object.entries(this.selected)) {
                if (valueId === null || valueId === undefined || valueId === '') {
                    continue;
                }

                total += Number(this.deltas[`${optionId}:${valueId}`] || 0);
            }

            return total;
        },

        get quantity() {
            return Math.min(this.maxQuantity, Math.max(1, Number(this.qty) || 1));
        },

        get total() {
            return this.unit * this.quantity;
        },

        get missingRequired() {
            return this.options.some((option) => option.required && !this.selected[option.id]);
        },

        setQty(value) {
            this.qty = Math.min(this.maxQuantity, Math.max(1, Number(value) || 1));
        },

        money,
    };
}

function checkoutPage(config) {
    return {
        instant: Boolean(config.instant),
        fulfillment: config.fulfillment || 'delivery',
        payment: config.payment || 'cash',
        subtotal: Number(config.subtotal || 0),
        deliveryFee: Number(config.deliveryFee || 0),
        deliveryEnabled: Boolean(config.deliveryEnabled),
        pickupEnabled: Boolean(config.pickupEnabled),
        date: config.date || '',
        time: config.time || '',
        blocked: config.blocked || [],
        hours: config.hours || {},
        slots: config.slots || [],
        earliestDate: config.earliestDate || '',
        earliestTime: config.earliestTime || '',
        name: config.name || '',
        phone: config.phone || '',
        phoneCountry: config.phoneCountry || '',
        phoneExamples: config.phoneExamples || {},
        address: config.address || '',
        notes: config.notes || '',
        consent: false,

        init() {
            if (this.fulfillment === 'delivery' && !this.deliveryEnabled) {
                this.fulfillment = 'pickup';
            }

            if (this.fulfillment === 'pickup' && !this.pickupEnabled) {
                this.fulfillment = 'delivery';
            }

            this.$watch('date', () => {
                if (!this.availableSlots.includes(this.time)) {
                    this.time = this.availableSlots[0] || '';
                }
            });
        },

        get day() {
            if (!this.date) {
                return null;
            }

            return new Date(`${this.date}T12:00:00`).getDay();
        },

        get dayHours() {
            return this.hours[this.day] || { closed: true, open: null, close: null };
        },

        get isBlocked() {
            return this.blocked.includes(this.date);
        },

        get closed() {
            return this.isBlocked || this.dayHours.closed;
        },

        get closedReason() {
            if (this.isBlocked) {
                return 'المتجر مغلق في هذا التاريخ (مناسبة خاصة أو صيانة). يجب اختيار يوم آخر.';
            }

            return 'المتجر مغلق في هذا اليوم من الأسبوع. يجب اختيار يوم آخر.';
        },

        get availableSlots() {
            if (this.closed) {
                return [];
            }

            const open = this.dayHours.open;
            const close = this.dayHours.close;

            return this.slots.filter((slot) => slot >= open
                && slot <= close
                && !(this.date === this.earliestDate && slot < this.earliestTime));
        },

        get hoursLabel() {
            if (!this.dayHours || this.dayHours.closed || !this.dayHours.open) {
                return 'مغلق';
            }

            return `${this.dayHours.open} — ${this.dayHours.close}`;
        },

        get fee() {
            return this.fulfillment === 'delivery' ? this.deliveryFee : 0;
        },

        get total() {
            return this.subtotal + this.fee;
        },

        // Instant stores never ask for a slot, so only the schedule-based
        // stores can be blocked by a closed day or a missing time.
        get scheduleReady() {
            return this.instant || (!this.closed && Boolean(this.time));
        },

        // Example number in the selected country's own format, so a store in
        // Egypt shows an Egyptian-looking number, not a Jordanian one.
        get phonePlaceholder() {
            return this.phoneExamples[this.phoneCountry] || '';
        },

        fillDemo() {
            this.name = 'نور الخالدي';
            this.phone = this.phonePlaceholder.replace(/\s+/g, '') || '0791111001';
            this.address = 'عمّان، عبدون، شارع الأمير هاشم، بناية ١٤، الطابق الثاني';
            this.notes = this.notes || 'مناسبة عائلية صغيرة، ويا ريت التغليف يكون هدية.';
            this.consent = true;
        },

        money,
    };
}

function optionEditor(initial) {
    return {
        options: Array.isArray(initial) ? initial : [],

        addOption() {
            this.options.push({
                name: '',
                type: 'single',
                is_required: false,
                values: [{ value: '', price_delta: 0 }],
            });
        },

        removeOption(index) {
            this.options.splice(index, 1);
        },

        addValue(option) {
            option.values.push({ value: '', price_delta: 0 });
        },

        removeValue(option, index) {
            if (option.values.length > 1) {
                option.values.splice(index, 1);
            }
        },
    };
}

Alpine.data('productForm', productForm);
Alpine.data('checkoutPage', checkoutPage);
Alpine.data('optionEditor', optionEditor);

Alpine.start();

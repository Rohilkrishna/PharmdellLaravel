document.addEventListener('alpine:init', () => {

    Alpine.data('bookDemo', () => ({
        step: 1,
        products: [],
        time: null,
        formatted: '',
        products_list: ['Delivery App', 'Patient App', 'Website', 'PGDs', 'Handouts'],
        times: ['09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM'],

        // Calendar state
        cal_months: ['January','February','March','April','May','June','July','August','September','October','November','December'],
        cal_view: { month: new Date().getMonth(), year: new Date().getFullYear() },
        cal_selected: null,
        cal_cells_data: [],
        cal_month_label: '',

        init() {
            this.cal_updateView();
        },

        cal_updateView() {
            const { month, year } = this.cal_view;
            this.cal_month_label = this.cal_months[month].slice(0, 3) + ' ' + year;
            const firstDay = (new Date(year, month, 1).getDay() + 6) % 7;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrev = new Date(year, month, 0).getDate();
            const cells = [];
            for (let i = 0; i < firstDay; i++) cells.push({ day: daysInPrev - firstDay + 1 + i, type: 'prev' });
            for (let d = 1; d <= daysInMonth; d++) cells.push({ day: d, type: 'cur' });
            let nd = 1;
            while (cells.length % 7 !== 0) cells.push({ day: nd++, type: 'next' });
            this.cal_cells_data = cells;
        },

        cal_isCurrentMonth() {
            const now = new Date();
            return this.cal_view.month === now.getMonth() && this.cal_view.year === now.getFullYear();
        },
        cal_prevMonth() {
            if (this.cal_isCurrentMonth()) return;
            this.cal_view = this.cal_view.month === 0
                ? { month: 11, year: this.cal_view.year - 1 }
                : { month: this.cal_view.month - 1, year: this.cal_view.year };
            this.cal_updateView();
        },
        cal_nextMonth() {
            this.cal_view = this.cal_view.month === 11
                ? { month: 0, year: this.cal_view.year + 1 }
                : { month: this.cal_view.month + 1, year: this.cal_view.year };
            this.cal_updateView();
        },
        cal_isSelected(c) {
            if (!this.cal_selected || c.type !== 'cur') return false;
            return this.cal_selected.d === c.day && this.cal_selected.m === this.cal_view.month && this.cal_selected.y === this.cal_view.year;
        },
        cal_isPast(c) {
            if (c.type !== 'cur') return true;
            const d = new Date(this.cal_view.year, this.cal_view.month, c.day);
            const t = new Date(); t.setHours(0, 0, 0, 0);
            return d < t;
        },
        cal_selectDate(c) {
            if (c.type !== 'cur' || this.cal_isPast(c)) return;
            this.cal_selected = { d: c.day, m: this.cal_view.month, y: this.cal_view.year };
            const { d, m, y } = this.cal_selected;
            this.formatted = d + ' ' + this.cal_months[m] + ' ' + y;
        },

        toggleProduct(p) {
            this.products.includes(p)
                ? this.products = this.products.filter(x => x !== p)
                : this.products.push(p);
        },
        goNext() { this.step++; },
        goBack() { this.step--; },
    }));

    Alpine.data('captchaWidget', () => ({
        code: '',
        input: '',
        error: false,
        generate() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'
            this.code = Array.from({ length: 6 }, () => chars[Math.floor(Math.random() * chars.length)]).join('')
        },
        refresh() { this.generate(); this.input = ''; this.error = false },
        verify() {
            if (this.input.toUpperCase() !== this.code) {
                this.error = true; this.refresh(); return false
            }
            return true
        },
        init() { this.generate() },
    }));

});

document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('is-visible'); observer.unobserve(e.target); }
        });
    }, { threshold: 0.25 });
    document.querySelectorAll('.reports-heading, .sts-reveal').forEach(el => observer.observe(el));
});

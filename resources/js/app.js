import Alpine from 'alpinejs'
window.Alpine = Alpine

// Calendar component for BookDemo
Alpine.data('calendar', () => ({
    months: ['January','February','March','April','May','June','July','August','September','October','November','December'],
    view: { month: new Date().getMonth(), year: new Date().getFullYear() },
    isCurrentMonth() {
        const now = new Date();
        return this.view.month === now.getMonth() && this.view.year === now.getFullYear();
    },
    selected: null,
    get cells() {
        const { month, year } = this.view
        const firstDay = (new Date(year, month, 1).getDay() + 6) % 7
        const daysInMonth = new Date(year, month + 1, 0).getDate()
        const daysInPrev = new Date(year, month, 0).getDate()
        const cells = []
        for (let i = 0; i < firstDay; i++)
            cells.push({ day: daysInPrev - firstDay + 1 + i, type: 'prev' })
        for (let d = 1; d <= daysInMonth; d++)
            cells.push({ day: d, type: 'cur' })
        let nd = 1
        while (cells.length % 7 !== 0) cells.push({ day: nd++, type: 'next' })
        return cells
    },
    get monthLabel() { return this.months[this.view.month].slice(0,3) + ' ' + this.view.year },
    prevMonth() {
        if (this.isCurrentMonth()) return;
        this.view = this.view.month === 0
            ? { month: 11, year: this.view.year - 1 }
            : { month: this.view.month - 1, year: this.view.year }
    },
    nextMonth() {
        this.view = this.view.month === 11
            ? { month: 0, year: this.view.year + 1 }
            : { month: this.view.month + 1, year: this.view.year }
    },
    isSelected(c) {
        if (!this.selected || c.type !== 'cur') return false
        return this.selected.d === c.day && this.selected.m === this.view.month && this.selected.y === this.view.year
    },
    isPast(c) {
        if (c.type !== 'cur') return true
        const d = new Date(this.view.year, this.view.month, c.day)
        const t = new Date(); t.setHours(0,0,0,0)
        return d < t
    },
    selectDate(c) {
        if (c.type !== 'cur' || this.isPast(c)) return
        this.selected = { d: c.day, m: this.view.month, y: this.view.year }
    },
    get formatted() {
        if (!this.selected) return ''
        const { d, m, y } = this.selected
        return `${d} ${this.months[m]} ${y}`
    },
}))

// Captcha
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
}))

Alpine.start()

document.addEventListener('DOMContentLoaded', () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('is-visible'); observer.unobserve(e.target); }
    });
  }, { threshold: 0.25 });
  document.querySelectorAll('.reports-heading, .sts-reveal').forEach(el => observer.observe(el));
});

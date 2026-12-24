import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Theme store: light / dark, persisted in localStorage and applied to <html>.
 */
Alpine.store('theme', {
    theme: localStorage.getItem('theme') === 'dark' ? 'dark' : 'light',

    init() {
        this.apply();
    },

    get isDark() {
        return this.theme === 'dark';
    },

    set(value) {
        this.theme = value === 'dark' ? 'dark' : 'light';
        localStorage.setItem('theme', this.theme);
        this.apply();
    },

    toggle() {
        this.set(this.isDark ? 'light' : 'dark');
    },

    apply() {
        const html = document.documentElement;
        html.classList.toggle('dark', this.isDark);
        html.style.colorScheme = this.theme;
    },
});

/**
 * Sidebar store: expanded / collapsed on desktop, drawer on mobile.
 */
Alpine.store('sidebar', {
    isExpanded: true,
    isMobileOpen: false,
    isHovered: false,

    init() {
        const saved = localStorage.getItem('sidebarExpanded');
        this.isExpanded = window.innerWidth >= 1280 ? saved === null || saved === 'true' : false;
        window.addEventListener('resize', () => this.handleResize());
    },

    get isOpen() {
        return this.isExpanded || this.isHovered || this.isMobileOpen;
    },

    handleResize() {
        this.isMobileOpen = false;
        if (window.innerWidth >= 1280) {
            const saved = localStorage.getItem('sidebarExpanded');
            this.isExpanded = saved === null || saved === 'true';
        } else {
            this.isExpanded = false;
        }
    },

    toggleExpanded() {
        this.isExpanded = !this.isExpanded;
        this.isMobileOpen = false;
        if (window.innerWidth >= 1280) {
            localStorage.setItem('sidebarExpanded', this.isExpanded);
        }
    },

    toggleMobileOpen() {
        this.isMobileOpen = !this.isMobileOpen;
    },

    setMobileOpen(value) {
        this.isMobileOpen = value;
    },

    setHovered(value) {
        if (window.innerWidth >= 1280 && !this.isExpanded) {
            this.isHovered = value;
        }
    },
});

/**
 * Toast store: transient notifications (success / error / info) shown top-right.
 * Usage: Alpine.store('toast').push('success', 'Saved') or window.toast('error', 'Oops').
 */
Alpine.store('toast', {
    items: [],
    nextId: 1,

    push(type, message, duration = 5000) {
        const id = this.nextId++;
        this.items.push({ id, type, message, duration });
        if (this.items.length > 5) {
            this.items.shift();
        }

        return id;
    },

    dismiss(id) {
        this.items = this.items.filter((item) => item.id !== id);
    },
});

window.toast = (type, message, duration) => Alpine.store('toast').push(type, message, duration);

Alpine.start();

// Heavy libraries are loaded only on pages that use them.
if (document.querySelector('[data-admin-chart]')) {
    import('./admin/charts').then((module) => module.initCharts());
}

if (document.querySelector('[data-datepicker]')) {
    Promise.all([import('flatpickr'), import('flatpickr/dist/flatpickr.min.css')]).then(([{ default: flatpickr }]) => {
        flatpickr('[data-datepicker]', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'M j, Y', allowInput: true });
    });
}

/**
 * Confirmation dialogs: any form with `data-confirm="message"` asks via SweetAlert2 before submitting.
 */
document.addEventListener(
    'submit',
    (event) => {
        const form = event.target;
        const message = form instanceof HTMLFormElement ? form.dataset.confirm : null;
        if (!message || form.dataset.confirmed === '1') {
            return;
        }

        event.preventDefault();
        const submitter = event.submitter;

        import('./admin/confirm').then(({ confirmDelete }) =>
            confirmDelete(message).then((accepted) => {
                if (!accepted) {
                    return;
                }
                form.dataset.confirmed = '1';
                form.requestSubmit(submitter);
            }),
        );
    },
    true,
);

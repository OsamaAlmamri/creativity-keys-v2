/**
 * Admin panel behaviour (Alpine.js).
 *
 * Shared, declarative building blocks used by the Blade components in
 * resources/views/components/admin. Pages should not need inline <script>
 * blocks: use the components or the `x-data` factories registered here.
 */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import sort from '@alpinejs/sort';

Alpine.plugin(focus);
Alpine.plugin(sort);

const SIDEBAR_STORAGE_KEY = 'admin_sidebar_collapsed';
const DESKTOP_BREAKPOINT = 1024;

function safeStorage(action) {
    try {
        return action(window.localStorage);
    } catch {
        return null;
    }
}

/* ------------------------------------------------------------------ */
/* Sidebar (mobile drawer + collapsible desktop rail)                  */
/* ------------------------------------------------------------------ */
Alpine.store('sidebar', {
    mobileOpen: false,
    collapsed: document.documentElement.classList.contains('sidebar-is-collapsed'),

    toggle() {
        if (window.innerWidth < DESKTOP_BREAKPOINT) {
            this.mobileOpen = !this.mobileOpen;
        } else {
            this.toggleDesktop();
        }
    },

    closeMobile() {
        this.mobileOpen = false;
    },

    toggleDesktop() {
        this.collapsed = !this.collapsed;
        document.documentElement.classList.toggle('sidebar-is-collapsed', this.collapsed);
        safeStorage((storage) => storage.setItem(SIDEBAR_STORAGE_KEY, this.collapsed ? 'true' : 'false'));
    },
});

/* ------------------------------------------------------------------ */
/* Toast notifications                                                 */
/* ------------------------------------------------------------------ */
let toastId = 0;

Alpine.store('toasts', {
    items: [],

    push(message, type = 'success', timeout = 5000) {
        if (!message) return;

        const id = ++toastId;
        this.items.push({ id, message, type });

        if (timeout > 0) {
            setTimeout(() => this.dismiss(id), timeout);
        }
    },

    dismiss(id) {
        this.items = this.items.filter((toast) => toast.id !== id);
    },
});

window.adminToast = (message, type = 'success') => Alpine.store('toasts').push(message, type);

/* ------------------------------------------------------------------ */
/* Modal: <x-admin.modal name="...">                                   */
/* Open with $dispatch('open-modal', { name, payload }).               */
/* ------------------------------------------------------------------ */
Alpine.data('modal', ({ name, openOnLoad = false, payload = {} } = {}) => ({
    name,
    open: false,
    payload,
    returnFocusTo: null,

    init() {
        if (openOnLoad) {
            this.$nextTick(() => this.show(payload));
        }
    },

    show(newPayload = undefined) {
        if (newPayload !== undefined) {
            this.payload = newPayload ?? {};
        }
        this.returnFocusTo = document.activeElement;
        this.open = true;
    },

    hide() {
        this.open = false;
        const target = this.returnFocusTo;
        this.returnFocusTo = null;
        this.$nextTick(() => target?.focus?.());
    },

    handleOpen(detail) {
        const { name: target, payload: data } = typeof detail === 'string' ? { name: detail } : (detail ?? {});
        if (target === this.name) {
            this.show(data);
        }
    },

    handleClose(detail) {
        const target = typeof detail === 'string' ? detail : detail?.name;
        if (!target || target === this.name) {
            this.hide();
        }
    },
}));

/* ------------------------------------------------------------------ */
/* Global confirm dialog                                               */
/* Intercepts every DELETE form and forms marked .confirm-delete-form  */
/* or [data-confirm-delete]. Configure with data-confirm-title,        */
/* data-confirm-message, data-item-name, data-confirm-text and         */
/* data-confirm-variant="danger|warning".                              */
/* ------------------------------------------------------------------ */
const CONFIRM_DEFAULTS = {
    title: 'تأكيد الحذف النهائي',
    message: 'هل أنت متأكد من رغبتك في حذف هذا العنصر؟ لا يمكن التراجع عن هذا الإجراء.',
    confirmText: 'نعم، حذف نهائياً',
    variant: 'danger',
};

function needsConfirmation(form) {
    return form.classList.contains('confirm-delete-form')
        || form.hasAttribute('data-confirm-delete')
        || form.querySelector('input[name="_method"][value="DELETE"]') !== null;
}

Alpine.data('confirmDialog', () => ({
    open: false,
    busy: false,
    form: null,
    returnFocusTo: null,
    title: CONFIRM_DEFAULTS.title,
    message: CONFIRM_DEFAULTS.message,
    itemName: '',
    confirmText: CONFIRM_DEFAULTS.confirmText,
    variant: CONFIRM_DEFAULTS.variant,

    init() {
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.dataset.bypassConfirm === 'true' || !needsConfirmation(form)) {
                return;
            }

            event.preventDefault();
            this.ask(form);
        });
    },

    ask(form) {
        const data = form.dataset;
        this.form = form;
        this.title = data.confirmTitle || CONFIRM_DEFAULTS.title;
        this.message = data.confirmMessage || CONFIRM_DEFAULTS.message;
        this.itemName = data.itemName || '';
        this.confirmText = data.confirmText || CONFIRM_DEFAULTS.confirmText;
        this.variant = data.confirmVariant || CONFIRM_DEFAULTS.variant;
        this.busy = false;
        this.returnFocusTo = document.activeElement;
        this.open = true;
    },

    cancel() {
        if (this.busy) return;
        this.open = false;
        this.form = null;
        const target = this.returnFocusTo;
        this.$nextTick(() => target?.focus?.());
    },

    confirm() {
        if (!this.form || this.busy) return;
        this.busy = true;
        this.form.dataset.bypassConfirm = 'true';
        this.form.submit();
    },
}));

/* ------------------------------------------------------------------ */
/* Image preview for file inputs: x-data="imagePreview('current.jpg')" */
/* ------------------------------------------------------------------ */
Alpine.data('imagePreview', (initial = '') => ({
    preview: initial,
    fileName: '',

    pick(event) {
        const [file] = event.target.files ?? [];
        if (!file) return;

        this.fileName = file.name;
        if (file.type.startsWith('image/')) {
            if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
            this.preview = URL.createObjectURL(file);
        }
    },

    clear() {
        if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
        this.preview = '';
        this.fileName = '';
        if (this.$refs.input) this.$refs.input.value = '';
    },
}));

/* ------------------------------------------------------------------ */
/* Character counter: x-data="charCounter(160)"                        */
/* ------------------------------------------------------------------ */
Alpine.data('charCounter', (max) => ({
    max,
    count: 0,

    init() {
        const field = this.$el.querySelector('input, textarea');
        if (!field) return;

        const update = () => { this.count = [...field.value].length; };
        field.addEventListener('input', update);
        update();
    },

    get state() {
        if (this.count > this.max) return 'over';
        if (this.count > this.max * 0.9) return 'near';
        return 'ok';
    },
}));

/* ------------------------------------------------------------------ */
/* Repeater rows (service features, steps, pricing, FAQs)              */
/* x-data="repeater(@js($rows), { title: '' })"                        */
/* ------------------------------------------------------------------ */
let repeaterKey = 0;

Alpine.data('repeater', (rows = [], blank = {}) => ({
    rows: rows.map((row) => ({ ...blank, ...row, _key: ++repeaterKey })),
    blank,

    add() {
        this.rows.push({ ...this.blank, _key: ++repeaterKey });
        this.$nextTick(() => {
            const items = this.$el.querySelectorAll('[data-repeater-row]');
            items[items.length - 1]?.querySelector('input, textarea, select')?.focus();
        });
    },

    remove(index) {
        const row = this.rows[index];
        const hasContent = Object.entries(row).some(([key, value]) => key !== '_key' && String(value ?? '').trim() !== '' && value !== this.blank[key]);
        if (hasContent && !window.confirm('هل تريد حذف هذا الصف؟')) return;

        this.rows.splice(index, 1);
    },

    /**
     * x-sort handler: x-sort="sortTo($item, $position)" with x-sort:item="row._key"
     * on each row and x-ref="list" on the sortable container.
     *
     * SortableJS has already moved the DOM node; put it back where it was so
     * Alpine's keyed x-for stays the single owner of the DOM, then reorder data.
     */
    sortTo(key, position) {
        const from = this.rows.findIndex((row) => row._key === key);
        if (from === -1 || from === position) return;

        const list = this.$refs.list;
        const items = () => [...list.children].filter((child) => child.tagName !== 'TEMPLATE');
        const moved = items().find((child) => child._x_sort_key === key);
        if (moved) {
            moved.remove();
            list.insertBefore(moved, items()[from] ?? null);
        }

        const [row] = this.rows.splice(from, 1);
        this.rows.splice(position, 0, row);
    },
}));

/* ------------------------------------------------------------------ */
/* Tabbed form: x-data="tabbedForm('basic', { extra state })"          */
/* Panels: <div data-tab="basic" x-show="tab === 'basic'">             */
/* When the browser rejects a required field inside a hidden tab, the  */
/* form switches to that tab and reports the field instead of failing  */
/* silently.                                                           */
/* ------------------------------------------------------------------ */
Alpine.data('tabbedForm', (initialTab, state = {}) => ({
    ...state,
    tab: initialTab,
    handlingInvalid: false,

    select(tab) {
        this.tab = tab;
    },

    // Arrow-key navigation inside a role="tablist" (RTL: right = previous).
    moveTab(step, tablist) {
        const tabs = [...tablist.querySelectorAll('[role="tab"]')];
        const current = tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true');
        const next = tabs[(current + step + tabs.length) % tabs.length];
        next?.click();
        next?.focus();
    },

    onInvalid(event) {
        if (this.handlingInvalid) return;
        this.handlingInvalid = true;
        setTimeout(() => { this.handlingInvalid = false; }, 0);

        const pane = event.target.closest('[data-tab]');
        if (pane && pane.dataset.tab !== this.tab) {
            this.tab = pane.dataset.tab;
            this.$nextTick(() => event.target.reportValidity());
        }
    },
}));

/* ------------------------------------------------------------------ */
/* Bulk selection for list pages: x-data="bulkSelect(@js($ids))"       */
/* Row checkboxes: x-model="selected" :value="id".                     */
/* ------------------------------------------------------------------ */
Alpine.data('bulkSelect', (ids = []) => ({
    ids: ids.map(String),
    selected: [],

    get allSelected() {
        return this.ids.length > 0 && this.selected.length === this.ids.length;
    },

    get someSelected() {
        return this.selected.length > 0 && !this.allSelected;
    },

    toggleAll() {
        this.selected = this.allSelected ? [] : [...this.ids];
    },

    clear() {
        this.selected = [];
    },
}));

/* ------------------------------------------------------------------ */
/* Drag-to-reorder server-rendered lists.                              */
/* <tbody x-data="sortableList(url)" x-sort="persist()"> with rows that */
/* have x-sort:item and data-sort-id, plus an x-sort:handle button.    */
/* ------------------------------------------------------------------ */
Alpine.data('sortableList', (url) => ({
    saving: false,

    async persist() {
        // SortableJS has already moved the rows; the DOM order is the new order.
        await this.$nextTick();
        const ids = [...this.$el.querySelectorAll('[data-sort-id]')].map((row) => Number(row.dataset.sortId));

        this.saving = true;
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ ids }),
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(data.message);
            window.adminToast(data.message ?? 'تم حفظ الترتيب الجديد.');
        } catch {
            window.adminToast('تعذر حفظ الترتيب. يرجى تحديث الصفحة والمحاولة مجدداً.', 'error');
        } finally {
            this.saving = false;
        }
    },
}));

/* ------------------------------------------------------------------ */
/* Inline on/off toggle (x-admin.status-toggle): saves with fetch and  */
/* falls back to a normal form submit if the request fails.            */
/* ------------------------------------------------------------------ */
Alpine.data('inlineToggle', (active) => ({
    active,
    busy: false,

    async toggle(form) {
        if (this.busy) return;
        this.busy = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            if (!response.ok) throw new Error();

            const data = await response.json();
            this.active = Boolean(data.active);
            window.adminToast(data.message);
        } catch {
            form.submit();
        } finally {
            this.busy = false;
        }
    },
}));

/* ------------------------------------------------------------------ */
/* Rich text editor for articles (Tiptap, loaded on demand).           */
/* The editor instance lives outside Alpine's reactive state.          */
/* ------------------------------------------------------------------ */
Alpine.data('richEditor', (initialHtml = '') => {
    let editor = null;

    return {
        ready: false,
        failed: false,
        active: {},

        async init() {
            try {
                const [{ Editor }, { default: StarterKit }, { default: Image }] = await Promise.all([
                    import('@tiptap/core'),
                    import('@tiptap/starter-kit'),
                    import('@tiptap/extension-image'),
                ]);

                editor = new Editor({
                    element: this.$refs.editor,
                    content: initialHtml,
                    extensions: [
                        StarterKit.configure({
                            heading: { levels: [2, 3, 4] },
                            code: false,
                            codeBlock: false,
                            link: { openOnClick: false, autolink: true, protocols: ['tel', 'mailto'] },
                        }),
                        Image,
                    ],
                    editorProps: {
                        attributes: {
                            class: 'article-content min-h-72 max-h-[70vh] overflow-y-auto p-4 focus:outline-none',
                            dir: 'rtl',
                            role: 'textbox',
                            'aria-multiline': 'true',
                            'aria-labelledby': this.$refs.label?.id ?? '',
                        },
                    },
                    onUpdate: () => this.sync(),
                    onTransaction: () => this.refresh(),
                });

                this.ready = true;
                this.refresh();
            } catch (error) {
                // Keep the plain textarea usable if the editor cannot load.
                console.error(error);
                this.failed = true;
            }
        },

        destroy() {
            editor?.destroy();
        },

        sync() {
            const input = this.$refs.input;
            input.value = editor.isEmpty ? '' : editor.getHTML();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        },

        refresh() {
            if (!editor) return;
            this.active = {
                h2: editor.isActive('heading', { level: 2 }),
                h3: editor.isActive('heading', { level: 3 }),
                bold: editor.isActive('bold'),
                italic: editor.isActive('italic'),
                underline: editor.isActive('underline'),
                bulletList: editor.isActive('bulletList'),
                orderedList: editor.isActive('orderedList'),
                blockquote: editor.isActive('blockquote'),
                link: editor.isActive('link'),
            };
        },

        run(command, ...args) {
            editor?.chain().focus()[command](...args).run();
        },

        heading(level) {
            this.run('toggleHeading', { level });
        },

        setLink() {
            const previous = editor.getAttributes('link').href ?? 'https://';
            const url = window.prompt('أدخل الرابط (اتركه فارغاً لإزالة الرابط):', previous);
            if (url === null) return;

            if (url.trim() === '') {
                editor.chain().focus().extendMarkRange('link').unsetLink().run();
            } else {
                editor.chain().focus().extendMarkRange('link').setLink({ href: url.trim() }).run();
            }
        },

        addImage() {
            const src = window.prompt('رابط الصورة (https://... أو /storage/...):', 'https://');
            if (!src || src.trim().length < 8) return;
            const alt = window.prompt('وصف الصورة (للقراء ومحركات البحث):', '') ?? '';
            editor.chain().focus().setImage({ src: src.trim(), alt: alt.trim() }).run();
        },
    };
});

/* ------------------------------------------------------------------ */
/* Command palette (Ctrl/Cmd+K): jump to pages and search content.     */
/* ------------------------------------------------------------------ */
Alpine.data('commandPalette', ({ endpoint, pages = [] }) => ({
    open: false,
    query: '',
    groups: [],
    loading: false,
    active: 0,
    timer: null,
    request: null,

    init() {
        document.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                this.open ? this.hide() : this.show();
            }
        });
    },

    show() {
        this.open = true;
        this.$nextTick(() => this.$refs.input?.focus());
    },

    hide() {
        this.open = false;
        this.query = '';
        this.groups = [];
        this.active = 0;
    },

    get pageMatches() {
        const term = this.query.trim();
        const list = term === '' ? pages : pages.filter((page) => page.title.includes(term) || (page.keywords ?? '').includes(term));
        return list.slice(0, term === '' ? 8 : 5);
    },

    get items() {
        return [...this.pageMatches, ...this.groups.flatMap((group) => group.items)];
    },

    indexOf(item) {
        return this.items.indexOf(item);
    },

    search() {
        clearTimeout(this.timer);
        this.active = 0;
        const term = this.query.trim();

        if (term.length < 2) {
            this.groups = [];
            this.loading = false;
            return;
        }

        this.loading = true;
        this.timer = setTimeout(async () => {
            this.request?.abort();
            this.request = new AbortController();
            try {
                const response = await fetch(`${endpoint}?q=${encodeURIComponent(term)}`, {
                    headers: { Accept: 'application/json' },
                    signal: this.request.signal,
                });
                const data = await response.json();
                this.groups = data.groups ?? [];
                this.active = 0;
            } catch (error) {
                if (error.name !== 'AbortError') this.groups = [];
            } finally {
                this.loading = false;
            }
        }, 200);
    },

    move(step) {
        const count = this.items.length;
        if (count === 0) return;
        this.active = (this.active + step + count) % count;
        this.$nextTick(() => document.getElementById(`palette-item-${this.active}`)?.scrollIntoView({ block: 'nearest' }));
    },

    go(index = this.active) {
        const item = this.items[index];
        if (item) window.location.href = item.url;
    },
}));

/* ------------------------------------------------------------------ */
/* Settings page tabs with shareable URLs (/admin/settings/{tab}) and   */
/* browser back/forward support.                                       */
/* ------------------------------------------------------------------ */
Alpine.data('settingsTabs', (initialTab, baseUrl) => ({
    tab: initialTab,

    init() {
        window.history.replaceState({ tab: this.tab }, '', window.location.href);
        window.addEventListener('popstate', (event) => {
            if (event.state?.tab) this.tab = event.state.tab;
        });
    },

    select(tab, link = null) {
        if (tab === this.tab) return;
        this.tab = tab;
        window.history.pushState({ tab }, '', `${baseUrl}/${tab}`);
        link?.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    },
}));

/* ------------------------------------------------------------------ */
/* Image setting (logo, favicon, share image): file upload or URL with */
/* live preview and a "remove" flag posted to the server.              */
/* ------------------------------------------------------------------ */
Alpine.data('imageSetting', (initial = '', fallback = '') => ({
    preview: initial || fallback,
    url: initial,
    removed: false,

    get hasImage() {
        return Boolean(this.preview) && this.preview !== fallback;
    },

    pickFile(event) {
        const [file] = event.target.files ?? [];
        if (!file) return;
        if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
        this.preview = URL.createObjectURL(file);
        this.removed = false;
    },

    useUrl() {
        const value = this.url.trim();
        if (value.length > 5) {
            this.preview = value;
            this.removed = false;
        }
    },

    clear() {
        if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
        this.preview = fallback;
        this.url = '';
        this.removed = true;
        if (this.$refs.file) this.$refs.file.value = '';
    },
}));

/* ------------------------------------------------------------------ */
/* Map tools for the location settings tab                             */
/* ------------------------------------------------------------------ */
Alpine.data('mapTools', ({ latitude = '', longitude = '', embed = '', directions = '' } = {}) => ({
    latitude,
    longitude,
    embed,
    directions,

    get previewUrl() {
        if (this.directions.trim()) return this.directions.trim();
        if (this.latitude.trim() && this.longitude.trim()) {
            return `https://www.google.com/maps/dir/?api=1&destination=${this.latitude.trim()},${this.longitude.trim()}`;
        }
        return null;
    },

    extractFromEmbed() {
        const match = this.embed.match(/!2d([0-9.-]+)!3d([0-9.-]+)/);
        if (!match) {
            window.adminToast('لم يتم العثور على إحداثيات داخل رابط التضمين. يمكنك إدخال خطوط الطول والعرض يدوياً.', 'error');
            return;
        }
        [, this.longitude, this.latitude] = match;
        window.adminToast(`تم استخراج الإحداثيات: ${this.latitude}, ${this.longitude}`);
    },

    generateDirections() {
        if (!this.latitude.trim() || !this.longitude.trim()) {
            window.adminToast('يرجى كتابة خط العرض وخط الطول أولاً لتوليد الرابط.', 'error');
            return;
        }
        this.directions = `https://www.google.com/maps/dir/?api=1&destination=${this.latitude.trim()},${this.longitude.trim()}`;
        window.adminToast('تم توليد رابط الملاحة والاتجاهات بنجاح.');
    },
}));

/* ------------------------------------------------------------------ */
/* Theme page live preview                                             */
/* ------------------------------------------------------------------ */
function hexToRgb(hex) {
    const match = /^#?([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(hex ?? '');
    return match ? match.slice(1).map((part) => parseInt(part, 16)).join(', ') : null;
}

Alpine.data('themePreview', ({ preset, presets, customColor, mode, font, radius }) => ({
    preset,
    presets,
    customColor,
    mode,
    font,
    radius,

    get color() {
        return this.preset === 'custom' ? this.customColor : (this.presets[this.preset]?.['500'] ?? this.customColor);
    },

    get rgb() {
        return hexToRgb(this.color) ?? '245, 158, 11';
    },

    get colorName() {
        return this.preset === 'custom' ? `لون مخصص (${this.customColor})` : (this.presets[this.preset]?.name ?? '');
    },

    get radiusValue() {
        return { sharp: '0.5rem', medium: '1rem', pill: '1.5rem' }[this.radius] ?? '1rem';
    },

    setCustomColor(value) {
        if (/^#[0-9a-f]{6}$/i.test(value)) {
            this.customColor = value;
            this.preset = 'custom';
        }
    },
}));

Alpine.start();

/* ------------------------------------------------------------------ */
/* Keyboard shortcuts                                                  */
/* ------------------------------------------------------------------ */
document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'b') {
        event.preventDefault();
        Alpine.store('sidebar').toggle();
    }
});

/* ------------------------------------------------------------------ */
/* Submit buttons: disable + show loading state once a form submits    */
/* (skipped when a handler, e.g. the confirm dialog, cancels submit).  */
/* ------------------------------------------------------------------ */
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.target === '_blank' || form.hasAttribute('data-no-loading')) return;

    setTimeout(() => {
        if (event.defaultPrevented) return;

        form.dataset.submitting = 'true';
        form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            if (button.dataset.loadingText) {
                button.dataset.originalHtml = button.innerHTML;
                button.textContent = button.dataset.loadingText;
            }
        });
    }, 0);
});

// Restore buttons when the page is shown again from the back/forward cache.
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;

    document.querySelectorAll('form[data-submitting]').forEach((form) => {
        delete form.dataset.submitting;
        form.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            if (button.dataset.originalHtml) button.innerHTML = button.dataset.originalHtml;
        });
    });
});

/* ------------------------------------------------------------------ */
/* Unsaved changes guard: <form data-unsaved-warning>                  */
/* ------------------------------------------------------------------ */
const dirtyForms = new Set();

document.addEventListener('input', (event) => {
    const form = event.target.closest?.('form[data-unsaved-warning]');
    if (form) dirtyForms.add(form);
});

document.addEventListener('change', (event) => {
    const form = event.target.closest?.('form[data-unsaved-warning]');
    if (form) dirtyForms.add(form);
});

document.addEventListener('submit', (event) => {
    dirtyForms.delete(event.target);
});

window.addEventListener('beforeunload', (event) => {
    if (dirtyForms.size === 0) return;

    event.preventDefault();
    event.returnValue = '';
});

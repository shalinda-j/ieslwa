import './bootstrap';
import './dark-mode';

import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

// Expose Swiper globally so the inline carousel init scripts (home hero,
// announcements, etc.) can call `new Swiper(...)`. Previously Swiper was loaded
// from the jsdelivr CDN, which left every carousel dead whenever the CDN was
// unreachable (offline dev, firewall, blocker extension, CDN outage). Bundling
// it through Vite makes the carousels work without any external dependency.
window.Swiper = Swiper;

Alpine.plugin(Collapse);

// ═══════════════════════════════════════════════════════════════════════════
// ACCESSIBLE MODAL PLUGIN
// Provides focus trapping, keyboard navigation, and proper ARIA support
// ═══════════════════════════════════════════════════════════════════════════
Alpine.plugin((Alpine) => {
    // Global modal store
    Alpine.store('modals', {
        openModals: [],
        triggers: new Map(),

        register(modalId) {
            if (!this.openModals.includes(modalId)) {
                this.openModals.push(modalId);
                document.body.style.overflow = 'hidden';
            }
        },

        unregister(modalId) {
            this.openModals = this.openModals.filter(id => id !== modalId);
            if (this.openModals.length === 0) {
                document.body.style.overflow = '';
            }
        },

        setTrigger(modalId, element) {
            this.triggers.set(modalId, element);
        },

        getTrigger(modalId) {
            return this.triggers.get(modalId);
        },

        clearTrigger(modalId) {
            this.triggers.delete(modalId);
        }
    });
});

// Accessible Modal Alpine Component
Alpine.data('accessibleModal', (modalId, options = {}) => ({
    isOpen: false,
    modalId: modalId,
    titleId: `${modalId}-title`,
    previousActiveElement: null,

    // Focusable element selectors
    focusableSelectors: [
        'button:not([disabled])',
        '[href]',
        'input:not([disabled]):not([type="hidden"])',
        'select:not([disabled])',
        'textarea:not([disabled])',
        '[tabindex]:not([tabindex="-1"])',
        '[contenteditable="true"]'
    ].join(','),

    init() {
        // Watch for changes
        this.$watch('isOpen', (value) => {
            if (value) {
                this.onOpen();
            } else {
                this.onClose();
            }
        });
    },

    open() {
        this.previousActiveElement = document.activeElement;
        Alpine.store('modals').setTrigger(this.modalId, this.previousActiveElement);
        this.isOpen = true;
    },

    close() {
        this.isOpen = false;
    },

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    },

    onOpen() {
        Alpine.store('modals').register(this.modalId);
        document.body.classList.add('overflow-hidden');

        this.$nextTick(() => {
            const firstFocusable = this.getFirstFocusable();
            if (firstFocusable) {
                setTimeout(() => firstFocusable.focus(), 50);
            }
        });
    },

    onClose() {
        Alpine.store('modals').unregister(this.modalId);
        document.body.classList.remove('overflow-hidden');

        const trigger = Alpine.store('modals').getTrigger(this.modalId);
        if (trigger && typeof trigger.focus === 'function') {
            trigger.focus();
        } else if (this.previousActiveElement && typeof this.previousActiveElement.focus === 'function') {
            this.previousActiveElement.focus();
        }

        Alpine.store('modals').clearTrigger(this.modalId);
    },

    getFocusableElements() {
        return Array.from(this.$el.querySelectorAll(this.focusableSelectors))
            .filter(el => {
                const style = window.getComputedStyle(el);
                return style.display !== 'none' &&
                       style.visibility !== 'hidden' &&
                       el.offsetParent !== null;
            });
    },

    getFirstFocusable() {
        const elements = this.getFocusableElements();
        return elements[0] || null;
    },

    getLastFocusable() {
        const elements = this.getFocusableElements();
        return elements[elements.length - 1] || null;
    },

    handleTabKey(e) {
        const focusableElements = this.getFocusableElements();
        if (focusableElements.length === 0) {
            e.preventDefault();
            return;
        }

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey) {
            if (document.activeElement === firstElement) {
                e.preventDefault();
                lastElement.focus();
            }
        } else {
            if (document.activeElement === lastElement) {
                e.preventDefault();
                firstElement.focus();
            }
        }
    },

    handleEscapeKey(e) {
        if (this.isOpen && e.key === 'Escape') {
            e.preventDefault();
            this.close();
        }
    },

    handleOverlayClick(e) {
        if (e.target === this.$el || e.target.classList.contains('modal-overlay')) {
            this.close();
        }
    }
}));

// Simple Modal Controller (for inline modals without Alpine component)
window.AccessibleModal = {
    activeModals: new Map(),
    triggers: new Map(),

    open(modalId, triggerElement = null) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        if (triggerElement) {
            this.triggers.set(modalId, triggerElement);
        } else {
            this.triggers.set(modalId, document.activeElement);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');

        this.activeModals.set(modalId, modal);
        document.body.classList.add('overflow-hidden');

        this.addEventListeners(modalId);

        setTimeout(() => {
            const firstFocusable = this.getFirstFocusable(modal);
            if (firstFocusable) {
                firstFocusable.focus();
            }
        }, 50);
    },

    close(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');

        this.activeModals.delete(modalId);

        if (this.activeModals.size === 0) {
            document.body.classList.remove('overflow-hidden');
        }

        this.removeEventListeners(modalId);

        const trigger = this.triggers.get(modalId);
        if (trigger && typeof trigger.focus === 'function') {
            trigger.focus();
        }
        this.triggers.delete(modalId);
    },

    toggle(modalId, triggerElement = null) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        if (modal.classList.contains('hidden')) {
            this.open(modalId, triggerElement);
        } else {
            this.close(modalId);
        }
    },

    addEventListeners(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        const handlers = {
            keydown: (e) => this.handleKeydown(e, modalId),
            click: (e) => this.handleOverlayClick(e, modalId)
        };

        modal._accessibleModalHandlers = handlers;

        document.addEventListener('keydown', handlers.keydown);
        modal.addEventListener('click', handlers.click);
    },

    removeEventListeners(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal || !modal._accessibleModalHandlers) return;

        document.removeEventListener('keydown', modal._accessibleModalHandlers.keydown);
        modal.removeEventListener('click', modal._accessibleModalHandlers.click);

        delete modal._accessibleModalHandlers;
    },

    handleKeydown(e, modalId) {
        const modal = document.getElementById(modalId);
        if (!modal || modal.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            e.preventDefault();
            this.close(modalId);
            return;
        }

        if (e.key === 'Tab') {
            const focusableElements = this.getFocusableElements(modal);
            if (focusableElements.length === 0) {
                e.preventDefault();
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === firstElement) {
                    e.preventDefault();
                    lastElement.focus();
                }
            } else {
                if (document.activeElement === lastElement) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        }
    },

    handleOverlayClick(e, modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        if (e.target === modal || e.target.classList.contains('modal-overlay')) {
            this.close(modalId);
        }
    },

    getFocusableElements(container) {
        const selectors = [
            'button:not([disabled])',
            '[href]',
            'input:not([disabled]):not([type="hidden"])',
            'select:not([disabled])',
            'textarea:not([disabled])',
            '[tabindex]:not([tabindex="-1"])',
            '[contenteditable="true"]'
        ].join(',');

        return Array.from(container.querySelectorAll(selectors))
            .filter(el => {
                const style = window.getComputedStyle(el);
                return style.display !== 'none' &&
                       style.visibility !== 'hidden' &&
                       el.offsetParent !== null;
            });
    },

    getFirstFocusable(container) {
        const elements = this.getFocusableElements(container);
        return elements[0] || null;
    }
};

// Close all modals on page navigation
document.addEventListener('beforeunload', () => {
    window.AccessibleModal.activeModals.forEach((_, modalId) => {
        window.AccessibleModal.close(modalId);
    });
});

Alpine.data('imageDropzone', (initialPreview = null, help = 'PNG, JPG, GIF or WebP') => ({
    preview: initialPreview,
    hasNew: false,
    fileName: '',
    dragging: false,

    setFile(fileList) {
        if (!fileList || !fileList.length) return;

        const file = fileList[0];
        if (!file.type.startsWith('image/')) {
            window.alert(`Please choose an image file (${help}).`);
            return;
        }

        const transfer = new DataTransfer();
        transfer.items.add(file);
        this.$refs.fileInput.files = transfer.files;
        this.preview = URL.createObjectURL(file);
        this.hasNew = true;
        this.fileName = file.name;
    },

    handleDrop(event) {
        this.dragging = false;
        this.setFile(event.dataTransfer.files);
    },

    clear() {
        this.$refs.fileInput.value = '';
        this.preview = initialPreview;
        this.hasNew = false;
        this.fileName = '';
    }
}));

// ═══════════════════════════════════════════════════════════════════════════
// CHARACTER COUNTER PLUGIN
// Shows remaining/max characters for textarea and input fields
// MUST BE REGISTERED BEFORE Alpine.start()
// ═══════════════════════════════════════════════════════════════════════════
Alpine.data('characterCounter', (maxLength, initialLength = 0) => ({
    maxLength: maxLength,
    currentLength: initialLength,
    remaining: maxLength - initialLength,

    init() {
        // Callers put x-data on a wrapper <div> around the field, but may also
        // put it directly on the textarea/input — support both.
        this.field = this.$el.matches('textarea, input')
            ? this.$el
            : this.$el.querySelector('textarea, input');
        this.counterEl = this.$el.querySelector('.char-counter')
            || this.$el.parentElement?.querySelector('.char-counter');

        if (this.field) {
            this.currentLength = this.field.value?.length || 0;
            this.field.addEventListener('input', () => {
                this.currentLength = this.field.value.length;
                this.updateCounter();
            });
        }

        this.updateCounter();
    },

    updateCounter() {
        this.remaining = this.maxLength - this.currentLength;

        // Update the counter display
        const counterEl = this.counterEl;
        if (counterEl) {
            counterEl.textContent = `${this.currentLength}/${this.maxLength}`;

            // Color change based on remaining
            if (this.remaining < 0) {
                counterEl.classList.add('text-red-500');
                counterEl.classList.remove('text-gray-400', 'text-amber-500');
            } else if (this.remaining < 20) {
                counterEl.classList.add('text-amber-500');
                counterEl.classList.remove('text-gray-400', 'text-red-500');
            } else {
                counterEl.classList.add('text-gray-400');
                counterEl.classList.remove('text-red-500', 'text-amber-500');
            }
        }
    },

    getCounterClass() {
        if (this.remaining < 0) return 'text-red-500';
        if (this.remaining < 20) return 'text-amber-500';
        return 'text-gray-400';
    }
}));

window.Alpine = Alpine;

Alpine.start();

// Smooth Scroll Behavior
document.documentElement.classList.add('smooth-scroll');

// Intersection Observer for Scroll Animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

// Observe all elements with animate-on-scroll class
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    animatedElements.forEach(el => observer.observe(el));
});

// Mobile Menu Toggle
window.toggleMobileMenu = function () {
    const menu = document.getElementById('mobile-menu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
};

// Navbar Scroll Effect
let lastScroll = 0;
const navbar = document.querySelector('.navbar-main');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (navbar) {
        if (currentScroll > 100) {
            navbar.classList.add('shadow-lg', 'bg-white/95', 'backdrop-blur-md');
        } else {
            navbar.classList.remove('shadow-lg', 'bg-white/95', 'backdrop-blur-md');
        }
    }

    lastScroll = currentScroll;
});

// Form Validation Helper
window.validateForm = function (formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    const inputs = form.querySelectorAll('input[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('border-red-500');
            isValid = false;
        } else {
            input.classList.remove('border-red-500');
        }
    });

    return isValid;
};

// Simple character counter for non-Alpine usage
window.initCharacterCounter = function(inputId, maxLength) {
    const input = document.getElementById(inputId);
    if (!input) return;

    // Create counter element if not exists
    let counter = input.parentElement.querySelector('.char-counter');
    if (!counter) {
        counter = document.createElement('span');
        counter.className = 'char-counter text-xs text-gray-400 mt-1 block';
        input.parentElement.appendChild(counter);
    }

    const updateCounter = () => {
        const currentLength = input.value.length;
        counter.textContent = `${currentLength}/${maxLength}`;

        const remaining = maxLength - currentLength;
        counter.classList.remove('text-red-500', 'text-amber-500', 'text-gray-400');

        if (remaining < 0) {
            counter.classList.add('text-red-500');
        } else if (remaining < 20) {
            counter.classList.add('text-amber-500');
        } else {
            counter.classList.add('text-gray-400');
        }
    };

    input.addEventListener('input', updateCounter);
    updateCounter(); // Initial call
};

import './bootstrap';

import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('modernSelect', (config) => ({
        open: false,
        value: config.selected ?? '',
        options: Array.isArray(config.options) ? config.options : [],
        placeholder: config.placeholder ?? 'Sélectionner…',
        inputId: config.inputId,
        init() {
            this.$nextTick(() => {
                const input = this.$el.querySelector('input[type="hidden"]');
                if (!input) return;
                input.addEventListener('change', (e) => {
                    if (e.detail?.fromComponent) return;
                    this.value = input.value;
                });
            });
        },
        get selectedLabel() {
            const opt = this.options.find((o) => String(o.id) === String(this.value));
            if (opt) {
                return opt.label || opt.nom || opt.code || opt.nom_salle || opt.prenom;
            }
            return this.placeholder;
        },
        select(val, fromSync = false) {
            this.value = val;
            this.open = false;
            if (!fromSync) {
                this.$dispatch('change', this.value);
                const input = document.getElementById(this.inputId);
                if (input) {
                    input.value = val;
                    input.dispatchEvent(
                        new CustomEvent('change', { bubbles: true, detail: { fromComponent: true } })
                    );
                }
            }
        },
    }));
});

window.Alpine = Alpine;

Alpine.start();

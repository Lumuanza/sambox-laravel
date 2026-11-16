import './bootstrap';
import './dashboard-charts';
//import $ from 'jquery';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const root = document.documentElement;
const THEME_KEY = 'meu-cofre-theme';

function applyTheme(theme) {
    const isDark = theme === 'dark';
    root.classList.toggle('dark', isDark);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute(
            'aria-label',
            isDark ? 'Mudar para tema claro' : 'Mudar para tema escuro'
        );
    });
}

function getInitialTheme() {
    try {
        const saved = localStorage.getItem(THEME_KEY);
        if (saved === 'dark' || saved === 'light') return saved;
    } catch (error) {
        // Continua com a preferência do sistema se localStorage não estiver disponível.
    }

    return window.matchMedia &&
        window.matchMedia('(prefers-color-scheme: dark)').matches
        ? 'dark'
        : 'light';
}



// AJAX com jQuery para formulários marcados com data-ajax-form.
function initAjaxForms() {
    $(document).on('submit', 'form[data-ajax-form]', function (event) {
        event.preventDefault();
        const form = this;
        const $form = $(form);
        const $button = $form.find('button[type="submit"], button:not([type])').first();
        const originalHtml = $button.html();
        const $feedback = $form.find('[data-form-feedback]').first();

        $form.find('[data-field-error]').remove();
        $form.find('.field').removeClass('border-rose-500 ring-rose-500/20');
        if ($feedback.length) $feedback.addClass('hidden').removeClass('border border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300 border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900 dark:bg-rose-950/50 dark:text-rose-300').empty();

        $button.prop('disabled', true).addClass('opacity-60 cursor-wait');
        if ($button.length) $button.html('<i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>A processar...');

        $.ajax({
            url: $form.attr('action'),
            method: ($form.find('input[name="_method"]').val() || $form.attr('method') || 'POST').toUpperCase(),
            data: $form.serialize(),
            dataType: 'json',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function (response) {
            if ($feedback.length) $feedback.removeClass('hidden').addClass('border border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300').text(response.message || 'Operação concluída.');
            if (response.redirect) window.location.assign(response.redirect);
            else window.location.reload();
        }).fail(function (xhr) {
            const response = xhr.responseJSON || {};
            const messages = [];
            if (xhr.status === 422 && response.errors) {
                Object.keys(response.errors).forEach(function (fieldName) {
                    const message = response.errors[fieldName][0];
                    messages.push(message);
                    const $field = $form.find('[name="' + fieldName + '"]').first();
                    if ($field.length) {
                        $field.addClass('border-rose-500 ring-rose-500/20');
                        $('<p data-field-error class="mt-1 text-sm text-rose-600 dark:text-rose-400"></p>').text(message).insertAfter($field);
                    }
                });
            } else messages.push(response.message || 'Não foi possível concluir a operação. Tenta novamente.');

            if ($feedback.length) $feedback.removeClass('hidden').addClass('border border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900 dark:bg-rose-950/50 dark:text-rose-300').text(messages.join(' '));
            else window.alert(messages.join('\n'));
        }).always(function () {
            $button.prop('disabled', false).removeClass('opacity-60 cursor-wait');
            if ($button.length) $button.html(originalHtml);
        });
    });
}

function initMeuCofreUI() {
    initAjaxForms();
    // Tema claro/escuro: usa a classe .dark do Tailwind e guarda a preferência.
    applyTheme(root.classList.contains('dark') ? 'dark' : getInitialTheme());

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        if (button.dataset.themeBound === 'true') return;
        button.dataset.themeBound = 'true';

        button.addEventListener('click', () => {
            const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(nextTheme);

            try {
                localStorage.setItem(THEME_KEY, nextTheme);
            } catch (error) {
                // O tema continua a funcionar durante esta sessão.
            }
        });
    });

    const sidebar = document.querySelector('[data-sidebar]');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    const menuButtons = document.querySelectorAll('[data-mobile-menu]');

    const openSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        if (overlay) overlay.classList.remove('hidden');
        menuButtons.forEach((button) => button.setAttribute('aria-expanded', 'true'));
        document.body.classList.add('overflow-hidden');
    };

    const closeSidebar = () => {
        if (!sidebar) return;
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        if (overlay) overlay.classList.add('hidden');
        menuButtons.forEach((button) => button.setAttribute('aria-expanded', 'false'));
        document.body.classList.remove('overflow-hidden');
    };

    menuButtons.forEach((button) => {
        if (button.dataset.menuBound === 'true') return;
        button.dataset.menuBound = 'true';
        button.addEventListener('click', () => {
            const isOpen = sidebar && !sidebar.classList.contains('-translate-x-full');
            if (isOpen) closeSidebar();
            else openSidebar();
        });
    });

    if (overlay && overlay.dataset.overlayBound !== 'true') {
        overlay.dataset.overlayBound = 'true';
        overlay.addEventListener('click', closeSidebar);
    }

    // Fecha o menu depois de escolher uma página no telemóvel.
    sidebar?.querySelectorAll('nav a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 767px)').matches) closeSidebar();
        });
    });

    // Escape fecha o menu; em ecrãs grandes o sidebar permanece visível.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && window.matchMedia('(max-width: 767px)').matches) {
            closeSidebar();
        }
    });

    // Evita deixar o menu escondido ao mudar de mobile para desktop e voltar.
    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 768px)').matches) {
            closeSidebar(); // md:translate-x-0 mantém a sidebar visível no desktop.
        }
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        if (form.dataset.confirmBound === 'true') return;
        form.dataset.confirmBound = 'true';
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Tens a certeza?')) {
                event.preventDefault();
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMeuCofreUI, { once: true });
} else {
    initMeuCofreUI();
}

<script>
(function () {
    var STORAGE_KEY = 'cc-theme';

    function getPreferredTheme() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'light' || saved === 'dark') {
                return saved;
            }
        } catch (e) {}

        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }

    function syncToggleUI(theme) {
        var isDark = theme === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var sun = btn.querySelector('[data-icon="sun"]');
            var moon = btn.querySelector('[data-icon="moon"]');
            var label = btn.querySelector('[data-theme-label]');

            if (sun && moon) {
                sun.classList.toggle('hidden', !isDark);
                moon.classList.toggle('hidden', isDark);
            }
            if (label) {
                label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            }
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        });
    }

    function applyTheme(theme, persist) {
        var resolved = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', resolved);
        document.documentElement.classList.toggle('dark', resolved === 'dark');

        if (persist) {
            try {
                localStorage.setItem(STORAGE_KEY, resolved);
            } catch (e) {}
        }

        syncToggleUI(resolved);

        try {
            window.dispatchEvent(new CustomEvent('cc-theme-changed', { detail: { theme: resolved } }));
        } catch (e) {}
    }

    window.CareerConnectTheme = {
        get: function () {
            return document.documentElement.getAttribute('data-theme') || getPreferredTheme();
        },
        set: function (theme) {
            applyTheme(theme, true);
        },
        toggle: function () {
            var current = document.documentElement.getAttribute('data-theme') || getPreferredTheme();
            applyTheme(current === 'dark' ? 'light' : 'dark', true);
        },
        sync: function () {
            syncToggleUI(this.get());
        }
    };

    window.toggleTheme = function () {
        window.CareerConnectTheme.toggle();
    };

    applyTheme(getPreferredTheme(), false);
})();
</script>

import './bootstrap';

/**
 * CareerConnect Global UI Interactions
 * Note: Theme boot & toggle live in components/theme-boot.blade.php to prevent FOUC and double-binding.
 */
const THEME_STORAGE_KEY = 'cc-theme';
const SIDEBAR_STORAGE_KEY = 'cc-sidebar-collapsed';

window.toggleSidebar = () => {
    const isDesktop = window.innerWidth >= 1024;
    if (isDesktop) {
        document.body.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem(
                SIDEBAR_STORAGE_KEY,
                document.body.classList.contains('sidebar-collapsed') ? '1' : '0'
            );
        } catch (_) {}
    } else {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (sidebar && backdrop) {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    }
};

window.toggleNotifications = () => {
    const dropdown = document.getElementById('notif-dropdown');
    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
};

window.openModal = (id) => {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
    }
};

window.closeModal = (id) => {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Sync toggle button icons after DOM is ready
    if (window.CareerConnectTheme && typeof window.CareerConnectTheme.sync === 'function') {
        window.CareerConnectTheme.sync();
    }

    // Restore desktop sidebar state
    try {
        if (window.innerWidth >= 1024 && localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
    } catch (_) {}

    // Listen to OS theme changes if user hasn't manually overridden
    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            try {
                if (!localStorage.getItem(THEME_STORAGE_KEY) && window.CareerConnectTheme) {
                    const nextTheme = e.matches ? 'dark' : 'light';
                    document.documentElement.setAttribute('data-theme', nextTheme);
                    document.documentElement.classList.toggle('dark', nextTheme === 'dark');
                    window.CareerConnectTheme.sync();
                }
            } catch (_) {}
        });
    }

    // Close notification dropdown on outside click
    document.addEventListener('click', (event) => {
        const dropdown = document.getElementById('notif-dropdown');
        if (!dropdown || dropdown.classList.contains('hidden')) return;
        const trigger = event.target.closest('[aria-label="Notifications"]');
        if (!trigger && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // Close modals on Escape key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-modal]').forEach((modal) => {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
            });
        }
    });
});

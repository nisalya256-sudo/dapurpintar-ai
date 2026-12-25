<script>
    (function () {
        var savedTheme = localStorage.getItem('dp_theme') || 'coral';
        var savedSurface = localStorage.getItem('dp_surface') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        document.documentElement.setAttribute('data-surface', savedSurface);
    })();
</script>
<style>
    :root {
        --primary: #FF6B6B;
        --primary-dark: #FA5252;
        --primary-light: #FFE3E3;
        --primary-soft: #FFF9F9;
        --primary-disabled: #FFA8A8;
        --primary-rgb: 255, 107, 107;

        --dark: #2D3748;
        --gray: #718096;
        --light-gray: #E2E8F0;
        --light-bg: #F8FAFC;
        --white: #FFFFFF;

        --bg-page: #F8FAFC;
        --bg-card: #FFFFFF;
        --bg-input: #FAFAFA;
        --bg-muted: #F1F5F9;
        --text-main: #2D3748;
        --text-heading: #1A202C;
        --text-body: #4A5568;
        --text-muted: #718096;
        --border-color: #E2E8F0;
        --border-soft: #EDF2F7;
        --shadow-card: 0 4px 15px rgba(0, 0, 0, 0.04);
    }

    [data-theme="emerald"] {
        --primary: #10B981;
        --primary-dark: #059669;
        --primary-light: #D1FAE5;
        --primary-soft: #ECFDF5;
        --primary-disabled: #6EE7B7;
        --primary-rgb: 16, 185, 129;
    }

    [data-theme="amber"] {
        --primary: #F97316;
        --primary-dark: #EA580C;
        --primary-light: #FFEDD5;
        --primary-soft: #FFF7ED;
        --primary-disabled: #FDBA74;
        --primary-rgb: 249, 115, 22;
    }

    [data-theme="ocean"] {
        --primary: #3B82F6;
        --primary-dark: #2563EB;
        --primary-light: #DBEAFE;
        --primary-soft: #EFF6FF;
        --primary-disabled: #93C5FD;
        --primary-rgb: 59, 130, 246;
    }

    [data-theme="violet"] {
        --primary: #8B5CF6;
        --primary-dark: #7C3AED;
        --primary-light: #EDE9FE;
        --primary-soft: #F5F3FF;
        --primary-disabled: #C4B5FD;
        --primary-rgb: 139, 92, 246;
    }

    [data-surface="dark"] {
        --dark: #E2E8F0;
        --gray: #94A3B8;
        --light-gray: #334155;
        --light-bg: #0F172A;
        --white: #1E293B;

        --bg-page: #0F172A;
        --bg-card: #1E293B;
        --bg-input: #0F172A;
        --bg-muted: #334155;
        --text-main: #E2E8F0;
        --text-heading: #F8FAFC;
        --text-body: #CBD5E1;
        --text-muted: #94A3B8;
        --border-color: #334155;
        --border-soft: #334155;
        --primary-soft: rgba(var(--primary-rgb), 0.12);
        --primary-light: rgba(var(--primary-rgb), 0.22);
        --shadow-card: 0 8px 25px rgba(0, 0, 0, 0.35);
    }

    /* Theme Switcher Dropdown */
    .theme-switcher {
        position: relative;
        display: inline-block;
    }

    .theme-trigger {
        background: var(--bg-muted);
        color: var(--text-main);
        border: 1.5px solid var(--border-color);
        padding: 7px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .theme-trigger:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .theme-dot-preview {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--primary);
        display: inline-block;
        box-shadow: 0 0 0 2px var(--bg-card);
    }

    .theme-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 245px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.14);
        z-index: 999;
        display: none;
        text-align: left;
    }

    .theme-dropdown.open {
        display: block;
        animation: themePop 0.16s ease-out;
    }

    @keyframes themePop {
        from { opacity: 0; transform: translateY(-6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .theme-section-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .theme-color-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
    }

    .theme-color-option {
        width: 100%;
        background: transparent;
        border: 1.5px solid transparent;
        border-radius: 10px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        color: var(--text-main);
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.15s;
    }

    .theme-color-option:hover {
        background: var(--bg-muted);
    }

    .theme-color-option.active {
        background: var(--primary-soft);
        border-color: var(--primary);
        color: var(--primary);
        font-weight: 600;
    }

    .theme-color-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .theme-swatch {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .surface-toggle-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid var(--border-color);
    }

    .surface-btn {
        padding: 8px 10px;
        border-radius: 10px;
        border: 1.5px solid var(--border-color);
        background: var(--bg-input);
        color: var(--text-main);
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s;
    }

    .surface-btn:hover {
        border-color: var(--primary);
    }

    .surface-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #FFFFFF;
    }
</style>


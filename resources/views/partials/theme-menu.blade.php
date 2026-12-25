<div class="theme-switcher" data-theme-switcher>
    <button type="button" class="theme-trigger" data-theme-toggle aria-expanded="false" aria-label="Pilih mode warna tampilan">
        <span class="theme-dot-preview"></span>
        <span>Warna</span>
        <i class="fa-solid fa-palette" style="font-size: 0.85rem;"></i>
    </button>

    <div class="theme-dropdown" data-theme-dropdown>
        <div class="theme-section-title">Warna Tema</div>
        <div class="theme-color-list">
            <button type="button" class="theme-color-option" data-set-theme="coral">
                <span class="theme-color-left">
                    <span class="theme-swatch" style="background: #FF6B6B;"></span>
                    <span>Coral Pink</span>
                </span>
                <i class="fa-solid fa-check theme-check" style="display: none;"></i>
            </button>

            <button type="button" class="theme-color-option" data-set-theme="emerald">
                <span class="theme-color-left">
                    <span class="theme-swatch" style="background: #10B981;"></span>
                    <span>Hijau Segar</span>
                </span>
                <i class="fa-solid fa-check theme-check" style="display: none;"></i>
            </button>

            <button type="button" class="theme-color-option" data-set-theme="amber">
                <span class="theme-color-left">
                    <span class="theme-swatch" style="background: #F97316;"></span>
                    <span>Oranye Rempah</span>
                </span>
                <i class="fa-solid fa-check theme-check" style="display: none;"></i>
            </button>

            <button type="button" class="theme-color-option" data-set-theme="ocean">
                <span class="theme-color-left">
                    <span class="theme-swatch" style="background: #3B82F6;"></span>
                    <span>Biru Laut</span>
                </span>
                <i class="fa-solid fa-check theme-check" style="display: none;"></i>
            </button>

            <button type="button" class="theme-color-option" data-set-theme="violet">
                <span class="theme-color-left">
                    <span class="theme-swatch" style="background: #8B5CF6;"></span>
                    <span>Ungu Modern</span>
                </span>
                <i class="fa-solid fa-check theme-check" style="display: none;"></i>
            </button>
        </div>

        <div class="theme-section-title" style="margin-top: 4px;">Mode Tampilan</div>
        <div class="surface-toggle-group">
            <button type="button" class="surface-btn" data-set-surface="light">
                <i class="fa-solid fa-sun"></i> Terang
            </button>
            <button type="button" class="surface-btn" data-set-surface="dark">
                <i class="fa-solid fa-moon"></i> Gelap
            </button>
        </div>
    </div>
</div>

@once
<script>
    (function () {
        function syncThemeUI() {
            var currentTheme = document.documentElement.getAttribute('data-theme') || 'coral';
            var currentSurface = document.documentElement.getAttribute('data-surface') || 'light';

            document.querySelectorAll('[data-set-theme]').forEach(function (btn) {
                var isActive = btn.getAttribute('data-set-theme') === currentTheme;
                btn.classList.toggle('active', isActive);
                var check = btn.querySelector('.theme-check');
                if (check) {
                    check.style.display = isActive ? 'inline-block' : 'none';
                }
            });

            document.querySelectorAll('[data-set-surface]').forEach(function (btn) {
                var isActive = btn.getAttribute('data-set-surface') === currentSurface;
                btn.classList.toggle('active', isActive);
            });
        }

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('dp_theme', theme);
            syncThemeUI();
        }

        function applySurface(surface) {
            document.documentElement.setAttribute('data-surface', surface);
            localStorage.setItem('dp_surface', surface);
            syncThemeUI();
        }

        document.addEventListener('click', function (e) {
            var toggleBtn = e.target.closest('[data-theme-toggle]');
            if (toggleBtn) {
                var switcher = toggleBtn.closest('[data-theme-switcher]');
                var dropdown = switcher.querySelector('[data-theme-dropdown]');
                var isOpen = dropdown.classList.toggle('open');
                toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                return;
            }

            var themeBtn = e.target.closest('[data-set-theme]');
            if (themeBtn) {
                applyTheme(themeBtn.getAttribute('data-set-theme'));
                return;
            }

            var surfaceBtn = e.target.closest('[data-set-surface]');
            if (surfaceBtn) {
                applySurface(surfaceBtn.getAttribute('data-set-surface'));
                return;
            }

            if (!e.target.closest('[data-theme-switcher]')) {
                document.querySelectorAll('[data-theme-dropdown].open').forEach(function (el) {
                    el.classList.remove('open');
                });
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });
            }
        });

        document.addEventListener('DOMContentLoaded', syncThemeUI);
        syncThemeUI();
    })();
</script>
@endonce


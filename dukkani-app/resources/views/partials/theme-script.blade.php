<script>
    /*
     * Runs before paint so the correct theme is applied without a flash.
     * Self-contained on purpose: the marketing pages never load app.js, and
     * the toggle must still work there. Clicking is delegated so it also
     * catches toggles rendered later in the body.
     */
    (function () {
        var STORAGE_KEY = 'dukkani-theme';
        var root = document.documentElement;
        var media = window.matchMedia('(prefers-color-scheme: dark)');

        function stored() {
            try {
                return localStorage.getItem(STORAGE_KEY);
            } catch (error) {
                return null;
            }
        }

        function sync(theme) {
            var dark = theme ? theme === 'dark' : media.matches;
            var label = dark ? 'التبديل إلى الوضع الفاتح' : 'التبديل إلى الوضع الداكن';

            root.classList.toggle('dark', dark);
            root.style.colorScheme = dark ? 'dark' : 'light';

            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', dark ? '#14110e' : '#f8f3ea');
            }

            document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
                button.setAttribute('aria-pressed', String(dark));
                button.setAttribute('aria-label', label);
            });

            document.dispatchEvent(new CustomEvent('dukkani:theme', { detail: { dark: dark } }));
        }

        sync(stored());

        document.addEventListener('click', function (event) {
            var button = event.target.closest && event.target.closest('[data-theme-toggle]');
            if (!button) {
                return;
            }

            var next = root.classList.contains('dark') ? 'light' : 'dark';

            try {
                localStorage.setItem(STORAGE_KEY, next);
            } catch (error) {
                // Private browsing can block storage; the current page still switches.
            }

            sync(next);
        });

        if (media.addEventListener) {
            media.addEventListener('change', function () {
                if (!stored()) {
                    sync(null);
                }
            });
        }
    })();
</script>

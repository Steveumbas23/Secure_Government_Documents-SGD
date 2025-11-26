                    </div>
                </div>
        </div>
    </div>

<script src="<?php echo APP_PATH; ?>/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="<?php echo APP_PATH; ?>/js/bootstrap.min.js"></script>
<script src="<?php echo APP_PATH; ?>/js/bootstrap.min.js"></script>
<script src="<?php echo APP_PATH; ?>/js/jquery.min.js"></script>

<script>
    (function(){
        var toggle = document.getElementById('toggleSidebar');
        var sidebar = document.getElementById('appSidebar');
        var sidebarCol = document.getElementById('sidebarCol');
        var contentCol = document.getElementById('contentCol');
        if (!sidebar || !sidebarCol || !contentCol) return;

        // Apply persisted state on load
        var persisted = localStorage.getItem('sidebarCollapsed') === '1';
        var contentScroll = document.getElementById('contentScroll');
        if (persisted) {
            sidebar.classList.add('collapsed');
            sidebarCol.className = 'col-auto p-0';
            contentCol.className = 'col p-0';
            // padding handled by inner content-container
        } else {
            sidebar.classList.remove('collapsed');
            sidebarCol.className = 'col-12 col-md-3 col-lg-2 p-0';
            contentCol.className = 'col-12 col-md-9 col-lg-10 p-0';
            // padding handled by inner content-container
        }

        if (toggle) {
            toggle.addEventListener('click', function(){
                sidebar.classList.toggle('collapsed');
                var isCollapsed = sidebar.classList.contains('collapsed');
                if (isCollapsed) {
                    sidebarCol.className = 'col-auto p-0';
                    contentCol.className = 'col p-0';
                    localStorage.setItem('sidebarCollapsed', '1');
                } else {
                    sidebarCol.className = 'col-12 col-md-3 col-lg-2 p-0';
                    contentCol.className = 'col-12 col-md-9 col-lg-10 p-0';
                    localStorage.setItem('sidebarCollapsed', '0');
                }
            });
        }
    })();
    </script>

<script>
    (function(){
        var body = document.body;
        var themeOptionControls = document.querySelectorAll('[data-theme-option]');
        var themeToggleControls = document.querySelectorAll('[data-theme-toggle]');
        var logo = document.getElementById('navbarLogo');

        function applyTheme(theme){
            if(theme === 'dark') {
                body.classList.add('theme-dark');
                if (logo && logo.dataset.logoDark) logo.src = logo.dataset.logoDark;
            } else {
                body.classList.remove('theme-dark');
                if (logo && logo.dataset.logoLight) logo.src = logo.dataset.logoLight;
            }
            syncControls(theme);
            document.dispatchEvent(new CustomEvent('theme-applied', { detail: { theme: theme } }));
        }

        function syncControls(theme){
            if (themeOptionControls.length) {
                themeOptionControls.forEach(function(ctrl){
                    var value = ctrl.dataset.themeOption || ctrl.value;
                    ctrl.checked = (value === theme);
                });
            }
            if (themeToggleControls.length) {
                var isDark = theme === 'dark';
                themeToggleControls.forEach(function(ctrl){
                    ctrl.checked = isDark;
                });
            }
        }

        var saved = localStorage.getItem('theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var initial = saved ? saved : (prefersDark ? 'dark' : 'light');
        applyTheme(initial);

        if (themeOptionControls.length) {
            themeOptionControls.forEach(function(ctrl){
                ctrl.addEventListener('change', function(){
                    var value = this.dataset.themeOption || this.value || 'light';
                    applyTheme(value);
                    localStorage.setItem('theme', value);
                });
            });
        }
        if (themeToggleControls.length) {
            themeToggleControls.forEach(function(ctrl){
                ctrl.addEventListener('change', function(){
                    var next = this.checked ? 'dark' : 'light';
                    applyTheme(next);
                    localStorage.setItem('theme', next);
                });
            });
        }

        document.addEventListener('theme:apply', function(e){
            var targetTheme = e.detail && e.detail.theme;
            if (!targetTheme) return;
            applyTheme(targetTheme);
            localStorage.setItem('theme', targetTheme);
        });
    })();
    </script>

<script>
    (function(){
        var avatarImages = document.querySelectorAll('[data-avatar-image]');

        function updateImages(){
            avatarImages.forEach(function(img){
                if (img.dataset.customAvatar === '1') {
                    return;
                }
                var isDark = document.body.classList.contains('theme-dark');
                var next = isDark ? img.dataset.avatarDark : img.dataset.avatarLight;
                if (next && img.src !== next) {
                    img.src = next;
                }
            });
        }

        updateImages();
        document.addEventListener('theme-applied', updateImages);
    })();
    </script>

<script>
    (function(){
        var translations = {
            id: {
                menu_dashboard: 'Dashboard',
                menu_documents: 'Documents',
                menu_upload: 'Upload',
                menu_log: 'Log',
                menu_users: 'Users',
                menu_settings: 'Settings',
                home_recent: 'Aktivitas Terbaru',
                home_quick: 'Aksi Cepat',
                home_upload: 'Upload Dokumen',
                home_manage_docs: 'Kelola Dokumen',
                home_activity_log: 'Log Aktivitas',
                home_view_all: 'Lihat semua',
                home_total_docs: 'Total Dokumen',
                home_uploaded_this_month: 'Diupload Bulan Ini',
                home_secret_docs: 'Dok. Rahasia',
                home_total_users: 'Total Pengguna',
                docs_title: 'Documents',
                docs_search: 'Cari dokumen...',
                upload_btn: '⤴️ Upload'
            },
            en: {
                menu_dashboard: 'Dashboard',
                menu_documents: 'Documents',
                menu_upload: 'Upload',
                menu_log: 'Log',
                menu_users: 'Users',
                menu_settings: 'Settings',
                home_recent: 'Recent Activities',
                home_quick: 'Quick Actions',
                home_upload: 'Upload Document',
                home_manage_docs: 'Manage Documents',
                home_activity_log: 'Activity Log',
                home_view_all: 'View all',
                home_total_docs: 'Total Documents',
                home_uploaded_this_month: 'Uploaded This Month',
                home_secret_docs: 'Secret Docs',
                home_total_users: 'Total Users',
                docs_title: 'Documents',
                docs_search: 'Search documents...',
                upload_btn: '⤴️ Upload'
            }
        };

        function applyLang(lang){
            var dict = translations[lang] || translations.id;
            document.querySelectorAll('[data-i18n]').forEach(function(el){
                var key = el.getAttribute('data-i18n');
                if (key && dict[key]) {
                    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                        if (el.hasAttribute('placeholder')) el.setAttribute('placeholder', dict[key]);
                    } else {
                        el.textContent = dict[key];
                    }
                }
            });
            var label = document.getElementById('langLabel');
            if (label) label.textContent = (lang === 'en') ? 'EN' : 'ID';
        }

        var saved = localStorage.getItem('lang') || 'id';
        applyLang(saved);

        var menu = document.getElementById('langMenuButton');
        document.querySelectorAll('[data-lang]').forEach(function(item){
            item.addEventListener('click', function(e){
                e.preventDefault();
                var lang = this.getAttribute('data-lang');
                localStorage.setItem('lang', lang);
                applyLang(lang);
            });
        });
    })();
    </script>

<script>
    (function(){
        var timeoutMs = 5 * 60 * 1000;
        var timer;

        function resetTimer(){
            clearTimeout(timer);
            timer = setTimeout(function(){
                window.location.href = '<?php echo APP_PATH; ?>/Auth/logout';
            }, timeoutMs);
        }

        ['click','mousemove','keydown','scroll','touchstart'].forEach(function(evt){
            document.addEventListener(evt, resetTimer, { passive: true });
        });

        resetTimer();
    })();
    </script>

</body>
</html>

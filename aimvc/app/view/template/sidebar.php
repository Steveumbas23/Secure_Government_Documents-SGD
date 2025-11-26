<?php
    $url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
    $segments = $url !== '' ? explode('/', $url) : [];
    $controller = isset($segments[0]) && $segments[0] !== '' ? $segments[0] : 'Home';
    $method = isset($segments[1]) && $segments[1] !== '' ? $segments[1] : 'index';

    $currentUser = $_SESSION['user'] ?? null;
    $currentRole = strtolower($currentUser['role'] ?? '');
    $isAdminUser = $currentRole === 'admin';

    $isHome = ($controller === 'Home') || ($url === '');
    $isDocuments = ($controller === 'Documents');
    $isUpload = ($controller === 'Upload');
    $isLog = ($controller === 'Log');
    $isUsers = ($controller === 'Users');
    $isSettings = ($controller === 'Settings');
    $isAuth = ($controller === 'Auth');
    $isSignIn = $isAuth && ($method === 'signin' || $method === 'index');
    $isSignUp = $isAuth && ($method === 'signup');
?>
<style>
    .sidebar.collapsed { width: 56px; }
    .sidebar .brand-text { transition: opacity .2s ease; }
    .sidebar.collapsed .brand-text { opacity: 0; }
    .sidebar .nav-link { transition: background-color .25s ease, color .25s ease, padding-left .25s ease; border-radius: .375rem; }
    .sidebar .nav-pills .nav-item + .nav-item { margin-top: .9rem; }
    .sidebar .nav-pills .nav-link { padding-top: 1.1rem; padding-bottom: 1.1rem; }
    .sidebar .nav-link.active { background-color: #0d6efd; color: #fff; }
    .sidebar:not(.collapsed) .nav-link:hover { padding-left: 18px; }
    .sidebar .icon { width: 24px; display: inline-block; text-align: center; margin-right: 8px; }
    .sidebar .label { display: inline; }
    .sidebar.collapsed .label { display: none; }
    .sidebar .nav-link { padding-left: .75rem; padding-right: .75rem; }
    .sidebar.collapsed .nav-link { padding-left: .5rem !important; padding-right: .5rem !important; }
    .sidebar-header { display:flex; align-items:center; justify-content:flex-start; }
    .sidebar.collapsed .sidebar-header { justify-content:center; padding-right: 0; }
    .brand-title { margin-left: 8px; font-weight: 600; }
    .sidebar.collapsed .brand-title { display: none; }
    .sidebar .sidebar-toggle { width: 32px; height: 32px; display:inline-flex; align-items:center; justify-content:center; padding:0; }
    .sidebar.collapsed { padding-left: .5rem !important; padding-right: .5rem !important; }
    @media (max-width: 767.98px) {
        .sidebar { width: 200px; }
        .sidebar.collapsed { width: 56px; }
    }

    /* Dark theme adjustments */
    body.theme-dark .sidebar { background-color: var(--bg-surface) !important; color: var(--text-primary); }
    body.theme-dark .sidebar .nav-link { color: var(--text-primary); }
    body.theme-dark .sidebar .nav-link.active { background-color: #2563eb; color: #fff; }
    body.theme-dark .sidebar .nav-link.link-dark { color: var(--text-primary) !important; }
</style>
<aside id="appSidebar" class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-light vh-100" style="padding-right:0;">
    <div class="sidebar-header mb-3">
        <button id="toggleSidebar" class="btn btn-outline-secondary btn-sm sidebar-toggle" type="button" aria-label="Toggle sidebar">☰</button>
        <span class="brand-title">Dashboard</span>
    </div>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?php echo APP_PATH?>" class="nav-link <?php echo $isHome ? 'active' : 'link-dark'; ?>" aria-current="page">
                <span class="icon">📊</span>
                <span class="label" data-i18n="menu_dashboard">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?php echo APP_PATH?>/Documents/index" class="nav-link <?php echo $isDocuments ? 'active' : 'link-dark'; ?>">
                <span class="icon">📁</span>
                <span class="label" data-i18n="menu_documents">Documents</span>
            </a>
        </li>
        <li>
            <a href="<?php echo APP_PATH?>/Upload/index" class="nav-link <?php echo $isUpload ? 'active' : 'link-dark'; ?>">
                <span class="icon">⤴️</span>
                <span class="label" data-i18n="menu_upload">Upload</span>
            </a>
        </li>
        <li>
            <a href="<?php echo APP_PATH?>/Log/index" class="nav-link <?php echo $isLog ? 'active' : 'link-dark'; ?>">
                <span class="icon">🧾</span>
                <span class="label" data-i18n="menu_log">Log</span>
            </a>
        </li>
        <?php if ($isAdminUser): ?>
        <li>
            <a href="<?php echo APP_PATH?>/Users/index" class="nav-link <?php echo $isUsers ? 'active' : 'link-dark'; ?>">
                <span class="icon">👥</span>
                <span class="label" data-i18n="menu_users">Users</span>
            </a>
        </li>
        <?php endif; ?>
        <li>
            <a href="<?php echo APP_PATH?>/Settings/index" class="nav-link <?php echo $isSettings ? 'active' : 'link-dark'; ?>">
                <span class="icon">⚙️</span>
                <span class="label" data-i18n="menu_settings">Settings</span>
            </a>
        </li>
    </ul>
    <hr>
    <div class="small text-muted">&copy; <?php echo date('Y'); ?> SGD</div>
</aside>


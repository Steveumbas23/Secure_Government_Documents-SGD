<?php
    $currentUser = $_SESSION['user'] ?? null;
    $displayName = $currentUser['name'] ?? 'Guest';
    $displayRole = isset($currentUser['role']) ? ucfirst(strtolower($currentUser['role'])) : 'Visitor';
    $defaultAvatarLight = APP_PATH . '/img/profileH.png';
    $defaultAvatarDark = APP_PATH . '/img/profileP.png';
    $avatarPath = $currentUser['avatar'] ?? null;
    $hasCustomAvatar = !empty($avatarPath);
    $avatarUrl = $hasCustomAvatar ? APP_PATH . $avatarPath : $defaultAvatarLight;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>

    <link href="<?php echo APP_PATH; ?>/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { height: 100%; overflow: hidden; }
        #contentScroll { height: calc(100vh - 56px); overflow: auto; }
        .row.g-0 { --bs-gutter-x: 0; --bs-gutter-y: 0; }
        #sidebarCol { padding-right: 0 !important; }
        #contentCol { padding-left: 0 !important; }

        /* Theme tokens */
        :root {
            --bg-body: #f8f9fa;
            --bg-surface: #ffffff;
            --text-primary: #212529;
            --text-secondary: #495057;
            --border-color: #dee2e6;
            --brand-muted: #6c757d;
            --content-box-bg: #ffffff;
            --content-box-border: rgba(15,23,42,.08);
            --content-box-shadow: 0 30px 55px rgba(15,23,42,.12);
            --content-box-overlay: rgba(37,99,235,.12);
            --input-bg: #ffffff;
            --focus-ring: rgba(13,110,253,.25);
            --focus-border: #4c8ef7;
            --highlight-bg: #fde68a;
            --highlight-text: #1f2937;
        }
        body.theme-dark {
            --bg-body: #0f1115;
            --bg-surface: #171923;
            --text-primary: #e9ecef;
            --text-secondary: #c0c5ce;
            --border-color: #2a2f3a;
            --brand-muted: #98a2b3;
            --content-box-bg: rgba(23,25,35,.95);
            --content-box-border: rgba(148,163,184,.25);
            --content-box-shadow: 0 35px 60px rgba(5,7,12,.6);
            --content-box-overlay: rgba(94,234,212,.12);
            --input-bg: #1e1f2b;
            --focus-ring: rgba(94,234,212,.2);
            --focus-border: #5eead4;
            --highlight-bg: rgba(250,204,21,.35);
            --highlight-text: #0f172a;
        }
        body { background: var(--bg-body); color: var(--text-primary); }
        .bg-white { background-color: var(--bg-surface) !important; }
        .navbar, .bg-light { background-color: var(--bg-surface) !important; color: var(--text-primary); }
        .navbar .navbar-brand { color: var(--text-primary); }
        .navbar .navbar-brand b { color: var(--brand-muted); }
        .shadow { box-shadow: 0 .25rem .75rem rgba(15,17,21, .08) !important; }
        body.theme-dark .shadow { box-shadow: 0 .25rem .75rem rgba(0,0,0, .3) !important; }
        .form-control, .form-select, textarea {
            background-color: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            background-color: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--focus-border);
            box-shadow: 0 0 0 .2rem var(--focus-ring);
        }
        .form-control::placeholder,
        .form-select::placeholder,
        textarea::placeholder {
            color: var(--text-secondary);
            opacity: 0.75;
        }
        body.theme-dark .form-control::placeholder,
        body.theme-dark textarea::placeholder {
            color: rgba(226,232,240,.7);
        }
        .table { color: var(--text-primary); }
        .table thead th { border-bottom-color: var(--border-color); color: var(--text-primary); }
        .table td, .table th { border-color: var(--border-color); color: var(--text-primary); }
        .table tbody tr:hover { background-color: rgba(13,110,253,.05); }
        .border-bottom { border-bottom: 1px solid var(--border-color) !important; }
        .border-top { border-top: 1px solid var(--border-color) !important; }
        .border { border-color: var(--border-color) !important; }
        
        /* Text colors */
        .text-secondary { color: var(--text-secondary) !important; }
        .text-dark { color: var(--text-primary) !important; }
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 { color: var(--text-primary); }
        small { color: var(--text-secondary); }
        a { color: var(--text-primary); }
        a:hover { color: var(--text-primary); opacity: 0.8; }
        
        /* Badge styling for dark mode */
        .badge.bg-light { background-color: var(--bg-surface) !important; color: var(--text-primary) !important; border: 1px solid var(--border-color); }
        .badge.bg-dark { background-color: var(--text-secondary) !important; color: var(--bg-surface) !important; }
        .badge.bg-warning { color: var(--text-primary) !important; }
        .badge.bg-primary { background-color: #0d6efd !important; }
        .badge.bg-success { background-color: #198754 !important; }
        .badge.bg-danger { background-color: #dc3545 !important; }

        /* Highlight tokens */
        .doc-highlight {
            background: var(--highlight-bg);
            color: var(--highlight-text);
            padding: 0 .15em;
            border-radius: 4px;
        }
        
        /* Input group */
        .input-group-text {
            background-color: var(--input-bg);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        
        /* List group */
        .list-group-item { background-color: transparent; color: var(--text-primary); border-color: var(--border-color); }
        
        /* Buttons */
        .btn-outline-secondary { border-color: var(--border-color); color: var(--text-primary); }
        .btn-outline-secondary:hover { background-color: var(--border-color); color: var(--text-primary); }
        .btn-outline-danger { border-color: #dc3545; color: #dc3545; }
        .btn-outline-danger:hover { background-color: #dc3545; color: #fff; }
        
        /* Divider */
        .dropdown-divider { border-color: var(--border-color); }
        
        /* Links in content */
        a.small { color: var(--text-secondary); }
        a.small:hover { color: var(--text-primary); }
        
        /* Alert styling */
        .alert { background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary); }
        .alert-info { background-color: rgba(13,110,253,0.1); border-color: rgba(13,110,253,0.3); }
        .btn-close { filter: invert(1); }
        body.theme-dark .btn-close { filter: invert(0); }

        /* Unified card radius */
        .rounded-3,
        .bg-white.rounded-3,
        .bg-light.rounded-3 {
            border-radius: 24px !important;
        }

        /* Unified content box styling */
        .content-box {
            position: relative;
            background: var(--content-box-bg);
            border-radius: 28px;
            border: 1px solid var(--content-box-border);
            box-shadow: var(--content-box-shadow);
            overflow: hidden;
            isolation: isolate;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .content-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 35px 60px rgba(15,23,42,.18);
        }
        body.theme-dark .content-box:hover {
            box-shadow: 0 40px 70px rgba(0,0,0,.55);
        }
        .content-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, var(--content-box-overlay), transparent 55%);
            opacity: .9;
            pointer-events: none;
            z-index: 0;
        }
        .content-box > * {
            position: relative;
            z-index: 1;
        }

        .avatar-btn { border: 0; background: transparent; padding: 0; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; box-shadow: 0 .15rem .45rem rgba(0,0,0,.12); }
        .dropdown-menu { background: var(--bg-surface); border-color: var(--border-color); }
        .dropdown-item { color: var(--text-primary); }
        .dropdown-item:hover { background: rgba(13,110,253,.08); }
        .profile-summary { min-width: 200px; }
        .profile-summary .name { font-weight: 600; color: var(--text-primary); }
        .profile-summary .role { color: var(--text-secondary); text-transform: capitalize; }
        .content-background {
            position: relative;
        }
        .content-background::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('<?php echo APP_PATH; ?>/img/bgPutih.png');
            background-size: contain;
            background-repeat: repeat;
            background-position: center top;
            opacity: .3;
            z-index: 0;
        }
        body.theme-dark .content-background::before {
            background-image: url('<?php echo APP_PATH; ?>/img/bgHitam.png');
            opacity: .25;
        }
        .content-container {
            position: relative;
            z-index: 1;
        }
        .profile-actions .btn-profile-action {
            width: 100%;
            display: block;
            border-radius: 999px;
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
            color: var(--text-primary);
            font-weight: 600;
            padding: .5rem 1rem;
            transition: background-color .2s ease, color .2s ease;
        }
        .profile-actions .btn-profile-action:hover { background: rgba(13,110,253,.1); color: var(--text-primary); }
        .profile-actions .btn-profile-action.danger {
            border-color: #dc3545;
            color: #dc3545;
        }
        .profile-actions .btn-profile-action + .btn-profile-action {
            margin-top: .5rem;
        }
        .profile-actions .btn-profile-action.danger:hover {
            background: rgba(220,53,69,.12);
            color: #b02a37;
        }
        
        /* Logo styling */
        .navbar-logo { height: 55px; object-fit: contain; }
        .navbar-brand-text { margin-left: 12px; font-size: 0.95rem; font-weight: 500; color: var(--text-primary); white-space: nowrap; }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-12 col-md-3 col-lg-2 p-0" id="sidebarCol">
                <?php require_once __DIR__ . '/sidebar.php'; ?>
            </div>
            <div class="col-12 col-md-9 col-lg-10 p-0" id="contentCol">
                <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom px-0" style="min-height:56px;margin-left:0;">
                    <div class="container-fluid ps-0 pe-3" style="margin-left:0;">
                        <a class="navbar-brand m-0 d-flex align-items-center" href="<?php echo APP_PATH?>">
                            <img id="navbarLogo" src="<?php echo APP_PATH; ?>/img/logo2.png" alt="Logo" class="navbar-logo" data-logo-light="<?php echo APP_PATH; ?>/img/logo2.png" data-logo-dark="<?php echo APP_PATH; ?>/img/logo1.png">
                            <span class="navbar-brand-text d-none d-md-block">Securing Government Documents</span>
                        </a>
                        <div class="d-flex align-items-center gap-2">
                            <div class="dropdown">
                                <button class="avatar-btn" id="profileMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="user" class="avatar"
                                        data-avatar-image
                                        <?php if ($hasCustomAvatar): ?>
                                            data-custom-avatar="1"
                                        <?php else: ?>
                                            data-avatar-light="<?php echo $defaultAvatarLight; ?>"
                                            data-avatar-dark="<?php echo $defaultAvatarDark; ?>"
                                        <?php endif; ?>>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileMenuButton">
                                    <li class="px-3 py-2 profile-summary">
                                        <div class="name"><?php echo htmlspecialchars($displayName); ?></div>
                                        <small class="role"><?php echo htmlspecialchars($displayRole); ?></small>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="px-3 pb-3 profile-actions">
                                        <a class="btn-profile-action" href="<?php echo APP_PATH; ?>/Settings/changePassword">Change Password</a>
                                        <a class="btn-profile-action danger" href="<?php echo APP_PATH; ?>/Auth/logout">Logout</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <div id="contentScroll" class="py-4 content-background">
                    <div class="content-container px-4">

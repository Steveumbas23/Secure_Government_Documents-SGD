<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? $data['title'] : 'Sign In'; ?></title>
    <style>
        :root {
            --sand: #c0b39c;
            --panel: #f4f2ef;
            --text: #1f1f1f;
            --muted: #6b6b6b;
        }
        * { box-sizing: border-box; }

        html, body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--sand);
            color: var(--text);
            overflow-x: hidden;
        }

        .alert {
            padding: .85rem 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-size: .9rem;
        }
        .alert.error { background: #ffe5e5; color: #b3261e; }
        .alert.success { background: #e5f6df; color: #1b5e20; }
        .alert.info { background: #e0f0ff; color: #0b5394; }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            background: var(--sand);
            transform: translateX(0);
            opacity: 1;
            transition: transform .5s ease, opacity .5s ease;
            align-items: stretch; /* penting: panel gambar & form sama-sama full tinggi */
        }
        body.slide-from-right .auth-shell {
            animation: slideInFromRight .55s ease forwards;
        }
        body.slide-from-left .auth-shell {
            animation: slideInFromLeft .55s ease forwards;
        }
        body.leaving.to-signup .auth-shell {
            opacity: 0;
            transform: translateX(-40px);
        }
        body.leaving.to-signin .auth-shell {
            opacity: 0;
            transform: translateX(40px);
        }
        @keyframes slideInFromRight {
            from { opacity: 0; transform: translateX(80px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInFromLeft {
            from { opacity: 0; transform: translateX(-80px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* PANEL GAMBAR: selalu nempel atas–bawah, tanpa border-radius */
        .auth-visual {
            flex: 0.9 0 0;              /* tidak dipaksa mengecil terlalu ekstrem */
            max-width: 45vw;
            height: 100vh;              /* kunci tinggi penuh */
            position: relative;
            overflow: hidden;
            align-self: stretch;        /* ikut tinggi parent */
            /* border-radius dihapus sesuai permintaan */
        }
        .auth-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(0.1);
        }
        .auth-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.25), rgba(0,0,0,0.05));
            pointer-events: none;
        }

        /* PANEL FORM */
        .auth-form-panel {
            flex: 1.1 1 0;
            max-width: 55vw;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3.5rem 5rem;
            position: relative;
        }
        .auth-logo {
            position: absolute;
            top: 2rem;
            right: 2.5rem;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-logo img {
            max-width: 32px;
        }
        .panel-inner {
            max-width: 540px;
            width: 100%;
            text-align: center;
        }
        .panel-inner h1 {
            font-size: 2rem;
            margin: 0;
        }
        .panel-inner p.subtitle {
            margin: .25rem 0 2rem 0;
            color: var(--muted);
        }

        .form-card {
            background: var(--panel);
            padding: 3rem;
            border-radius: 32px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            text-align: left;
        }
        .form-card h3 {
            margin-top: 0;
            margin-bottom: 1.8rem;
            font-weight: 600;
        }

        label {
            display: block;
            font-size: .9rem;
            margin-bottom: .35rem;
            color: var(--muted);
        }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: .85rem 1rem;
            margin-bottom: 1.35rem;
            border-radius: 999px;
            border: 1px solid #333;
            background: transparent;
            font-size: 1rem;
        }
        .input-field {
            position: relative;
        }
        .input-field input {
            padding-right: 3.25rem;
        }
        .toggle-password {
            position: absolute;
            top: 35%;
            right: .75rem;
            transform: translateY(-50%);
            height: 34px;
            width: 34px;
            border: none;
            background: rgba(255,255,255,0.3);
            cursor: pointer;
            color: #333;
            font-size: 1rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background .2s ease;
        }
        .toggle-password:hover {
            background: rgba(0,0,0,0.05);
        }
        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .toggle-password .icon-eye-closed {
            display: none;
        }
        .toggle-password[data-state="visible"] .icon-eye-open {
            display: none;
        }
        .toggle-password[data-state="visible"] .icon-eye-closed {
            display: inline;
        }

        .otp-section {
            border: 1px solid rgba(0,0,0,0.2);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            background: rgba(0,0,0,0.02);
        }
        .otp-section small {
            display: block;
            color: var(--muted);
            margin-top: .35rem;
        }

        .btn-primary {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: .95rem 1rem;
            background: #000;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity .2s ease;
        }
        .btn-primary:disabled {
            opacity: .5;
            cursor: default;
        }

        .request-otp {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: #000;
            font-size: .9rem;
            cursor: pointer;
            border: none;
            background: none;
            padding: 0;
        }
        .form-card .footer-link {
            text-align: center;
            margin-top: 1rem;
            font-size: .9rem;
        }
        .form-card .footer-link a {
            color: #000;
            font-weight: 600;
            text-decoration: none;
        }

        /* Sedikit adjust padding di layar sedang, tapi tinggi gambar tetap 100vh */
        @media (max-width: 1200px) {
            .auth-form-panel {
                padding: 3rem 3rem;
                max-width: 60vw;
            }
            .auth-visual {
                max-width: 40vw;
            }
        }

        @media (max-width: 992px) {
            .auth-form-panel {
                padding: 2.5rem 2rem;
                max-width: 60vw;
            }
            .form-card {
                padding: 2.2rem;
                border-radius: 24px;
            }
            .auth-logo {
                top: 1.5rem;
                right: 1.5rem;
            }
        }

        /* Di mobile: gambar langsung hilang, form jadi fokus penuh */
        @media (max-width: 768px) {
            .auth-visual {
                display: none;
            }
            .auth-shell {
                min-height: 100vh;
                justify-content: center;
            }
            .auth-form-panel {
                padding: 2rem 1.25rem 2.5rem;
                max-width: 480px;
                margin: 0 auto;
            }
            .panel-inner {
                text-align: center;
            }
            .form-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell auth-login">
        <div class="auth-visual" aria-hidden="true">
            <img src="<?php echo APP_PATH; ?>/img/bg.png" alt="Secure documents">
        </div>
        <div class="auth-form-panel">
            <div class="auth-logo">
                <img src="<?php echo APP_PATH; ?>/img/logo1.png" alt="SGD">
            </div>
            <div class="panel-inner">
                <h1>Hello</h1>
                <p class="subtitle">Welcome back</p>
                <div class="form-card">
                    <h3>Login account</h3>
                    <?php if (!empty($data['errors'])): ?>
                        <div class="alert error">
                            <?php echo implode('<br>', array_map('htmlspecialchars', $data['errors'])); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($data['info'])): ?>
                        <div class="alert info">
                            <?php echo htmlspecialchars($data['info']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($data['success'])): ?>
                        <div class="alert success">
                            <?php echo htmlspecialchars($data['success']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo APP_PATH; ?>/Auth/processSignin" id="signinForm">

                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" name="email" placeholder="Enter your eamil"
                            value="<?php echo isset($data['old']['email']) ? htmlspecialchars($data['old']['email']) : ''; ?>" required>

                        <label for="loginPassword">Password</label>
                        <div class="input-field">
                            <input type="password" id="loginPassword" name="password" placeholder="Enter your secure password"
                                value="<?php echo isset($data['old']['password']) ? htmlspecialchars($data['old']['password']) : ''; ?>" required>
                            <button type="button" class="toggle-password" data-toggle-target="loginPassword" aria-label="Toggle password visibility" data-state="hidden">
                                <svg viewBox="0 0 24 24" class="icon-eye-open" aria-hidden="true">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg viewBox="0 0 24 24" class="icon-eye-closed" aria-hidden="true">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.77 21.77 0 0 1 5.08-5.64"></path>
                                    <path d="M1 1l22 22"></path>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="btn-primary">Login</button>
                        <div class="footer-link">
                            Belum punya akun?
                            <a href="<?php echo APP_PATH; ?>/Auth/signup" data-auth-nav data-transition="to-signup">Sign up</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
(function(){
    document.querySelectorAll('.toggle-password').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.getAttribute('data-toggle-target');
            var input = document.getElementById(targetId);
            if (!input) return;
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.setAttribute('data-state', isHidden ? 'visible' : 'hidden');
        });
    });

    var body = document.body;
    var lastView = sessionStorage.getItem('authView');
    if (lastView === 'signup') {
        body.classList.add('slide-from-right');
    } else {
        body.classList.add('slide-from-left');
    }
    sessionStorage.setItem('authView', 'signin');

    document.querySelectorAll('[data-auth-nav]').forEach(function(link){
        link.addEventListener('click', function(e){
            e.preventDefault();
            var target = this.getAttribute('href');
            var transition = this.dataset.transition || 'to-signup';
            body.classList.add('leaving', transition);
            setTimeout(function(){ window.location.href = target; }, 350);
        });
    });
})();
</script>
</body>
</html>

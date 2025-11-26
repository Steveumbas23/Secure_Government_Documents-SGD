<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? $data['title'] : 'Sign Up'; ?></title>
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

        .auth-shell {
            min-height: 100vh;
            display: flex;
            background: var(--sand);
            transform: translateX(0);
            opacity: 1;
            transition: transform .5s ease, opacity .5s ease;
            align-items: stretch; /* gambar & form full height */
        }
        .auth-shell.reverse {
            flex-direction: row-reverse; /* gambar di kanan */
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

        /* PANEL GAMBAR — full height, tanpa border-radius */
        .auth-visual {
            flex: 0.9 0 0;
            max-width: 45vw;
            height: 100vh;
            position: relative;
            overflow: hidden;
            align-self: stretch;
        }
        .auth-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(0.1);
            transform: none; /* tidak di-zoom */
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
            padding: 3rem 4.5rem;
            position: relative;
        }

        .auth-logo {
            position: absolute;
            top: 1.75rem;
            left: 2rem;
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
            max-width: 560px;
            width: 100%;
            text-align: left;
        }
        .panel-inner h1 {
            font-size: 2rem;
            margin: 0 0 .2rem 0;
        }
        .panel-inner p.subtitle {
            margin: .3rem 0 1.5rem 0;
            color: var(--muted);
        }

        .panel-meta {
            display: flex;
            align-items: center;
            gap: .6rem;
            color: var(--muted);
            font-size: .85rem;
            margin-bottom: 1rem;
        }
        .panel-meta span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(0,0,0,0.12);
            font-size: .75rem;
            color: #000;
        }
        .progress-dots {
            display: flex;
            gap: .35rem;
            margin-top: .2rem;
        }
        .progress-dots span {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: rgba(0,0,0,0.25);
        }
        .progress-dots span.active { width: 26px; background: #000; }

        .form-card {
            background: var(--panel);
            border-radius: 28px;
            box-shadow: 0 18px 60px rgba(0,0,0,0.15);
            overflow: hidden;
            text-align: left;
            width: 100%;
        }

        .card-header {
            padding: 2rem 2.75rem 1.2rem;
            border-bottom: 1px solid rgba(0,0,0,0.08);
        }
        .card-header h3 {
            margin: .2rem 0 0;
            line-height: 1.3;
        }
        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .35rem .9rem;
            border-radius: 999px;
            background: rgba(0,0,0,0.08);
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .card-header p,
        .section-note,
        .role-hint {
            max-width: 100%;
            overflow-wrap: anywhere;
            font-size: .85rem;
            line-height: 1.4;
        }

        .card-body {
            padding: 2rem 2.75rem 2.4rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .section-title {
            font-size: .9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .4rem;
            color: var(--muted);
        }
        .section-note {
            margin-top: -.15rem;
        }

        .section-divider {
            height: 1px;
            width: 100%;
            background: rgba(0,0,0,0.08);
        }

        .grid-two {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 1rem;
        }
        .grid-two.compact {
            gap: .85rem;
        }
        .grid-span-2 {
            grid-column: span 2;
        }

        /* izinkan item grid mengecil (hindari overflow input) */
        .grid-two > div,
        .grid-two.compact > div {
            min-width: 0;
        }

        @media (max-width: 720px) {
            .grid-two {
                grid-template-columns: 1fr;
            }
            .grid-span-2 {
                grid-column: span 1;
            }
        }

        label {
            display: block;
            font-size: .85rem;
            margin-bottom: .35rem;
            color: var(--muted);
        }

        .input-pill {
            border: 1px solid rgba(0,0,0,0.6);
            border-radius: 999px;
            padding: .15rem .8rem;
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.85);
            transition: border .2s ease, box-shadow .2s ease;
            min-width: 0;
        }
        .input-pill:focus-within {
            border-color: #000;
            box-shadow: 0 0 0 4px rgba(0,0,0,0.08);
        }
        .input-pill span {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-right: .6rem;
            color: rgba(0,0,0,0.55);
            white-space: nowrap;
        }

        .input-pill input,
        .input-pill select {
            flex: 1;
            border: none;
            background: transparent;
            padding: .7rem 0;
            font-size: .95rem;
            font-family: inherit;
            outline: none;
            min-width: 0;
        }
        .input-pill.has-toggle {
            position: relative;
        }
        .input-pill.has-toggle input {
            padding-right: 3.25rem;
        }
        .input-pill .toggle-password {
            position: absolute;
            top: 50%;
            right: .85rem;
            transform: translateY(-50%);
            height: 32px;
            width: 32px;
            border: none;
            background: rgba(255,255,255,0.6);
            cursor: pointer;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #333;
            transition: background .2s ease;
        }
        .input-pill .toggle-password:hover {
            background: rgba(0,0,0,0.05);
        }
        .input-pill .toggle-password svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .input-pill .toggle-password .icon-eye-closed {
            display: none;
        }
        .input-pill .toggle-password[data-state="visible"] .icon-eye-open {
            display: none;
        }
        .input-pill .toggle-password[data-state="visible"] .icon-eye-closed {
            display: inline;
        }

        select { appearance: none; }

        .role-hint {
            border-radius: 16px;
            background: rgba(0,0,0,0.04);
            padding: 1rem 1.3rem;
            margin: .75rem 0 1rem;
            border: 1px dashed rgba(0,0,0,0.12);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: .55rem;
            margin-top: .25rem;
            font-size: .9rem;
        }
        .form-check input {
            width: auto;
            margin: 0;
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
            box-shadow: 0 10px 24px rgba(0,0,0,0.25);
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

        /* sedikit kurangi padding di layar sedang, tapi gambar tetap full height */
        @media (max-width: 1200px) {
            .auth-form-panel {
                padding: 2.6rem 3rem;
                max-width: 60vw;
            }
            .auth-visual {
                max-width: 40vw;
            }
        }

        @media (max-width: 992px) {
            .auth-form-panel {
                padding: 2.2rem 2rem;
                max-width: 60vw;
            }
            .form-card {
                padding: 1.9rem 1.75rem 2rem;
                border-radius: 24px;
            }
            .auth-logo {
                top: 1.5rem;
                left: 1.5rem;
            }
        }

        /* mobile: gambar langsung hilang, form full focus */
        @media (max-width: 768px) {
            .auth-visual {
                display: none;
            }
            .auth-shell,
            .auth-shell.reverse {
                min-height: 100vh;
                justify-content: center;
            }
            .auth-form-panel {
                padding: 1.75rem 1.2rem 2.2rem;
                max-width: 480px;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell reverse">
        <div class="auth-visual" aria-hidden="true">
            <img src="<?php echo APP_PATH; ?>/img/bg.png" alt="Secure documents">
        </div>
        <div class="auth-form-panel">
            <div class="auth-logo">
                <img src="<?php echo APP_PATH; ?>/img/logo1.png" alt="SGD">
            </div>
            <div class="panel-inner">
                <div class="panel-meta">
                    <span>01</span>
                    <div>
                        Lengkapi identitas
                        <div class="progress-dots">
                            <span class="active"></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="form-card">
                    <div class="card-header">
                        <span class="badge-soft">Create Account</span>
                        <h3>Secure government access</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($data['errors'])): ?>
                            <div class="alert error">
                                <?php echo implode('<br>', array_map('htmlspecialchars', $data['errors'])); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($data['success'])): ?>
                            <div class="alert success">
                                <?php echo htmlspecialchars($data['success']); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo APP_PATH; ?>/Auth/processSignup">
                            <div>
                                <div class="section-title">Profile</div>
                            </div>

                            <div class="grid-two">
                                <div class="grid-span-2">
                                    <label for="fullName">Name</label>
                                    <div class="input-pill">
                                        <span>name</span>
                                        <input type="text" id="fullName" name="full_name" placeholder="Enter your full name"
                                            value="<?php echo isset($data['old']['full_name']) ? htmlspecialchars($data['old']['full_name']) : ''; ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="grid-two compact">
                                <div>
                                    <label for="emailInput">Email</label>
                                    <div class="input-pill">
                                        <span>email</span>
                                        <input type="email" id="emailInput" name="email" placeholder="Enter your email"
                                            value="<?php echo isset($data['old']['email']) ? htmlspecialchars($data['old']['email']) : ''; ?>" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="roleSelect">Role</label>
                                    <div class="input-pill">
                                        <span>role</span>
                                        <select id="roleSelect" name="role" required>
                                            <option value="">Select roles</option>
                                            <?php foreach($data['roles'] as $role): 
                                                $value = strtolower($role);
                                                $selected = (isset($data['old']['role']) && $data['old']['role'] === $value) ? 'selected' : '';
                                            ?>
                                                <option value="<?php echo $value; ?>" <?php echo $selected; ?>>
                                                    <?php echo $role; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="section-divider"></div>

                            <div>
                                <div class="section-title">Security</div>
                                <p class="section-note">Gunakan password kuat untuk melindungi akses Staff dan Supervisor.</p>
                            </div>

                            <div class="grid-two">
                                <div>
                                    <label for="passwordInput">Password</label>
                                    <div class="input-pill has-toggle">
                                        <span>pass</span>
                                        <input type="password" id="passwordInput" name="password" placeholder="Minimum 8 characters" required>
                                        <button type="button" class="toggle-password" data-toggle-target="passwordInput" aria-label="Toggle password visibility" data-state="hidden">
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
                                </div>
                                <div>
                                    <label for="confirmPasswordInput">Confirm password</label>
                                    <div class="input-pill has-toggle">
                                        <span>confirm</span>
                                        <input type="password" id="confirmPasswordInput" name="confirm_password" placeholder="Repeat password" required>
                                        <button type="button" class="toggle-password" data-toggle-target="confirmPasswordInput" aria-label="Toggle password visibility" data-state="hidden">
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
                                </div>
                            </div>

                            <div class="role-hint" id="roleHint">
                                Pilih role untuk melihat kebutuhan keamanan yang berlaku.
                            </div>

                            <label class="form-check">
                                <input type="checkbox" id="agreeTerms" name="agree_terms"
                                    <?php echo !empty($data['old']['agree_terms']) ? 'checked' : ''; ?> required>
                                <span>Saya setuju dengan kebijakan keamanan dokumen pemerintah.</span>
                            </label>

                            <button type="submit" class="btn-primary">Registration</button>
                            <div class="footer-link">
                                Already have an account?
                                <a href="<?php echo APP_PATH; ?>/Auth/signin" data-auth-nav data-transition="to-signin">
                                    Sign in
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
(function(){
    var roleSelect = document.getElementById('roleSelect');
    var hint = document.getElementById('roleHint');

    if (roleSelect) {
        var hints = {
            default: 'Pilih role untuk melihat kebutuhan keamanan yang berlaku.',
            staff: 'Staff dapat mengunggah dan membaca dokumen sesuai hak akses.',
            supervisor: 'Supervisor memonitor aktivitas dan menyetujui dokumen penting.'
        };

        roleSelect.addEventListener('change', function(){
            var value = this.value;
            if (value === 'staff') {
                hint.textContent = hints.staff;
            } else if (value === 'supervisor') {
                hint.textContent = hints.supervisor;
            } else {
                hint.textContent = hints.default;
            }
        });

        if (roleSelect.value) {
            roleSelect.dispatchEvent(new Event('change'));
        }
    }

    var body = document.body;
    var lastView = sessionStorage.getItem('authView');
    if (lastView === 'signin') {
        body.classList.add('slide-from-left');
    } else {
        body.classList.add('slide-from-right');
    }
    sessionStorage.setItem('authView', 'signup');

    document.querySelectorAll('[data-auth-nav]').forEach(function(link){
        link.addEventListener('click', function(e){
            e.preventDefault();
            var target = this.getAttribute('href');
            var transition = this.dataset.transition || 'to-signin';
            body.classList.add('leaving', transition);
            setTimeout(function(){ window.location.href = target; }, 350);
        });
    });

    document.querySelectorAll('.toggle-password').forEach(function(btn){
        btn.addEventListener('click', function(){
            var targetId = this.getAttribute('data-toggle-target');
            var input = document.getElementById(targetId);
            if (!input) return;
            var makeVisible = input.type === 'password';
            input.type = makeVisible ? 'text' : 'password';
            this.setAttribute('data-state', makeVisible ? 'visible' : 'hidden');
        });
    });
})();
</script>
</body>
</html>

<?php
$error = $_GET['error'] ?? '';
$form  = $_GET['form']  ?? 'login';

$messages = [
    'emptyfields'    => ['type' => 'error',   'text' => 'Please fill in all fields.'],
    'invalidemail'   => ['type' => 'error',   'text' => 'Invalid email address.'],
    'passwordmatch'  => ['type' => 'error',   'text' => 'Passwords do not match.'],
    'passwordlength' => ['type' => 'error',   'text' => 'Password must be at least 8 characters.'],
    'emailtaken'     => ['type' => 'error',   'text' => 'That email is already registered.'],
    'wronglogin'     => ['type' => 'error',   'text' => 'Incorrect email or password.'],
    'signupsuccess'  => ['type' => 'success', 'text' => 'Account created! You can now log in.'],
];

$msg = $messages[$error] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &amp; Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">
            <!-- Shield icon -->
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L3 7v5c0 5.25 3.75 10.15 9 11.35C17.25 22.15 21 17.25 21 12V7L12 2z"/>
            </svg>
        </div>
        <h1>SecureAccess</h1>
        <p>Your account, protected.</p>
    </div>

    <!-- Tab switcher -->
    <div class="tabs">
        <button class="tab-btn <?= $form !== 'signup' ? 'active' : '' ?>" id="tab-login">Login</button>
        <button class="tab-btn <?= $form === 'signup' ? 'active' : '' ?>" id="tab-signup">Sign Up</button>
    </div>

    <!-- ── Login Panel ── -->
    <div class="form-panel" id="panel-login" <?= $form === 'signup' ? 'style="display:none"' : '' ?>>
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your account to continue.</p>

        <?php if ($msg && $form !== 'signup'): ?>
            <p class="msg msg-<?= $msg['type'] ?>"><?= htmlspecialchars($msg['text']) ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div class="form-group">
                <label for="login_email">Email</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <!-- Envelope icon -->
                        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="2,4 12,13 22,4"/></svg>
                    </span>
                    <input type="email" name="email" id="login_email" placeholder="you@example.com" autocomplete="email" required>
                </div>
            </div>

            <div class="form-group">
                <label for="login_password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <!-- Lock icon -->
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" name="password" id="login_password" placeholder="••••••••" autocomplete="current-password" required>
                    <button type="button" class="toggle-pw" data-target="login_password" aria-label="Toggle password visibility">
                        <svg class="eye-show" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" name="login" class="btn-submit">Sign In</button>
        </form>
    </div>

    <!-- ── Sign Up Panel ── -->
    <div class="form-panel" id="panel-signup" <?= $form !== 'signup' ? 'style="display:none"' : '' ?>>
        <h2>Create account</h2>
        <p class="subtitle">Join us — it only takes a moment.</p>

        <?php if ($msg && $form === 'signup'): ?>
            <p class="msg msg-<?= $msg['type'] ?>"><?= htmlspecialchars($msg['text']) ?></p>
        <?php endif; ?>

        <form action="signup.php" method="post">
            <div class="form-group">
                <label for="signup_name">Full Name</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <!-- User icon -->
                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input type="text" name="name" id="signup_name" placeholder="Ram Prakash" autocomplete="name" required>
                </div>
            </div>

            <div class="form-group">
                <label for="signup_email">Email</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="2,4 12,13 22,4"/></svg>
                    </span>
                    <input type="email" name="email" id="signup_email" placeholder="you@example.com" autocomplete="email" required>
                </div>
            </div>

            <div class="form-group">
                <label for="signup_password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" name="password" id="signup_password" placeholder="Min. 8 characters" autocomplete="new-password" required>
                    <button type="button" class="toggle-pw" data-target="signup_password" aria-label="Toggle password visibility">
                        <svg class="eye-show" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="signup_confirm_password">Confirm Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" name="confirm_password" id="signup_confirm_password" placeholder="Repeat password" autocomplete="new-password" required>
                    <button type="button" class="toggle-pw" data-target="signup_confirm_password" aria-label="Toggle password visibility">
                        <svg class="eye-show" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" name="signup" class="btn-submit">Create Account</button>
        </form>
    </div>

</div><!-- /.card -->

<script>
    const panels   = { login: document.getElementById('panel-login'), signup: document.getElementById('panel-signup') };
    const tabBtns  = { login: document.getElementById('tab-login'),   signup: document.getElementById('tab-signup')  };

    function switchTab(active) {
        const inactive = active === 'login' ? 'signup' : 'login';
        panels[active].style.display  = 'block';
        panels[inactive].style.display = 'none';
        tabBtns[active].classList.add('active');
        tabBtns[inactive].classList.remove('active');

        // Re-trigger animation
        panels[active].style.animation = 'none';
        panels[active].offsetHeight;
        panels[active].style.animation = '';
    }

    tabBtns.login.addEventListener('click',  () => switchTab('login'));
    tabBtns.signup.addEventListener('click', () => switchTab('signup'));

    // Show / hide password toggle
    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.style.color = input.type === 'text' ? '#6366f1' : '';
        });
    });
</script>

</body>
</html>

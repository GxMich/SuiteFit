<?php
/**
 * SuiteFit - Unified Login
 * POST: validates credentials, sets session, role-redirects
 * GET:  renders login form
 */
require_once __DIR__ . '/includes/auth.php';

// Already logged in → redirect to correct dashboard
if (isLoggedIn()) {
    redirectByRole();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── CSRF check ────────────────────────────────────────────
    if (!csrfVerify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sessione scaduta. Ricarica la pagina.';
    } else {
        $email    = trim($_POST['email']    ?? '');
        $password =      $_POST['password'] ?? '';
        $ip       = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        if (!$email || !$password) {
            $errors[] = 'Inserisci email e password.';
        } else {
            $db = getDB();

            // ── H1: Rate Limiting ──────────────────────────────
            $blocked   = false;
            $maxFails  = 5;
            $windowSec = 900; // 15 minutes

            try {
                // Clean old attempts
                $db->prepare('DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL ? SECOND)')
                   ->execute([$windowSec]);

                // Count recent failures for this IP
                $stmtR = $db->prepare(
                    'SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? SECOND)'
                );
                $stmtR->execute([$ip, $windowSec]);
                $recentFails = (int)$stmtR->fetchColumn();

                if ($recentFails >= $maxFails) {
                    $blocked   = true;
                    $errors[]  = "Troppi tentativi falliti. Riprova tra 15 minuti.";
                }
            } catch (\PDOException $e) {
                // login_attempts table not yet created — skip rate limiting
            }

            if (!$blocked) {
                // ── DB Lookup ──────────────────────────────────────
                $stmt = $db->prepare(
                    'SELECT id, role, email, password_hash, name FROM users WHERE email = ? LIMIT 1'
                );
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    // ── Success: clear attempts, set secure session ──
                    try {
                        $db->prepare('DELETE FROM login_attempts WHERE ip_address = ?')->execute([$ip]);
                    } catch (\PDOException $e) { /* silent */ }

                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'    => (int) $user['id'],
                        'role'  => $user['role'],
                        'email' => $user['email'],
                        'name'  => $user['name'],
                    ];
                    $_SESSION['_created'] = time();

                    // ── Role-based redirect ────────────────────────
                    redirectByRole();
                } else {
                    // ── Record failed attempt ──────────────────────
                    try {
                        $db->prepare('INSERT INTO login_attempts (ip_address, email, attempted_at) VALUES (?, ?, NOW())')
                           ->execute([$ip, $email]);
                    } catch (\PDOException $e) { /* silent */ }

                    $errors[] = 'Email o password non corretti.';
                    error_log('[SuiteFit Login] Failed attempt for: ' . $email . ' from ' . $ip);
                }
            }
        }
    }
}

// ── Render ─────────────────────────────────────────────────────────────────
$pageTitle  = 'Accedi';
$bodyClass  = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper" style="padding-top: calc(var(--nav-height) + 2rem);">
    <div class="auth-card">
        <div class="auth-card__logo">
            <h1>Suite<span>Fit</span></h1>
            <p class="auth-card__subtitle">Accedi al tuo account</p>
        </div>

        <?= flashHtml() ?>

        <?php if (!empty($errors)): ?>
        <div class="flash flash--error" role="alert">
            <span class="flash__icon"></span>
            <span class="flash__msg"><?= esc($errors[0]) ?></span>
        </div>
        <?php endif; ?>

        <form method="post" action="" novalidate>
            <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="nome@esempio.it"
                    value="<?= esc($_POST['email'] ?? '') ?>"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div style="position:relative;">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                        style="padding-right: 3rem;"
                    >
                    <button
                        type="button"
                        id="togglePwd"
                        aria-label="Mostra/nascondi password"
                        style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-tertiary);display:flex;align-items:center;"
                    ><span id="eyeIcon"><?= svg('eye', 20) ?></span></button>
                </div>
            </div>

            <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:0.5rem;">
                Accedi
            </button>

            <p style="text-align:center;margin-top:1rem;font-size:0.82rem;">
                <a href="<?= APP_URL ?>/forgot_password.php" style="color:var(--text-tertiary);">Hai dimenticato la password?</a>
            </p>
        </form>

        <div class="auth-card__divider">oppure</div>

        <p style="text-align:center; font-size:0.875rem; color:var(--text-secondary);">
            Sei un Personal Trainer?
            <a href="<?= APP_URL ?>/register.php" style="font-weight:600;">Registrati</a>
        </p>
    </div>
</div>

<script>
// Password visibility toggle
document.getElementById('togglePwd').addEventListener('click', function() {
    const inp = document.getElementById('password');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    document.getElementById('eyeIcon').innerHTML =
        inp.type === 'password'
            ? `<?= svg('eye', 20) ?>`
            : `<?= svg('eye-off', 20) ?>`;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

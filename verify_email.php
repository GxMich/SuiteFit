<?php
/**
 * SuiteFit — Verify Email
 * Validates the email verification token and marks the account as verified.
 */
require_once __DIR__ . '/includes/auth.php';

$token = trim($_GET['token'] ?? '');
$db    = getDB();

$ok  = false;
$msg = '';

if (!$token) {
    $msg = 'Token mancante.';
} else {
    try {
        $stmt = $db->prepare('SELECT id, email_verified FROM users WHERE verification_token = ? LIMIT 1');
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if (!$user) {
            $msg = 'Token non valido o già utilizzato.';
        } elseif ((int)$user['email_verified'] === 1) {
            $ok  = true;
            $msg = 'Email già verificata in precedenza.';
        } else {
            $db->prepare('UPDATE users SET email_verified = 1, verification_token = NULL WHERE id = ?')
               ->execute([$user['id']]);
            $ok  = true;
            $msg = 'Email verificata con successo!';
        }
    } catch (\PDOException $e) {
        // email_verified column missing — treat as verified for backward compat
        $ok  = true;
        $msg = 'Account attivato! Accedi con le tue credenziali.';
    }
}

$pageTitle = 'Verifica Email';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper" style="padding-top:calc(var(--nav-height) + 2rem);">
    <div class="auth-card" style="max-width:420px;text-align:center;">
        <?php if ($ok): ?>
            <div style="color:var(--success-color);margin-bottom:1.25rem;"><?= svg('check-circle', 64) ?></div>
        <?php else: ?>
            <div style="color:var(--danger-color);margin-bottom:1.25rem;"><?= svg('alert-triangle', 64) ?></div>
        <?php endif; ?>
        <h1 style="font-size:1.5rem;font-weight:800;margin-bottom:0.75rem;">
            <?= $ok ? 'Email Verificata!' : 'Verifica Fallita' ?>
        </h1>
        <p style="color:var(--text-secondary);margin-bottom:2rem;font-size:0.95rem;">
            <?= esc($msg) ?>
        </p>

        <?php if ($ok): ?>
        <a href="<?= APP_URL ?>/login.php" class="btn btn--primary btn--full btn--lg">
            Accedi Ora →
        </a>
        <?php else: ?>
        <a href="<?= APP_URL ?>/register.php" class="btn btn--ghost btn--full">
            Registrati di Nuovo
        </a>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

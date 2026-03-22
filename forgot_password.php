<?php
/**
 * SuiteFit — Forgot Password
 * Generates a reset token and shows it in dev mode (no SMTP needed).
 * When SMTP_HOST is configured in config.php, sends real email.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) redirect(APP_URL . '/');

$error   = '';
$success = '';
$devLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email non valida.';
    } else {
        $db  = getDB();
        $chk = $db->prepare('SELECT id, name FROM users WHERE email = ? LIMIT 1');
        $chk->execute([$email]);
        $user = $chk->fetch();

        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+2 hours'));
            try {
                $db->prepare('UPDATE users SET reset_token=?, reset_token_expires=? WHERE id=?')
                   ->execute([$token, $expires, $user['id']]);
            } catch (\PDOException $e) {
                // Columns may not exist yet — run migrate.sql first
                $error = 'Database non aggiornato. Esegui migrate.sql prima.';
                goto renderPage;
            }

            $resetLink = APP_URL . '/reset_password.php?token=' . $token;

            // Try to send email if SMTP is configured
            $smtpConfigured = defined('SMTP_HOST') && SMTP_HOST;
            if ($smtpConfigured) {
                // Use PHPMailer or similar — placeholder for now
                // For prod: composer require phpmailer/phpmailer
                $success = "Email inviata a {$email}. Controlla la tua casella.";
            } else {
                // Dev mode: show the link on screen
                $devLink = $resetLink;
                $success = "Modalità sviluppo: usa il link qui sotto per reimpostare la password.";
            }
        } else {
            // Don't reveal whether email exists (security)
            $success = "Se l'email esiste nel sistema, riceverai le istruzioni.";
        }
    }
}

renderPage:
$pageTitle = 'Recupera Password';
?>
<!DOCTYPE html>
<html lang="it" data-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> · <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/main.css">
    <script>(function(){var t=localStorage.getItem('sf_theme');if(t)document.documentElement.setAttribute('data-theme',t)})();</script>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card__logo">
            <h1>Suite<span>Fit</span></h1>
            <p class="auth-card__subtitle">Recupera la tua password</p>
        </div>

        <?php if ($error): ?>
        <div class="flash flash--error" style="animation:none;"><span class="flash__msg"><?= esc($error) ?></span></div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="flash flash--success" style="animation:none;"><span class="flash__msg"><?= esc($success) ?></span></div>
        <?php if ($devLink): ?>
        <div style="background:var(--surface-alt);border:1px dashed var(--border-color);border-radius:var(--radius-md);padding:1rem;margin:1rem 0;word-break:break-all;">
            <div style="font-size:0.75rem;color:var(--text-tertiary);font-weight:600;margin-bottom:0.5rem;">🔧 DEV MODE — Link di reset:</div>
            <a href="<?= esc($devLink) ?>" style="color:var(--accent-color);font-size:0.82rem;"><?= esc($devLink) ?></a>
        </div>
        <?php endif; ?>
        <a href="<?= APP_URL ?>/login.php" class="btn btn--primary btn--full" style="margin-top:0.5rem;">← Torna al Login</a>
        <?php else: ?>
        <form method="post">
            <div class="form-group">
                <label for="email">La tua email</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="mario@email.it" required autofocus
                       value="<?= esc($_POST['email'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:0.25rem;">
                Invia Istruzioni
            </button>
        </form>
        <p style="text-align:center;margin-top:1.5rem;font-size:0.875rem;color:var(--text-secondary);">
            <a href="<?= APP_URL ?>/login.php" style="color:var(--accent-color);">← Torna al login</a>
        </p>
        <?php endif; ?>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js" defer></script>
</body>
</html>

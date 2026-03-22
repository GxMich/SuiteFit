<?php
/**
 * SuiteFit — Reset Password
 * Validates the reset token and allows setting a new password.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) redirect(APP_URL . '/');

$token  = trim($_GET['token'] ?? '');
$error  = '';
$done   = false;
$valid  = false;
$userId = null;

$db = getDB();

// Validate token
if ($token) {
    try {
        $chk = $db->prepare('SELECT id FROM users WHERE reset_token=? AND reset_token_expires > NOW() LIMIT 1');
        $chk->execute([$token]);
        $row = $chk->fetch();
        if ($row) { $valid = true; $userId = $row['id']; }
        else { $error = 'Link non valido o scaduto. Richiedi un nuovo link.'; }
    } catch (\PDOException $e) {
        $error = 'Database non aggiornato. Esegui migrate.sql.';
    }
} else {
    $error = 'Token mancante.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid && $userId) {
    $pass1 = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    if (strlen($pass1) < 8) {
        $error = 'La password deve essere di almeno 8 caratteri.';
    } elseif ($pass1 !== $pass2) {
        $error = 'Le password non coincidono.';
    } else {
        $hash = password_hash($pass1, PASSWORD_BCRYPT, ['cost' => 12]);
        $db->prepare('UPDATE users SET password_hash=?, reset_token=NULL, reset_token_expires=NULL WHERE id=?')
           ->execute([$hash, $userId]);
        $done = true;
    }
}

$pageTitle = 'Nuova Password';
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
            <p class="auth-card__subtitle">Imposta nuova password</p>
        </div>

        <?php if ($done): ?>
        <div class="flash flash--success" style="animation:none;"><span class="flash__msg"><?= svg('check', 16) ?> Password aggiornata! Ora puoi accedere.</span></div>
        <a href="<?= APP_URL ?>/login.php" class="btn btn--primary btn--full" style="margin-top:1rem;">Vai al Login →</a>
        <?php elseif ($error): ?>
        <div class="flash flash--error" style="animation:none;"><span class="flash__msg"><?= esc($error) ?></span></div>
        <a href="<?= APP_URL ?>/forgot_password.php" class="btn btn--ghost btn--full" style="margin-top:1rem;">Richiedi nuovo link</a>
        <?php elseif ($valid): ?>
        <form method="post">
            <div class="form-group">
                <label for="password">Nuova Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Almeno 8 caratteri" required autofocus autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password2">Conferma Password</label>
                <input type="password" id="password2" name="password2" class="form-control"
                       placeholder="Ripeti la password" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Salva Password</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js" defer></script>
</body>
</html>

<?php
/**
 * SuiteFit — Impostazioni Profilo
 * Modifica Dati, Email, Password.
 */
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = currentUser();
$db   = getDB();

$userDataStmt = $db->prepare('SELECT name, email, height, weight, date_of_birth FROM users WHERE id=?');
$userDataStmt->execute([$user['id']]);
$userData = $userDataStmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $name   = trim($_POST['name'] ?? '');
        $email  = trim(strtolower($_POST['email'] ?? ''));
        $height = empty($_POST['height']) ? null : (int)$_POST['height'];
        $weight = empty($_POST['weight']) ? null : (float)$_POST['weight'];
        $dob    = empty($_POST['date_of_birth']) ? null : $_POST['date_of_birth'];
        
        $chk = $db->prepare('SELECT id FROM users WHERE email=? AND id!=?');
        $chk->execute([$email, $user['id']]);
        if ($chk->fetch()) {
            flashSet('error', 'Questa email è già in uso da un altro account.');
        } elseif (!$name || !$email) {
            flashSet('error', 'Nome ed Email sono campi obbligatori.');
        } else {
            $db->prepare('UPDATE users SET name=?, email=?, height=?, weight=?, date_of_birth=? WHERE id=?')
               ->execute([$name, $email, $height, $weight, $dob, $user['id']]);
            
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            flashSet('success', 'Profilo aggiornato con successo.');
            redirect(APP_URL . '/settings.php');
        }
    }
    
    if ($action === 'update_password') {
        $oldPwd  = $_POST['old_password'] ?? '';
        $newPwd  = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        $chk = $db->prepare('SELECT password_hash FROM users WHERE id=?');
        $chk->execute([$user['id']]);
        $hash = $chk->fetchColumn();
        
        if (!password_verify($oldPwd, $hash)) {
            flashSet('error', 'La password attuale non è corretta.');
        } elseif (strlen($newPwd) < 8) {
            flashSet('error', 'La nuova password deve contenere almeno 8 caratteri.');
        } elseif ($newPwd !== $confirm) {
            flashSet('error', 'Le password non coincidono.');
        } else {
            $newHash = password_hash($newPwd, PASSWORD_BCRYPT, ['cost' => 12]);
            $db->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$newHash, $user['id']]);
            flashSet('success', 'Password aggiornata con successo! Al prossimo login usa la nuova password.');
            redirect(APP_URL . '/settings.php');
        }
    }
}

$pageTitle = 'Impostazioni Profilo';
require_once __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <?= flashHtml() ?>
    
    <div class="page-header">
        <div>
            <h1><?= svg('settings', 24) ?> Impostazioni</h1>
            <p>Modifica le informazioni del tuo account</p>
        </div>
    </div>
    
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:2rem;">
        
        <!-- Dati Personali -->
        <div class="card">
            <h2 style="font-size:1.1rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.5rem;">
                <?= svg('user', 18) ?> Profilo Pubblico
            </h2>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
                <input type="hidden" name="action" value="update_profile">
                
                <div class="form-group">
                    <label>Nome Completo</label>
                    <input type="text" name="name" class="form-control" value="<?= esc($userData['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc($userData['email']) ?>" required>
                </div>
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label>Altezza (cm)</label>
                        <input type="number" name="height" class="form-control" placeholder="es: 175" value="<?= esc($userData['height'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Peso (kg)</label>
                        <input type="number" step="0.1" name="weight" class="form-control" placeholder="es: 70.5" value="<?= esc($userData['weight'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Data di Nascita</label>
                    <input type="date" name="date_of_birth" class="form-control" value="<?= esc($userData['date_of_birth'] ?? '') ?>">
                </div>
                
                <button class="btn btn--primary btn--full" style="margin-top:0.5rem;">Salva Modifiche</button>
            </form>
        </div>
        
        <!-- Sicurezza -->
        <div class="card">
            <h2 style="font-size:1.1rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.5rem;color:var(--danger-color);">
                <?= svg('lock', 18) ?> Sicurezza
            </h2>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
                <input type="hidden" name="action" value="update_password">
                
                <div class="form-group">
                    <label>Password Attuale</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nuova Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min. 8 caratteri" required>
                </div>
                <div class="form-group">
                    <label>Conferma Nuova</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                
                <button class="btn btn--primary btn--full" style="background:var(--danger-color);color:#fff;border:none;margin-top:0.5rem;">Cambia Password</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

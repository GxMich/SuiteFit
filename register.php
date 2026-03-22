<?php
/**
 * SuiteFit - Registration
 * Users can register as: Personal Trainer | Nutritionist | Client
 */
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) redirectByRole();

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrfVerify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sessione scaduta. Ricarica la pagina.';
    } else {
        $name     = trim($_POST['name']             ?? '');
        $email    = trim(strtolower($_POST['email'] ?? ''));
        $password =      $_POST['password']         ?? '';
        $confirm  =      $_POST['confirm_password'] ?? '';
        $role     =      $_POST['role']             ?? '';

        $allowedRoles = ['pt', 'nutritionist', 'client'];

        if (!$name)                                       $errors[] = 'Inserisci il tuo nome.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))   $errors[] = 'Email non valida.';
        if (strlen($password) < 8)                        $errors[] = 'La password deve contenere almeno 8 caratteri.';
        if ($password !== $confirm)                       $errors[] = 'Le password non coincidono.';
        if (!in_array($role, $allowedRoles, true))        $errors[] = 'Seleziona un tipo di account valido.';

        if (empty($errors)) {
            $db = getDB();
            $discountId = null;
            if (($role === 'pt' || $role === 'nutritionist') && !empty($_POST['discount_code'])) {
                $code = strtoupper(trim($_POST['discount_code']));
                $stmt = $db->prepare('SELECT id, max_uses, used_count, expires_at FROM discount_codes WHERE code=?');
                $stmt->execute([$code]);
                $dc = $stmt->fetch();
                if (!$dc) {
                    $errors[] = 'Codice sconto non valido.';
                } elseif ($dc['max_uses'] > 0 && $dc['used_count'] >= $dc['max_uses']) {
                    $errors[] = 'Codice sconto esaurito.';
                } elseif ($dc['expires_at'] && strtotime($dc['expires_at']) < time()) {
                    $errors[] = 'Codice sconto scaduto.';
                } else {
                    $discountId = $dc['id'];
                }
            }

            if (empty($errors)) {
                $chk = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
                $chk->execute([$email]);
                if ($chk->fetch()) {
                    $errors[] = 'Questa email è già registrata.';
                } else {
                    $hash  = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    $token = bin2hex(random_bytes(32));

                    try {
                        $ins = $db->prepare(
                            'INSERT INTO users (role, email, password_hash, name, discount_code_id, email_verified, verification_token, is_premium)
                             VALUES (?, ?, ?, ?, ?, 0, ?, 1)'
                        );
                        $ins->execute([$role, $email, $hash, $name, $discountId, $token]);
                    } catch (\PDOException $e) {
                        // Fallback: columns missing (migrate.sql not yet run)
                        $ins = $db->prepare(
                            'INSERT INTO users (role, email, password_hash, name, discount_code_id, is_premium) VALUES (?, ?, ?, ?, ?, 1)'
                        );
                        $ins->execute([$role, $email, $hash, $name, $discountId]);
                        $token = null;
                    }

                    if ($discountId) {
                        $db->prepare('UPDATE discount_codes SET used_count = used_count + 1 WHERE id = ?')->execute([$discountId]);
                    }

                    if ($token) {
                        $success    = true;
                        $verifyLink = APP_URL . '/verify_email.php?token=' . urlencode($token);
                    } else {
                        flashSet('success', 'Account creato! Accedi con le tue credenziali.');
                        redirect(APP_URL . '/login.php');
                    }
                }
            }
        }
    }
}

$pageTitle = 'Crea Account';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<style>
/* ── Role Picker ───────────────────────────────────────────── */
.role-picker {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.65rem;
    margin-top: 0.5rem;
}
@media (max-width: 480px) {
    .role-picker { grid-template-columns: 1fr; }
}
.role-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
    padding: 1rem 0.75rem;
    border: 2px solid var(--border-color);
    border-radius: var(--radius-md);
    cursor: pointer;
    text-align: center;
    transition: all var(--transition);
    background: var(--surface-color);
    position: relative;
}
.role-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0; height: 0;
}
.role-card:hover {
    border-color: var(--accent-color);
    background: var(--accent-light);
}
.role-card.selected {
    border-color: var(--accent-color);
    background: var(--accent-light);
    box-shadow: 0 0 0 3px rgba(0,113,227,0.15);
}
.role-card__icon {
    width: 44px; height: 44px;
    border-radius: var(--radius-sm);
    background: var(--surface-alt);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-secondary);
    margin-bottom: 0.25rem;
    transition: all var(--transition);
}
.role-card.selected .role-card__icon {
    background: var(--accent-color);
    color: #fff;
}
.role-card__label {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--text-primary);
}
.role-card__desc {
    font-size: 0.72rem;
    color: var(--text-tertiary);
    line-height: 1.3;
}
</style>

<div class="auth-wrapper" style="padding-top: calc(var(--nav-height) + 2rem); padding-bottom: 3rem;">
    <div class="auth-card" style="max-width:520px;">
        <div class="auth-card__logo">
            <h1>Suite<span>Fit</span></h1>
            <p class="auth-card__subtitle">Crea il tuo account gratuito</p>
        </div>

        <?php if ($success ?? false): ?>
        <!-- ── Account creato: verifica email ── -->
        <div style="text-align:center;padding:1.5rem 0;">
            <div style="color:var(--accent-color);margin-bottom:1rem;"><?= svg('mail', 56) ?></div>
            <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:0.5rem;">Account creato!</h2>
            <p style="color:var(--text-secondary);font-size:0.9rem;margin-bottom:1.5rem;">
                Verifica la tua email per attivare l'account.
            </p>
            <div style="background:var(--surface-alt);border:1px dashed var(--border-color);border-radius:var(--radius-md);padding:1rem;margin-bottom:1.25rem;">
                <p style="font-size:0.75rem;color:var(--text-tertiary);margin-bottom:0.5rem;display:flex;align-items:center;justify-content:center;gap:6px;">
                    <?= svg('wrench', 16) ?> <strong>Dev Mode</strong> — in produzione questo link viene inviato via email:
                </p>
                <a href="<?= esc($verifyLink ?? '#') ?>" style="font-size:0.8rem;color:var(--accent-color);word-break:break-all;">
                    <?= esc($verifyLink ?? '') ?>
                </a>
            </div>
            <a href="<?= esc($verifyLink ?? '#') ?>" class="btn btn--primary btn--full">
                <?= svg('check', 18) ?> Verifica Email Ora
            </a>
            <p style="margin-top:1rem;font-size:0.82rem;color:var(--text-tertiary);">
                <a href="<?= APP_URL ?>/login.php" style="color:var(--accent-color);">Vai al Login</a>
            </p>
        </div>

        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="flash flash--error" role="alert">
            <span class="flash__icon"></span>
            <div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div>
        </div>
        <?php endif; ?>

        <form method="post" action="" novalidate>
            <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">

            <!-- ── Tipo Account ─────────────────────────────── -->
            <div class="form-group">
                <label>Tipo di account</label>
                <div class="role-picker" id="rolePicker">
                    <?php
                    $roles = [
                        ['val'=>'client',       'icon'=>'user',          'label'=>'Cliente',          'desc'=>'Accedi alla tua scheda e ai progressi'],
                        ['val'=>'pt',           'icon'=>'dumbbell',      'label'=>'Personal Trainer', 'desc'=>'Gestisci clienti, schede e pagamenti'],
                        ['val'=>'nutritionist', 'icon'=>'book-open',     'label'=>'Nutrizionista',    'desc'=>'Crea piani alimentari per i tuoi clienti'],
                    ];
                    $selectedRole = $_POST['role'] ?? '';
                    foreach ($roles as $r): ?>
                    <label class="role-card <?= $selectedRole === $r['val'] ? 'selected' : '' ?>" for="role_<?= $r['val'] ?>">
                        <input type="radio" name="role" id="role_<?= $r['val'] ?>" value="<?= $r['val'] ?>"
                            <?= $selectedRole === $r['val'] ? 'checked' : '' ?> required>
                        <span class="role-card__icon"><?= svg($r['icon'], 22) ?></span>
                        <span class="role-card__label"><?= $r['label'] ?></span>
                        <span class="role-card__desc"><?= $r['desc'] ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ── Dati ─────────────────────────────────────── -->
            <div class="form-group">
                <label for="name">Nome completo</label>
                <input type="text" id="name" name="name" class="form-control"
                    placeholder="Mario Rossi"
                    value="<?= esc($_POST['name'] ?? '') ?>"
                    required autocomplete="name">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                    placeholder="nome@esempio.it"
                    value="<?= esc($_POST['email'] ?? '') ?>"
                    required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Min. 8 caratteri" required autocomplete="new-password"
                        style="padding-right:3rem;">
                    <button type="button" id="togglePwd" aria-label="Mostra password"
                        style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-tertiary);display:flex;align-items:center;">
                        <span id="eyeIcon"><?= svg('eye', 20) ?></span>
                    </button>
                </div>
                <span class="form-hint">Almeno 8 caratteri</span>
            </div>

            <!-- Strength bar -->
            <div style="margin:-0.5rem 0 1.25rem;">
                <div id="strengthBar" style="height:4px;border-radius:2px;background:var(--surface-alt);overflow:hidden;display:none;">
                    <div id="strengthFill" style="height:100%;width:0%;transition:width 0.3s ease,background 0.3s ease;border-radius:2px;"></div>
                </div>
                <small id="strengthLabel" style="font-size:0.75rem;color:var(--text-tertiary);display:none;"></small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Conferma Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                    placeholder="Ripeti la password" required autocomplete="new-password">
                <span id="matchHint" class="form-hint" style="display:none;"></span>
            </div>

            <!-- Codice Sconto -->
            <div class="form-group" id="discountWrap" style="display:none; background:var(--surface-alt); padding:1rem; border-radius:var(--radius-sm); border:1px dashed var(--border-color);">
                <label for="discount_code" style="display:flex;align-items:center;gap:0.4rem;color:var(--text-primary);">
                    <?= svg('tag', 16) ?> Codice Sconto / Invito (Opzionale)
                </label>
                <input type="text" id="discount_code" name="discount_code" class="form-control"
                    placeholder="Es: PRO100" style="text-transform:uppercase;"
                    value="<?= esc($_POST['discount_code'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:0.5rem;">
                Crea Account
            </button>
        </form>

        <div class="auth-card__divider">già registrato?</div>
        <p style="text-align:center;font-size:0.875rem;color:var(--text-secondary);">
            <a href="<?= APP_URL ?>/login.php" style="font-weight:600;">Accedi</a>
        </p>

        <?php endif; // end if ($success) ?>
    </div>
</div>

<script>
// Role card interaction
document.querySelectorAll('.role-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        const radio = card.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
            const dw = document.getElementById('discountWrap');
            if (radio.value === 'pt' || radio.value === 'nutritionist') {
                dw.style.display = 'block';
                dw.style.animation = 'fadeUp 0.3s ease';
            } else {
                dw.style.display = 'none';
                document.getElementById('discount_code').value = '';
            }
        }
    });
});
window.addEventListener('DOMContentLoaded', () => {
    const checked = document.querySelector('input[name="role"]:checked');
    if (checked && (checked.value === 'pt' || checked.value === 'nutritionist')) {
        document.getElementById('discountWrap').style.display = 'block';
    }
});
document.getElementById('togglePwd').addEventListener('click', function() {
    const inp = document.getElementById('password');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    document.getElementById('eyeIcon').innerHTML =
        inp.type === 'password' ? `<?= svg('eye', 20) ?>` : `<?= svg('eye-off', 20) ?>`;
});
const pwdInput = document.getElementById('password');
const confirmInput = document.getElementById('confirm_password');
const bar = document.getElementById('strengthBar');
const fill = document.getElementById('strengthFill');
const label = document.getElementById('strengthLabel');
const matchHint = document.getElementById('matchHint');
const STRENGTH = [
    { min: 0,  color: '#FF3B30', text: 'Molto debole' },
    { min: 4,  color: '#FF9500', text: 'Debole'       },
    { min: 6,  color: '#FFCC00', text: 'Discreta'     },
    { min: 8,  color: '#34C759', text: 'Forte'        },
    { min: 12, color: '#30D158', text: 'Molto forte'  },
];
pwdInput.addEventListener('input', function() {
    const val = this.value;
    bar.style.display = label.style.display = val ? 'block' : 'none';
    let score = val.length;
    if (/[A-Z]/.test(val)) score += 2;
    if (/[0-9]/.test(val)) score += 2;
    if (/[^A-Za-z0-9]/.test(val)) score += 3;
    const pct = Math.min(100, (score / 18) * 100);
    const s = STRENGTH.slice().reverse().find(s => score >= s.min) || STRENGTH[0];
    fill.style.width = pct + '%';
    fill.style.background = s.color;
    label.textContent = s.text;
    label.style.color = s.color;
    label.style.display = 'block';
    checkMatch();
});
confirmInput.addEventListener('input', checkMatch);
function checkMatch() {
    const pwd = pwdInput.value, cfm = confirmInput.value;
    if (!cfm) { matchHint.style.display = 'none'; return; }
    matchHint.style.display = 'flex';
    matchHint.style.alignItems = 'center';
    matchHint.style.gap = '4px';
    if (pwd === cfm) {
        matchHint.innerHTML = '<?= svg('check', 14) ?> Le password coincidono';
        matchHint.style.color = 'var(--success-color)';
    } else {
        matchHint.innerHTML = '<?= svg('x', 14) ?> Non coincidono';
        matchHint.style.color = 'var(--danger-color)';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

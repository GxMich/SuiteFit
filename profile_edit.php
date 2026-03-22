<?php
/**
 * SuiteFit — Professional Profile Editor
 * PT and Nutritionist can fill their public profile.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = currentUser();
if (!in_array($user['role'], ['pt','nutritionist'])) {
    flashSet('error', 'Solo PT e Nutrizionisti possono avere un profilo pubblico.');
    redirect(APP_URL . '/');
}

$userId = (int)$user['id'];
$db     = getDB();

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify($_POST['csrf_token'] ?? '')) {
    $city       = trim($_POST['city'] ?? '');
    $bio        = trim($_POST['bio'] ?? '');
    $specs      = trim($_POST['specialties'] ?? '');
    $price      = !empty($_POST['price_per_session']) ? (float)$_POST['price_per_session'] : null;
    $isPublic   = isset($_POST['is_public']) ? 1 : 0;

    try {
        $db->prepare(
            'INSERT INTO professional_profiles (user_id, city, bio, specialties, price_per_session, is_public)
             VALUES (?,?,?,?,?,?)
             ON DUPLICATE KEY UPDATE city=VALUES(city), bio=VALUES(bio), specialties=VALUES(specialties),
                 price_per_session=VALUES(price_per_session), is_public=VALUES(is_public)'
        )->execute([$userId, $city, $bio, $specs, $price, $isPublic]);
        flashSet('success', 'Profilo aggiornato!');
    } catch (\PDOException $e) {
        flashSet('error', 'Errore salvataggio. Assicurati di aver eseguito migrate.sql.');
    }
    redirect(APP_URL . '/profile_edit.php');
}

// Load existing profile
$profile = ['city'=>'','bio'=>'','specialties'=>'','price_per_session'=>'','is_public'=>1];
try {
    $p = $db->prepare('SELECT * FROM professional_profiles WHERE user_id=? LIMIT 1');
    $p->execute([$userId]);
    $row = $p->fetch();
    if ($row) $profile = $row;
} catch (\PDOException $e) { /* table might not exist */ }

$pageTitle = 'Il Mio Profilo Pubblico';
require_once __DIR__ . '/includes/header.php';
?>

<div class="main-content">
    <?= flashHtml() ?>
    <div class="page-header">
        <div>
            <h1><?= svg('user', 24) ?> Profilo Pubblico</h1>
            <p>Configura le informazioni visibili ai clienti nella directory</p>
        </div>
        <a href="<?= APP_URL ?>/find_professionals.php" class="btn btn--ghost btn--sm" target="_blank">
            <?= svg('eye', 16) ?> Anteprima Directory
        </a>
    </div>

    <div style="max-width:640px;">
        <div class="card">
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">

                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem;padding-bottom:1.5rem;border-bottom:1px solid var(--separator);">
                    <div style="width:64px;height:64px;border-radius:50%;background:var(--accent-light);color:var(--accent-color);font-size:1.5rem;font-weight:800;display:flex;align-items:center;justify-content:center;">
                        <?= esc(strtoupper(substr($user['name'],0,1))) ?>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:1.1rem;"><?= esc($user['name']) ?></div>
                        <div style="font-size:0.8rem;color:var(--accent-color);font-weight:600;text-transform:uppercase;">
                            <?= $user['role'] === 'pt' ? 'Personal Trainer' : 'Nutrizionista' ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="city">Città</label>
                    <input type="text" id="city" name="city" class="form-control"
                           placeholder="Es: Roma" value="<?= esc($profile['city']) ?>">
                </div>

                <div class="form-group">
                    <label for="bio">Bio / Presentazione</label>
                    <textarea id="bio" name="bio" class="form-control" rows="4"
                              placeholder="Descrivi la tua esperienza, il tuo metodo, i tuoi clienti target..."><?= esc($profile['bio']) ?></textarea>
                    <span class="form-hint">Massimo 500 caratteri. Sarà visibile sulla scheda pubblica.</span>
                </div>

                <div class="form-group">
                    <label for="specialties">Specializzazioni</label>
                    <input type="text" id="specialties" name="specialties" class="form-control"
                           placeholder="Es: Dimagrimento, Ipertrofia, Rieducazione (separate da virgola)"
                           value="<?= esc($profile['specialties']) ?>">
                    <span class="form-hint">Separale con la virgola — es: Crossfit, Pilates, Nutrizione sportiva</span>
                </div>

                <div class="form-group">
                    <label for="price_per_session">Prezzo per seduta (€)</label>
                    <input type="number" id="price_per_session" name="price_per_session" class="form-control"
                           placeholder="Es: 50" step="5" min="0"
                           value="<?= esc($profile['price_per_session'] ?? '') ?>">
                    <span class="form-hint">Lascia vuoto se non vuoi mostrare il prezzo.</span>
                </div>

                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;">
                        <input type="checkbox" name="is_public" value="1" <?= $profile['is_public'] ? 'checked' : '' ?>
                               style="width:18px;height:18px;accent-color:var(--accent-color);">
                        <span>Mostra il mio profilo nella directory pubblica</span>
                    </label>
                </div>

                <div style="display:flex;gap:0.75rem;justify-content:flex-end;margin-top:1.5rem;">
                    <button type="submit" class="btn btn--primary"><?= svg('save', 16) ?> Salva Profilo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

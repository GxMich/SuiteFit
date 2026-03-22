<?php
$pageTitle = 'Upgrade a Premium';
$bodyClass = 'upgrade-page';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = currentUser();
if ($user['role'] !== 'pt' && $user['role'] !== 'nutritionist') {
    // Only professionals can upgrade in this logic
    redirect('/client/dashboard.php');
}

$isPremium = !empty($user['is_premium']);
$success = false;

// Handle Mock Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy_premium') {
    csrfVerify($_POST['csrf_token'] ?? '');
    $db = getDB();
    $stmt = $db->prepare('UPDATE users SET is_premium = 1 WHERE id = ?');
    $stmt->execute([(int)$user['id']]);
    
    // Update local session info safely
    $_SESSION['user']['is_premium'] = 1;
    $isPremium = true;
    $success = true;
}
?>

<div class="main-content" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <?php if ($success): ?>
    <div style="background: rgba(16, 185, 129, 0.1); border: 2px solid var(--success-color); border-radius: var(--radius-lg); padding: 2rem; text-align: center; margin-bottom: 2rem; animation: fadeUp 0.5s var(--ease-spring);">
        <div style="color:var(--accent-color); margin-bottom: 1rem;"><?= svg('confetti', 48) ?></div>
        <h2 style="color: var(--success-color); font-size: 1.5rem; margin-bottom: 0.5rem;">Pagamento Riuscito!</h2>
        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Benvenuto in SuiteFit Premium. Ora hai accesso a tutte le funzionalità avanzate.</p>
        <a href="<?= APP_URL ?>/<?= $user['role'] === 'pt' ? 'pt/dashboard.php' : 'nutritionist/dashboard.php' ?>" class="btn btn--primary">Torna alla Dashboard</a>
    </div>
    <?php endif; ?>

    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">
            <?= $isPremium ? 'Il tuo piano: <span style="color:#d97706;">Premium</span>' : 'Sblocca il tuo potenziale con <span style="color:#d97706;">SuiteFit Premium</span>' ?>
        </h1>
        <p style="color: var(--text-secondary); font-size: 1.1rem;">
            <?= $isPremium ? 'Grazie per aver scelto SuiteFit Premium. Goditi tutte le funzionalità esclusive senza limiti.' : 'L\'unico strumento di cui hai bisogno per scalare il tuo business di Online Coaching.' ?>
        </p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        <?php if (!$isPremium): ?>
        <div style="background: var(--surface-color); border-radius: var(--radius-xl); padding: 2.5rem; border: 2px solid var(--border-color); position: relative; overflow: hidden; box-shadow: var(--shadow-xl);">
            <!-- Decorative blur -->
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: #f59e0b; filter: blur(80px); opacity: 0.4; border-radius: 50%;"></div>
            
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; position: relative; z-index: 1;">
                <div>
                    <h2 style="font-size: 1.8rem; font-weight: 800; color: var(--text-primary);">Piano Professionista</h2>
                    <p style="color: var(--text-secondary); margin-top: 0.25rem;">Tutto incluso, nessun limite.</p>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2.5rem; font-weight: 900; color: var(--text-primary); line-height: 1;">€29<span style="font-size: 1rem; color: var(--text-tertiary);">/mese</span></div>
                </div>
            </div>

            <ul style="list-style: none; padding: 0; margin: 0 0 2.5rem; position: relative; z-index: 1; display: grid; gap: 1rem;">
                <li style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-primary);">
                    <div style="color: var(--success-color);"><?= svg('check-circle', 20) ?></div>
                    <strong>Clienti illimitati</strong>
                </li>
                <li style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-primary);">
                    <div style="color: var(--success-color);"><?= svg('check-circle', 20) ?></div>
                    <strong>Creazione di Template Schede / Piani infiniti</strong>
                </li>
                <li style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-primary);">
                    <div style="color: var(--success-color);"><?= svg('check-circle', 20) ?></div>
                    <strong>Profilo pubblico in vetrina sulla directory</strong>
                </li>
                <li style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-primary);">
                    <div style="color: var(--success-color);"><?= svg('check-circle', 20) ?></div>
                    <strong>Nessuna commissione sui pagamenti dei tuoi clienti</strong>
                </li>
            </ul>

            <form method="post" style="position: relative; z-index: 1;">
                <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()) ?>">
                <input type="hidden" name="action" value="buy_premium">
                <button type="submit" class="btn" style="width: 100%; background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; font-size: 1.1rem; padding: 1rem; font-weight: 700; border: none; border-radius: var(--radius-lg); cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3); transition: transform 0.2s, box-shadow 0.2s;">
                    <?= svg('bolt', 20) ?> Procedi al Checkout (Demo)
                </button>
                <div style="text-align: center; margin-top: 1rem; font-size: 0.8rem; color: var(--text-tertiary);">
                    *Questo è un pulsante demo. Nella realtà aprirà Stripe o PayPal.
                </div>
            </form>
        </div>
        <?php else: ?>
        <div style="background: var(--surface-color); border-radius: var(--radius-xl); padding: 3rem; text-align: center; border: 1px solid var(--border-color);">
            <div style="color: #f59e0b; margin-bottom: 1.5rem;">
                <!-- Big badge icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 0 10px rgba(245,158,11,0.5));"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Il tuo studio è al massimo della potenza.</h2>
            <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto; line-height: 1.6;">
                Mentre l'abbonamento Premium è attivo, il tuo profilo apparirà in cima ai risultati di ricerca e potrai seguire tutti i clienti che desideri. Nessun limite. Nessun blocco.
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

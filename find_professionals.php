<?php
/**
 * SuiteFit — Find Professionals (Public Directory)
 * D4: Client can send a connection request from the public profile.
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

$db = getDB();

// Filters
$filterRole = trim($_GET['role'] ?? '');
$filterCity = trim($_GET['city'] ?? '');
$filterMax  = (float)($_GET['max_price'] ?? 0);

$sql    = 'SELECT u.id, u.name, u.role, p.city, p.bio, p.specialties, p.price_per_session
           FROM professional_profiles p
           JOIN users u ON u.id = p.user_id
           WHERE p.is_public = 1';
$params = [];
if ($filterRole && in_array($filterRole, ['pt','nutritionist'])) {
    $sql .= ' AND u.role = ?'; $params[] = $filterRole;
}
if ($filterCity) {
    $sql .= ' AND p.city LIKE ?'; $params[] = '%' . $filterCity . '%';
}
if ($filterMax > 0) {
    $sql .= ' AND (p.price_per_session <= ? OR p.price_per_session IS NULL)'; $params[] = $filterMax;
}
$sql .= ' ORDER BY p.price_per_session ASC, u.name ASC';

try {
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $pros = $stmt->fetchAll();
} catch (\PDOException $e) {
    $pros = [];
}

// For logged-in clients → load existing relation statuses
$myRelations = [];
if (isLoggedIn() && currentUser()['role'] === 'client') {
    $clientId = currentUser()['id'];
    try {
        $relStmt = $db->prepare('SELECT pt_id, status FROM pt_client_relations WHERE client_id=?');
        $relStmt->execute([$clientId]);
        foreach ($relStmt->fetchAll() as $r) {
            $myRelations[$r['pt_id']] = $r['status'];
        }
    } catch (\PDOException $e) { /* table may not exist yet */ }
}

$pageTitle = 'Trova un Professionista';
require_once __DIR__ . '/includes/header.php';
?>
<style>
.pro-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.25rem; }
.pro-card { background:var(--surface-color); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:1.5rem; transition:all var(--transition); display:flex; flex-direction:column; }
.pro-card:hover { box-shadow:var(--shadow-md); transform:translateY(-2px); }
.pro-card__avatar { width:56px;height:56px;border-radius:50%;background:var(--accent-light);color:var(--accent-color);font-size:1.4rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin-bottom:1rem; }
.pro-card__name { font-size:1.05rem;font-weight:700;margin-bottom:0.15rem; }
.pro-card__role { font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--accent-color);margin-bottom:0.5rem; }
.pro-card__city { font-size:0.82rem;color:var(--text-tertiary);margin-bottom:0.75rem; }
.pro-card__bio  { font-size:0.83rem;color:var(--text-secondary);line-height:1.5;margin-bottom:1rem;flex:1; }
.pro-card__price { font-size:0.9rem;font-weight:700;color:var(--success-color);margin-bottom:1rem; }
.pro-card__specs { display:flex;flex-wrap:wrap;gap:0.35rem;margin-bottom:1rem; }
.spec-tag { font-size:0.7rem;background:var(--surface-alt);border:1px solid var(--border-color);border-radius:999px;padding:2px 8px;color:var(--text-secondary); }
.pro-card__actions { display:flex;gap:0.5rem;flex-direction:column;margin-top:auto; }
#sfToast { position:fixed;bottom:1.5rem;left:50%;transform:translateX(-50%);background:var(--text-primary);color:var(--bg-color);font-size:0.85rem;font-weight:600;padding:0.65rem 1.25rem;border-radius:999px;z-index:99999;opacity:0;transition:opacity 0.3s;pointer-events:none; }
#sfToast.show { opacity:1; }
</style>

<div class="main-content">
    <?= flashHtml() ?>
    <div class="page-header">
        <div>
            <h1><?= svg('users', 24) ?> Trova un Professionista</h1>
            <p>Cerca personal trainer e nutrizionisti nella tua zona</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card" style="margin-bottom:1.5rem;">
        <form method="get" style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:150px;">
                <label>Tipo</label>
                <select name="role" class="form-control">
                    <option value="">Tutti</option>
                    <option value="pt" <?= $filterRole==='pt'?'selected':'' ?>>Personal Trainer</option>
                    <option value="nutritionist" <?= $filterRole==='nutritionist'?'selected':'' ?>>Nutrizionista</option>
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:160px;">
                <label>Città</label>
                <input type="text" name="city" class="form-control" placeholder="Es: Roma" value="<?= esc($filterCity) ?>">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label>Prezzo max (€/seduta)</label>
                <input type="number" name="max_price" class="form-control" placeholder="0 = tutti" value="<?= $filterMax ?: '' ?>" min="0" step="5">
            </div>
            <button type="submit" class="btn btn--primary">Cerca</button>
            <?php if ($filterRole || $filterCity || $filterMax): ?>
            <a href="?" class="btn btn--ghost">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($pros)): ?>
    <div class="empty-state" style="padding:4rem 2rem;">
        <div class="empty-state__icon"><?= svg('users', 28) ?></div>
        <div class="empty-state__title">Nessun professionista trovato</div>
        <p>Prova a modificare i filtri o riprova più tardi.</p>
    </div>
    <?php else: ?>
    <div class="pro-grid">
        <?php foreach ($pros as $pro):
            $relStatus = $myRelations[$pro['id']] ?? null;
        ?>
        <div class="pro-card">
            <div class="pro-card__avatar"><?= esc(strtoupper(substr($pro['name'],0,1))) ?></div>
            <div class="pro-card__name"><?= esc($pro['name']) ?></div>
            <div class="pro-card__role"><?= $pro['role'] === 'pt' ? 'Personal Trainer' : 'Nutrizionista' ?></div>
            <?php if ($pro['city']): ?><div class="pro-card__city">📍 <?= esc($pro['city']) ?></div><?php endif; ?>
            <?php if ($pro['bio']): ?><div class="pro-card__bio"><?= esc(mb_substr($pro['bio'],0,140)) ?><?= mb_strlen($pro['bio'])>140?'…':'' ?></div><?php endif; ?>
            <?php if ($pro['specialties']): ?>
            <div class="pro-card__specs">
                <?php foreach (array_slice(explode(',', $pro['specialties']), 0, 4) as $s): ?>
                <span class="spec-tag"><?= esc(trim($s)) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if ($pro['price_per_session']): ?>
            <div class="pro-card__price">€<?= number_format((float)$pro['price_per_session'],0,',','.') ?> / seduta</div>
            <?php endif; ?>

            <div class="pro-card__actions">
            <?php if (isLoggedIn() && currentUser()['role'] === 'client'): ?>
                <?php if ($relStatus === 'active'): ?>
                <span class="badge badge--success" style="justify-content:center;padding:0.4rem;"><?= svg('check', 14) ?> Già connesso</span>
                <a href="<?= APP_URL ?>/client/chat.php?with=<?= $pro['id'] ?>" class="btn btn--ghost btn--sm btn--full"><?= svg('chat', 14) ?> Chat</a>

                <?php elseif ($relStatus === 'pending'): ?>
                <span class="badge badge--warning" style="justify-content:center;padding:0.4rem;"><?= svg('hourglass', 14) ?> Richiesta inviata</span>

                <?php else: ?>
                <button class="btn btn--primary btn--full btn--sm btn-connect-pro"
                    data-id="<?= $pro['id'] ?>" data-name="<?= esc($pro['name']) ?>">
                    <?= svg('users', 14) ?> Richiedi Connessione
                </button>
                <button class="btn btn--ghost btn--full btn--sm btn-contact-pro"
                    data-id="<?= $pro['id'] ?>" data-name="<?= esc($pro['name']) ?>">
                    <?= svg('chat', 14) ?> Contatta via Chat
                </button>
                <?php endif; ?>

            <?php elseif (!isLoggedIn()): ?>
                <a href="<?= APP_URL ?>/register.php" class="btn btn--secondary btn--full btn--sm">Registrati per contattare</a>
            <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<div id="sfToast"></div>

<?php if (isLoggedIn() && currentUser()['role'] === 'client'): ?>
<div id="contactModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:var(--surface-color);border-radius:var(--radius-lg);padding:2rem;max-width:380px;width:calc(100% - 2rem);box-shadow:var(--shadow-lg);animation:fadeUp 0.3s var(--ease-spring);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h3 style="margin:0;font-weight:700;">Chat con <span id="contactProName"></span></h3>
            <button id="closeContactModal" style="background:none;border:none;cursor:pointer;font-size:1.3rem;color:var(--text-tertiary);line-height:0;padding:0.25rem;"><?= svg('x', 24) ?></button>
        </div>
        <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1.25rem;">Invia un messaggio diretto tramite la chat di SuiteFit.</p>
        <a id="contactChatLink" href="#" class="btn btn--primary btn--full"><?= svg('chat', 16) ?> Apri Chat</a>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
const API  = '<?= APP_URL ?>/api/connection_request.php';

function showToast(msg, color) {
    const t = document.getElementById('sfToast');
    t.textContent = msg;
    t.style.background = color || 'var(--text-primary)';
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3200);
}

document.querySelectorAll('.btn-connect-pro').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.disabled = true;
        btn.innerHTML = 'Invio…';
        const fd = new FormData();
        fd.append('csrf_token', CSRF);
        fd.append('action', 'request');
        fd.append('professional_id', btn.dataset.id);
        fetch(API, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    btn.closest('.pro-card__actions').innerHTML =
                        `<span class="badge badge--warning" style="justify-content:center;padding:0.4rem;"><?= addslashes(svg('hourglass', 14)) ?> Richiesta inviata</span>`;
                    showToast(`<?= addslashes(svg('check', 14)) ?> ` + res.message, 'var(--success-color)');
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<?= svg('users', 14) ?> Richiedi Connessione';
                    showToast('✗ ' + res.message, 'var(--danger-color)');
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<?= svg('users', 14) ?> Richiedi Connessione';
                showToast('Errore di rete', 'var(--danger-color)');
            });
    });
});

document.querySelectorAll('.btn-contact-pro').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('contactProName').textContent = btn.dataset.name;
        document.getElementById('contactChatLink').href = '<?= APP_URL ?>/client/chat.php?with=' + btn.dataset.id;
        document.getElementById('contactModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });
});
document.getElementById('closeContactModal').addEventListener('click', () => {
    document.getElementById('contactModal').style.display = 'none';
    document.body.style.overflow = '';
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

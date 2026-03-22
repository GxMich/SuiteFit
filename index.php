<?php
/**
 * SuiteFit - Landing Page
 */
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirectByRole();
}

$pageTitle = 'Home';
$bodyClass = 'landing-page';
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ── Landing Page Styles ────────────────────────────────── */
.landing-hero {
    text-align: center;
    padding: 6rem 1.5rem 4rem;
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    animation: fadeUp 0.6s var(--ease-spring);
}
.landing-hero h1 {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.04em;
    margin-bottom: 1.5rem;
    background: linear-gradient(90deg, var(--text-primary), var(--text-tertiary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.landing-hero p {
    font-size: clamp(1.1rem, 2vw, 1.25rem);
    color: var(--text-secondary);
    max-width: 650px;
    margin: 0 auto 2.5rem;
    line-height: 1.6;
}
.landing-hero .cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    align-items: center;
}
@media (max-width: 480px) {
    .landing-hero .cta-buttons { flex-direction: column; }
    .landing-hero .btn { width: 100%; }
}

.section-title {
    text-align: center;
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 800;
    margin-bottom: 1rem;
    color: var(--text-primary);
}
.section-subtitle {
    text-align: center;
    color: var(--text-secondary);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto 3.5rem;
    line-height: 1.6;
}

/* Role Sections */
.role-section {
    padding: 5rem 1.5rem;
    border-top: 1px solid var(--border-color);
}
.role-section--alt {
    background: var(--surface-alt);
}
.role-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    max-width: var(--content-max);
    margin: 0 auto;
}
.role-grid--reverse .role-text {
    order: 2;
}
.role-grid--reverse .role-visual {
    order: 1;
}
@media (max-width: 900px) {
    .role-grid {
        grid-template-columns: 1fr;
        gap: 2.5rem;
        text-align: center;
    }
    .role-grid--reverse .role-text { order: 1; }
    .role-grid--reverse .role-visual { order: 2; }
}

.role-text h2 {
    font-size: 2.2rem;
    font-weight: 800;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
@media (max-width: 900px) {
    .role-text h2 { justify-content: center; }
}
.role-text p {
    color: var(--text-secondary);
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 2rem;
}
.role-features {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.role-features li {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    text-align: left;
}
.role-features li .sf-icon {
    color: var(--accent-color);
    flex-shrink: 0;
    margin-top: 4px;
}
.role-features h4 {
    margin: 0 0 0.25rem 0;
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--text-primary);
}
.role-features p {
    margin: 0;
    font-size: 0.95rem;
    color: var(--text-secondary);
}

.role-visual {
    background: var(--surface-color);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    padding: 2.5rem;
    box-shadow: var(--shadow-lg);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    aspect-ratio: 4/3;
}
.role-visual .sf-icon {
    opacity: 0.1;
    color: var(--accent-color);
}

/* Pricing Base */
.landing-pricing {
    padding: 5rem 1.5rem;
    max-width: var(--content-max);
    margin: 0 auto;
    text-align: center;
}
.pricing-grid {
    display: grid;
    gap: 2rem;
    margin-top: 3rem;
}
.pricing-card {
    padding: 3rem 2rem;
    border-radius: var(--radius-lg);
    background: var(--surface-color);
    border: 2px solid var(--border-color);
    text-align: left;
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: var(--shadow-sm);
}
.pricing-card--popular {
    border-color: var(--accent-color);
    box-shadow: var(--shadow-glow);
}
.pricing-card__badge {
    position: absolute;
    top: -12px;
    right: 32px;
    background: var(--accent-color);
    color: #fff;
    padding: 4px 12px;
    border-radius: var(--radius-pill);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.pricing-price {
    font-size: 3rem;
    font-weight: 800;
    margin: 1rem 0;
    line-height: 1;
}
.pricing-price span {
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-secondary);
}
.pricing-list {
    list-style: none;
    padding: 0;
    margin: 2rem 0;
    flex: 1;
}
.pricing-list li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    color: var(--text-secondary);
    font-size: 0.95rem;
}
.pricing-list li .sf-icon {
    color: var(--success-color);
    flex-shrink: 0;
}

/* Scroll Animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
}
.animate-on-scroll.in-view {
    opacity: 1;
    transform: translateY(0);
}
.stagger-1 { transition-delay: 0.1s; }
.stagger-2 { transition-delay: 0.2s; }
.stagger-3 { transition-delay: 0.3s; }
</style>

<main style="padding-top: var(--nav-height);">
    <!-- Hero Section -->
    <section class="landing-hero">
        <h1>Il tuo fitness lab in una sola app</h1>
        <p>SuiteFit unisce Personal Trainer, Nutrizionisti e Clienti in un ecosistema digitale perfetto. Gestisci schede, diete, e progressi senza sforzo.</p>
        <div class="cta-buttons">
            <a href="<?= APP_URL ?>/register.php" class="btn btn--primary btn--lg">Crea un Profilo Gratis</a>
        </div>
    </section>

    <!-- Role: Clients (Pazienti/Atleti) -->
    <section class="role-section role-section--alt">
        <div class="role-grid">
            <div class="role-text animate-on-scroll">
                <h2 style="color:var(--text-primary);"><?= svg('smartphone', 32, 'style="color:var(--accent-color);"') ?> Sei un Cliente?</h2>
                <p>Seguire i tuoi obiettivi non è mai stato così intuitivo. L'applicazione offre un'interfaccia semplice, pulita e sempre a portata di mano per avere sotto controllo il tuo percorso di salute.</p>
                
                <ul class="role-features">
                    <li>
                        <?= svg('calendar', 24) ?>
                        <div>
                            <h4>Le tue Schede e Diete sempre in tasca</h4>
                            <p>Accedi ai tuoi allenamenti quotidiani e al tuo piano nutrizionale. Niente più PDF confusi o fogli di carta persi in palestra.</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('target', 24) ?>
                        <div>
                            <h4>Tracciamento Progressi e Timer</h4>
                            <p>Segna i carichi utilizzati per esercizio, monitora l'andamento del tuo peso e usa il timer di recupero integrato mentre ti alleni.</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('message-circle', 24) ?>
                        <div>
                            <h4>Chat con i tuoi Coach</h4>
                            <p>Comunica direttamente con il tuo Personal Trainer o Nutrizionista per dubbi o feedback, ricevendo notifiche reattive e tempestive.</p>
                        </div>
                    </li>
                </ul>
                <div style="margin-top: 2rem; display: flex; justify-content: center; flex-direction: column; align-items: start;">
                    <span style="font-weight:700; color:var(--success-color); font-size:1.1rem; display:flex; align-items:center; gap:0.5rem; margin-bottom: 0.5rem;">
                        <?= svg('check', 20) ?> Completamente Gratuito per i Clienti
                    </span>
                    <p style="font-size:0.9rem;">I clienti finali non pagano alcun abbonamento per usare l'App.</p>
                </div>
            </div>
            <div class="role-visual animate-on-scroll stagger-1">
                <?= svg('user', 140) ?>
                <h3 style="margin-top:1rem; color:var(--text-tertiary);">Hub Cliente</h3>
            </div>
        </div>
    </section>

    <!-- Role: Personal Trainer -->
    <section class="role-section">
        <div class="role-grid role-grid--reverse">
            <div class="role-text animate-on-scroll">
                <h2 style="color:var(--text-primary);"><?= svg('activity', 32, 'style="color:var(--accent-color);"') ?> Sei un Personal Trainer?</h2>
                <p>Costruisci programmi di allenamento in un istante. Gestisci la tua clientela in modo efficiente ed espandi la tua attività con strumenti professionali su misura per te.</p>
                
                <ul class="role-features">
                    <li>
                        <?= svg('clipboard', 24) ?>
                        <div>
                            <h4>Sistemi a Template e Libreria</h4>
                            <p>Crea esercizi personalizzati e salva le schede come "Template". Puoi assegnare un protocollo base a un nuovo cliente in un solo click.</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('trending-up', 24) ?>
                        <div>
                            <h4>Monitoraggio Compliance e Diari</h4>
                            <p>Visualizza in tempo reale i carichi sollevati dai clienti e i feedback finali (livello di difficoltà, note e sensazioni a fine workout).</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('calendar', 24) ?>
                        <div>
                            <h4>Appuntamenti e Agenda</h4>
                            <p>Sincronizza proposte e appuntamenti live dal vivo o online, direttamente nella bacheca condivisa con i clienti.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="role-visual animate-on-scroll stagger-1">
                <?= svg('dumbbell', 140) ?>
                <h3 style="margin-top:1rem; color:var(--text-tertiary);">Area Trainer</h3>
            </div>
        </div>
    </section>

    <!-- Role: Nutrizionista -->
    <section class="role-section role-section--alt">
        <div class="role-grid">
            <div class="role-text animate-on-scroll">
                <h2 style="color:var(--text-primary);"><?= svg('heart', 32, 'style="color:var(--accent-color);"') ?> Sei un Nutrizionista?</h2>
                <p>Un editor alimentare pensato appositamente per chi prescrive piani nutrizionali e deve essere costantemente in contatto coi propri pazienti, garantendo un altissimo livello di servizio.</p>
                
                <ul class="role-features">
                    <li>
                        <?= svg('list', 24) ?>
                        <div>
                            <h4>Meal Builder Veloce</h4>
                            <p>Struttura i pasti (Colazione, Spuntino, Pranzo) inserendo macro, quantità e alternative in maniera organizzata e leggibile.</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('pie-chart', 24) ?>
                        <div>
                            <h4>Gestione Macroscopica e Note</h4>
                            <p>Inserisci calcolo calorico e avvisi per intolleranze per far sì che il paziente abbia un documento sicuro e privo di distrazioni.</p>
                        </div>
                    </li>
                    <li>
                        <?= svg('link', 24) ?>
                        <div>
                            <h4>Collaborazioni in Team</h4>
                            <p>I pazienti possono avere sulla stessa suite fit sia te (come Nutrizionista) che un PT collegato al loro account contemporaneamente.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="role-visual animate-on-scroll stagger-1">
                <?= svg('book-open', 140) ?>
                <h3 style="margin-top:1rem; color:var(--text-tertiary);">Area Nutrition</h3>
            </div>
        </div>
    </section>

    <!-- Pricing Section Promozionale -->
    <section class="landing-pricing animate-on-scroll">
        <h2 style="font-size:2.5rem;font-weight:800;">Unisciti alla fase di Testing</h2>
        <p style="color:var(--text-secondary);max-width:550px;margin:1rem auto 0;font-size:1.1rem;">
            Inizia subito senza vincoli. Per i primi 6 mesi la piattaforma Premium è completamente gratuita e senza limiti per i professionisti (PT e Nutrizionisti).
        </p>

        <div class="pricing-grid" style="grid-template-columns: 1fr; max-width: 480px; margin-left: auto; margin-right: auto;">
            <!-- Promo Plan -->
            <div class="pricing-card pricing-card--popular" style="text-align:center;">
                <div class="pricing-card__badge">OFFERTA LANCIO</div>
                <h3 style="font-size:1.8rem;margin:0;color:var(--accent-color);">Accesso Premium 6 Mesi</h3>
                <p style="color:var(--text-secondary);margin:0.5rem 0 1rem;font-size:1.05rem;">Tutto illimitato per il periodo di beta testing</p>
                <div class="pricing-price" style="font-size:3.5rem;">€0<span>/per i primi 6 mesi</span></div>
                
                <ul class="pricing-list" style="text-align:left; margin: 2rem auto; display: inline-block;">
                    <li><?= svg('check-circle', 18) ?> <strong>Clienti Illimitati</strong> in carico</li>
                    <li><?= svg('check-circle', 18) ?> <strong>Creazione e salvataggio</strong> illimitato per Schede e Diete</li>
                    <li><?= svg('check-circle', 18) ?> <strong>Chat Privata</strong> e Appuntamenti inclusi per tutti</li>
                    <li><?= svg('check-circle', 18) ?> <strong>Libreria Esercizi</strong> completa con i tuoi inserimenti</li>
                    <li><?= svg('check-circle', 18) ?> <strong>Supporto prioritario</strong> diretto con lo sviluppo</li>
                </ul>

                <a href="<?= APP_URL ?>/register.php" class="btn btn--primary btn--full" style="font-size:1.15rem;padding:1rem;">Crea Profilo Professionista</a>
            </div>
        </div>
        
        <div style="margin-top: 2.5rem; color: var(--text-tertiary); font-size: 0.95rem;">
            Nessuna carta di credito richiesta. Potrai decidere dopo 6 mesi se proseguire a pagamento.
        </div>
    </section>

</main>

<footer style="border-top: 1px solid var(--border-color); padding: 4rem 1.5rem 3rem; text-align: center; background: var(--surface-color);">
    <div style="max-width: var(--content-max); margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 1.5rem;">
        <div style="font-size: 1.8rem; font-weight: 800; letter-spacing: -0.04em;">Suite<span style="color:var(--accent-color);">Fit</span>.</div>
        <div style="display:flex; gap:1.5rem; justify-content:center; flex-wrap:wrap; font-size:0.9rem;">
            <a href="<?= APP_URL ?>/register.php" style="color:var(--text-secondary);text-decoration:none;">Registrati</a>
            <a href="<?= APP_URL ?>/login.php" style="color:var(--text-secondary);text-decoration:none;">Accedi</a>
        </div>
        <p style="color:var(--text-tertiary); font-size: 0.85rem; margin-top:2rem;">© <?= date('Y') ?> SuiteFit. Tutti i diritti riservati.</p>
    </div>
</footer>

<script>
// Animazioni allo scroll
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

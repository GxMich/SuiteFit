<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Privacy Policy';
$bodyClass = 'legal-page';
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: calc(var(--nav-height) + 2rem); padding-bottom: 4rem;">
    <div style="max-width: 800px; margin: 0 auto; padding: 2rem; background: var(--surface-color); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <?= svg('book-open', 36, 'style="color:var(--accent-color)"') ?> Privacy Policy
        </h1>
        
        <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
            La tua privacy è importante per noi. Questa Informativa sulla Privacy spiega quali dati personali raccogliamo, come li utilizziamo e come li proteggiamo all'interno della piattaforma SuiteFit. L'Informativa è redatta in conformità al Regolamento Generale sulla Protezione dei Dati (GDPR) dell'Unione Europea.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">1. Informazioni che Raccogliamo</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:1rem;">
            Quando utilizzi SuiteFit (sia come Professionista che come Cliente), raccogliamo i seguenti dati personali:
        </p>
        <ul style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem; padding-left:1.5rem;">
            <li><strong>Dati di registrazione:</strong> Nome, cognome, indirizzo email e password (crittografata).</li>
            <li><strong>Dati del profilo:</strong> Ruolo (PT, Nutrizionista, Cliente), stato dell'abbonamento e data di iscrizione.</li>
            <li><strong>Dati di sistema:</strong> Log di sistema, indirizzo IP per fini di sicurezza e preferenze account.</li>
            <li><strong>Dati di salute e fitness (Dati Sensibili):</strong> Per i clienti, registriamo misurazioni (peso, circonferenze), diari di allenamento e feedback. Tali dati sono accessibili solo dal cliente stesso e ai professionisti a cui ha esplicitamente concesso mandato.</li>
        </ul>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">2. Come Utilizziamo i Tuoi Dati</h3>
        <ul style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem; padding-left:1.5rem;">
            <li>Per fornire, gestire e mantenere i servizi della piattaforma SuiteFit.</li>
            <li>Per elaborare i pagamenti degli abbonamenti Premium (eseguiti tramite provider esterni).</li>
            <li>Per proteggere l'integrità dell'applicazione da frodi e accessi non autorizzati.</li>
            <li>Per inviarti comunicazioni e notifiche relative al servizio.</li>
        </ul>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">3. Conservazione e Sicurezza dei Dati</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            I dati sensibili sulla salute sono protetti mediante protocolli standard. Non vendiamo, affittiamo o condividiamo i tuoi dati personali con terze parti per finalità di marketing senza il tuo esplicito consenso.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">4. I Tuoi Diritti (GDPR)</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            Ai sensi del GDPR hai il diritto di accedere, rettificare o cancellare i tuoi dati personali. Hai il diritto di opporti o limitare il processing dei dati e il diritto alla portabilità degli stessi. Per esercitare tali diritti, puoi contattare il nostro supporto o eliminare il tuo account dalla pagina Impostazioni.
        </p>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Ultimo aggiornamento: <?= date('d/m/Y') ?></p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

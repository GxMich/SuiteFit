<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Cookie Policy';
$bodyClass = 'legal-page';
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: calc(var(--nav-height) + 2rem); padding-bottom: 4rem;">
    <div style="max-width: 800px; margin: 0 auto; padding: 2rem; background: var(--surface-color); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <?= svg('pie-chart', 36, 'style="color:var(--accent-color)"') ?> Informativa sui Cookie
        </h1>
        
        <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
            In ottemperanza alla normativa Europea sull'uso dei cookie (Cookie Law), forniamo di seguito i dettagli su come SuiteFit gestisce i file cookie e tecnologie simili di tracciamento.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">1. Cosa Sono i Cookie?</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            I cookie sono piccoli di file di testo che i siti visitati inviano al dispositivo dell'utente, dove vengono memorizzati per essere poi ritrasmessi agli stessi siti in occasione della successiva visita.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">2. Tipologie di Cookie Utilizzati</h3>
        <ul style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem; padding-left:1.5rem;">
            <li><strong>Cookie Tecnici e di Sessione (Essenziali):</strong> Utilizzati unicamente per effettuare la trasmissione di comunicazioni in rete o nella misura strettamente necessaria a fornire il servizio esplicitamente richiesto. (Ad esempio: token di sessione autenticata <code>sf_session</code> e <code>jwt_token</code>, essenziali per far rimanere connesso l'utente).</li>
            <li><strong>Cookie di Performance e Analitici:</strong> Non invasivi, che utilizziamo internamente per contare le visite o le sorgenti di traffico in forma aggregata e anonimizzata per migliorare le interfacce e i bug dell'App.</li>
        </ul>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">3. Consenso</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            I cookie tecnici non richiedono consenso preventivo dell'utente, poiché vengono installati automaticamente con l'accesso al sito al fine di farne funzionare il sistema (Login). Potrai ripulire la tua sessione semplicemente disconnettendoti ("Logout") o pulendo la cache del browser. Conserviamo tramite <code>localStorage</code> un indicatore (<code>sf_cookies_accepted</code>) temporaneo per stabilire se hai accettato il banner.
        </p>
        
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Ultimo aggiornamento: <?= date('d/m/Y') ?></p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

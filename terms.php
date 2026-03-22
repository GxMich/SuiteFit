<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Termini di Servizio';
$bodyClass = 'legal-page';
require_once __DIR__ . '/includes/header.php';
?>

<main style="padding-top: calc(var(--nav-height) + 2rem); padding-bottom: 4rem;">
    <div style="max-width: 800px; margin: 0 auto; padding: 2rem; background: var(--surface-color); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
            <?= svg('clipboard', 36, 'style="color:var(--accent-color)"') ?> Termini di Servizio
        </h1>
        
        <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
            I presenti Termini regolano l'accesso e l'uso della piattaforma SuiteFit. Accedendo al nostro servizio, accetti di essere vincolato dalle presenti condizioni.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">1. Accettazione dei Termini</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            Registrando un account su SuiteFit, confermi di aver letto e compreso i presenti Termini e l'Informativa sulla Privacy. Se non sei d'accordo, ti preghiamo di non utilizzare la piattaforma.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">2. Account e Responsabilità</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            Sei responsabile per la sicurezza delle tue credenziali. SuiteFit non è responsabile per la perdita o l'alterazione dei dati derivante da accessi non autorizzati dovuti alla mancata cura delle password. Come Professionista (Personal Trainer o Nutrizionista), sei interamente responsabile delle schede, dei consigli e dei piani alimentari che assegni. SuiteFit funge solo da strumento software e non si assume alcuna responsabilità medica o fisica derivante dall'uso improprio delle assegnazioni.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">3. Abbonamenti e Rimborsi</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            Il servizio per i clienti finali (atleti/pazienti) è completamente gratuito. I professionisti possono accedere a un periodo di Testing di 6 mesi gratuiti o sottoscrivere un abbonamento Premium. Gli abbonamenti si rinnovano automaticamente se non annullati per tempo. In caso di sottoscrizioni, offriamo un periodo di rimborso garantito di 14 giorni per i nuovi iscritti.
        </p>

        <h3 style="margin-top:2.5rem; margin-bottom:1rem; font-size:1.5rem;">4. Interruzione del Servizio</h3>
        <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom:2rem;">
            Ci riserviamo il diritto di sospendere o interrompere l'accesso agli account che violino i presenti Termini, che presentino attività illecite o che arrechino danno alla piattaforma e agli altri utenti, senza alcun preavviso.
        </p>

        <p style="color: var(--text-secondary); font-size: 0.9rem;">Ultimo aggiornamento: <?= date('d/m/Y') ?></p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

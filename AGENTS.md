# AGENTS.md

Istruzioni operative per agenti e collaboratori sul portfolio Babajaga-Lab.

Questo file e' solo un indice rapido. In caso di conflitto prevalgono i documenti in `website/.ai/`, in particolare:

- `website/.ai/roles.md`
- `website/.ai/workflow.md`
- `website/.ai/standards.md`
- `website/.ai/design.md`
- `website/.ai/milestones.md`
- `website/.ai/task-template.md`
- `website/.ai/audit-template.md`

## Ruoli

Ordine del workflow:

1. Il PM definisce obiettivi, contenuti, priorita' e approva.
2. Codex analizza, progetta, prepara prompt, revisiona piani e diff.
3. GLM esegue solo dopo piano e approvazione esplicita del PM.
4. Claude audita milestone, go-live, sicurezza, qualita', SEO, privacy e rischi.

Codex non deve modificare codice/template/CSS/JS quando il workflow assegna l'esecuzione a GLM.

## Regole fondamentali

- Nessun file di codice modificato senza piano e approvazione esplicita.
- Nessun contenuto finale modificato senza approvazione del PM.
- Nessuna modifica a SEO, tracking, form, email o privacy fuori scope.
- Nessun plugin, dipendenza o tool esterno senza approvazione.
- Nessun deploy, upload, push o go-live senza approvazione separata.
- Nessuna credenziale, token, FTP/SFTP, API key o dato sensibile in chat, prompt, log o codice.
- Non leggere o stampare contenuti di file sensibili come `.vscode/sftp.json`.
- Se emerge una working tree sporca o un conflitto, fermarsi e chiedere istruzioni.

## Contesto progetto

Portfolio WordPress per Marco Marraro / Babajaga-Lab.

- Tema parent: Blocksy
- Tema child: file in root progetto
- Stack: WordPress, PHP template, CSS, JavaScript vanilla
- Homepage: `front-page.php`
- Portfolio archive: `archive-portfolio.php`
- Portfolio single: `single-portfolio.php`
- Servizi: `page-servizi.php`
- CPT portfolio: `assets/inc/cpt-porfolio.php`
- CSS principali: `assets/css/design-system.css`, `assets/css/homepage.css`, `assets/css/portfolio.css`, `assets/css/services.css`
- JS principale: `assets/js/main.js`

## Fonti operative

- Master plan deploy: `BABAJAGA_DEPLOY_MASTER_PLAN.md`
- Specifica layout storica: `BABAJAGA_LAYOUT_SPEC.md`
- Framework agenti: `website/.ai/`
- Checklist go-live breve: `GO-LIVE-CHECKLIST.md`

## Stop immediato

Fermarsi se il task richiede:

- produzione, hosting, deploy o upload;
- credenziali o file sensibili;
- modifica di form/email/tracking/privacy non prevista;
- modifica SEO rilevante non approvata;
- plugin o dipendenze nuove;
- cancellazione, sovrascrittura o perdita di contenuti/media;
- file fuori piano;
- errore lint/build/rendering non risolto;
- dubbio su contenuti finali o tono del copy.

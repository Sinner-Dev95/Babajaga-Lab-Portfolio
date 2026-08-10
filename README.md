# Babajaga-Lab Portfolio

Tema child WordPress per il portfolio di Marco Marraro / Babajaga-Lab.

Obiettivo: arrivare a una prima versione pubblicabile, personale e credibile, con progetti reali, servizi sostenibili rispetto alle competenze dimostrate, privacy/form/SEO di base e una struttura verificabile prima del go-live.

## Stato del progetto

Il progetto e' in fase di chiusura pre go-live. Il riferimento operativo principale e' `BABAJAGA_DEPLOY_MASTER_PLAN.md`, da aggiornare o confermare man mano che i task vengono chiusi.

La cartella `website/.ai/` contiene il framework di lavoro per PM, Codex, GLM e Claude.

## Struttura principale

```text
.
|-- front-page.php
|-- archive-portfolio.php
|-- single-portfolio.php
|-- page-servizi.php
|-- functions.php
|-- style.css
|-- assets/
|   |-- css/
|   |-- inc/
|   `-- js/
|-- website/
|   `-- .ai/
|-- BABAJAGA_DEPLOY_MASTER_PLAN.md
|-- BABAJAGA_LAYOUT_SPEC.md
|-- AGENTS.md
`-- GO-LIVE-CHECKLIST.md
```

## Stack

- WordPress
- Blocksy child theme
- PHP template
- CSS modulare
- JavaScript vanilla
- CPT `portfolio`
- ACF opzionale per metadati progetto
- Forminator per form contatti, da verificare prima del go-live

## Pagine/template

- Homepage: `front-page.php`
- Archivio portfolio: `archive-portfolio.php`, URL previsto `/progetti/`
- Singolo portfolio: `single-portfolio.php`
- Pagina servizi: `page-servizi.php`

## Workflow

Prima di eseguire modifiche:

1. leggere `AGENTS.md`;
2. leggere i documenti rilevanti in `website/.ai/`;
3. Codex prepara il prompt per GLM o Claude in base al ruolo e allo scope;
4. far produrre a GLM un piano;
5. attendere approvazione esplicita del PM;
6. eseguire solo lo scope approvato;
7. fare review Codex;
8. usare Claude per audit di milestone/go-live o rischi.

## Note sicurezza

Non leggere, stampare o copiare `.vscode/sftp.json`.

Se le credenziali FTP/SFTP sono mai state condivise, versionate o caricate, trattarle come compromesse e ruotarle prima del go-live.

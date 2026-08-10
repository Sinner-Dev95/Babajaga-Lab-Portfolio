# Babajaga Lab — istruzioni operative

Questo file e' la principale source of truth operativa del repository.

Per obiettivi e roadmap leggere `BABAJAGA_V2.md`; per homepage e motion leggere rispettivamente `BABAJAGA_HOMEPAGE_V2.md` e `BABAJAGA_GSAP.md`. Per il rilascio usare `GO-LIVE-CHECKLIST.md`. In caso di conflitto prevale, nell'ordine: richiesta corrente approvata dal PM, questo file, `BABAJAGA_V2.md`, le specifiche V2 di superficie, `README.md`, `GO-LIVE-CHECKLIST.md`.

## Progetto

Portfolio WordPress di Marco Marraro / Babajaga Lab.

- Parent theme: Blocksy.
- Child theme: file nella root del repository.
- Stack: WordPress, PHP template, CSS, JavaScript vanilla.
- Homepage: `front-page.php`.
- Portfolio: `archive-portfolio.php`, `single-portfolio.php`.
- Servizi: `page-servizi.php`.
- CPT portfolio: `assets/inc/cpt-porfolio.php`.
- CSS principali: `assets/css/design-system.css`, `assets/css/homepage.css`, `assets/css/portfolio.css`, `assets/css/services.css`.
- JavaScript: `assets/js/main.js`, `assets/js/custom-cursor.js`.

## Branch e Git

- `main` = storia stabile/live. Non sviluppare V2 direttamente su `main`.
- `redesign/babajaga-v2` = branch di lavoro V2.
- Un mini-task dovrebbe produrre un solo commit logico, con messaggio Conventional Commits.
- Codex non crea commit, push, merge, tag, deploy o release senza richiesta/approvazione umana separata.
- Vietati `reset --hard`, `clean -fd`, force push e riscritture della history salvo richiesta esplicita e piano di recupero.

Flusso di ogni mini-task:

`IMPLEMENT → INTERNAL QA → REPORT → STOP → HUMAN REVIEW → APPROVAL → ATOMIC COMMIT → PUSH → NEXT TASK`

Prima di lavorare verificare branch, working tree e scope. Se la working tree contiene modifiche inattese, fermarsi e chiedere istruzioni.

## Autorita' e approvazioni

Il PM decide obiettivi, priorita', art direction, copy finale, contenuti, media e rilascio.

Codex puo' autonomamente:

- leggere e analizzare file non sensibili;
- eseguire audit e controlli non distruttivi;
- proporre architettura, piano, alternative e criteri di accettazione;
- eseguire test coerenti con uno scope gia' approvato.

Codex puo' modificare file solo quando il task approvato autorizza esplicitamente l'implementazione e delimita lo scope. Per modifiche a runtime, UI o contenuti finali, se l'autorizzazione non e' esplicita, deve prima presentare file, interventi, rischi e verifiche e attendere approvazione.

Richiedono sempre approvazione specifica:

- cambio di architettura, tema, plugin, dipendenze o servizi esterni;
- palette, font, brand, copy pubblico, contenuti e media finali;
- SEO rilevante, URL, redirect, tracking, form, email e privacy;
- cancellazioni o migrazioni di contenuti/media;
- commit, push, merge, deploy, produzione e go-live.

## Regole di scope e sicurezza

- Modificare solo i file autorizzati dal task.
- Non anticipare task successivi e non fare refactor opportunistici.
- Non leggere, stampare, copiare o committare `.env`, `wp-config.php`, `.vscode/sftp.json`, token, password, chiavi, dati cliente o altre credenziali.
- Non modificare WordPress core, parent theme, plugin vendor, database o produzione senza autorizzazione dedicata.
- Non aggiungere plugin, pacchetti, CDN o tool esterni senza approvazione.
- Non sovrascrivere o cancellare lavoro non proprio.
- Nessun copy o claim inventato; applicare la copy policy di `BABAJAGA_V2.md`.

Fermarsi se emergono file fuori scope, working tree sporca inattesa, conflitti, segreti, perdita dati, dipendenze non approvate, errori lint/build/rendering non risolti, regressioni responsive/a11y/performance o dubbi sul copy finale.

## Standard frontend

- Mobile-first e progressive enhancement.
- Breakpoint content-driven; i viewport QA non sono breakpoint CSS.
- HTML semantico, un H1 coerente, ordine heading corretto e landmark comprensibili.
- Navigazione tastiera, focus visibile, target touch adeguati e contrasto WCAG AA.
- Nessun overflow orizzontale; layout robusto con zoom e contenuti lunghi.
- CSS organizzato per token, foundation, layout e componenti; evitare override fragili, specificita' crescente e valori duplicati.
- Preferire layout fluidi e bounded con `clamp()`; usare `svh`/`dvh` solo con fallback e senza dipendere da viewport enormi.
- Immagini responsive, dimensioni dichiarate, lazy loading sotto la piega e formati/pesi proporzionati.
- JavaScript come enhancement: contenuto e azioni essenziali devono restare accessibili in caso di errore.
- Animare preferibilmente `transform` e `opacity`; rispettare `prefers-reduced-motion` con un'alternativa intenzionale.
- Nessuna regressione SEO tecnica, privacy, form o performance fuori scope.

## Qualita' visuale V2

- Il portfolio e' un'esperienza project-led: il lavoro guida, l'interfaccia recede.
- Gerarchia, typography, whitespace, immagini e ritmo devono fare il lavoro prima della decorazione.
- Ridurre card, box, pill, badge e micro-effetti non necessari.
- La struttura visiva deve esprimere il contenuto; numeri, label e separatori non sono decorazioni automatiche.
- Evitare pattern intercambiabili con altri portfolio e UI generica da template.
- Art direction, palette, typography, grid, spacing e image system si decidono insieme prima del design system V2.

## Skill policy

Ogni task deve riportare `SKILLS USED` e il motivo.

- Impeccable: art direction, gerarchia, typography, spacing, composizione, polish e individuazione di UI generica.
- Frontend / Frontend Design: implementazione, responsive, accessibilita', architettura CSS, manutenibilita' e performance.
- GSAP: solo motion avanzato che non raggiunge qualita' equivalente con CSS; seguire le regole di `BABAJAGA_V2.md`.

## Output di ogni task

Il report finale deve includere:

- file creati, modificati ed eliminati;
- sintesi del diff e decisioni prese;
- comandi e verifiche eseguiti con esito;
- verifiche non eseguite e motivo;
- rischi, assunzioni e problemi residui;
- stato Git;
- skills applicate;
- conferma che scope e stop condition sono stati rispettati.

Terminare e attendere human review. Non iniziare il task successivo.

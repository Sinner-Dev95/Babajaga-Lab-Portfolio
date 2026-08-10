# Babajaga Portfolio - Deploy Master Plan

Documento operativo consolidato per portare il portfolio Babajaga al deploy.

Origine: confronto tra audit Codex, GLM e Claude.
Obiettivo: arrivare online con un sito sicuro, funzionante, accessibile, coerente nel design e pronto a ricevere contatti.

## Principio guida

Non trattare il redesign come una scorciatoia per evitare i bug.

Ordine corretto:

1. Sicurezza e deploy.
2. Bug funzionali.
3. Robustezza frontend.
4. Accessibilita' e performance.
5. Revisione design system e hero.
6. SEO, contenuti, test finali.
7. Deploy.

## Stato attuale sintetico

Il progetto e' circa al 70-75%.

Punti solidi:

- Tema child Blocksy correttamente impostato.
- Struttura file semplice e leggibile.
- Enqueue condizionale solo in homepage.
- CPT portfolio gia' presente.
- Design system CSS con variabili e spacing coerenti.
- Homepage gia' ricca: hero, progetti, servizi, workflow, SEO, tech stack, about, contatti.
- Direzione visiva personale: sfondo caldo, accento viola, bottoni squadrati, hero tipografica.

Blocchi principali:

- Sicurezza deploy da chiudere.
- Link portfolio incoerente con CPT senza archivio.
- Link a pagine WordPress fragili.
- Sezione progetti da evolvere in un sistema professionale Project Reel, non in uno slider.
- Font dichiarati/usati ma non caricati esplicitamente.
- Accessibilita' base incompleta.
- Form contatti hardcoded senza fallback.
- Design system da rivalutare prima del deploy finale.
- Hero section da riprogettare o rifinire con una scelta consapevole.

## Priorita'

### P0 - Bloccanti assoluti

#### P0.1 Sicurezza credenziali deploy

Rischio:

- Se `.vscode/sftp.json` e' mai stato tracciato, eventuali credenziali restano nella history Git.
- Se il repo e' stato pushato o condiviso, le credenziali vanno considerate compromesse.

Azioni:

- Verificare tracking attuale con `git ls-files`.
- Verificare history con `git log --all -- .vscode/sftp.json`.
- Non stampare mai il contenuto del file.
- Ruotare password FTP/SFTP dal pannello hosting.
- Pulire la history con `git filter-repo` o BFG solo dopo conferma esplicita.
- Passare da FTP a SFTP/SSH.
- Disattivare `uploadOnSave`.

Test di uscita:

- `.vscode/sftp.json` non compare in `git ls-files`.
- Dopo cleanup history, `git log --all -- .vscode/sftp.json` non restituisce commit.
- Nuove credenziali verificate.
- Deploy automatico su salvataggio disattivato.

### P1 - Da chiudere prima del go-live

#### P1.1 Link portfolio rotto

Problema:

- Il CPT `portfolio` ha `has_archive => false`.
- La homepage usa `get_post_type_archive_link('portfolio')`.
- Il risultato puo' diventare `href=""`.

Decisione:

- Opzione A: abilitare archivio CPT con `has_archive => 'progetti'`.
- Opzione B: creare pagina WordPress "Progetti" e linkarla con helper.

Raccomandazione:

- Opzione A se vuoi un portfolio scalabile.
- Opzione B se vuoi pieno controllo editoriale via pagina.

Per il deploy iniziale:

- Preferenza: Opzione A, piu' pulita e coerente con CPT gia' creato.

#### P1.2 Link pagina fragili

Problema:

- `get_permalink(get_page_by_path(...))` e' usato direttamente.
- Se una pagina manca o cambia slug, il link puo' diventare vuoto o puntare alla home.

Azioni:

- Creare helper `babajaga_page_link($slug, $fallback_path = '/')`.
- Sostituire tutti i link diretti a `contatti`, `servizi`, `about`.
- Aggiungere fallback espliciti.

Test di uscita:

- Nessun `href=""`.
- CTA hero, link servizi, about e contatti funzionano anche se una pagina manca.

#### P1.3 Featured Work da riprogettare come Project Reel

Problemi:

- La vecchia soluzione Splide e' fragile con 0/1/2 progetti.
- Un carosello classico non e' coerente con la direzione editoriale "Archivio Tipografico".
- Gli screenshot grezzi non bastano per dare percezione professionale.
- La presentazione progetti deve diventare un sistema scalabile: video preview, poster, fallback e dati progetto.

Azioni:

- Rimuovere Splide dalla homepage.
- Progettare una sezione "Project Reel / Case Study Strips".
- Mostrare 3 progetti featured/recenti in homepage.
- Usare preview video quando disponibili.
- Usare poster/featured image/cover editoriale come fallback.
- Preparare un data model ACF minimale per i progetti.
- Mantenere il layout mobile-first, semplice e responsive.

Test di uscita:

- 0 progetti: fallback editoriale, nessun layout rotto.
- 1 progetto: un case strip completo.
- 2 progetti: due case strip.
- 3+ progetti: homepage mostra i primi 3/featured; archivio gestira' tutti.
- Nessuna dipendenza Splide in homepage.
- Video/poster non degradano LCP e mobile performance.

#### P1.4 Form contatti con fallback

Problema:

- Shortcode Forminator hardcoded: `[forminator_form id="67"]`.
- Se plugin o form mancano, la conversione si rompe.

Azioni:

- Creare helper o costante per ID form.
- Verificare `shortcode_exists('forminator_form')`.
- Aggiungere fallback mailto o messaggio con email cliccabile.
- Stilare Forminator in coerenza col design system.

Test di uscita:

- Form visibile e coerente.
- Invio testato con ricezione email.
- Plugin disattivo: fallback leggibile, nessuno shortcode raw in pagina.

#### P1.5 Font e asset

Problema:

- La spec parla di Syne.
- Il CSS usa `Syne Mono` nel payoff.
- `functions.php` non carica font espliciti.

Decisioni:

- Caricare Syne + Syne Mono via Google Fonts.
- Oppure self-hostare i font.
- Oppure rimuovere `Syne Mono` e usare il font Blocksy.

Raccomandazione:

- Per arrivare rapidamente al deploy: Google Fonts con `display=swap`.
- Per coerenza performance-first post-launch: self-host.
- Non rimuovere Syne Mono se resta il payoff tech/lab: va caricato davvero.

Test di uscita:

- DevTools Network mostra i font previsti.
- Il payoff non cade su fallback casuale.
- Nessun layout shift evidente legato al font.

#### P1.6 Accessibilita' base

Azioni:

- Wrappare homepage in `<main id="main" class="site-main">`.
- Aggiungere focus visible chiaro per link, bottoni, controlli slider e form.
- Migliorare ARIA carousel.
- Rendere decorative le frecce e le icone duplicate con `aria-hidden="true"` o `alt=""`.
- Verificare reduced motion anche per USAL.

Test di uscita:

- Navigazione completa con tastiera.
- Focus sempre visibile.
- Landmark `main` presente.
- Screen reader non legge duplicati tipo "WordPress WordPress".
- Reduced motion: contenuti sempre visibili.

#### P1.7 Container mobile

Problema:

- `.container` ha padding verticale ma non inline.
- Su viewport piccoli il contenuto puo' toccare i bordi.

Azioni:

- Aggiungere padding inline responsivo senza rompere Blocksy.
- Verificare 360px, 390px, 430px.

Test di uscita:

- Nessun testo attaccato ai bordi.
- Nessun overflow orizzontale.

#### P1.8 CDN USAL non versionata

Problema:

- `https://cdn.usal.dev/latest` puo' cambiare comportamento senza controllo.

Azioni:

- Pin a versione specifica, se disponibile.
- Oppure self-hostare asset USAL.
- Verificare fallback se USAL non carica.

Test di uscita:

- Nessun uso di `/latest` in produzione.
- Animazioni non bloccano la leggibilita'.

#### P1.9 Media attachment ID fragili

Problema:

- La homepage usa attachment ID numerici hardcoded per icone servizi, tech stack e foto about.
- In una migrazione staging-produzione gli ID possono cambiare.
- Il sito puo' perdere immagini senza generare errori evidenti.

Azioni possibili:

- Soluzione rapida: documentare gli ID richiesti e verificare la Media Library in produzione.
- Soluzione robusta: usare lookup per filename/slug attachment.
- Soluzione CMS: usare ACF o Customizer per campi media, da rimandare se il sito resta git-driven.

Raccomandazione per il deploy iniziale:

- Non introdurre ACF ora.
- Aggiungere controllo/fallback dove possibile.
- Verificare manualmente gli ID media in produzione prima del deploy.

Test di uscita:

- Icone servizi visibili.
- Icone tech visibili.
- Foto about visibile.
- Nessun layout rotto se una immagine manca.

#### P1.10 Immagine LCP slider

Problema:

- La prima immagine del portfolio puo' diventare LCP.
- `the_post_thumbnail('large')` lascia WordPress decidere loading/fetch priority.

Azioni:

- Per la prima slide: `loading="eager"` e `fetchpriority="high"`, se e' realmente sopra la piega/LCP.
- Per le slide successive: `loading="lazy"`.
- Aggiungere `sizes` coerente con lo slider.

Test di uscita:

- Lighthouse non segnala LCP evitabile per immagine portfolio.
- Nessun layout shift nello slider.

#### P1.11 `index.php` del tema ignorato da `.gitignore`

Problema:

- `.gitignore` contiene `/index.php`.
- In un repository WordPress completo puo' avere senso ignorare l'`index.php` root di WordPress.
- In questo repository, pero', `index.php` e' anche un file richiesto del child theme.
- Rischio: il file del tema puo' restare non tracciato o non arrivare nel deploy/repo.

Azioni:

- Verificare se `index.php` del child theme e' tracciato.
- Se necessario, aggiornare `.gitignore` per ignorare solo l'`index.php` root WordPress senza escludere quello del tema.

Test di uscita:

- `git ls-files index.php` mostra il file del tema, se il repository e' la root del tema.
- Il child theme conserva il suo `index.php` minimo.

#### P1.12 `touch-action: manipulation` globale

Problema:

- `touch-action: manipulation` applicato a `*` e' troppo ampio.
- Puo' interferire con zoom/gesture e accessibilita' su dispositivi touch.

Azioni:

- Rimuovere la regola globale.
- Applicarla, se serve, solo a elementi interattivi come `a`, `button`, input submit e controlli slider.

Test di uscita:

- Nessun blocco indesiderato a pinch/zoom o gesti touch.
- Bottoni e link restano reattivi su mobile.

### P2 - Polish e manutenibilita'

- Rinominare `assets/inc/cpt-porfolio.php` in `cpt-portfolio.php`.
- Spostare `assets/css/documentazioneusal.md` fuori dagli asset pubblici.
- Consolidare CSS duplicati.
- Rimuovere `!important` dove non necessario.
- Decidere se tenere CMS hardcoded o introdurre Customizer/ACF.
- Creare template `archive-portfolio.php` e poi `single-portfolio.php`.
- Aggiungere pagina 404 utile.
- Pulire documentazione non necessaria dal deploy.

## Metodo di lavoro

Da questo punto in avanti il progetto va lavorato in ordine reale di pagina.

Regola:

- Prima un pre-flight in sola lettura.
- Poi una piccola fondazione globale.
- Poi sezioni dall'alto verso il basso.
- Non anticipare bug o redesign di una sezione non ancora in lavorazione, salvo blocchi globali.
- Il copy definitivo, soprattutto hero e payoff, resta un batch separato.

Ordine reale homepage:

1. Hero.
2. Project Reel / Progetti.
3. Servizi.
4. Workflow.
5. Ottimizzazione & SEO.
6. Tech Stack.
7. About.
8. Contatti.
9. Footer/Blocksy, SEO e deploy.

## Milestone operative

### Milestone 0 - Pre-flight e sicurezza repository

Obiettivo:

Capire lo stato del repository prima di modificare file.

Task:

- Verificare `git status --short`.
- Verificare tracking `.vscode/sftp.json`.
- Verificare history `.vscode/sftp.json`.
- Non aprire, stampare o copiare credenziali.
- Confermare quali documenti sono attivi.
- Archiviare mentalmente `BABAJAGA_LAYOUT_SPEC.md` come riferimento storico, non fonte operativa.
- Considerare `ENGINEERING_FIX_ROADMAP.md` superato dal master plan.

Output:

- Stato repository.
- Rischio credenziali: si/no/incerto.
- Documenti attivi.
- Incongruenze eventuali nel master plan.

Stato richiesto per passare oltre:

- P0 compresi e, se necessario, gestiti manualmente.

### Milestone 1 - Fondamenta globali

Obiettivo:

Preparare il tema a modifiche sezione-per-sezione senza toccare ancora design, hero o slider.

Task:

- Chiudere sicurezza deploy lato Git, se emerge dal pre-flight.
- Aggiungere o verificare `<main id="main" class="site-main">`.
- Aggiungere helper sicuro per link a pagine WordPress.
- Sostituire le chiamate dirette a `get_permalink(get_page_by_path(...))`.
- Aggiungere padding inline sicuro al container mobile.
- Aggiungere focus visible base per elementi interattivi globali.
- Verificare `.gitignore` rispetto all'`index.php` del child theme.
- Limitare o rimuovere `touch-action: manipulation` globale.
- Decidere se archiviare o rimuovere documenti superati per non confondere Cline.

Non fare:

- Non modificare hero.
- Non modificare slider.
- Non cambiare palette.
- Non cambiare copy.
- Non introdurre ACF o Customizer.

Output:

- Fondamenta globali stabili.
- Nessun `href=""` causato da pagine mancanti.
- Mobile non attaccato ai bordi.
- Focus visibile.

### Milestone 2 - Hero

Obiettivo:

Lavorare solo sulla sezione hero come prima sezione visibile.

Nota:

Il copy definitivo verra' trattato a parte. In questa milestone si decide struttura, gerarchia, responsivita', ruolo di CTA primaria/secondaria e coerenza col design system.

Task:

- Confermare direzione B calda / tech-lab sofisticata.
- Valutare struttura H1, subtitle, payoff e CTA.
- Migliorare gerarchia e leggibilita' mobile.
- Verificare animazioni hero e reduced motion.
- Caricare i font necessari se la hero li richiede.
- Non finalizzare copy senza batch dedicato.

Output:

- Hero strutturalmente solida.
- Nessun overflow mobile.
- Gerarchia chiara.
- Copy placeholder o provvisorio dichiarato.

### Milestone 3 - Project Reel / Progetti

Obiettivo:

Trasformare la sezione progetti in un sistema professionale, scalabile e coerente con la direzione editoriale del sito.

Direzione:

- No slider classico.
- No griglia card generica come soluzione finale.
- Si a "Project Reel / Case Study Strips".
- Si a video preview del sito quando disponibili.
- Si a poster e fallback editoriali.
- Si a un data model ACF minimale, ma implementato con fallback nativi.

Task:

- Definire specifica Project Reel prima del codice.
- Definire campi dati minimi per i progetti.
- Definire asset pipeline video/poster.
- Sostituire lo slider con case strips responsive.
- Aggiornare il link "Vedi tutti" con archivio CPT o fallback `/progetti/`.
- Rendere coerente `has_archive` del CPT con il link scelto.
- Rimuovere dipendenze Splide solo quando il nuovo markup non ne ha piu' bisogno.
- Gestire fallback 0/1/2/3 progetti.
- Preparare base per archive progetti.

Output:

- Homepage mostra progetti come case strips/reel, non come carousel.
- Sezione leggibile anche senza video.
- Nessun errore console.
- Link "Vedi tutti" valido.
- Nessuna dipendenza Splide residua dopo cleanup.
- Piano asset pronto per creare preview professionali.

#### Specifica Project Reel

Ogni progetto deve poter mostrare:

- numero progressivo;
- titolo;
- tipo progetto;
- anno;
- stack sintetico;
- descrizione breve;
- preview video WebM/MP4;
- poster WebP/JPG;
- featured image fallback;
- cover editoriale fallback;
- link al progetto o case study.

#### Campi ACF consigliati

Implementazione MVP, con fallback se ACF non e' ancora attivo:

- `project_year` - testo/numero;
- `project_type` - testo/select;
- `project_stack` - testo;
- `project_summary` - textarea breve;
- `project_preview_video` - file/video (mp4 o webm, singolo campo);
- `project_preview_poster` - immagine;

Campi v2/post-MVP, non implementati nella Project Reel attuale:

- `project_featured` - true/false;
- `project_live_url` - URL;
- `project_cover_image` - immagine fallback;
- `project_cover_mode` - video/poster/editorial.

Fallback senza ACF:

- anno: `get_the_date('Y')`;
- tipo: `Portfolio`;
- descrizione: excerpt;
- media: featured image;
- media assente: cover editoriale tipografica.

#### Asset pipeline video/poster

Per ogni progetto:

- registrare scroll/interazioni reali del sito;
- durata consigliata: 8-12 secondi;
- aspect ratio: 16/10;
- niente audio;
- export WebM o MP4 (un solo file per progetto, tramite campo `project_preview_video`);
- poster WebP/JPG;
- target video: idealmente sotto 1.5-2.5 MB;
- target poster: sotto 200-300 KB;
- naming coerente:
  - `project-slug-preview.webm` oppure `project-slug-preview.mp4`;
  - `project-slug-poster.webp`.

Tool consigliati:

- OBS o registrazione schermo nativa per v1;
- Scroll capture/registrazione browser se il sito e' leggero;
- After Effects solo per versione premium futura, non come blocco pre-deploy.

#### Performance rules

- Non autoplay pesante su tutti i video.
- `muted`, `playsinline`, `loop`.
- `preload="metadata"` per video non principali.
- Poster sempre presente quando possibile.
- Su mobile valutare poster statico o autoplay solo se il peso e' molto contenuto.
- Rispettare `prefers-reduced-motion`: se motion reduced, mostrare poster.
- Il primo media visibile non deve peggiorare LCP.

#### Piano implementativo Project Reel

1. Specifica e data model:
   - confermare campi ACF;
   - definire fallback senza ACF;
   - definire asset pipeline.
2. Template homepage:
   - 3 progetti featured/recenti;
   - case strips mobile-first;
   - fallback media robusto.
3. Cleanup Splide:
   - rimuovere enqueue Splide;
   - rimuovere JS Splide;
   - rimuovere CSS morto.
4. Archive progetti:
   - `archive-portfolio.php`;
   - lista/reel completa;
   - paginazione se necessario.
5. QA:
   - 0/1/2/3+ progetti;
   - mobile performance;
   - media fallback;
   - permalink archive.

### Milestone 4 - Servizi

Stato:

- Completata come micro-polish.
- Icone trattate come decorative con `alt=""`.
- Linee interne affidate alla utility globale `.linea--separatrice` soft.
- Icone desktop ridotte a scala piu' editoriale.
- Fallback attachment ID rimandato al batch contenuti/robustezza globale.

Obiettivo:

Rendere solida la sezione "Servizi" senza toccare workflow o SEO.

Task:

- Verificare icone servizi hardcoded.
- Aggiungere fallback immagine o stato senza icona.
- Verificare alt text: descrittivo se icona porta significato, vuoto se decorativa.
- Verificare spacing mobile e desktop.
- Verificare contrasto titoli/testi.

Output:

- Tre card servizi stabili.
- Nessun layout rotto se una icona manca.
- Testi leggibili su mobile.

### Milestone 5 - Workflow

Stato:

- Completata come micro-polish.
- Numeri 01/02/03 resi decorativi con `aria-hidden="true"`.
- Numeri ricalibrati con `--font-accent`, scala ridotta e opacita' controllata.
- Copy tecnico rimandato al Copy Batch.

Obiettivo:

Rendere chiara e coerente la sezione "Work Flow".

Task:

- Verificare numeri 01/02/03 come elementi decorativi.
- Verificare gerarchia h3/paragrafi.
- Controllare se "Elementor Pro" e "Sviluppo Custom" convivono in modo coerente nel messaggio.
- Verificare animazioni USAL e reduced motion.

Output:

- Workflow leggibile.
- Numeri non disturbano screen reader.
- Messaggio tecnico coerente.

### Milestone 6 - Ottimizzazione & SEO

Stato:

- Completata come micro-polish CSS.
- Linee interne soft tramite design system.
- Spacing linea/titolo allineato a Servizi e Workflow.
- Paragrafi limitati a `50ch`/`44ch` dove necessario per leggibilita'.
- Copy finale rimandato al Copy Batch.

Obiettivo:

Rendere coerente la sezione SEO con il posizionamento tech/lab.

Task:

- Verificare gerarchia e spacing.
- Verificare copy tecnico, ma senza finalizzarlo se il copy batch e' separato.
- Verificare contrasto su sfondo alternato.
- Verificare animazioni.

Output:

- Sezione coerente con servizi e workflow.
- Nessun problema mobile.

### Milestone 7 - Tech Stack

Stato:

- Rimandata.
- Visivamente approvata per ora.
- Il tema semantico `display: flex` su `<tr>` resta da valutare in un batch dedicato, senza redesign se il layout piace.

Obiettivo:

Rendere la sezione tech stack accessibile e robusta.

Task:

- Convertire la tech table in lista/grid semantica oppure mantenere tabella senza rompere semantica nativa.
- Evitare `display: flex` su `<tr>` se rompe l'esperienza screen reader.
- Rendere decorative le icone duplicate rispetto al testo.
- Verificare attachment ID icone e fallback.
- Verificare wrapping mobile.

Output:

- Tech stack leggibile e accessibile.
- Nessun duplicato tipo "WordPress WordPress" per screen reader.
- Layout stabile su 360px.

### Milestone 8 - About

Stato:

- Completata come micro-fix.
- Rimosso `data-usal` duplicato sull'h2 "Chi Sono".
- Paragrafi limitati a `50ch` per lettura piu' controllata.
- Foto, alt text, CTA e copy lasciati invariati.
- Fallback attachment ID/foto rimandato al batch contenuti/robustezza globale.

Obiettivo:

Rendere solida la sezione personale.

Task:

- Verificare foto hardcoded e fallback.
- Verificare alt text foto.
- Verificare layout mobile/desktop.
- Verificare CTA about con helper link.
- Rimandare revisione copy al batch copy.

Output:

- Foto e testo stabili.
- CTA valida.
- Nessun overflow.

### Milestone 9 - Contatti

Obiettivo:

Assicurare che il percorso di conversione funzioni.

Task:

- Aggiungere fallback Forminator se shortcode/plugin/form mancano.
- Valutare email visibile o mailto fallback.
- Stilare Forminator in coerenza col design system.
- Testare invio reale o staging SMTP.

Output:

- Form coerente e funzionante.
- Nessuno shortcode raw visibile.
- Fallback presente.

### Milestone 10 - Design System Lock

Obiettivo:

Consolidare direzione B calda / tech-lab sofisticata dopo aver visto tutte le sezioni.

Task:

- Confermare palette.
- Confermare accento viola.
- Confermare font.
- Confermare stile bottoni.
- Confermare separatori.
- Consolidare spacing e stati hover/focus.

Output:

- Design system coerente su tutta la pagina.
- Nessuna sezione sembra provenire da un altro progetto.

### Milestone 11 - Copy Batch

Obiettivo:

Finalizzare testi dopo che struttura e direzione visuale sono chiare.

Task:

- Hero.
- Servizi.
- Workflow.
- SEO.
- About.
- CTA.
- Microcopy form, se gestibile.

Output:

- Copy coerente con posizionamento tech/lab.
- Messaggio chiaro per clienti reali.

### Milestone 12 - Contenuti, SEO e QA

Obiettivo:

Rendere il sito credibile e indicizzabile.

Prerequisito deploy:

- Senza almeno 3 progetti reali pubblicati, il deploy e' prematuro per un portfolio.

Task:

- Inserire almeno 3 progetti reali.
- Ogni progetto deve avere titolo, immagine, excerpt e link.
- Scrivere meta title e meta description homepage.
- Configurare un solo plugin SEO: Yoast oppure Rank Math.
- Verificare OG image.
- Verificare sitemap.
- Valutare JSON-LD `Person` e `WebSite` solo se non gia' generati dal plugin.

Test:

- Rich Results Test senza errori critici.
- Social preview corretta.
- Sitemap accessibile.

### Milestone 13 - Deploy finale

Task:

- Backup staging.
- Backup produzione, se gia' esiste.
- Verificare `WP_DEBUG` false in produzione.
- Verificare `DISALLOW_FILE_EDIT` true, se gestibile da `wp-config.php`.
- Valutare XML-RPC.
- Forzare HTTPS.
- Deploy via SFTP/SSH.
- Flush permalink WordPress.
- Test form in produzione.
- Verifica Search Console.
- Verifica social preview.
- Monitoraggio prime 24-48h.

## Design System Reconsideration

Obiettivo:

Decidere consapevolmente l'identita' visiva prima del deploy finale.

Nota:

Non significa rifare tutto. Significa verificare se palette, tipografia, spaziature, bottoni e hero sono davvero coerenti con Babajaga.

#### Domande da risolvere

1. Il brand deve essere piu' editoriale-minimalista o piu' tech/lab?
2. L'accento viola `#8882a0` resta?
3. Lo sfondo caldo `#F8F7F4` resta?
4. Il payoff in font mono e' parte dell'identita' o un esperimento?
5. I bottoni squadrati sono il linguaggio finale?
6. La hero deve vendere prima il brand o il risultato per il cliente?

#### Direzione A - Editoriale minimale caldo

Palette:

- Background: caldo/off-white.
- Text: quasi nero.
- Accent: viola grigio tenue.
- Border: nero solo per componenti forti, grigio per separatori secondari.

Hero:

- Mantiene "BABAJAGA-LAB." grande.
- Sottotitolo piu' chiaro e orientato al beneficio.
- CTA primaria presente.
- Payoff piu' leggibile e meno compresso.

Pro:

- Continua la direzione attuale.
- Identita' personale e riconoscibile.
- Poco rischio di rifare tutto.

Contro:

- Serve controllare contrasto e gerarchia.
- Brand-led: chi non conosce Babajaga potrebbe capire cosa fai solo dopo il sottotitolo.

#### Direzione B - Tech/lab sofisticato

Palette:

- Background caldo ma piu' neutro.
- Accent piu' deciso, non troppo saturo.
- Linee e bottoni piu' tecnici.

Hero:

- "Babajaga-Lab" come brand, ma con value proposition piu' forte.
- Possibile micro-label: "WordPress custom / performance / ecommerce".
- CTA + link secondario ai progetti.

Pro:

- Piu' coerente col nome Lab.
- Comunica competenza tecnica.

Contro:

- Rischio di diventare troppo freddo o troppo "tool".

#### Direzione C - Conversion-first freelance

Palette:

- Meno sperimentale.
- Contrasto piu' alto.
- CTA piu' evidente.

Hero:

- H1 orientato al risultato, non solo al brand.
- Esempio: "Siti WordPress veloci, su misura, pronti a convertire."
- Brand nel sottotitolo o header.

Pro:

- Piu' chiara per clienti non tecnici.
- Migliore sopra-la-piega.

Contro:

- Meno memorabile.
- Perde un po' della personalita' attuale.

#### Raccomandazione design

Usare Direzione B: tech/lab sofisticato.

Non cambiare completamente il sito prima del deploy: rendere piu' intenzionale la direzione attuale.

Da fare:

- Mantenere una base calda/off-white, ma renderla piu' precisa e meno "beige generico".
- Usare l'accento viola come segnale tecnico/brand, non come colore dominante.
- Verificare contrasto WCAG dell'accento.
- Rendere i separatori meno pesanti dove appesantiscono la lettura.
- Caricare correttamente i font scelti.
- Riprogettare la hero con posizionamento "lab": brand forte + value proposition tecnica chiara.

## Hero Redesign Reference

Obiettivo:

La hero deve rispondere in 5 secondi a tre domande:

1. Chi sei?
2. Cosa fai?
3. Perche' dovrei contattarti?

#### Problema attuale

La hero e' memorabile ma molto brand-led.

Punti forti:

- "BABAJAGA-LAB." e' distintivo.
- Le lettere accentate B/J danno identita'.
- CTA presente.
- Payoff orientato alla conversione.

Punti deboli:

- Il brand occupa quasi tutta la gerarchia.
- Il sottotitolo puo' essere piu' specifico.
- Il payoff e' molto lungo e rischia di pesare.
- La CTA potrebbe avere un link secondario ai progetti.

#### Obiettivi nuova hero

- Conservare riconoscibilita' del brand.
- Chiarire subito "sviluppo WordPress custom, ecommerce, performance".
- Rendere la CTA piu' forte.
- Migliorare lettura mobile.
- Evitare visual inutili se la hero resta tipografica.
- Decidere hero e design system insieme: palette, font e gerarchia sono interdipendenti.
- Trattare il copy finale in un batch separato.

#### Proposta hero v1 - Brand-led rifinita

Struttura:

- H1: `BABAJAGA-LAB.`
- Subtitle: `Siti WordPress custom, e-commerce e landing page performanti.`
- Payoff: `Progetto esperienze digitali veloci, scalabili e pensate per convertire.`
- CTA primaria: `Parliamo del progetto`
- CTA secondaria: `Vedi i lavori`

Quando usarla:

- Se vuoi mantenere identita' attuale.

#### Proposta hero v2 - Value-led

Struttura:

- H1: `Siti WordPress veloci, su misura, pronti a convertire.`
- Eyebrow o subtitle: `Babajaga-Lab - Web development & digital architecture`
- Payoff: `Dal design in Figma allo sviluppo custom: landing page, e-commerce e siti editoriali senza sovrastrutture inutili.`
- CTA primaria: `Contattami`
- CTA secondaria: `Guarda i progetti`

Quando usarla:

- Se il target principale sono clienti freddi che arrivano da Google/social.

#### Proposta hero v3 - Lab positioning

Struttura:

- H1: `BABAJAGA-LAB. Web systems that convert.`
- Subtitle: `WordPress custom, WooCommerce, performance e identita' digitale.`
- Payoff: `Costruisco ecosistemi web solidi, veloci e facili da mantenere.`
- CTA primaria: `Inizia un progetto`
- CTA secondaria: `Esplora il metodo`

Quando usarla:

- Se vuoi un tono piu' internazionale/tech.

#### Raccomandazione hero

Partire dalla v3, ma in italiano e con CTA piu' concreta.

Motivo:

- E' la piu' allineata alla Direzione B.
- Tiene il brand al centro senza perdere chiarezza.
- Comunica subito WordPress custom, WooCommerce, performance e architettura digitale.
- Ha un tono piu' maturo rispetto a una hero puramente freelance.

Versione consigliata:

- H1: `BABAJAGA-LAB.`
- Subtitle: `WordPress custom, WooCommerce e architetture web performanti.`
- Payoff: `Progetto ecosistemi digitali veloci, scalabili e riconoscibili: dal design in Figma allo sviluppo su misura.`
- CTA primaria: `Parliamo del progetto`
- CTA secondaria: `Vedi i lavori`

Test hero:

- Mobile 360px: H1 non rompe layout.
- H1 leggibile senza overflow.
- CTA visibile sopra la piega o appena sotto.
- Il primo viewport comunica chiaramente cosa fai.
- Lighthouse non segnala CLS.

## Prompt operativi

### Prompt 0 - Pre-flight sola lettura

```text
Leggi il repository Babajaga Portfolio in sola lettura.

Usa come documento operativo principale:
- BABAJAGA_DEPLOY_MASTER_PLAN.md

Non usare BABAJAGA_LAYOUT_SPEC.md come fonte di verita' operativa.
Non usare ENGINEERING_FIX_ROADMAP.md come roadmap attiva: e' superata.

Obiettivo:
preparare un piano di lavoro sezione-per-sezione, dall'alto verso il basso, senza modificare file.

Vincoli:
- Non modificare file.
- Non fare refactor.
- Non fare redesign.
- Non proporre modifiche allo slider prima della sua sezione.
- Il copy hero sara' trattato a parte.
- Non aprire, stampare o copiare mai il contenuto di `.vscode/sftp.json`.

Task:
1. Verifica `git status --short`.
2. Verifica se `.vscode/sftp.json` e' tracciato con `git ls-files`.
3. Verifica se `.vscode/sftp.json` appare nella history con `git log --all -- .vscode/sftp.json`.
4. Leggi `front-page.php` e ricostruisci l'ordine reale delle sezioni.
5. Confronta quell'ordine con il MASTER_PLAN.
6. Proponi una roadmap sezione-per-sezione:
   - global foundation;
   - hero;
   - featured work/slider;
   - servizi;
   - workflow;
   - ottimizzazione SEO;
   - tech stack;
   - about;
   - contatti;
   - design system lock;
   - copy batch;
   - deploy finale.
7. Per ogni sezione indica solo:
   - problemi da risolvere;
   - file coinvolti;
   - test di uscita.
8. Non implementare nulla.

Output richiesto:
- stato repository;
- rischio sicurezza credenziali: si/no/incerto;
- ordine reale sezioni;
- roadmap sezione-per-sezione;
- primo batch consigliato.
```

### Prompt 1 - Fondamenta globali

```text
Esegui solo Milestone 1 - Fondamenta globali del Babajaga Deploy Master Plan.

Non modificare hero.
Non modificare slider.
Non modificare sezioni servizi/workflow/SEO/tech/about/contatti.
Non cambiare palette.
Non cambiare copy.
Non introdurre ACF, Customizer o nuove dipendenze.
Non stampare credenziali.

Task:
1. Se `.vscode/sftp.json` e' tracciato, rimuovilo dal tracking mantenendo il file locale.
2. Non pulire la history Git senza conferma esplicita.
3. Aggiungi o verifica `<main id="main" class="site-main">` in `front-page.php`.
4. Aggiungi helper sicuro per linkare pagine WordPress da slug con fallback.
5. Sostituisci le chiamate dirette a `get_permalink(get_page_by_path(...))`.
6. Aggiungi padding inline sicuro al container mobile.
7. Aggiungi focus visible base per elementi interattivi globali.
8. Verifica che `.gitignore` non escluda l'`index.php` del child theme dal tracking/deploy.
9. Rimuovi o limita `touch-action: manipulation` globale a elementi interattivi.

Alla fine mostra:
- file modificati;
- diff sintetico;
- test eseguiti;
- azioni manuali WordPress/backend necessarie.
```

### Prompt template - Sezione singola

```text
Esegui solo la milestone indicata del Babajaga Deploy Master Plan: [NOME MILESTONE].

Lavora solo sulla sezione indicata e sui file strettamente necessari.
Non anticipare modifiche a sezioni successive.
Non cambiare copy definitivo se il task non e' il Copy Batch.
Non fare redesign globale.

Prima di modificare:
1. Indica quali file toccherai.
2. Indica quali rischi vuoi risolvere.

Dopo le modifiche:
1. Mostra diff sintetico.
2. Mostra test eseguiti.
3. Indica eventuali azioni manuali WordPress/backend.
4. Indica cosa resta da fare nella milestone successiva.
```

## Decisioni da prendere prima del deploy

1. Archivio CPT o pagina "Progetti"?
2. Google Fonts o self-host?
3. Struttura hero v1, v2 o v3? Il copy finale resta separato.
4. Accento viola definitivo o da correggere?
5. Separatore nero forte o grigio piu' leggero?
6. Forminator resta il plugin definitivo?
7. Sito git-driven o CMS-editable?

## Raccomandazione finale

Non rifare il sito da zero.

La direzione visiva attuale e' buona, ma va spinta verso un'identita' tech/lab piu' consapevole:

- sfondo caldo: da tenere, ma da rendere piu' preciso;
- accento viola: da tenere come segnale tecnico/brand solo se contrasto OK;
- bottoni squadrati: da tenere;
- hero: da lavorare come prima sezione, separando struttura e copy;
- design system: da consolidare;
- sezioni: da lavorare in ordine reale, una alla volta.

Il percorso piu' sicuro:

1. Pre-flight e sicurezza repository.
2. Fondamenta globali.
3. Hero.
4. Project Reel / Progetti.
5. Servizi.
6. Workflow.
7. Ottimizzazione & SEO.
8. Tech Stack.
9. About.
10. Contatti.
11. Design System Lock.
12. Copy Batch.
13. Contenuti, SEO, QA.
14. Deploy.

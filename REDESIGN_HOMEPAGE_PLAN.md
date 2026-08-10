# Redesign Homepage Plan

Milestone: redesign editoriale homepage Babajaga-Lab.

Questo documento definisce direzione, vincoli e task breakdown prima di qualsiasi modifica a codice, CSS, template o contenuti finali.

## Obiettivo

Riprogettare la homepage in una direzione piu' editoriale, minimale e professionale, ispirata agli screenshot condivisi:

- grande tipografia;
- griglia pulita;
- molto spazio bianco;
- immagini progetto grandi e curate;
- servizi come lista editoriale;
- tono personale, freelance, concreto.

Il sito deve sembrare il portfolio di un web developer freelance capace e attento, non una grande agenzia e non un template AI.

## Fonti e documenti da rispettare

- `website/.ai/roles.md`
- `website/.ai/workflow.md`
- `website/.ai/standards.md`
- `website/.ai/design.md`
- `website/.ai/milestones.md`
- `AGENTS.md`
- `COPY_APPROVATO.md`
- `GO-LIVE-CHECKLIST.md`
- `BABAJAGA_DEPLOY_MASTER_PLAN.md`

## Direzione visiva

Mood: editoriale, asciutto, tipografico, ordinato.

Caratteristiche:

- layout senza card decorative;
- sezioni scandite da linee, spacing e gerarchia tipografica;
- titoli grandi e netti;
- meta label piccole e tecniche;
- immagini progetto come elemento principale di credibilita';
- niente badge, chip decorativi, orb, gradienti, caption finte o label stile template AI.

## Font

Direzione approvata:

- General Sans: titoli, corpo, CTA, project title.
- Azeret Mono: eyebrow, meta, numeri, anno, stack, label brevi.

Uso previsto:

- Hero manifesto: General Sans, peso alto.
- Titoli sezioni: General Sans, peso alto.
- Body copy: General Sans, peso regolare/medio.
- Metadata: Azeret Mono, piccolo, uppercase o quasi uppercase.

Da evitare:

- abuso di monospace su paragrafi lunghi;
- troppi pesi;
- font non caricati o fallback casuali;
- letter spacing negativo.

## Copy approvato hero

```text
Sono Marco Marraro, web developer freelance a Torino.
Creo siti web, e-commerce e strumenti digitali per professionisti, attivita' locali e realta' indipendenti.
```

## Struttura homepage proposta

### 1. Header minimale

Obiettivo: navigazione leggera, non protagonista.

Possibili elementi:

- logo/testo breve Babajaga-Lab;
- link Home/Progetti/Contatti o menu minimale;
- CTA contatto.

Nota: il tema Blocksy puo' gestire header/footer. Evitare override pesanti se non necessari.

### 2. Hero manifesto

Obiettivo: chiarire subito identita' e offerta.

Elementi:

- titolo grande: `BABA JAGA-LAB` o variante tipografica coerente;
- copy approvato;
- status disponibilita';
- CTA contatto semplice.

Vincoli:

- no slogan vaghi;
- no foto/caption se non davvero necessaria;
- responsive progettato, non solo ridotto;
- nessun overflow mobile;
- titolo leggibile su desktop/tablet/mobile.

### 3. Progetti selezionati

Obiettivo: mostrare subito prova reale e qualita' visiva.

Direzione:

- griglia editoriale;
- immagini grandi;
- metadata asciutti;
- niente descrizioni lunghe in home;
- ogni progetto rimanda al singolo case study.

Formato metadata consigliato:

```text
TOTAL FEMININITY
E-COMMERCE / WOOCOMMERCE / 2025
```

Progetti iniziali:

- Total Femininity
- Lucrezia Stampi
- ENPA Torino
- Bar Jolly Joker

Nota immagini:

Le immagini progetto vanno ristudiate. Devono sembrare curate, non screenshot casuali:

- crop coerenti;
- sfondi puliti;
- dettaglio UI quando utile;
- rapporto immagine stabile;
- mix desktop/mobile solo se leggibile;
- nessun mockup finto se peggiora credibilita'.

### 4. Servizi

Obiettivo: comunicare cosa viene offerto senza effetto agenzia.

Direzione:

- lista numerata editoriale;
- niente griglia card con troppe icone;
- descrizioni brevi e vere;
- servizi vicini a competenze dimostrate.

Servizi candidati:

```text
01. SITI WEB
02. E-COMMERCE
03. STRUMENTI DIGITALI
04. FRONTEND E INTERFACCE
05. MANUTENZIONE E MIGLIORAMENTI
```

Da decidere in fase copy:

- nome definitivo dei servizi;
- se citare WordPress/WooCommerce qui o solo nei progetti/tech stack.

### 5. Metodo / Come lavoro

Obiettivo: dare fiducia senza riempire.

Possibile struttura:

```text
01. ASCOLTO
02. STRUTTURA
03. INTERFACCIA
04. SVILUPPO
05. PUBBLICAZIONE
```

Testi molto brevi. Evitare gergo e frasi generiche.

### 6. About

Obiettivo: riportare il sito a una persona reale.

Direzione:

- breve;
- personale ma professionale;
- eventualmente foto, se scelta e trattata bene;
- niente biografia lunga.

### 7. Contatti

Obiettivo: conversione chiara.

Elementi:

- form Forminator con fallback gia' implementato;
- CTA semplice;
- privacy nel footer tramite Blocksy/Customizer o soluzione approvata.

## Responsive

Breakpoint da progettare e verificare:

- mobile: 375px/390px;
- tablet: 768px;
- desktop: 1280px+.

Regole:

- hero non deve generare overflow orizzontale;
- titolo manifesto deve restare leggibile;
- project grid diventa una colonna su mobile;
- immagini mantengono aspect ratio stabile;
- servizi restano scansionabili;
- CTA e link hanno tap target adeguati.

## Accessibilita'

Da mantenere o migliorare:

- un solo H1 per pagina;
- focus visibile;
- alt immagini coerenti;
- immagini decorative con alt vuoto se duplicano testo;
- contrasto sufficiente;
- contenuti leggibili senza JS;
- nessun testo sovrapposto in modo fragile.

## Performance

Attenzioni:

- immagini progetto ottimizzate;
- niente librerie nuove per layout;
- font caricati in modo controllato;
- evitare risorse esterne non necessarie;
- mantenere enqueue condizionale.

## File probabilmente coinvolti

Da confermare task per task:

- `front-page.php`
- `assets/css/design-system.css`
- `assets/css/homepage.css`
- `assets/css/sections/hero.css`
- `assets/css/sections/featured-work.css`
- eventuale `functions.php` solo se serve caricare font

File da non toccare senza task separato:

- `archive-portfolio.php`
- `single-portfolio.php`
- `page-servizi.php`
- `assets/inc/cpt-porfolio.php`
- `.vscode/sftp.json`
- media/uploads
- produzione/database

## Task breakdown proposto

### Task 1 - Design system typographic refresh

Scope:

- introdurre direzione font General Sans + Azeret Mono;
- aggiornare token tipografici;
- preparare utility meta/label;
- non cambiare layout sezioni.

### Task 2 - Hero editoriale

Scope:

- nuova struttura hero;
- copy approvato;
- titolo manifesto;
- responsive desktop/tablet/mobile.

### Task 3 - Featured work grid

Scope:

- trasformare la sezione progetti in griglia editoriale;
- usare immagini in evidenza gia' rese prioritarie;
- metadata asciutti;
- niente descrizioni lunghe in home.

### Task 4 - Servizi lista editoriale

Scope:

- sostituire griglia servizi con lista numerata;
- copy breve, credibile;
- responsive.

### Task 5 - About / metodo / contatti polish

Scope:

- alleggerire sezioni restanti;
- mantenere coerenza con nuova direzione;
- non rompere form/fallback.

### Task 6 - QA responsive/accessibilita/performance

Scope:

- verifica mobile/tablet/desktop;
- controlli focus/heading/alt;
- controllo immagini e font;
- bugfix mirati.

## Rischi

- Copiare troppo la reference invece di adattarla.
- Rendere il sito troppo "design studio" rispetto alla realta' freelance.
- Usare immagini progetto non abbastanza curate.
- Introdurre font o asset esterni senza controllo.
- Rompere mobile con titoli troppo grandi.
- Mischiare redesign, copy e bugfix in un task troppo grande.

## Criteri di accettazione

La milestone e' approvabile se:

- la homepage comunica subito chi e' Marco e cosa fa;
- il tono resta umano e credibile;
- i progetti sono visivamente piu' forti;
- il layout funziona su mobile/tablet/desktop;
- non ci sono overflow o sovrapposizioni;
- il form contatti resta funzionante;
- privacy/footer restano gestibili;
- nessun file sensibile o documento interno viene deployato;
- PM approva la direzione visiva e contenutistica.


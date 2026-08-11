# Babajaga Lab V2 — Homepage blueprint

Source of truth progettuale per art direction, information architecture e composizione responsive della homepage V2. Le regole operative restano in `AGENTS.md`; prodotto e roadmap sono in `BABAJAGA_V2.md`; il sistema motion è in `BABAJAGA_GSAP.md`.

## Stato e perimetro

- Stato: TASK R01 Architecture Reset — in human review.
- Natura: reset documentale e blueprint; nessuna implementazione runtime.
- Lingua master: italiano.
- Copy approvato: esclusivamente Hero V1.
- File runtime, Customizer, font, plugin e dipendenze modificati: nessuno.

Le indicazioni dimensionali sono ipotesi compositive da validare con concept e contenuti reali. Non sono token CSS congelati.

## Intento

Babajaga V2 presenta Marco come **web designer & developer con una visione autoriale del web**. Il lavoro deve guidare l'esperienza; l'interfaccia deve recedere.

Il sito deve risultare:

- project-led, non service-led;
- editoriale, spazioso e molto intenzionale;
- tecnicamente preciso, non costruito come un template;
- audace nella scala, sobrio negli effetti;
- originale rispetto alle reference, senza copiarne palette, proporzioni o asset.

Principio centrale:

> SPACE IS CONTENT

Lo spazio separa, orienta, crea attesa e attribuisce peso. Non è una lacuna da riempire.

## Decisioni stabili

- Positioning: `WEB DESIGNER & DEVELOPER`.
- Copy Hero V1:

  ```text
  WEB DESIGNER & DEVELOPER

  Il web è un lavoro di design, sviluppo e cura.
  Per me, anche un po’ d’arte.
  ```

- Selected Works / Project Gallery è il nucleo della homepage.
- I quattro progetti iniziali sono Total Femininity, ENPA Torino, Jolly Joker e Lucrezia Stampi.
- Niente project tag, stack, badge o descrizioni lunghe nella gallery della homepage.
- Mobile-first, progressive enhancement, accessibilità WCAG AA e breakpoint content-driven.
- Motion solo dopo la qualità e l'approvazione dello statico.
- Nessun copy, claim, testimonianza, risultato o dato inventato.

## Decisioni riaperte

- famiglia tipografica finale, pesi e strategia di caricamento;
- palette e valori HEX;
- trattamento esatto di gradienti, onde e bagliori;
- presenza e comportamento della griglia visibile;
- signature gesture della Hero;
- Blocksy header/footer oppure shell custom per la homepage;
- naming e contenuto di Practice;
- presenza di Proof e Journal;
- breakpoint CSS effettivi;
- motion choreography.

Nessuna di queste decisioni può diventare runtime o Customizer prima dell'approvazione dedicata.

## Reference e traduzione progettuale

### Reference visuale primaria

Gli screenshot del portfolio di Charlie Osborne forniti dal PM mostrano:

- grotesk/display type di scala estrema;
- campi neri molto ampi;
- griglia verticale percepibile;
- testo e metadati distribuiti con ritmo asincrono;
- transizioni atmosferiche tramite colore, sfumature e onde;
- differenze nette di densità fra capitoli;
- header e footer quasi assorbiti dalla composizione.

### TAKE / ADAPT / AVOID

| TAKE | ADAPT | AVOID |
|---|---|---|
| Gerarchia estrema, vuoto attivo, griglia, ritmo, transizioni cromatiche | Copy, palette, geometrie, progetti, proporzioni e gesto distintivo Babajaga | Nome, arancio, onde, layout, font o animazioni riprodotti 1:1 |

Reference di supporto: Afternow per la sequenza project-first e la disciplina editoriale. Le reference sono grammatica, non template.

## Direzione visuale da esplorare

### Typography

- Archivo è il candidato gratuito da provare per display, heading e body; non è approvato né installato.
- L'eventuale famiglia secondaria resta aperta e deve avere una funzione reale.
- La gerarchia dipende prima da scala, posizione, misura, wrapping e spazio.
- Display fluidi ma bounded; body stabile e leggibile; wrapping verificato in IT/EN/FR/ES.
- Instrument Sans, IBM Plex Mono, Manrope e Azeret Mono sono legacy o ipotesi superate, non vincoli V2.

### Color

- Campo scuro o quasi nero come prima direzione da testare, non come decisione già approvata.
- Contrasto alto e testo neutro leggibile.
- L'arancio è escluso come accent dominante per evitare una copia percettiva della reference.
- L'accent deve appartenere a Babajaga e funzionare insieme ai colori dei progetti.
- Gradienti, onde e glow sono materia atmosferica: pochi, grandi e controllati.
- Ruoli e valori HEX vengono estratti dal concept Hero selezionato.

### Grid

- 12 colonne desktop, 6 tablet e 4 mobile costituiscono un modello compositivo iniziale.
- Non sono breakpoint CSS obbligatori; il layout cambia quando il contenuto smette di funzionare.
- Margini e gutter sono fluidi e bounded.
- Testo, metadata e visual possono entrare su linee differenti con un ritmo simile a un sequencer: scarti calibrati, non casualità.
- Le linee possono essere percepibili nella Hero, ma non devono diventare una griglia tecnica disegnata sopra tutto il sito.
- Offset e colonne vuote sono parte della composizione.

### Signature gesture candidata

Pochi impulsi o “gocce” luminose possono percorrere alcune linee verticali della griglia.

Condizioni:

- un solo gesto distintivo, non una famiglia di effetti;
- lento, raro e con intensità contenuta;
- nessuna estetica gaming, cyberpunk o screensaver;
- nessuna informazione affidata al movimento;
- composizione statica completa in `prefers-reduced-motion`;
- prova visuale statica prima di qualunque GSAP.

La signature gesture è una candidata, non una decisione approvata.

## Metodo visual-first

Ogni macro-sezione procede con lo stesso ciclo:

1. problema progettuale e reference mirate;
2. tre concept visuali realmente differenti;
3. scelta e revisione del PM;
4. composizione desktop, tablet e mobile;
5. prototipo statico accessibile;
6. QA visuale e responsive;
7. motion dopo approvazione dello statico;
8. estrazione o aggiornamento di token e componenti dimostrati;
9. report, stop e human review.

Il primo ciclo riguarda la Hero. Il design system emerge dalle decisioni validate; non viene congelato in anticipo.

## Architettura della homepage

### Core di lancio

```text
HEADER + HERO
      ↓
SELECTED WORKS / PROJECT GALLERY
      ↓
PRACTICE
      ↓
MANIFESTO / ABOUT
      ↓
FINAL CONTACT
      ↓
MINIMAL FOOTER
```

### Moduli condizionali

- Brand Intro: preludio possibile, progettato dopo la Hero statica.
- Proof / Testimonials: solo con testimonianze reali e approvate.
- Journal / Note: solo con contenuti reali; non è un launch blocker.

### Blueprint completo

```text
[OPTIONAL PRELUDE]
Brand Intro — overlay temporaneo, mai loader

[01]
Header minimale integrato con Hero
Hero — identità, copy approvato, griglia e spazio attivo

[02]
Selected Works — quattro opere, quattro composizioni

[03]
Practice — servizi + capacità + strumenti in un capitolo editoriale

[04]
Manifesto / About — portrait + testo breve + campo vuoto

[05A OPTIONAL]
Proof — testimonianze reali

[05B OPTIONAL]
Journal / Note — indice di contenuti reali

[06]
Final Contact — gesto tipografico e azione essenziale

[07]
Minimal Footer — legal, social, lingue
```

Non appartengono alla homepage V2: services grid, capabilities grid, processo in quattro step, logo wall, statistiche decorative, testimonial inventate, percentuali, tag progetto, card seriali e descrizioni lunghe.

## Header e footer

La decisione architetturale viene presa dopo il concept Hero:

- mantenere Blocksy se permette la composizione approvata senza override fragili;
- usare una shell custom della sola homepage se è necessaria per integrare brand, navigazione e griglia;
- in caso di shell custom, riusare menu e dati WordPress esistenti;
- non hardcodare una seconda navigazione;
- mantenere temporaneamente Blocksy sulle pagine interne finché non vengono ridisegnate;
- progettare header, menu mobile, contact e footer come un sistema coerente.

## 01 — Hero design brief

### Funzione

Deve presentare identità, disciplina visuale e tono in pochi elementi. È la tesi del redesign e la prima fonte dei token V2.

### Requisiti compositivi

- H1 dominante con wrapping intenzionale, senza spezzature fragili per lingua.
- Subtitle più stretto, disallineato con controllo rispetto all'H1.
- Brand, navigazione e metadata subordinati all'identità.
- Grande campo vuoto realmente attivo.
- Griglia verticale percepibile attraverso allineamenti e, se utile, linee sottili.
- Un solo campo atmosferico o signature gesture.
- Nessuna altezza bloccata esclusivamente a `100vh`.
- Nessuna dipendenza da JavaScript per contenuto o azioni.

### Output del prossimo task

Tre concept Hero, ognuno con:

- desktop 1440 × 900;
- tablet 820 × 1180;
- mobile 393 × 852;
- razionale breve;
- ipotesi type, palette, grid e signature gesture;
- rischi responsive, accessibilità e performance;
- confronto esplicito con la reference per dimostrare cosa è stato adattato e cosa evitato.

Nessun concept deve introdurre nuovo copy pubblico.

## 02 — Selected Works / Project Gallery

La gallery è una mostra digitale, non una collezione di card.

- Total Femininity: primo impatto, scala maggiore.
- ENPA Torino: cambio di scala e composizione più raccolta.
- Jolly Joker: visual orizzontale e possibile dettaglio reale.
- Lucrezia Stampi: capitolo più calmo.
- Caption primaria: nome progetto; anno solo se utile e verificato.
- Stack, categorie, servizi e ruoli appartengono ai case study.
- Crop e aspect ratio finali dipendono dall'inventario degli asset reali.
- Immagini responsive con dimensioni intrinseche, `srcset`/`sizes` e lazy loading sotto la piega.

Desktop e mobile possono usare ordini visuali diversi solo se l'ordine DOM resta logico. L'asimmetria non deve ridurre le immagini a miniature a 320 px.

## 03 — Practice

Practice riunisce servizi, capacità e strumenti in un unico capitolo editoriale.

- Deve chiarire cosa fa Marco senza diventare un catalogo commerciale.
- Naming, tassonomia e copy restano `PM REVIEW REQUIRED`.
- Niente services card, logo, icone seriali, pill, badge, progress bar o percentuali.
- Le tecnologie entrano solo se vere e contestualizzabili.
- Node.js ed Express non sono core technology per default; il contesto AI-assisted di Jolly Joker appartiene al case study.

## 04 — Manifesto / About

Un ritratto e un testo breve formano una coppia; la maggior parte del campo può restare vuota.

- Non è una About card.
- Nome, ruolo e località entrano solo come dati reali e approvati.
- Manifesto copy: `COPY REVIEW REQUIRED`.
- Firma: solo un asset reale di Marco; nessun handwriting font o firma generata.
- Piccolo elemento curatoriale: decisione aperta; l'assenza è preferibile a una decorazione casuale.
- Su mobile ritratto e testo si impilano con distanza intenzionale.

## 05 — Moduli condizionali

### Proof / Testimonials

- Entra solo con testimonianze reali, attribuibili e approvate.
- Niente carosello automatico o mosaico di avatar per riempire spazio.
- La composizione deve preservare leggibilità, provenienza e tono umano.

### Journal / Note

- Entra solo se esistono contenuti reali sufficienti.
- È un indice editoriale, non tre card identiche.
- Naming, architettura WordPress, tassonomie e immagini restano aperti.
- Non blocca il lancio della homepage core.

## 06 — Final Contact

- Copy e azione primaria: `PM REVIEW REQUIRED`.
- Email come link semanticamente chiaro.
- GitHub e LinkedIn solo se confermati.
- Nessun contact-form card in questa fase.
- Il capitolo può riattivare colore e scala senza creare un secondo climax scollegato.

## 07 — Minimal Footer

Contenuti possibili da confermare: Babajaga, copyright, privacy, GitHub, LinkedIn, `IT / EN / FR / ES`.

Nessun mega-footer, sitemap ridondante o CTA duplicata.

## Design system e architettura tecnica

### Regola di estrazione

I token entrano nel design system soltanto quando sono dimostrati da una composizione approvata:

- colori per ruolo, non per nome visuale;
- type scale e line-height per ruolo;
- spacing per funzione;
- grid, container e misure di testo;
- timing ed easing solo dopo il motion prototype;
- componenti solo quando esiste riuso reale.

Non inventare i nomi delle variabili Blocksy. Durante l'implementazione si ispezionano il CSS generato e le opzioni reali, poi si mappano i ruoli approvati nel Customizer solo se utile. La source of truth del child theme resta coerente e priva di valori duplicati.

### Architettura proposta, non implementata

```text
front-page.php                         orchestratore
template-parts/home/hero.php          Hero
template-parts/home/projects.php      Selected Works
template-parts/home/practice.php      Practice
template-parts/home/about.php         Manifesto / About
template-parts/home/proof.php         opzionale
template-parts/home/journal.php       opzionale
template-parts/home/contact.php       Final Contact

assets/css/design-system.css          token e foundation condivisi
assets/css/homepage.css               layout e composizione homepage
assets/js/main.js                     enhancement e bootstrap
```

La scomposizione finale dipende dal codice esistente. Evitare partial senza valore, CSS duplicato, override crescenti, componenti “universali” prematuri e JavaScript necessario alla lettura.

## Responsive strategy

I viewport sono test QA, non breakpoint CSS.

| Gruppo | Viewport | Priorità |
|---|---:|---|
| Small mobile | 320 × 568 | minimo supportato, nessun overflow |
| Small mobile | 360 × 640 | ritmo e tap target |
| Small mobile | 375 × 667 | iPhone SE — critical |
| Mobile | 390 × 844, 430 × 932 | wrapping e offset |
| Tablet | 768, 820, 834 | ricomposizione reale |
| Tablet/laptop | 1024 e 1024 × 600 | critical height stress |
| Laptop | 1280 × 720, 1366 × 768 | qualità desktop comune |
| Desktop | 1440 × 900, 1536 × 864 | ritmo editoriale pieno |
| Wide | 1920 × 1080 | limiti di scala e dispersione |

Verificare inoltre 125% zoom su small laptop e 200% zoom accessibility.

Regole invarianti:

- nessun overflow orizzontale;
- nessun heading reso minuscolo per farlo entrare;
- nessun ordine DOM progettato solo per desktop;
- nessuna dipendenza da una viewport molto alta;
- target touch adeguati e focus visibile;
- `svh`/`dvh` solo con fallback e contenuto mai occultato;
- linee e gesture possono ridursi o sparire quando disturbano leggibilità o performance.

## Semantica e accessibilità

```text
body
├─ header: brand, primary navigation, language navigation
├─ main
│  ├─ hero: unico h1 + subtitle
│  ├─ selected works: heading + elenco di progetti collegati
│  ├─ practice: heading + contenuto strutturato
│  ├─ about: heading + figure + testo
│  ├─ proof: opzionale
│  ├─ journal: opzionale
│  └─ contact: heading + azione primaria
└─ footer: legal, social, language links senza duplicazioni inutili
```

- Contrasto WCAG AA verificato su ogni campo cromatico reale.
- Ordine di lettura indipendente dalla composizione CSS.
- Un unico H1 coerente e heading order corretto.
- Focus visibile e navigazione tastiera completa.
- Alt text deciso dall'intento degli asset reali.
- Reduced motion intenzionale, non semplice spegnimento casuale.
- Brand Intro eventuale non intercetta focus e non ritarda accesso alla Hero.

## Performance e motion

- Il layout statico deve essere completo senza GSAP.
- Animare preferibilmente `transform` e `opacity`.
- Nessun smooth-scroll invasivo o scroll hijacking.
- Nessun pin, scrub o parallax senza motivazione narrativa e QA dedicato.
- Timeline locali, cleanup e `gsap.matchMedia()` quando GSAP verrà autorizzato.
- Preload solo dell'asset LCP realmente necessario.
- Font limitati a pesi, assi e subset effettivamente usati.
- Nessun gradiente raster pesante se CSS o SVG producono qualità equivalente.

## Multilingua

- Italiano master; English, French e Spanish come adattamenti editoriali.
- Wrapping e misure devono tollerare espansioni reali.
- Nessun `white-space: nowrap` su copy variabile.
- Nessun hack CSS per lingua senza un problema reale documentato.
- Polylang e switcher custom restano pianificati, non autorizzati dal task corrente.

## Open decisions

- Scelta tra i tre concept Hero.
- Archivo o altra famiglia; pesi e secondary type.
- Palette e accent distintivo.
- Campo atmosferico e signature gesture.
- Intensità e presenza delle linee della griglia.
- Header/footer Blocksy oppure shell custom homepage.
- Asset e crop finali dei quattro progetti.
- Naming, tassonomia e copy di Practice.
- Ritratto, manifesto, firma ed eventuale elemento curatoriale.
- Disponibilità e approvazione di testimonianze reali.
- Disponibilità e architettura di Journal / Note.
- Copy e azione del Final Contact.
- UI lingua e politica per traduzioni mancanti.
- Breakpoint effettivi e tuning motion.

## Criteri per chiudere TASK R01

- `BABAJAGA_V2.md` e questo blueprint descrivono la stessa architettura.
- Font e palette precedenti non risultano ancora approvati.
- Header/footer, Proof e Journal sono decisioni esplicitamente aperte o condizionali.
- Il metodo visual-first e lo stop dopo ogni sezione sono documentati.
- Nessuna modifica runtime, plugin, font o Customizer è stata eseguita.
- Il prossimo task è esclusivamente Hero Concept Sprint dopo human approval.

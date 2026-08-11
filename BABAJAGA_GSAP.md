# Babajaga Lab V2 — Motion system

Source of truth per il motion design della homepage V2. La composizione statica e l'architettura dei contenuti sono in `BABAJAGA_HOMEPAGE_V2.md`; le regole operative restano in `AGENTS.md`.

## Stato e perimetro

- Stato: TASK R02 Hero motion direction — in human review.
- Natura: specifica motion, non implementazione.
- Librerie installate: nessuna.
- JavaScript runtime modificato: nessuno.
- Tuning esatto: aperto fino a prototipo e QA sui device reali.

## Philosophy

GSAP è uno strumento di art direction di prima classe per Babajaga V2. Coordina spazio, immagini, gerarchia e transizioni; non compensa un layout debole e non anima ogni elemento.

Principi:

1. La pagina statica deve essere completa, leggibile e bella.
2. Movimento e immobilità devono avere contrasto.
3. Lo scroll nativo resta il sistema di navigazione.
4. Ogni sezione ha un'intensità propria.
5. Il contenuto non attende l'animazione per esistere.
6. Reduced motion è una regia alternativa, non un semplice duration zero.
7. CSS gestisce hover, focus, hairline e transizioni semplici; GSAP gestisce sequenze e relazioni.

## Motion map

| Capitolo | Intensity | Ruolo del motion | Baseline |
|---|---:|---|---|
| Hero opening | 5/5 | costruzione dell'identità | slice di griglia asincrone, 1.6–2.2 s target |
| Hero ambience | 3/5 | profondità e respiro | campo luce lento + pochi impulsi discendenti |
| Gallery — Total Femininity | 3/5 | primo svelamento dell'opera | mask + leggerissimo settle + caption |
| Empty fields | 1/5 | lo scroll è la transizione | nessun filler |
| Gallery — ENPA | 2/5 | cambio di ritmo | reveal più quieto e diretto |
| Gallery — Jolly Joker | 3/5 | relazione main/detail | sequenza locale, solo con detail reale |
| Gallery — Lucrezia | 2/5 | chiusura raccolta | reveal breve e morbido |
| Tools / Materials | 2/5 | struttura tipografica | stagger contenuto e ridotto, se necessario |
| Manifesto | 2/5 | avvicinamento e lettura | portrait, label, firma opzionale; quasi immobile |
| Journal / Note | 2/5 | indice editoriale | principalmente CSS; GSAP solo per ingresso di sistema |
| Final contact | 4/5 | nuovo accento e uscita | grande reveal tipografico coordinato |
| Footer | 1/5 | quiet closure | CSS o nessun motion |

## Architecture

### Technical references

- [GSAP Core](https://gsap.com/docs/v3/GSAP/) per tween, context e controllo degli stati.
- [GSAP Timeline](https://gsap.com/docs/v3/GSAP/Timeline/) per label, overlap e sequenze coordinate.
- [ScrollTrigger](https://gsap.com/docs/v3/Plugins/ScrollTrigger/) per trigger, refresh, pin e scrub selettivi.
- [gsap.matchMedia](https://gsap.com/docs/v3/GSAP/gsap.matchMedia()/) per condizioni responsive, reduced motion e revert del contesto.

### Moduli proposti

```text
assets/js/v2/homepage.js
└─ movimento/
   ├─ configurazione.js
   ├─ condizioni.js
   ├─ intro-colonne.js
   ├─ ambiente-hero.js
   └─ transizione-opere.js
```

`homepage.js` è l'unico entrypoint. `condizioni.js` possiede un solo `gsap.matchMedia()`; ogni modulo riceve una radice, usa hook locali e restituisce una funzione di teardown. I moduli delle sezioni successive verranno aggiunti soltanto quando esisterà riuso reale. L'implementazione deve evitare sia un unico script monolitico sia una frammentazione prematura in file senza responsabilità.

### Contract del markup futuro

- Hook motion separati dalle classi visuali, tramite data attribute espliciti.
- Gli hook descrivono ruolo, non effetto: per esempio `data-hero`, `data-hero-scena`, `data-griglia`, `data-impulso`, `data-opera`.
- Nessun selettore fragile basato sulla posizione come `:nth-child()` per identificare un progetto.
- Stati iniziali non devono essere nascosti nel CSS globale se JavaScript può fallire.
- La classe di enhancement viene applicata solo dopo che l'ambiente è pronto a costruire la timeline.

## Timing language

I valori seguenti sono range di prototipazione, non token congelati:

| Ruolo | Range | Uso |
|---|---:|---|
| Micro response | 120–220 ms | hover/focus CSS, hairline |
| Short reveal | 350–600 ms | caption, metadata, elementi secondari |
| Primary reveal | 600–950 ms | immagine, linea hero, CTA |
| Chapter transition | 800–1200 ms | relazione fra elementi principali |
| Hero opening totale | 1.6–2.2 s | costruzione a slice e handoff alla Hero reale |
| Ambient loop | 8–18 s | campo luce lento; mai sincronizzato come screensaver |

Il ritmo deriva dalla sovrapposizione controllata, non dalla somma lineare delle durate. Le timeline usano label e position parameter; evitare delay distribuiti in callback e CSS.

### Ease roles

- Reveal principale: ease non elastica, con uscita controllata.
- Settling dell'immagine: decelerazione morbida, senza bounce.
- Slice Hero: `power3.out` o `power4.inOut`, senza bounce o elastic.
- Micro-interaction CSS: ease semplice e rapida.
- Nessun ease “signature” va congelato prima della prova visuale.

## Hero opening — colonne asincrone

### Principio approvato

La griglia visibile diventa il dispositivo di apertura. Ogni colonna rivela una porzione reale dell'intera composizione: fondo, linee, logo, wordmark `BABAJAGA LAB`, copy, impulsi e campo luce. Le slice non sono barre decorative sovrapposte.

```text
HERO REALE NELLO STATO FINALE
      ↓ progressive enhancement pronto
OVERLAY VISUALE DIVISO SULLA STESSA GRIGLIA
      ↓
SLICE DA yPercent: 100 A yPercent: 0
      ↓ partenze e durate irregolari ma prestabilite
COMPOSIZIONE PERFETTAMENTE RICOMPOSTA
      ↓ stesso frame
HERO REALE VISIBILE + OVERLAY RIMOSSO
```

### Costruzione tecnica

1. La Hero semantica è l'unica source of truth e resta nel DOM nello stato finale.
2. JavaScript misura la scena una sola volta dopo che le risorse che cambiano davvero il layout sono stabili.
3. `intro-colonne.js` genera un overlay temporaneo di 6 o 12 slice, allineate esattamente alla griglia visibile.
4. Ogni wrapper usa `overflow: hidden` e contiene una replica visuale compensata della scena completa, così testo e wordmark si ricompongono senza salti.
5. Le repliche sono `aria-hidden`, `inert`, `pointer-events: none` e non contengono ID duplicati utilizzabili.
6. Una timeline con label coordina salita e handoff; nessun delay distribuito in callback scollegate.
7. `onComplete` mostra lo stato statico già pronto, rimuove overlay, stili temporanei e `will-change`.

La duplicazione è esclusivamente visuale e vive per circa due secondi. Se profiling o stabilità rendono costosa la replica DOM, il fallback è un reveal più semplice per blocchi; non si introduce canvas o una nuova dipendenza soltanto per conservare l'effetto.

### Ritmo iniziale di prototipazione

- mobile: 6 slice;
- tablet e desktop: 12 slice;
- stato iniziale: `yPercent: 100`;
- stato finale: `yPercent: 0`;
- durata individuale: 0.9–1.4 s;
- offset di partenza: 0.05–0.18 s;
- durata complessiva: 1.6–2.2 s;
- ease candidata: `power3.out` oppure `power4.inOut`;
- ordine: array deterministico per condizione, mai `Math.random()` a ogni caricamento;
- nessuna semplice onda lineare da sinistra verso destra;
- differenze di velocità possono far superare temporaneamente una slice alle adiacenti, ma tutte terminano sullo stesso asse senza bounce.

### Failure, replay e accessibilità

- L'enhancement viene attivato soltanto dopo che l'overlay è costruito con successo.
- Se GSAP, storage o JavaScript falliscono, la Hero statica rimane visibile e l'overlay viene rimosso.
- Logo, menu, skip link e contenuti reali non attendono la timeline per essere accessibili.
- In reduced motion l'apertura viene saltata e si entra direttamente nella Hero finale.
- Accesso diretto, refresh, back/forward cache e comportamento una-volta-per-sessione verranno decisi nel prototipo; `sessionStorage` non è una dipendenza.
- Il wordmark non deve attendere indefinitamente un webfont: caricamento e fallback metrici appartengono al task statico.

## Hero motion

### Obiettivo

Conservare la Hero viva dopo l'apertura senza riempire il vuoto. Il movimento ambientale suggerisce profondità e continuità, non una galassia letterale.

### Sequenza

1. L'apertura a slice ricompone insieme wordmark, ruolo e subtitle; non serve un secondo line reveal competitivo.
2. Dopo l'handoff, due livelli CSS del campo luce si muovono molto lentamente tramite transform e opacity.
3. Pochi impulsi scendono lungo colonne prestabilite con durate e pause differenti.
4. Gli impulsi possono intensificarsi brevemente durante il passaggio a `Selected Works`, senza diventare indicatori di scroll.
5. Il loop viene sospeso quando la Hero non è visibile o il documento non è attivo.

### Limiti

- Nessun character-by-character animation o SplitText necessario.
- Nessun random stagger, starfield fitto o pioggia continua.
- Nessun blur animato pesante; la morbidezza del campo deriva da gradienti CSS già rasterizzati dal browser.
- Onde e impulsi animano principalmente transform e opacity; evitare background-position, width, height, top e left.
- `will-change` è temporaneo e limitato agli elementi attivi.
- A 320×568 e 375×667 l'ambiente può essere ridotto o fermato; leggibilità e scroll hanno priorità.

## Gallery motion

### Baseline condivisa

L'opera viene svelata, non “esibita” dall'effetto:

- maschera o clip reveal;
- scala interna molto lieve, indicativamente 1.02/1.03 verso 1;
- caption dopo che l'immagine è riconoscibile;
- nessuna informazione esclusivamente dentro uno stato animato.

La clip-path va misurata su browser e device reali; se costosa, usare overflow + transform. La scala non deve ammorbidire screenshot UI o produrre rasterizzazione visibile.

### Variazioni

| Opera | Variazione proposta | Da evitare |
|---|---|---|
| Total Femininity | reveal più ampio, direzione coerente con il visual, settle leggero | durata epica o pin iniziale che ritarda il lavoro |
| ENPA Torino | ingresso più breve, possibile reveal verticale quieto | copiare il gesto di Work 1 |
| Jolly Joker | main visual seguito dal detail con label di timeline | collage che si assembla, scrub complesso senza contenuto reale |
| Lucrezia Stampi | opacity/clip più morbido, distanza minima | accelerazione forte o parallax teatrale |

### Trigger policy

- Un trigger top-level per opera o timeline locale, non uno per ogni figlio.
- Trigger derivato dalla presenza reale dell'opera nel viewport.
- Default candidato: play una volta e lasciare lo stato finale; il comportamento esatto va validato.
- Il contenuto deve essere visibile se il trigger non si inizializza.
- Creare i trigger nell'ordine del documento e aggiornare dopo font/media che modificano il layout.

### Space as motion

I campi vuoti non hanno un'animazione propria. Attraversarli con scroll nativo è il montaggio fra le opere. Vietati particelle, numeri, ticker, linee in movimento o messaggi aggiunti per riempire il silenzio.

## Tools / Materials motion

- Intensità 2/5.
- Nomi che entrano per relazione di riga o colonna, non come badge indipendenti.
- Stagger corto e limitato; nessun marquee perpetuo.
- Hover principalmente CSS e rispettoso di pointer coarse.
- Nessuna animazione che suggerisca una graduatoria di competenza non dichiarata.

## Manifesto motion

### Sequenza

1. Portrait reveal sobrio.
2. Pausa percettiva lasciata allo scroll.
3. Wall label entra con distanza o opacity minima.
4. Firma, se asset reale e animazione approvata, conclude come gesto discreto.

### Regole

- Quasi immobile; intensity 2/5.
- Nessun parallax importante.
- Nessun pin necessario nella baseline.
- Nessuna rotazione, floating o tilt del ritratto.
- La label è completamente leggibile senza attendere una sequenza lunga.
- L'eventuale firma SVG usa un tracciato pulito; se il risultato sembra una simulazione gimmicky, resta statica.

## Journal / Note motion

- Hairline, hover e focus: CSS.
- L'ingresso della lista può essere un solo reveal di sezione.
- Le righe non devono scorrere, rincorrere il puntatore o mostrare preview obbligatorie.
- Un eventuale visual featured può seguire il focus/hover solo se resta accessibile a tastiera e non cambia layout; non è baseline.
- Date e titoli sono presenti e leggibili nello stato statico.

## Final contact motion

- Intensità 4/5: ritorno consapevole a un gesto forte.
- Reveal del claim finale `[COPY — PM REVIEW]` coordinato con email/action.
- Possibile variazione di scala o maschera, non fireworks.
- Social, privacy e switcher restano stabili e immediatamente azionabili.
- Il footer non prolunga artificialmente la timeline.

## ScrollTrigger policy

ScrollTrigger è consentito quando collega l'ingresso di un capitolo alla posizione reale nel documento. Non è il default per hover, focus o semplici transizioni.

### Consentito

- reveal delle quattro opere;
- relazioni locali main/detail;
- ingresso sobrio di manifesto o final contact;
- pin/scrub selettivo soltanto dopo prototipo, motivazione narrativa e QA.

### Non consentito

- scroll hijacking;
- smooth scroll globale obbligatorio;
- trigger su ogni heading o parola;
- pin che blocca la lettura su mobile o zoom;
- scrub usato solo per mostrare abilità tecnica;
- combinare `scrub` e logiche di replay contraddittorie sulla stessa timeline;
- marker in produzione.

### Pin matrix

| Contesto | Baseline | Eccezione possibile |
|---|---|---|
| Mobile / pointer coarse | nessun pin | nessuna al lancio salvo nuova approvazione |
| Tablet | nessun pin | relazione breve e non bloccante, dopo test |
| Desktop | nessun pin | un solo momento narrativo se il contenuto lo richiede |
| Short viewport / zoom | pin disabilitato | nessuna |
| Reduced motion | pin disabilitato | nessuna |

### Scrub matrix

- Baseline: nessuno scrub indispensabile.
- Ammissibile: una relazione lenta fra due visual solo se comprensibile anche statica.
- Vietato su testo corrente, navigation, wall label e azioni.
- Disabilitato su viewport `compatto`, `basso` e con movimento ridotto.

## matchMedia strategy

Usare un singolo `gsap.matchMedia()` condiviso. Le condizioni esatte saranno content-driven; i viewport QA non diventano automaticamente breakpoint.

Condizioni concettuali:

```text
ridotto  → prefers-reduced-motion: reduce
compatto → composizione mobile-first a 6 colonne
medio    → composizione tablet a 12 colonne
ampio    → composizione desktop a 12 colonne con exhibition spacing pieno
basso    → altezza ridotta o scenario laptop/zoom
alto     → altezza sufficiente per mostrare l'anticipo di Selected Works
```

Le condizioni possono sovrapporsi: per esempio `ampio + basso`. La regia deve risolvere questa combinazione riducendo distanza, pin e durata, non assumendo che desktop significhi sempre viewport alto.

`matchMedia` deve possedere timeline, trigger e listener creati nel proprio contesto, così il revert elimina gli effetti inline quando la condizione cambia.

## Lifecycle e cleanup

### Inizializzazione

1. Verificare presenza degli elementi richiesti.
2. Applicare lo stato enhanced solo quando la costruzione può completarsi.
3. Creare timeline e trigger in ordine top-to-bottom.
4. Coordinare font e immagini che cambiano misure.
5. Eseguire un refresh controllato dopo layout stabilizzato.

### Cleanup

- Ogni modulo restituisce una funzione di teardown.
- Timeline e ScrollTrigger locali vengono kill/revert, non lasciati orfani.
- Listener DOM, media e resize manuali vengono rimossi.
- `gsap.context()` o il context di `matchMedia` delimita le proprietà inline.
- Evitare `killAll()` indiscriminato se altre superfici WordPress usano GSAP.
- Gestire `pagehide`/navigazioni future e reinizializzazioni senza duplicati.

WordPress oggi non implica un lifecycle SPA, ma preview, editor, cache, navigation future o script reinizializzati possono esporre duplicazioni. L'architettura deve essere idempotente.

## Refresh strategy

ScrollTrigger calcola posizioni: font, immagini responsive, lazy media, menu e traduzioni possono cambiarle.

- Dimensioni intrinseche delle immagini riducono refresh e layout shift.
- Attendere soltanto le risorse che influenzano davvero il layout, senza trasformare l'intro in loader.
- Eseguire `ScrollTrigger.refresh()` dopo variazioni strutturali note.
- Evitare refresh continuo su ogni evento resize; affidarsi al lifecycle del plugin e a chiamate motivate.
- Verificare orientation change, zoom, apertura menu, cambio lingua e back/forward cache.

## Reduced motion

### Regia alternativa

| Sistema | Reduced-motion behavior |
|---|---|
| Hero opening | saltata; overlay non costruito o rimosso immediatamente |
| Hero ambience | campo luce e impulsi nello stato statico finale |
| Gallery | immagini e caption visibili; nessuna scala, clip dinamica, pin o scrub |
| Tools | lista statica; hover senza movimento significativo |
| Manifesto | portrait, label e firma statici |
| Journal | lista statica; focus/hover non spaziali |
| Final contact | stato finale leggibile, nessun grande movimento |

`prefers-reduced-motion` viene valutato all'avvio e durante la sessione tramite `matchMedia`. Il cambio di preferenza deve revertire la regia precedente senza lasciare elementi nascosti.

## Mobile choreography

Mobile non eredita semplicemente le distanze desktop.

- L'apertura usa 6 slice; può essere più corta o saltata quando performance o preferenza lo richiedono.
- Mobile alto: la Hero lascia vedere intenzionalmente l'inizio di `Selected Works`.
- Mobile basso: la Hero si estende oltre la prima piega e `Selected Works` resta sotto il viewport senza essere nascosto.
- Onde e impulsi si riducono sui device lenti o sui viewport bassi.
- Gallery: trigger anticipati abbastanza da non mostrare campi apparentemente vuoti; no waiting.
- Nessun heavy pin o parallax importante.
- Scale transforms ridotte o eliminate sugli screenshot.
- Spazio fra opere preservato, ma bounded rispetto all'altezza utile.
- Focus, tap e scroll restano nativi.
- La composizione a 320×568 e 375×667 ha priorità su effetti secondari.

## Progressive enhancement e failure states

- HTML e CSS mostrano tutti i contenuti nello stato finale.
- JavaScript aggiunge classi/stati iniziali solo dentro un contesto costruito con successo.
- Un errore GSAP non deve lasciare opacity 0, clip chiuse o overlay attivi.
- Se GSAP o ScrollTrigger non sono disponibili, la pagina continua statica.
- Nessun link o button dipende da un listener GSAP per funzionare.
- Session storage è un'ottimizzazione, non una dipendenza.

## Accessibility

- Motion non cambia l'ordine DOM o l'ordine di focus.
- Nessun contenuto viene annunciato ripetutamente durante reveal.
- `aria-hidden` non viene usato per nascondere contenuto significativo durante l'animazione.
- Focus resta visibile sopra maschere e overlay.
- Navigation, switcher e link progetto sono azionabili durante o subito dopo le timeline; preferenza: mai bloccarli.
- Nessuna informazione comunicata solo con direzione, velocità o movimento.
- Parallax e motion da interazione non sono baseline; reduced motion li elimina.
- Verifica manuale tastiera, screen reader smoke test e 200% zoom prima della release.

## Performance

### Preferenze tecniche

- Animare `transform` e `opacity` come baseline.
- Evitare proprietà di layout: `top`, `left`, `width`, `height`, margini e padding.
- Clip-path solo dopo profiling; alternativa overflow wrapper + transform.
- `will-change` temporaneo e limitato agli elementi attivi, non permanente su tutta la pagina.
- Un trigger per gruppo/timeline, non centinaia di trigger granulari.
- Batching delle letture e scritture; nessuna misura ripetuta dentro callback di scroll.
- Nessun filtro blur pesante, canvas o WebGL nella baseline.
- Plugin GSAP aggiuntivi soltanto se approvati e giustificati.

### Budget qualitativo

- L'Hero opening non ritarda il contenuto oltre il proprio gesto.
- Scroll deve restare responsivo sui device mobili supportati.
- Nessun layout shift causato da stati iniziali o refresh.
- La homepage non carica codice per page transition non ancora usato.
- Le immagini, non GSAP, saranno probabilmente il peso dominante: motion e media vanno profilati insieme.

## Testing matrix

### Viewport

- 320×568, 360×640, 375×667, 390×844, 430×932.
- 768, 834, 1024.
- 1024×600, 1280×720, 1366×768.
- 1440×900, 1536×864, 1920×1080.
- 125% browser zoom su small laptop.
- 200% accessibility zoom.

### Motion states

- first session visit;
- repeat visit nella stessa sessione;
- refresh durante/dopo Hero opening;
- JavaScript disabilitato o GSAP non disponibile;
- reduced motion già attivo e attivato durante la sessione;
- resize attraverso le condizioni matchMedia;
- orientation change;
- slow CPU / slow network;
- keyboard navigation durante Hero opening e reveal;
- back/forward cache;
- contenuti in IT, EN, FR, ES con lunghezze reali.

### Browser target per QA

- Chrome desktop/mobile.
- Firefox desktop.
- Safari mobile quando disponibile.
- Verifica specifica della clip-path; usare fallback se la resa non è stabile.

## Future page transitions

Le page transition non sono incluse automaticamente nel lancio V2.

Prerequisiti:

- homepage e case study staticamente completi;
- navigation e history robuste;
- gestione focus e titolo pagina;
- analytics/privacy non compromessi;
- deep link, back/forward e reduced motion testati;
- beneficio narrativo superiore al costo tecnico.

Decisione launch vs post-launch resta aperta. Non includere ora router, smooth scroll, Barba, Swup o dipendenze equivalenti.

## Anti-pattern

- Lo stesso reveal su ogni heading.
- Character-by-character hero circus.
- Scroll hijacking o smooth scroll obbligatorio.
- Cursor custom, magnet button o follower come firma generica.
- Parallax su ogni immagine.
- Pin lunghi su mobile o viewport bassi.
- Scrub senza relazione narrativa.
- Delay sparsi invece di timeline e label.
- Hero opening usata come loader o ripetuta a ogni pagina senza una regola approvata.
- Contenuti nascosti finché JavaScript non completa.
- Animare layout properties o lasciare `will-change` globale.
- Random stagger, bounce, elastic e overshoot incoerenti con il tono.
- Effetti hover essenziali non disponibili a tastiera/touch.
- Motion che riempie gli empty fields.
- Firma simulata o stroke animation su un asset non autentico.

## Open decisions

- Tuning esatto di duration, overlap ed ease.
- Asset PNG definitivo della matrioska, eventuale conversione SVG e strategia responsive.
- Strategia font del wordmark `BABAJAGA LAB` e prevenzione FOUT/FOIT.
- Replay dell'Hero opening: ogni caricamento, una volta per sessione o comportamento ibrido.
- Default `once` o comportamento di replay per i reveal gallery.
- Direzione specifica del reveal di ogni opera dopo verifica asset.
- Presenza del detail Jolly Joker.
- Necessità reale di qualsiasi pin o scrub desktop.
- Breakpoint e condizione `short` effettivi.
- Eventuale stroke animation della vera firma.
- Modalità di ingresso Tools / Materials con lista reale.
- Final CTA copy e relativo wrapping.
- Page transitions al lancio o post-launch.
- Plugin GSAP effettivamente necessari; nessuno è approvato/installato ora.

## Acceptance criteria prima dell'implementazione

- Hero statica implementata e approvata prima di collegare l'apertura a colonne.
- Asset reali dei quattro progetti verificati.
- Motion storyboard R02 revisionato insieme agli screen responsive del PM.
- Reduced-motion storyboard approvato.
- Nessun effetto indispensabile alla comprensione.
- Piano tecnico con file, dipendenze, versionamento, fallback e cleanup approvato.
- Prototipo verificato almeno sui viewport critici e su un device mobile reale.
- Nessuna installazione o modifica runtime implicita nell'approvazione di questo documento.

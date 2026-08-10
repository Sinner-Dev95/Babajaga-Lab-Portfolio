# Babajaga Lab V2 — Motion system

Source of truth per il motion design della homepage V2. La composizione statica e l'architettura dei contenuti sono in `BABAJAGA_HOMEPAGE_V2.md`; le regole operative restano in `AGENTS.md`.

## Stato e perimetro

- Stato: TASK 02 — in human review.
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
| Brand intro | 5/5 | identità e apertura | timeline coordinata, 1.4–1.8 s target |
| Hero | 4/5 | gerarchia e primo respiro | line reveal, timing asimmetrico, subtitle dopo H1 |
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

### Moduli concettuali

```text
motion entrypoint
├─ capability / preference detection
├─ one gsap.matchMedia context
│  ├─ shared conditions: reduce / compact / medium / wide / short
│  ├─ intro controller
│  ├─ hero controller
│  ├─ gallery controller
│  ├─ tools controller
│  ├─ manifesto controller
│  ├─ journal controller
│  └─ contact controller
└─ cleanup / refresh coordination
```

Questa è una responsabilità architetturale, non una prescrizione di file. L'implementazione deve evitare un unico script monolitico e inizializzazioni duplicate.

### Contract del markup futuro

- Hook motion separati dalle classi visuali, preferibilmente data attribute espliciti.
- Gli hook descrivono ruolo, non effetto: ad esempio intro, hero-line, artwork, caption.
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
| Brand intro totale | 1.4–1.8 s | dall'avvio alla hero disponibile |

Il ritmo deriva dalla sovrapposizione controllata, non dalla somma lineare delle durate. Le timeline usano label e position parameter; evitare delay distribuiti in callback e CSS.

### Ease roles

- Reveal principale: ease non elastica, con uscita controllata.
- Settling dell'immagine: decelerazione morbida, senza bounce.
- Curtain: accelerazione iniziale contenuta e uscita netta.
- Micro-interaction CSS: ease semplice e rapida.
- Nessun ease “signature” va congelato prima della prova visuale.

## Brand intro

### Sequenza approvata

```text
WHITE FULLSCREEN
      ↓
BABAJAGA SYMBOL REVEAL
      ↓ overlap
BABAJAGA WORDMARK REVEAL
      ↓ short hold
CURTAIN / LIFT
      ↓
HERO ALREADY UNDERNEATH
```

### Timeline concettuale

```text
intro:start
  symbol:in
  wordmark:in      overlaps symbol completion
  brand:hold       short, never a loading wait
  curtain:out
  hero:handoff     hero timeline begins before/at curtain completion
intro:complete
```

### Regole

- Target totale 1.4–1.8 secondi, da verificare su device lenti.
- Non attende immagini, font secondari, API o `window.load` se ciò produce una pausa artificiale.
- Hero già presente e semanticamente disponibile.
- Intro completa una volta per sessione, tramite `sessionStorage` o equivalente approvato.
- Accesso diretto, refresh e back/forward navigation richiedono comportamento definito e testato.
- Se storage o JavaScript falliscono, l'overlay non può restare visibile.
- L'overlay non riceve focus, non è annunciato come contenuto e non blocca lo skip link.
- In reduced motion l'intro viene saltata o ridotta a un breve cambio di opacità senza traslazione; preferenza: skip diretto alla hero.

### Rischio font

Il wordmark non deve comparire tardi perché attende un webfont. Valutare wordmark vettoriale approvato o fallback metricamente stabile; la decisione appartiene al successivo task di design/asset.

## Hero motion

### Obiettivo

Rendere percepibile la gerarchia del ruolo e poi lasciare spazio alla frase, senza “character circus”.

### Sequenza

1. Le linee dell'H1 entrano da una maschera o da un clipping controllato.
2. La seconda linea può iniziare con un offset temporale asimmetrico.
3. Il subtitle appare dopo che il ruolo è leggibile.
4. “Per me, anche un po’ d’arte.” può avere un lieve ritardo interno, senza diventare una battuta teatrale.
5. Navigation e azioni non devono restare inutilizzabili in attesa della timeline.

### Limiti

- Animare linee o blocchi, non ogni carattere.
- Nessun random stagger.
- Nessun blur pesante obbligatorio.
- Il wrapping per lingua non deve rompere gli hook; la segmentazione futura deve derivare dal markup editoriale o da SplitText solo se approvato.
- A 320×568 e 375×667 la timeline è più breve, con distanza ridotta e nessuna attesa prima dello scroll.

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
- Disabilitato su compact, short viewport e reduced motion.

## matchMedia strategy

Usare un singolo `gsap.matchMedia()` condiviso. Le condizioni esatte saranno content-driven; i viewport QA non diventano automaticamente breakpoint.

Condizioni concettuali:

```text
reduce  → prefers-reduced-motion: reduce
compact → composizione mobile / spazio limitato
medium  → composizione 6 colonne
wide    → composizione 12 colonne con exhibition spacing pieno
short   → altezza ridotta o scenario laptop/zoom
```

Le condizioni possono sovrapporsi: per esempio wide + short. La regia deve risolvere questa combinazione riducendo distanza, pin e durata, non assumendo che desktop significhi sempre viewport alto.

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
| Intro | saltata; overlay rimosso immediatamente |
| Hero | contenuto nello stato finale, al massimo breve opacity non direzionale |
| Gallery | immagini e caption visibili; nessuna scala, clip dinamica, pin o scrub |
| Tools | lista statica; hover senza movimento significativo |
| Manifesto | portrait, label e firma statici |
| Journal | lista statica; focus/hover non spaziali |
| Final contact | stato finale leggibile, nessun grande movimento |

`prefers-reduced-motion` viene valutato all'avvio e durante la sessione tramite `matchMedia`. Il cambio di preferenza deve revertire la regia precedente senza lasciare elementi nascosti.

## Mobile choreography

Mobile non eredita semplicemente le distanze desktop.

- Intro più corta o saltata quando performance/preferenza lo richiedono.
- Hero: line reveal breve, subtitle quasi immediato.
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

- L'intro non ritarda il contenuto oltre il proprio gesto.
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
- refresh durante/dopo intro;
- JavaScript disabilitato o GSAP non disponibile;
- reduced motion già attivo e attivato durante la sessione;
- resize attraverso le condizioni matchMedia;
- orientation change;
- slow CPU / slow network;
- keyboard navigation durante intro e reveal;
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
- Intro usata come loader o ripetuta a ogni pagina.
- Contenuti nascosti finché JavaScript non completa.
- Animare layout properties o lasciare `will-change` globale.
- Random stagger, bounce, elastic e overshoot incoerenti con il tono.
- Effetti hover essenziali non disponibili a tastiera/touch.
- Motion che riempie gli empty fields.
- Firma simulata o stroke animation su un asset non autentico.

## Open decisions

- Tuning esatto di duration, overlap ed ease.
- Forma e asset definitivi di simbolo e wordmark nell'intro.
- Strategia font del wordmark e prevenzione FOUT/FOIT.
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

- Hero statica approvata prima di collegare l'intro.
- Asset reali dei quattro progetti verificati.
- Motion storyboard revisionato insieme ai wireframe statici.
- Reduced-motion storyboard approvato.
- Nessun effetto indispensabile alla comprensione.
- Piano tecnico con file, dipendenze, versionamento, fallback e cleanup approvato.
- Prototipo verificato almeno sui viewport critici e su un device mobile reale.
- Nessuna installazione o modifica runtime implicita nell'approvazione di questo documento.

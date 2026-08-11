# Babajaga Lab V2

Source of truth di prodotto e design per il redesign V2. Le regole operative e di sicurezza sono in `AGENTS.md`.

## Stato

- Branch attivo: `redesign/babajaga-v2`.
- `main` resta stabile.
- TASK 00 audit: approvato.
- TASK 01 documentation reset: completed.
- TASK 02 art direction e homepage blueprint: superato dal reset corrente.
- TASK R01 Architecture Reset: completed.
- TASK DS01 Design System foundations: completed; token ancora isolati e non collegati al runtime.
- TASK R02 Hero selected direction: in human review.
- Il copy Hero V1 resta approvato. La direzione Hero, la shell header custom della homepage e il linguaggio cromatico freddo sono selezionati; font, valori finali e tuning restano aperti.

## Obiettivo e pubblico

Babajaga V2 presenta Marco come **WEB DESIGNER & DEVELOPER**, con un approccio autoriale al web in cui design e sviluppo fanno parte dello stesso lavoro. Questo e' un principio interno di positioning, non nuovo copy pubblico.

Pubblico prioritario:

1. agenzie digitali, creative agency, software house e piccoli product team;
2. recruiter e aziende per ruoli Frontend, Web e Digital Product;
3. secondariamente clienti diretti selezionati.

Il sito non deve posizionarsi principalmente come portfolio di un freelance locale che vende siti web. Questo e' un principio di prodotto, non copy pubblico.

## Reference e art direction

Reference visuale principale: screenshot del portfolio di Charlie Osborne forniti dal PM.

Reference strutturale di supporto: <https://afternow.co/>.

`REFERENCE = GRAMMATICA`, non template da riprodurre.

Da reinterpretare:

- typography di grande scala e gerarchie editoriali;
- griglia editoriale percepibile attraverso allineamenti, ritmo e campi vuoti;
- whitespace e ritmo per capitoli;
- storytelling project-first;
- composizioni asimmetriche e image scale;
- campi cromatici, sfumature e onde come transizioni atmosferiche controllate;
- micro-tipografia e informazioni funzionali solo dove realmente necessarie;
- navigazione minimale;
- motion e transizioni controllate;
- final CTA forte.

Direzione approvata: editorial, minimal, creative developer, high visual confidence, project-led.

- meno card, box, pill e decorazione UI;
- piu' typography, whitespace, visual, composizione, differenza di scala e ritmo;
- il sito deve sembrare progettato, non assemblato;
- la precisione e' la qualita' centrale: il minimalismo non giustifica una composizione generica.

### Digital exhibition

Babajaga V2 e' concepito come una piccola **DIGITAL EXHIBITION**. La metafora progettuale e':

- Hero = identita' dell'autore;
- Project Gallery = opere;
- Practice = sintesi editoriale di servizi, capacità e strumenti;
- Manifesto = autore + museum wall label;
- Proof = testimonianze reali, solo se disponibili e approvate;
- Journal / Note = ricerca e pensiero, solo se esistono contenuti reali;
- Final Contact = incontro con l'autore.

La metafora orienta gerarchia, spazio e ritmo. Non autorizza elementi museali letterali, decorazioni kitsch o UI tematica.

## Art direction stabile e decisioni riaperte

La specifica completa è in `BABAJAGA_HOMEPAGE_V2.md`.

- Typography: Archivo è il candidato gratuito da testare per display, heading e body; non è ancora approvato né installato. L'eventuale famiglia secondaria resta aperta e deve avere un ruolo reale.
- Palette: campo quasi nero, testo chiaro e luce fredda blu–viola–magenta sono la direzione selezionata; l'arancio è escluso come accent dominante. I valori HEX restano da validare nel prototipo reale.
- Colore: il campo luce inferiore è l'unico gesto atmosferico primario della Hero; immagini e sezioni successive potranno introdurre colore soltanto con una funzione compositiva.
- Grid editoriale: 6 colonne mobile-first e 12 colonne su tablet/desktop costituiscono il modello selezionato. Breakpoint e collapse restano content-driven.
- Signature gesture selezionata: pochi impulsi luminosi discendono su alcune linee della griglia mentre il campo luce si muove lentamente. Il gesto deve restare raro, sobrio e non necessario alla comprensione.
- Principio centrale: `SPACE IS CONTENT`.

Instrument Sans, IBM Plex Mono, Manrope, Azeret Mono, Warm Paper e la palette runtime corrente sono legacy o ipotesi superate, non vincoli V2. Il task corrente non autorizza installazione font, modifica del Customizer o implementazione del design system.

### Metodo visual-first

Ogni macro-sezione procede in questo ordine:

1. reference mirate e problema progettuale;
2. tre direzioni visuali chiaramente differenti;
3. selezione e revisione del PM;
4. composizione desktop, tablet e mobile;
5. prototipo statico accessibile;
6. QA visuale e responsive;
7. motion solo dopo l'approvazione dello statico;
8. estrazione o aggiornamento dei token dimostrati dal lavoro;
9. stop e human review prima della sezione successiva.

Il design system V2 emerge dalle sezioni approvate, iniziando dalla Hero. Non si congela in anticipo una palette o una tipografia prive di prova visuale.

## Architettura homepage

La specifica completa e i wireframe sono in `BABAJAGA_HOMEPAGE_V2.md`.

1. Header minimale, integrato visualmente con la Hero.
2. Hero.
3. Selected Works / Project Gallery.
4. Practice: sintesi editoriale di servizi, capacità e strumenti.
5. Manifesto / About: portrait + museum wall label + firma opzionale.
6. Proof / Testimonials, solo con testimonianze reali e approvate.
7. Journal / Note, solo con contenuti reali; non è un launch blocker.
8. Final Contact.
9. Minimal Footer.

La versione essenziale di lancio può essere: `Hero → Works → Practice → About → Contact`. Project Gallery è il nucleo della pagina. L'Hero opening a colonne è parte della regia Hero e verrà implementata soltanto dopo l'approvazione dello statico.

Non migrare nella home V2 services grid, capabilities grid, processo in quattro step, logo tech wall, statistiche decorative, testimonial inventate, percentuali, tag progetto o descrizioni lunghe. Proof e Journal entrano solo quando contenuto, funzione e qualità giustificano il loro spazio.

La homepage userà una shell header custom nel child theme per integrare matrioska, navigazione, griglia e Hero. Si riusano logo e menu WordPress esistenti: nessuna navigazione duplicata o hardcoded. Le pagine interne mantengono temporaneamente Blocksy; il footer custom resta una decisione successiva.

### Project Gallery policy

La Gallery usa immagini di dimensioni differenti, grandi campi di whitespace, asimmetria controllata e precisione Swiss. Il visual e' l'elemento principale; il titolo resta molto piccolo rispetto all'opera.

**NO PROJECT TAGS IN HOMEPAGE GALLERY.** Sotto le opere non mostrare stack, categorie, e-commerce, WordPress, development, UX, badge o pill. Il nome del progetto e' sufficiente; l'anno e' opzionale solo se migliora la composizione. Le informazioni tecniche appartengono al case study.

### Practice policy

La sezione riunisce servizi, capacità e strumenti in un unico capitolo editoriale. Deve chiarire cosa fa Marco senza diventare un catalogo commerciale, una services grid o una junior tech stack section. Typography, gerarchia, spazio e composizione precedono container e decorazioni.

Non usare logo wall, badge, pill, progress bar, percentuali, icone seriali o card identiche. La tassonomia e il naming restano `PM REVIEW REQUIRED`.

Una tecnologia puo' essere presentata come core technology personale solo quando Marco la usa e puo' discuterla con sufficiente autonomia. Node.js ed Express non sono automaticamente core technology: possono essere raccontati nel case study Jolly Joker con il contesto corretto, cioe' architettura/progettazione guidata da Marco e implementazione fortemente AI-assisted. Lista definitiva: `PM REVIEW REQUIRED`.

### Manifesto policy

**MANIFESTO IS NOT AN ABOUT SECTION.** Il concept e': portrait/autoritratto + grande campo vuoto + piccolo museum wall label o interpretive panel.

Su desktop il portrait resta relativamente contenuto, la label stretta e con line length ridotta, mentre gran parte delle 12 colonne puo' rimanere intenzionalmente inutilizzata. Un possibile asset futuro e' la vera firma di Marco digitalizzata in SVG: nessun handwriting font e nessuna firma falsa. Small illustrative element: `OPEN DECISION`. Manifesto copy: `COPY REVIEW REQUIRED`.

## Sistema progetti

Il sistema deve funzionare almeno per:

- Total Femininity;
- ENPA Torino;
- Jolly Joker;
- Lucrezia Stampi.

I progetti non devono diventare quattro card identiche. Possono variare aspect ratio, scala, composizione e relazione testo/immagine, restando dentro la stessa grammatica.

Fondazione tecnica da preservare:

- CPT `portfolio`, archive `/progetti/` e single project;
- title, excerpt, featured image e `menu_order` nativi;
- fallback funzionanti quando ACF o media dedicati mancano;
- ACF resta opzionale e non puo' diventare dipendenza senza approvazione;
- campi attualmente letti: `project_year`, `project_type`, `project_stack`, `project_summary`, `project_preview_poster`, `project_live_url`, `project_palette`, `project_focus`.

Prima del case study system verificare nel CMS contenuti, media, alt, URL e dati reali dei quattro progetti. Non inventare risultati o metadati.

## Copy policy

Il copy Hero V1 approvato è:

- `WEB DESIGNER & DEVELOPER`;
- `Il web è un lavoro di design, sviluppo e cura. Per me, anche un po’ d’arte.`

Il brand identifier `BABAJAGA LAB` è approvato come wordmark display della Hero; non costituisce un nuovo claim.

Non riscriverlo durante TASK R01 o durante il primo Hero Concept Sprint. Tutto il restante copy V2 viene sviluppato e approvato separatamente con il proprietario.

Codex non genera autonomamente:

- hero headline o slogan;
- positioning e manifesto;
- descrizioni progetto;
- copy delle sezioni non ancora approvate;
- CTA, claim o risultati.

Se il copy manca, attendere oppure usare marker tecnici inequivocabili, mai testo che possa sembrare finale.

Evitare come pattern: “esperienze digitali innovative”, “creativita' e tecnologia”, “soluzioni su misura”, “trasformare idee in realta'”, “esperienze coinvolgenti”, “digital experiences that matter”, “cutting-edge solutions” e claim vaghi non dimostrabili.

Se una frase puo' appartenere invariata a centinaia di portfolio, non e' copy Babajaga.

La precedente documentazione `COPY_APPROVATO.md` e' legacy: nessun suo testo e' automaticamente approvato per V2. Lo storico resta recuperabile da Git.

## AI positioning

L'AI e Codex fanno parte del workflow, ma non diventano gimmick, badge, headline, ruolo “AI developer” o “prompt engineer”. L'eventuale comunicazione futura dovra' mostrare AI-assisted workflow con controllo umano su architettura, design, review, qualita', ownership e decisioni. Nessun copy pubblico e' approvato.

## Motion system

La source of truth dettagliata è `BABAJAGA_GSAP.md`.

Il layout statico deve essere eccellente; GSAP è uno strumento di art direction di prima classe per intro, hero, reveal delle opere, transizioni di capitolo e storytelling scroll realmente utile. CSS resta responsabile di hover, focus, hairline e transizioni semplici. Preferire timeline coordinate a delay sparsi, `transform`/`opacity` a proprieta' di layout, `gsap.matchMedia()` per condizioni responsive/reduced-motion e cleanup esplicito.

Non usare GSAP per hover semplici, link, normali opacity transition, card standard o layout.

Vietati salvo decisione futura esplicita: scroll hijacking, smooth scroll globale invasivo, cursor gimmick, magnet button, parallax eccessivo, animazione su ogni heading e motion che ritarda lettura o azione. ScrollTrigger non e' un default: pin/scrub devono avere una motivazione narrativa, non rompere scroll nativo, zoom o mobile e richiedono QA dedicato.

Stato legacy:

- custom cursor = candidate for removal;
- USAL = legacy motion system, non vincolo architetturale V2;
- non rimuovere runtime finche' un task di codice approvato non lo prevede.

## Hero opening

La precedente intro bianca con symbol reveal e curtain è superata dalla direzione R02.

Concept selezionato:

`HERO STATICAMENTE PRESENTE → SLICE DI GRIGLIA SALGONO IN ASINCRONO → COMPOSIZIONE SI RICOMPONE → OVERLAY RIMOSSO → HERO REALE RESTA ATTIVA`

Target indicativo: 1.6–2.2 secondi. Non è un loader e non attende artificialmente immagini, API o `window.load`.

- 6 slice mobile e 12 slice tablet/desktop, allineate alla griglia visibile;
- ordine irregolare ma prestabilito, senza semplice onda sinistra-destra;
- ogni slice mostra la propria porzione reale di logo, wordmark, copy, griglia e campo luce;
- overlay esclusivamente visuale, temporaneo, `aria-hidden` e non interattivo;
- Hero statica completa senza JavaScript e nessun layout shift;
- `prefers-reduced-motion`: accesso diretto allo stato finale;
- onde e impulsi costituiscono un modulo ambientale separato dall'apertura;
- replay per sessione e tuning definitivo restano da decidere dopo il prototipo.

## Responsive

Mobile-first, content-driven. I viewport seguenti sono test QA, non breakpoint CSS.

| Gruppo | Viewport | Nota |
|---|---:|---|
| Small mobile | 320 × 568 | minimo supportato |
| Small mobile | 360 × 640 | |
| Small mobile | 375 × 667 | iPhone SE 2020 — CRITICAL |
| Small mobile | 390 × 844 | |
| Small mobile | 430 × 932 | |
| Tablet | 768 | test di larghezza |
| Tablet | 834 | test di larghezza |
| Tablet | 1024 | test di larghezza |
| Small laptop | 1024 × 600 | CRITICAL height stress test |
| Small laptop | 1280 × 720 | CRITICAL |
| Small laptop | 1366 × 768 | CRITICAL, common Windows laptop |
| Desktop | 1440 × 900 | |
| Desktop | 1536 × 864 | |
| Desktop | 1920 × 1080 | |

Verificare inoltre 125% browser zoom su small laptop e 200% zoom accessibility.

Principi obbligatori:

- nessun overflow orizzontale;
- niente heading resi minuscoli per farli entrare;
- niente composizione desktop semplicemente compressa su mobile;
- ordine di immagini e contenuti intenzionale;
- target touch appropriati;
- navigazione usabile a 320 × 568;
- hero usabile su iPhone SE;
- nessuna dipendenza da viewport height enorme;
- `svh`/`dvh` dove appropriato, con fallback;
- collapse content-driven;
- typography fluid ma bounded.

## Architettura multilingue

- Master language: italiano.
- Secondary languages: English, French, Spanish.
- Copy workflow: `IT approved → EN editorial adaptation → FR editorial adaptation → ES editorial adaptation`.
- Le versioni secondarie sono adattamenti editoriali, non traduzioni letterali automatiche.
- Infrastruttura pianificata: WordPress single-site + Polylang infrastructure layer + custom Babajaga language switcher.
- Polylang non determina il visual design frontend.
- Il design deve essere verificato con copy reale IT/EN/FR/ES.

Nessuna installazione di Polylang o altra modifica runtime e' autorizzata dal task corrente.

## Roadmap corrente

1. Git/GitHub safety — completato.
2. Documentation reset — TASK 01 — completato.
3. Architecture Reset — TASK R01 — completato.
4. Design System foundations — TASK DS01 — completato e isolato dal runtime.
5. Hero Concept Sprint + selected direction — TASK R02 — in human review.
6. Hero static foundation + shell header custom della homepage.
7. Estrazione dei primi token V2 dimostrati dalla Hero.
8. Hero opening a colonne + movimento ambientale, solo dopo approvazione dello statico.
9. Selected Works / Project Gallery.
10. Practice.
11. Manifesto / About.
12. Proof e Journal / Note, se contenuti reali e priorità ne giustificano l'inclusione.
13. Final Contact + Footer + Navigation.
14. Case Study System.
15. Multilingual integration.
16. Responsive brutal QA sulla matrice completa, 125% e 200%.
17. Accessibility + Performance + Motion QA.
18. Legacy runtime/dead-code cleanup.
19. Release candidate → review → approvazione → merge `main`.

Non iniziare una fase successiva senza chiusura e approvazione della precedente. Nessun merge o release e' implicito.

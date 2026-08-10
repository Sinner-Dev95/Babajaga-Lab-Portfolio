# Babajaga Lab V2

Source of truth di prodotto e design per il redesign V2. Le regole operative e di sicurezza sono in `AGENTS.md`.

## Stato

- Branch attivo: `redesign/babajaga-v2`.
- `main` resta stabile.
- TASK 00 audit: approvato.
- TASK 01 documentation reset: completed.
- TASK 02 art direction e homepage blueprint: in human review.
- Hero V1, font e palette V2 sono approvati; il restante copy e il design system non lo sono ancora.

## Obiettivo e pubblico

Babajaga V2 presenta Marco come **WEB DESIGNER & DEVELOPER**, con un approccio autoriale al web in cui design e sviluppo fanno parte dello stesso lavoro. Questo e' un principio interno di positioning, non nuovo copy pubblico.

Pubblico prioritario:

1. agenzie digitali, creative agency, software house e piccoli product team;
2. recruiter e aziende per ruoli Frontend, Web e Digital Product;
3. secondariamente clienti diretti selezionati.

Il sito non deve posizionarsi principalmente come portfolio di un freelance locale che vende siti web. Questo e' un principio di prodotto, non copy pubblico.

## Reference e art direction

Reference principale: <https://afternow.co/>.

`REFERENCE = GRAMMATICA`, non template da riprodurre.

Da reinterpretare:

- typography di grande scala e gerarchie editoriali;
- whitespace e ritmo per capitoli;
- storytelling project-first;
- composizioni asimmetriche e image scale;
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
- Technologies = strumenti/materiali;
- Manifesto = autore + museum wall label;
- Journal / Note = ricerca e pensiero;
- Final Contact = incontro con l'autore.

La metafora orienta gerarchia, spazio e ritmo. Non autorizza elementi museali letterali, decorazioni kitsch o UI tematica.

## Art direction approvata per blueprint

La specifica completa è in `BABAJAGA_HOMEPAGE_V2.md`.

- Primary typography: Instrument Sans per display, heading e body.
- Secondary typography: IBM Plex Mono, limitato a metadata, didascalie e informazioni tecniche/archivistiche.
- Palette: Warm Paper `#F4F2ED`, Ink `#111111`, Graphite `#343434`, Muted `#74716B`, Hairline `#D8D5CE`, White `#FFFFFF`.
- Colore portato principalmente dalle opere, senza accent globale aggressivo.
- Grid editoriale: 12 colonne desktop, 6 tablet, 4 mobile, con offset, asimmetria e full-bleed controllato.
- Principio centrale: `SPACE IS CONTENT`.

Manrope, Azeret Mono e la palette runtime corrente sono legacy, non vincoli V2. L'approvazione della direzione non autorizza installazione font o implementazione del design system.

## Architettura homepage

La specifica completa e i wireframe sono in `BABAJAGA_HOMEPAGE_V2.md`.

1. Brand intro.
2. Hero.
3. Project Gallery.
4. Technologies / Tools.
5. Manifesto: portrait + museum wall label + firma opzionale.
6. Journal / Note.
7. Final Contact.
8. Minimal Footer.

Project Gallery è il nucleo della pagina. Non migrare nella home V2 services grid, capabilities grid, processo in quattro step, logo tech wall, statistiche, testimonial, percentuali, tag progetto o descrizioni lunghe.

### Project Gallery policy

La Gallery usa immagini di dimensioni differenti, grandi campi di whitespace, asimmetria controllata e precisione Swiss. Il visual e' l'elemento principale; il titolo resta molto piccolo rispetto all'opera.

**NO PROJECT TAGS IN HOMEPAGE GALLERY.** Sotto le opere non mostrare stack, categorie, e-commerce, WordPress, development, UX, badge o pill. Il nome del progetto e' sufficiente; l'anno e' opzionale solo se migliora la composizione. Le informazioni tecniche appartengono al case study.

### Technologies / Tools policy

La sezione e' trattata come **TOOLS / MATERIALS**, attraverso typography, spazio e composizione Swiss/editorial. Non deve diventare logo wall, badge, pill, progress bar, percentuali o una junior tech stack section.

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

Il solo copy V1 approvato è:

- `WEB DESIGNER & DEVELOPER`;
- `Il web è un lavoro di design, sviluppo e cura. Per me, anche un po’ d’arte.`

Non riscriverlo durante TASK 02. Tutto il restante copy V2 viene sviluppato e approvato separatamente con il proprietario.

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

## Brand intro

Concept approvato:

`WHITE FULLSCREEN → Babajaga symbol → symbol reveal → BABAJAGA wordmark reveal → short hold → white curtain lift → hero reveal`

Target indicativo: 1.4–1.8 secondi. Non e' un loader e non deve attendere artificialmente il caricamento.

- progettarla insieme alla hero;
- implementarla solo dopo che la hero statica e' perfetta;
- prima visita/sessione, senza replay completo page-to-page;
- `sessionStorage` o equivalente;
- progressive enhancement e contenuto visibile senza dipendenza dal JS;
- nessun layout shift;
- alternativa reduced-motion intenzionale;
- graceful failure.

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

Nessuna installazione di Polylang o altra modifica runtime e' autorizzata da TASK 02.

## Roadmap approvata

1. Git/GitHub safety — completato.
2. Documentation reset — TASK 01 — completato.
3. Art Direction + Homepage Blueprint + Motion System — TASK 02 — in human review.
4. Copy Workshop: Technologies microcopy se necessaria, Manifesto, Journal naming/microcopy, Final Contact e navigation.
5. Design System V2.
6. Brand Intro + Hero static foundation.
7. Hero GSAP choreography.
8. Project Gallery.
9. Technologies / Tools.
10. Manifesto.
11. Journal / Note.
12. Final Contact + Footer + Navigation.
13. Case Study System.
14. Multilingual integration.
15. Responsive brutal QA sulla matrice completa, 125% e 200%.
16. Accessibility + Performance + Motion QA.
17. Legacy runtime/dead-code cleanup.
18. Release candidate → review → approvazione → merge `main`.

Non iniziare una fase successiva senza chiusura e approvazione della precedente. Nessun merge o release e' implicito.

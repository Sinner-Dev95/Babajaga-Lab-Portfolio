# Babajaga Lab V2

Source of truth di prodotto e design per il redesign V2. Le regole operative e di sicurezza sono in `AGENTS.md`.

## Stato

- Branch attivo: `redesign/babajaga-v2`.
- `main` resta stabile.
- TASK 00 audit: approvato.
- TASK 01 documentation reset: completed.
- Nessun nuovo copy, font, palette o design system e' ancora approvato.

## Obiettivo e pubblico

Babajaga V2 presenta Marco come developer con forte sensibilita' design/product, capace di progettare e costruire prodotti digitali reali.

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
- micro-label e metadata funzionali;
- navigazione minimale;
- motion e transizioni controllate;
- final CTA forte.

Direzione approvata: editorial, minimal, creative developer, high visual confidence, project-led.

- meno card, box, pill e decorazione UI;
- piu' typography, whitespace, visual, composizione, differenza di scala e ritmo;
- il sito deve sembrare progettato, non assemblato;
- la precisione e' la qualita' centrale: il minimalismo non giustifica una composizione generica.

## Art direction da decidere

Palette, typography, grid, spacing e image system costituiscono un'unica decisione di art direction e vanno approvati insieme prima dell'implementazione del design system.

Direzione cromatica corrente, non palette definitiva:

- white / off-white;
- black / ink;
- graphite / neutral;
- colore portato soprattutto dai singoli progetti.

Non fissare HEX finche' non approvati. La palette attuale del sito non e' autorita' V2.

Requisiti typography, senza font approvati:

- display role forte e riconoscibile;
- body role estremamente leggibile;
- forte differenza di scala;
- gerarchie editoriali e wrapping intenzionale;
- fluid typography bounded;
- performance web adeguata.

Manrope e Azeret Mono sono legacy, non vincoli.

## Architettura homepage

Direzione di lavoro approvata, raffinabile prima dell'implementazione:

1. Brand intro
2. Hero
3. Selected Work
4. Personal / positioning statement
5. More Work / archive entry
6. Capabilities
7. Process / How I Work
8. About Marco
9. Final CTA

Selected Work deve essere il nucleo della pagina. La sezione servizi attuale e la tech stack non migrano nella home V2 nella forma corrente.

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

Il copy V2 viene sviluppato e approvato separatamente con il proprietario, prima della homepage architecture definitiva.

Codex non genera autonomamente:

- hero headline o slogan;
- positioning e about;
- descrizioni progetto;
- capabilities e process copy;
- CTA, claim o risultati.

Se il copy manca, attendere oppure usare marker tecnici inequivocabili, mai testo che possa sembrare finale.

Evitare come pattern: “esperienze digitali innovative”, “creativita' e tecnologia”, “soluzioni su misura”, “trasformare idee in realta'”, “esperienze coinvolgenti”, “digital experiences that matter”, “cutting-edge solutions” e claim vaghi non dimostrabili.

Se una frase puo' appartenere invariata a centinaia di portfolio, non e' copy Babajaga.

La precedente documentazione `COPY_APPROVATO.md` e' legacy: nessun suo testo e' automaticamente approvato per V2. Lo storico resta recuperabile da Git.

## AI positioning

L'AI e Codex fanno parte del workflow, ma non diventano gimmick, badge, headline, ruolo “AI developer” o “prompt engineer”. L'eventuale comunicazione futura dovra' mostrare AI-assisted workflow con controllo umano su architettura, design, review, qualita', ownership e decisioni. Nessun copy pubblico e' approvato.

## Motion system

Ordine decisionale:

1. layout e design;
2. CSS;
3. GSAP solo quando CSS non raggiunge qualita' equivalente.

GSAP puo' essere valutato per brand intro, image reveal sofisticati, transizioni Selected Work e storytelling scroll realmente utile. Preferire timeline coordinate a delay sparsi, `transform`/`opacity` a proprieta' di layout, `gsap.matchMedia()` per condizioni responsive/reduced-motion e cleanup esplicito.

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

## Roadmap approvata

1. Git/GitHub safety — completato.
2. Documentation triage e V2 source of truth — TASK 01 — completato.
3. Art direction V2: reference, font, palette, grid, spacing, image system e motion principles.
4. Copy workshop con il proprietario: hero, positioning, project labels, capabilities, process, about e CTA.
5. Homepage architecture definitiva con copy reale.
6. Design system V2.
7. Hero + Selected Work.
8. Brand intro GSAP collegata alla hero.
9. Resto homepage.
10. Case study system.
11. Navigation + footer.
12. Responsive brutal QA sulla matrice completa, 125% e 200%.
13. A11y + performance + motion QA.
14. Pulizia definitiva di dead code/runtime legacy residuo.
15. Release candidate → review → approvazione → merge `main`.

Non iniziare una fase successiva senza chiusura e approvazione della precedente. Nessun merge o release e' implicito.

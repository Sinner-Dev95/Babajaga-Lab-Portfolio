# Babajaga Lab V2 — Homepage blueprint

Source of truth progettuale per art direction, information architecture e composizione responsive della homepage V2. Le regole operative restano in `AGENTS.md`; il sistema motion è definito in `BABAJAGA_GSAP.md`.

## Stato e perimetro

- Stato: TASK 02 — in human review.
- Natura: specifica di design, non implementazione.
- Lingua master: italiano.
- Copy approvato: esclusivamente hero V1.
- Runtime modificato da questa specifica: nessuno.
- Asset, font e plugin installati da questa specifica: nessuno.

Le indicazioni dimensionali sono direzioni da validare con i contenuti e gli asset reali. Non sono token CSS congelati.

## Intento

Babajaga V2 presenta Marco come **web designer & developer con una visione autoriale del web**. L'autorialità deve emergere da proporzioni, spazio, immagini, tipografia, movimento e cura; non da dichiarazioni ripetute o decorazioni “artistiche”.

Il modello percettivo è una mostra digitale: il lavoro è l'opera, l'interfaccia è la parete, il testo è apparato curatoriale. La pagina deve poter essere quasi monocromatica e lasciare che il colore arrivi dai progetti.

Principio centrale:

> SPACE IS CONTENT

Lo spazio separa, orienta, crea attesa e attribuisce peso. Non è una lacuna da riempire.

## Fondazioni approvate

### Typography

- **Instrument Sans**: display, heading e body principale.
- **IBM Plex Mono**: metadata, didascalie ridotte, dati tecnici o archivistici quando necessari.
- Il mono è un accento funzionale, non una scorciatoia per sembrare “Swiss”.
- La gerarchia deve dipendere prima da scala, posizione, misura e spazio; il cambio di font è secondario.
- Display fluidi ma bounded; body stabile e leggibile; wrapping progettato su più lingue.

Le famiglie sono approvate, ma file, pesi effettivi, subset e strategia di caricamento verranno decisi prima dell'implementazione. Instrument Sans supporta assi variabili di peso, larghezza e corsivo; la selezione dovrà restare contenuta. IBM Plex Mono va limitato ai ruoli realmente monospace.

### Palette

| Ruolo | Valore | Uso previsto |
|---|---|---|
| Warm Paper | `#F4F2ED` | parete principale, grandi campi |
| Ink | `#111111` | testo primario e segni forti |
| Graphite | `#343434` | testo secondario ad alto contrasto |
| Muted | `#74716B` | metadata non essenziali, previa verifica contrasto |
| Hairline | `#D8D5CE` | separatori realmente strutturali |
| White | `#FFFFFF` | intro e pause luminose selettive |

Non esiste un accent globale. Total Femininity, ENPA Torino, Jolly Joker e Lucrezia Stampi portano il colore attraverso i propri visual. Hairline e Muted non vanno usati su testo piccolo senza verifica WCAG.

### Grid

- Desktop: 12 colonne.
- Tablet: 6 colonne concettuali.
- Mobile: 4 colonne.
- Gutter e margini laterali fluidi e bounded.
- Più contenitori sono ammessi: griglia editoriale, misura stretta per il testo, visual controllati full-bleed.
- Offset e spazi non occupati sono parte della composizione.
- La griglia non viene disegnata nell'interfaccia e non genera numerazioni decorative.

## Metodo di ricerca

La ricerca ha privilegiato fonti ufficiali o istituzionali e problemi progettuali concreti. Afternow è stato analizzato come struttura editoriale pubblica; le fonti museali chiariscono rapporto fra opera e apparato; le fonti GSAP e W3C fissano limiti tecnici e di accessibilità.

Limite della sessione: il browser visuale integrato non era disponibile. Le conclusioni derivano da pagine e documenti ufficiali ispezionabili, non da un confronto pixel-by-pixel o da osservazioni visive non verificabili. La validazione visuale dal vivo resta obbligatoria prima del design system.

## Reference matrix

| Source | Principle osservato | Perché funziona | TAKE | ADAPT | AVOID | Possibile applicazione Babajaga |
|---|---|---|---|---|---|---|
| [Afternow](https://afternow.co/) | Gerarchia tipografica ampia, sequenza project-first, capitoli separati da spazio, CTA finale | Il lavoro domina e la pagina ha ritmo senza dipendere da card | Differenza di scala, navigazione minima, sequenza dei progetti | Tradurre il ritmo nei quattro lavori e nel tono Babajaga | Layout, font, copy o animazioni replicati 1:1 | Hero essenziale, galleria come corpo centrale, chiusura forte |
| [Cooper Hewitt — A Harmony of Contrasts](https://www.cooperhewitt.org/2018/08/05/aharmonyofcontrasts/) | Griglia, asimmetria, sans serif e contrasto producono ordine dinamico | La composizione resta leggibile senza diventare simmetrica | Disciplina invisibile e contrasti di scala | Griglia 12/6/4 con offset calibrati | Numeri, mono e linee come costume “Swiss” | Allineamenti fra hero, visual, caption e wall label |
| [V&A — Gallery Text Writing Guide](https://media.vam.ac.uk/media/documents/gallery_text_writing_guide_updated.pdf) | Gerarchie testuali brevi e flessibili tengono l'attenzione sull'oggetto | Riduce competizione fra opera e spiegazione | Testo conciso, misura stretta, livelli chiari | Applicare il principio, non limiti editoriali rigidi, a caption e manifesto | Pannelli lunghi o apparati ridondanti | Nome progetto sotto l'opera; wall label breve e leggibile |
| [National Portrait Gallery — Writing Label Text](https://npg.si.edu/sites/default/files/classroom-resources/files/learn_writing_label_text_for_a_museum_portrait.pdf) | Una label identifica soggetto, contesto e dati essenziali con uno scopo preciso | Ogni informazione ha una funzione e resta specifica all'opera | Ordine informativo e voce sintetica | Tradurre nome, ruolo, luogo e manifesto nel contesto personale | Imitare letteralmente formule o tono istituzionale | Manifesto come label accanto al ritratto, non “About card” |
| [Walker Art Center — Wide White Space](https://www.walkerart.org/reader/the-way-beyond-art-wide-white-space-catalogue/) | Pubblicazione, grafica ed exhibition-making sono parti dello stesso sistema | Supporto e contenuto si rafforzano senza confondersi | Continuità fra catalogue thinking e spazio digitale | Usare lo scroll come sequenza, non simulare pagine stampate | Finto libro, page curl, texture cartacea decorativa | Alternanza di tavole dense e campi quasi vuoti |
| [Walker Art Center — Question the Wall Itself](https://www.walkerart.org/reader/on-designing-question-the-wall-itself/) | Identità derivata dal contenuto, griglia coerente, un motivo controllato | Consente autonomia alle opere mantenendo unità | Sistema comune con composizioni diverse | Un solo gesto curatoriale ricorrente, se utile | Cornici o motivi complessi applicati a tutto | Quattro opere differenti tenute insieme da caption e griglia |
| [GSAP — Timeline](https://gsap.com/docs/v3/GSAP/Timeline/) e [matchMedia](https://gsap.com/docs/v3/GSAP/gsap.matchMedia()/) | Timeline coordinate, condizioni responsive e cleanup automatico | La regia resta leggibile e adattabile | Sequenze con label e un contesto media condiviso | Intensità diverse per sezione e device | Catene di delay, animazioni identiche, JS sparso | Intro coordinata; gallery timeline locali; reduced motion esplicito |
| [W3C — Reflow](https://www.w3.org/WAI/WCAG21/Understanding/reflow) e [Animation from Interactions](https://www.w3.org/WAI/WCAG22/Understanding/animation-from-interactions) | Reflow a 320 CSS px e alternativa alle animazioni non essenziali | Preserva lettura, controllo e comfort | Composizione che rifluisce e motion disattivabile | Mantenere personalità con ritmo statico e gerarchia | Pin/fixed che occultano contenuto, parallax necessario | Mobile nativo; intro saltata; nessuna informazione affidata al moto |
| [Polylang — Language switcher](https://polylang.pro/documentation/support/guides/the-language-switcher/) | Lo switcher collega traduzioni disponibili e gestisce contenuti mancanti | La lingua è architettura dei contenuti, non solo UI | Stato lingua comprensibile e link reali | Switcher Babajaga testuale, separato dal plugin visuale standard | Bandiere come unica etichetta o fallback sorprendente | `IT / EN / FR / ES`, con politica esplicita per traduzioni mancanti |

## Principi estratti

1. **Precisione invisibile.** La griglia organizza senza diventare grafica decorativa.
2. **Opera prima dell'apparato.** Visual e nome progetto precedono tassonomie, stack e spiegazioni.
3. **Contrasto, non uniformità.** Scala, densità e immobilità cambiano fra capitoli.
4. **Misura intenzionale.** Il testo non si allarga perché esiste spazio disponibile.
5. **Una grammatica, quattro opere.** Caption, margini e ritmo uniscono; dimensione e posizione differenziano.
6. **Il muro è attivo.** Warm Paper e White possono occupare grandi porzioni senza elementi aggiunti.
7. **Motion come montaggio.** Rivela relazioni e passaggi; non conferisce valore a un layout debole.
8. **Mobile ricomposto.** Ordine e distanze vengono ridisegnati, non compressi.
9. **Contenuto reale prima del crop.** I rapporti finali dipendono dagli asset verificati.
10. **Sistema multilingue dalla base.** Misure e wrapping tollerano espansioni senza hack per lingua.

## Architettura della homepage

```text
01 BRAND INTRO           overlay temporaneo; hero già presente sotto
        ↓ curtain lift
02 HERO                  identità + subtitle approvata
        ↓ active space
03 PROJECT GALLERY       quattro opere, quattro ritmi
        ↓ chapter pause
04 TOOLS / MATERIALS     competenze come materia, non badge
        ↓ long transition
05 MANIFESTO             portrait + museum wall label + firma opzionale
        ↓ quiet space
06 JOURNAL / NOTE        indice editoriale, non card grid
        ↓ renewed energy
07 FINAL CONTACT         gesto tipografico + azioni essenziali
        ↓ short closure
08 MINIMAL FOOTER        dati legali, social, lingue
```

Non appartengono alla homepage V2: services grid, capabilities grid, processo in quattro step, logo wall, statistiche, testimonial inventate, percentuali, tag progetto e descrizioni lunghe.

## Full-page ASCII map — desktop

```text
┌──────────────────────────────────────────────────────────────────────┐
│ 01 INTRO — WHITE FIELD                                               │
│                         [ BABAJAGA SYMBOL ]                          │
│                         [ BABAJAGA         ]                         │
└──────────────────────────────────────────────────────────────────────┘
                              curtain ↑
┌──────────────────────────────────────────────────────────────────────┐
│ 02 HERO                                      nav / language          │
│                                                                      │
│ WEB DESIGNER                                                         │
│       & DEVELOPER                                                    │
│                                                                      │
│                         Il web è un lavoro di design, sviluppo       │
│                         e cura. Per me, anche un po’ d’arte.         │
└──────────────────────────────────────────────────────────────────────┘
                         ACTIVE EMPTY FIELD

              ┌───────────────────────────────────────────────┐
              │ 03.1 TOTAL FEMININITY                         │ 8–10 col
              │              LARGE VISUAL                     │
              └───────────────────────────────────────────────┘
              Total Femininity                       [year?]

                         LARGE SILENT FIELD

┌──────────────────────────┐
│ 03.2 ENPA TORINO         │                                      4–6 col
│       PORTRAIT           │
│                          │
└──────────────────────────┘
ENPA Torino

                                      ┌───────────────────────────────┐
                                      │ 03.3 JOLLY JOKER              │ 7–9 col
                                      │        WIDE VISUAL            │
                                      └───────────────────────────────┘
                                               [optional true detail]
                                      Jolly Joker

                  QUIET / LONG FIELD

                 ┌────────────────────────────┐
                 │ 03.4 LUCREZIA STAMPI      │                    4–6 col
                 │      CALMER VISUAL         │
                 └────────────────────────────┘
                 Lucrezia Stampi

┌──────────────────────────────────────────────────────────────────────┐
│ 04 TOOLS / MATERIALS                                                 │
│                                                                      │
│ [APPROVED TECHNOLOGY]          [APPROVED TECHNOLOGY]                 │
│                 [APPROVED TECHNOLOGY]          [APPROVED TOOL]       │
│                           final list — PM review                     │
└──────────────────────────────────────────────────────────────────────┘

                              LONG WALL

┌──────────────────────────────────────────────────────────────────────┐
│ 05 MANIFESTO                                                         │
│                                                                      │
│      ┌─────────────────────────┐        Marco Marraro                 │
│      │                         │        Web Designer & Developer      │
│      │        PORTRAIT         │        Torino, Italia               │
│      │                         │                                     │
│      │                         │        [COPY — PM REVIEW]            │
│      └─────────────────────────┘        [curatorial element TBD]      │
│                                         [real signature asset TBD]   │
│                                                                      │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│ 06 JOURNAL / NOTE                                      [year/filter?]│
│ [TITLE — PM REVIEW]                                      [date]      │
│ ──────────────────────────────────────────────────────────────────── │
│ [TITLE — PM REVIEW]                                      [date]      │
│ ──────────────────────────────────────────────────────────────────── │
│ [TITLE — PM REVIEW]                                      [date]      │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│ 07 FINAL CONTACT                                                     │
│ [COPY — PM REVIEW]                                                   │
│                                      [email/action]                  │
│                                      GitHub / LinkedIn               │
└──────────────────────────────────────────────────────────────────────┘
┌──────────────────────────────────────────────────────────────────────┐
│ 08 BABAJAGA   © / privacy           IT / EN / FR / ES                │
└──────────────────────────────────────────────────────────────────────┘
```

## Grid e misure compositive

### Desktop — 12 colonne

- Margine esterno: fluido, abbastanza ampio da creare una parete ma non tale da ridurre eccessivamente i visual sui laptop.
- Gutter: regolare; gli scarti derivano dagli offset, non da gutter casuali.
- Testo corrente: misura indicativa 4–6 colonne; wall label 2.5–3 colonne percettive.
- Visual: da 4 colonne a 10 colonne; full-bleed solo se l'asset e il capitolo lo motivano.
- Nessun `max-width` unico per hero, gallery, label e footer.

### Tablet — 6 colonne

- Mantiene asimmetria, ma riduce offset che producono colonne troppo strette.
- Visual primari: 5–6 colonne; secondari: 3–4 colonne.
- Wall label: 3 colonne solo quando la misura resta leggibile; altrimenti 4–5.
- Tools può alternare righe da due elementi a elementi singoli, senza diventare una griglia di badge.

### Mobile — 4 colonne

- Un'opera può occupare 3 o 4 colonne; l'offset massimo non deve sacrificare comprensione o tap target.
- Caption allineata al visual, mai dispersa sul bordo opposto.
- La differenza di scala deriva anche da rapporti e spazi, non solo dalla larghezza.
- Nessun testo affiancato al portrait nel manifesto.

## Spacing system

Lo spacing va definito per ruolo, non con un unico gap globale. Scala concettuale fluid/bounded da trasformare in token nel Design System V2:

| Ruolo | Range percettivo | Uso |
|---|---|---|
| Micro | 0.5–0.75× body line | label, titolo–anno, dettagli |
| Compact | 1–1.5× body line | blocchi interni e link |
| Component | 2–3× body line | visual–caption, righe journal |
| Section | 4–7× body line | intro e chiusura di un capitolo |
| Chapter | 8–14× body line | transizione fra sistemi differenti |
| Exhibition | 12–22× body line | campo silenzioso fra opere su viewport ampi |

Questi intervalli sono relazioni, non pixel finali. Su 1440–1920 il livello Exhibition deve essere chiaramente percepibile; su mobile viene compresso, mai azzerato. Su 1024×600 e zoom 125% l'altezza non può essere usata come moltiplicatore incontrollato.

## Visual hierarchy

1. Hero role.
2. Immagini dei progetti.
3. Nome dei progetti.
4. Gesto tipografico Tools / Materials.
5. Ritratto e wall label come coppia.
6. Titoli Journal.
7. Final contact.
8. Metadata e footer.

Il nome di sezione non deve automaticamente essere grande. In Gallery e Manifesto può essere un orientamento discreto o un testo accessibile non dominante. I separatori appaiono solo quando chiariscono una lista o un confine operativo.

## 01 — Brand intro

### Funzione

Stabilire identità e tono prima della hero, senza comportarsi da loader.

### Composizione statica

- Overlay White a copertura del viewport.
- Simbolo e wordmark centrati come relazione unica, non come due loghi indipendenti.
- Nessun contatore, percentuale, messaggio di caricamento o decorazione.
- Hero già renderizzata sotto e accessibile nel DOM.

La regia, la frequenza di sessione e il fallback sono definiti in `BABAJAGA_GSAP.md`.

## 02 — Hero

### Copy approvato

```text
WEB DESIGNER & DEVELOPER

Il web è un lavoro di design, sviluppo e cura.
Per me, anche un po’ d’arte.
```

Non proporre varianti durante TASK 02.

### Desktop

- H1 dominante su più righe intenzionali, senza obbligare una rottura fragile per lingua.
- Subtitle più stretto e decentrato, in relazione a una linea della griglia.
- Navigation e switcher non competono con il ruolo.
- Altezza generosa, ma non bloccata a `100vh`; la hero deve funzionare a 1024×600.

### Tablet

- H1 può occupare tutte le 6 colonne; subtitle 3–4 colonne.
- Ridurre il vuoto verticale prima di ridurre drasticamente la dimensione tipografica.

### Mobile

```text
┌──────────────────────────┐
│ brand        menu / lang │
│                          │
│ WEB DESIGNER             │
│ & DEVELOPER              │
│                          │
│ Il web è un lavoro di    │
│ design, sviluppo e cura. │
│ Per me, anche un po’     │
│ d’arte.                  │
│                          │
└──────────────────────────┘
```

- Nessuna parola tagliata o heading minuscolo per evitare wrapping.
- Contenuto e prima azione visibili senza dipendere da una viewport alta.
- Verifica specifica a 320×568 e 375×667.

## 03 — Project gallery

### Modello

La galleria è una mostra digitale, non una collezione di card. Ogni progetto è semanticamente un elemento collegato al relativo case study, ma la superficie visiva non espone container, badge o descrizioni ripetute.

Caption standard:

```text
Nome progetto                  [anno opzionale]
```

L'anno entra soltanto se migliora orientamento e composizione. Categorie, tecnologie, servizi e ruoli restano nei case study.

### Composizione per progetto

| Progetto | Desktop | Tablet | Mobile | Ritmo |
|---|---|---|---|---|
| Total Femininity | 8–10 colonne, landscape 4:3 o cinematic | 5–6 colonne | 4 colonne | primo impatto, più grande |
| ENPA Torino | 4–6 colonne, verticale 4:5, offset | 3–4 colonne | 3–4 colonne | cambio di scala, molto spazio |
| Jolly Joker | 7–9 colonne, orizzontale; un detail reale opzionale | 5–6 colonne | 4 colonne; detail sotto solo se utile | energia media, relazione main/detail |
| Lucrezia Stampi | 4–6 colonne, visual raccolto | 3–4 colonne | 3–4 colonne | capitolo calmo e caldo |

### Regole delle immagini

- Rapporti primari: 4:3, 4:5, 16:9; 3:4 occasionale.
- Nessun crop definitivo prima dell'inventario degli asset reali.
- Gli screenshot UI devono conservare informazioni importanti e non diventare texture.
- Dichiarare dimensioni intrinseche; usare `srcset`/`sizes`; lazy-load sotto la piega.
- Alt text deciso dall'intento: informativo se il visual comunica contenuto, vuoto solo se davvero ridondante.
- Full-bleed raro e motivato dal materiale, non usato per “variare”.
- Nessun collage dashboard generico; il detail di Jolly Joker deve mostrare un aspetto preciso.

### Mobile composition

```text
┌──────────────────────────┐
│ [TOTAL FEMININITY       ]│
│ [4:3 / source-led       ]│
└──────────────────────────┘
Total Femininity

        quiet field

  ┌─────────────────────┐
  │ [ENPA 4:5]          │
  │                     │
  └─────────────────────┘
  ENPA Torino

        active field

┌──────────────────────────┐
│ [JOLLY JOKER WIDE       ]│
└──────────────────────────┘
Jolly Joker

       longer quiet field

┌───────────────────────┐
│ [LUCREZIA]            │
└───────────────────────┘
Lucrezia Stampi
```

Asimmetria sì, ma non a costo di immagini inutilmente piccole a 320 px.

## 04 — Technologies / Tools / Materials

### Concetto

Le tecnologie sono materiali di lavoro, non livelli di abilità. La sezione mostra pochi nomi approvati con composizione tipografica, allineamenti e vuoto.

### Direzione

- Titolo di sistema provvisorio: `[COPY — PM REVIEW]`.
- Lista definitiva: `[CONTENT — PM REVIEW]`.
- Nomi in Instrument Sans, con eventuali metadata in IBM Plex Mono solo se aggiungono significato.
- Gerarchia possibile per frequenza o ruolo, mai per percentuale.
- Niente logo, icone, pill, progress bar, badge o marquee infinito.
- Niente descrizioni di competenza non approvate.

Node.js ed Express non sono core technology della homepage per default. Possono comparire nel case study Jolly Joker con il contesto corretto: implementazione fortemente AI-assisted e ruolo di Marco centrato su architettura e progettazione del sistema.

### Possibile struttura

```text
TOOLS / MATERIALS [naming — PM review]

[CORE APPROVED]                         [CORE APPROVED]
                  [CORE APPROVED]
[TOOL APPROVED]                         [TOOL APPROVED]

[optional concise system note — PM review]
```

La variazione di posizione deve riflettere una tassonomia reale, non casualità grafica.

## 05 — Manifesto / museum wall label

### Modello

Un ritratto viene trattato come opera. Un testo breve e stretto gli sta accanto come apparato interpretativo. La maggior parte del campo resta parete.

### Gerarchia della label

1. Marco Marraro.
2. Web Designer & Developer.
3. Torino, Italia, se confermato come dato da esporre.
4. `[COPY — PM REVIEW]`.
5. Piccolo elemento curatoriale, da decidere.
6. Vera firma di Marco, asset da fornire.

La ricerca museale suggerisce una label concisa, specifica all'opera, con livelli informativi chiari. Babajaga ne adotta la logica, non il tono burocratico, la formula o un word count rigido.

### Desktop

- Ritratto: 4–5 colonne.
- Label: circa 2.5–3 colonne percettive, allargabile solo per leggibilità.
- Relazione: vicina abbastanza da essere letta come coppia, lontana abbastanza da preservare il “muro”.
- Spazio residuo: deliberatamente non occupato.

### Wall-label research conclusions

- L'opera resta il primo livello: la label non deve avvicinarsi alla scala del ritratto.
- Nome/identità, ruolo o contesto e testo interpretativo sono livelli distinti; non un unico paragrafo uniforme.
- Una misura stretta e linee non eccessivamente lunghe favoriscono lettura ravvicinata.
- La distanza fisica è parte della gerarchia: label e ritratto formano una coppia senza diventare una card.
- Metadata, mini visual e riferimento catalografico entrano solo se specifici e verificabili.
- La brevità va ottenuta nel copy workshop; il layout non deve risolvere un manifesto troppo lungo rendendo il testo minuscolo.

### Small illustrative element

Opzioni da valutare con materiale reale:

- mini Babajaga mark;
- dettaglio ritagliato da un'opera pertinente;
- schema del processo realmente informativo;
- riferimento catalografico coerente;
- diagramma astratto con significato documentabile.

Non inserire nulla se nessuna opzione aggiunge senso curatoriale. L'assenza è preferibile a una decorazione casuale.

### Firma

- Solo la vera firma di Marco.
- Preferenza futura: SVG pulito e accessibile come decorativo, se non comunica testo aggiuntivo.
- Nessun font handwriting, firma generata o script font.
- L'eventuale stroke animation è una decisione successiva e non deve essere necessaria alla comprensione.

### Mobile

```text
┌──────────────────────────┐
│        PORTRAIT          │
│                          │
└──────────────────────────┘

       SILENT SPACE

Marco Marraro
Web Designer & Developer
Torino, Italia

[COPY — PM REVIEW]

[curatorial element TBD]
[real signature asset TBD]
```

Il testo non resta affiancato al ritratto. La distanza fra i due elementi conserva l'idea di avvicinamento e lettura.

## 06 — Journal / Note

### Scopo

Mostrare come pensa Marco attraverso riflessioni su design, sviluppo, processi, esperimenti GSAP, WordPress, AI-assisted development, reference e problemi tecnici. Non è un blog SEO generico.

### Modello homepage

- Indice editoriale, non tre card identiche.
- Titolo, data e link sono gli elementi primari.
- Una sola immagine featured è ammessa se appartiene davvero al contenuto.
- L'excerpt è assente per default; può essere introdotto solo se il contenuto reale dimostra che serve.
- Hairline usate come struttura di lista, non come ornamento generalizzato.
- Titoli di esempio sempre marcati `[COPY — PM REVIEW]`.

```text
[JOURNAL / NOTE — NAMING REVIEW]                           [archive]

[TITLE — PM REVIEW]                                       [MM.YY]
──────────────────────────────────────────────────────────────────
[TITLE — PM REVIEW]                                       [MM.YY]
──────────────────────────────────────────────────────────────────
[TITLE — PM REVIEW]                                       [MM.YY]
```

### Decisioni di contenuto ancora aperte

- `JOURNAL` vs `NOTE` e comportamento nelle quattro lingue.
- Post WordPress nativi, CPT dedicato o altra architettura: non deciso.
- Numero di voci in homepage.
- Politica immagine featured.
- Tassonomia e archivio.

### Naming study

| Nome | Forza | Rischio | Stato |
|---|---|---|---|
| `NOTE` | breve, quieto, compatibile con un indice di appunti | in italiano può sembrare plurale generico; richiede una strategia di traduzione | candidato |
| `JOURNAL` | comunica continuità autoriale e archivio editoriale | anglicismo più dichiarato e tono potenzialmente più “magazine” | candidato |

Nessuno dei due è congelato. La scelta deve avvenire insieme a struttura dei contenuti e denominazioni IT/EN/FR/ES, non per sola resa grafica.

## 07 — Final contact

### Funzione

Riportare energia dopo il capitolo quieto e offrire un'azione evidente senza contact-form card.

### Struttura

- Gesto tipografico: `[COPY — PM REVIEW]`.
- Email o azione primaria: `[CONTENT — PM REVIEW]`.
- GitHub e LinkedIn essenziali.
- Switcher lingua accessibile e non dominante.
- Nessun form completo in homepage durante questa fase.

L'email deve restare un link semanticamente chiaro, non solo un effetto hover. Eventuali alternative di contatto vanno approvate per contenuto, privacy e gestione.

## 08 — Minimal footer

Contenuti possibili, da confermare:

- Babajaga;
- copyright;
- Privacy;
- GitHub;
- LinkedIn;
- `IT / EN / FR / ES`.

Nessun mega-footer, sitemap ridondante o CTA duplicata. Navigation, final contact e footer devono essere progettati come un unico sistema di chiusura.

## Navigation e language switcher

- La navigazione deve restare utilizzabile senza intro o JavaScript.
- Il link alla lingua è un vero link alla traduzione corrispondente, non un controllo visivo fittizio.
- Etichetta testuale della lingua; le bandiere non sono sufficienti.
- Stato corrente percepibile visivamente e semanticamente.
- Politica per traduzioni mancanti da decidere: nascondere la lingua non disponibile o indirizzare a una destinazione esplicitamente comprensibile. Evitare fallback silenziosi alla homepage.
- Lo switcher custom sarà un layer di presentazione sopra Polylang; Polylang non viene installato in TASK 02.

## Responsive strategy

I test viewport non sono breakpoint CSS. I breakpoint verranno introdotti dove composizione, misura o navigazione smettono di funzionare.

### Priorità per range

| Range di verifica | Priorità compositiva |
|---|---|
| 320×568, 360×640 | contenuto completo, tap target, nessun overflow, intro rapida o saltata |
| 375×667 | hero e menu critici; ritmo gallery leggibile senza attese |
| 390×844, 430×932 | variazioni di offset mobile senza fingere un tablet |
| 768, 834 | passaggio reale a 6 colonne solo se le misure lo consentono |
| 1024 e 1024×600 | stress simultaneo di larghezza tablet/desktop e altezza ridotta |
| 1280×720, 1366×768 | qualità desktop su laptop comuni; no composizioni dipendenti da 900 px di altezza |
| 1440×900, 1536×864 | ritmo editoriale pieno e Exhibition spacing evidente |
| 1920×1080 | evitare contenuto disperso o visual sovradimensionati senza limite |
| 125% zoom | reflow e altezza utile su small laptop |
| 200% zoom | ordine di lettura, nessun overlap, controlli raggiungibili |

### Regole invarianti

- Nessun overflow orizzontale.
- Nessun ordine DOM costruito per una sola composizione desktop.
- Nessun heading ridotto a dimensione marginale per far entrare il testo.
- Nessuna dipendenza da altezza viewport enorme.
- `svh`/`dvh` solo con fallback e contenuto mai occultato.
- Link e controlli con target touch adeguati e focus visibile.
- Media source-led: il contenitore si adatta all'opera, entro limiti responsive.

### Tablet adaptation map

| Sezione | Adattamento a 6 colonne |
|---|---|
| Hero | H1 6 colonne; subtitle 3–4; navigazione ricomposta se la misura utile non basta |
| Gallery | grandi opere 5–6 colonne, opere raccolte 3–4; offset ridotti ma ancora percepibili |
| Tools | due allineamenti per riga solo con nomi brevi; altrimenti ritmo verticale |
| Manifesto | portrait 3–4 colonne; label 3–4, affiancata solo con misura leggibile |
| Journal | titolo flessibile e data in colonna stabile; la riga cresce senza overlap |
| Contact/footer | CTA su più righe; social e lingue possono passare sotto senza diventare menu denso |

## Multilingual impact

Architettura prevista: WordPress single site, italiano default, Polylang come infrastructure layer, switcher Babajaga custom. Nessuna installazione è autorizzata ora.

| Area | Rischio | Regola di blueprint |
|---|---|---|
| Hero | wrapping differente fra IT/EN/FR/ES | linee naturali o controlli editoriali nei contenuti, non CSS per lingua |
| Navigation | label più lunghe | spazio elastico e menu mobile non basato su larghezze fisse |
| Project names | nomi propri + eventuali titoli tradotti | conservare misura caption flessibile |
| Wall label | espansione del body | larghezza leggibile e altezza non bloccata |
| Journal titles | forte variabilità | righe che crescono; data non deve sovrapporsi |
| Final CTA | gesto display potenzialmente lungo | testare tutte le lingue prima di congelare scala e wrapping |
| Switcher | traduzioni mancanti | politica esplicita e stato comprensibile |

Non usare `white-space: nowrap` su copy variabile. Nessun selettore `.lang-fr` o equivalente finché un problema reale e documentato non lo richiede.

## Semantic structure

Struttura indicativa:

```text
body
├─ header: brand, primary navigation, language navigation
├─ main
│  ├─ hero: unico h1 + subtitle
│  ├─ gallery: heading di sezione + elenco/insieme di quattro article/link
│  ├─ tools: heading + lista semantica
│  ├─ manifesto: heading + figure portrait + testo breve
│  ├─ journal: heading + lista articoli
│  └─ contact: heading + azione primaria
└─ footer: legal, social, language links se non già duplicati inutilmente
```

L'intro è presentazionale e non crea un landmark separato né intercetta focus. La composizione visiva può spostare elementi, ma l'ordine DOM segue lettura e significato.

## Accessibility risks

| Rischio | Mitigazione richiesta |
|---|---|
| Display molto grande che rompe a zoom | scala bounded, wrapping naturale, QA 200% |
| Muted/Hairline con contrasto insufficiente | test colore su Warm Paper e White; non affidare informazioni al solo hairline |
| Asimmetria che altera ordine di lettura | DOM lineare e CSS Grid senza riordino semantico arbitrario |
| Intro che intrappola focus o nasconde contenuto | overlay non focalizzabile, hero disponibile, skip in reduced motion/failure |
| Link progetto riconoscibile solo al movimento | nome e focus state persistenti |
| Immagini con alt duplicato o insufficiente | intent-based alt audit sugli asset reali |
| Switcher ambiguo | lingua corrente, nomi testuali e destinazioni reali |
| Journal row interamente cliccabile ma focus poco chiaro | un link semantico evidente e focus che include la riga senza confondere |
| Spazio eccessivo a 200% | spacing compresso in modo bounded, senza perdere separazione |

## Performance risks

| Rischio | Mitigazione richiesta |
|---|---|
| Quattro visual editoriali troppo pesanti | formati responsive, dimensioni corrette, preload solo dell'LCP, lazy loading sotto |
| Font variabili caricati senza subset | definire pesi/assi/lingue necessari e self-hosting prima dell'implementazione |
| Intro che ritarda LCP | non attendere asset non essenziali; hero già renderizzata; durata massima controllata |
| Crop o immagini oversize su mobile | `srcset`/`sizes` coerenti con la composizione per breakpoint |
| Layout shift da font/media | dimensioni intrinseche, fallback metricamente ragionevole, strategia font verificata |
| Motion su molti elementi | timeline locali, trigger selettivi, transform/opacity, cleanup |
| Polylang/UI aggiunti senza budget | valutare markup, query e asset quando il layer viene approvato |

## Space map

Scala relativa: Density e Motion da 1/5 a 5/5. Lo spacing indica il ruolo dominante della scala, non un valore CSS.

| Macro-sezione | Density | Visual weight | Spacing | Space | Motion | Relazione |
|---|---:|---:|---|---|---:|---|
| Intro | 2/5 | 3/5 | Section | attivo, concentrato | 5/5 | comprime energia prima dell'apertura hero |
| Hero | 3/5 | 5/5 | Chapter | attivo | 4/5 | identità forte, poi decompressione |
| Hero → Work 1 | 1/5 | 1/5 | Exhibition | silenzioso/attivo | 1/5 | crea attesa per la prima opera |
| Total Femininity | 3/5 | 5/5 | Section | attivo | 3/5 | apertura massima della galleria |
| Gap Work 1 → 2 | 1/5 | 1/5 | Exhibition | silenzioso | 1/5 | cambia scala e tempo |
| ENPA Torino | 2/5 | 3/5 | Section | attivo | 2/5 | opera più raccolta e laterale |
| Gap Work 2 → 3 | 1/5 | 1/5 | Chapter/Exhibition | attivo | 1/5 | prepara aumento di energia |
| Jolly Joker | 3/5 | 4/5 | Section | attivo | 3/5 | relazione wide + detail opzionale |
| Gap Work 3 → 4 | 1/5 | 1/5 | Exhibition | silenzioso | 1/5 | rallenta prima del capitolo caldo |
| Lucrezia Stampi | 2/5 | 3/5 | Section | quieto | 2/5 | chiude la mostra senza climax artificiale |
| Gallery → Tools | 1/5 | 1/5 | Chapter | attivo | 1/5 | passaggio da opere a materiali |
| Tools / Materials | 3/5 | 4/5 | Chapter | attivo | 2/5 | densità tipografica, niente icon wall |
| Tools → Manifesto | 1/5 | 1/5 | Exhibition | silenzioso | 1/5 | trasforma la pagina in parete |
| Manifesto | 1/5 | 3/5 | Exhibition | prevalentemente silenzioso | 2/5 | invita ad avvicinarsi e leggere |
| Manifesto → Journal | 1/5 | 1/5 | Chapter | quieto | 1/5 | ritorno graduale all'indice |
| Journal / Note | 3/5 | 3/5 | Section | strutturato | 2/5 | ritmo seriale e leggibile |
| Journal → Contact | 1/5 | 1/5 | Chapter | attivo | 2/5 | carica la chiusura |
| Final contact | 3/5 | 5/5 | Chapter | attivo | 4/5 | ultimo gesto forte e azionabile |
| Footer | 2/5 | 2/5 | Component/Section | funzionale | 1/5 | chiusura breve, nessun nuovo climax |

## Open decisions

- Lista definitiva delle technologies/tools e loro gerarchia.
- Asset esatti per ciascun progetto e rapporti conseguenti.
- Presenza e contenuto dell'anno nelle caption.
- Copy manifesto.
- Ritratto reale di Marco e suo trattamento.
- Asset della vera firma.
- Piccolo elemento illustrativo del wall label, oppure sua assenza.
- Naming `Journal` vs `Note` nelle quattro lingue.
- Architettura WordPress, tassonomie, numero di voci e immagine featured del Journal.
- Copy e azione del final contact.
- UI esatta dello switcher e politica per traduzioni mancanti.
- Breakpoint effettivi, da derivare dai contenuti reali.
- Pesi, subset e delivery dei font.
- Tuning preciso del motion.
- Page transitions al lancio oppure post-launch.

## Criteri per passare al Design System V2

- Human review di questo blueprint e di `BABAJAGA_GSAP.md`.
- Inventario e approvazione degli asset dei quattro progetti.
- Approvazione della lista technologies.
- Decisione preliminare su ritratto, firma e piccolo elemento curatoriale.
- Copy workshop per tutte le stringhe marcate `[COPY — PM REVIEW]`.
- Prova visuale reale di hero, galleria e manifesto ai viewport critici.
- Nessuna implementazione anticipata per “testare” decisioni non approvate.

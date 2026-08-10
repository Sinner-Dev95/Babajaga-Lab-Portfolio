# Website Design Standards

## Relazione con standards.md

Per ogni task che coinvolge UI, sia `design.md` che `standards.md` devono essere letti. I due documenti si complementano:

- `design.md` definisce gli standard visivi: brand, layout, tipografia, componenti.
- `standards.md` definisce i requisiti tecnici: sicurezza, performance, accessibilita', SEO, responsive.

In caso di conflitto tra i due documenti, il PM decide. La risoluzione va riportata nel piano del task.

---

## Principio generale

Un sito deve comunicare chiaramente chi e', cosa offre, perche' conta e cosa deve fare l'utente. La bellezza visiva senza chiarezza non basta.

Un sito bello ma che non fa capire cosa fa l'azienda, dove cliccare o perche' restare, e' un sito che fallisce il suo obiettivo. Il design serve la comunicazione, non il contrario.

Questi standard valgono per tutti i progetti website: landing page, portfolio, siti aziendali, siti vetrina, WordPress/CMS e frontend. Non impongono uno stile unico. Definiscono la qualita' minima del design, qualunque sia il brand.

---

## Design Brief

Il Design Brief e' definito nella Fase 0 all'interno del Master Plan. Prima di ogni Design/UI Milestone, Codex verifica che sia ancora valido e lo aggiorna rispetto ai contenuti e ai vincoli attuali.

Prima di progettare una pagina o una sezione, questi elementi devono essere chiari:

- **Brand**: palette, font, logo, tono, identita' visiva.
- **Target**: chi guarda il sito, cosa cerca, cosa conosce gia'.
- **Obiettivo della pagina**: cosa deve ottenere (contatto, vendita, fiducia, informazione).
- **Messaggio principale**: l'idea che l'utente deve portare a casa.
- **Tono**: formale, informale, tecnico, emozionale, istituzionale.
- **Contenuti disponibili**: testi, immagini, media pronti o da produrre.
- **Azione primaria**: cosa l'utente deve fare dopo aver visto la pagina.
- **Vincoli visivi**: cosa non si puo' cambiare, riferimenti obbligati.
- **Riferimenti approvati**: siti, layout, stili che il PM ha approvato come direzione.
- **Cosa evitare**: stili, pattern o approcci esclusi dal PM.

Senza design brief chiaro, non si progettano pagine. Si fanno ipotesi non guidate.

---

## Brand e Identita'

Il brand e' la ragione per cui un sito e' riconoscibile. Il design lo rispetta, non lo interpreta a piacimento.

- Rispettare palette, font, logo e tono definiti dal PM. Non introdurre varianti non approvate.
- Non aggiungere stili, effetti o tendenze non richiesti. Il minimalismo del brand non e' un difetto da correggere.
- Brand visibile nel primo viewport quando rilevante: logo, nome, colori identificativi.
- Coerenza tra pagine: stesso trattamento per stessi elementi. Un bottone primario uguale ovunque.
- Evitare estetiche generiche che fanno sembrare il sito un template senza identita'.
- Non usare colori o font casuali per riempire o "dare vita". Ogni scelta visiva ha una ragione.
- Mantenere riconoscibilita': chi arriva su qualsiasi pagina deve capire subito dove e' capitato.

---

## Homepage e Hero

Il primo viewport decide se l'utente resta o va via. Deve comunicare, non solo scenograficare.

- Il primo viewport deve chiarire identita' e offerta. L'utente deve capire chi sei e cosa fai senza scrollare.
- H1 concreto e informativo, non uno slogan vuoto. "Sviluppo siti web a Milano" e' meglio di "Il tuo partner digitale".
- Supporting copy nel testo secondario: dettagli, beneficio, contesto. Non solo una riga enigmatica.
- CTA chiara se la pagina richiede un'azione. Il bottone deve dire cosa succede dopo il click.
- Il hero non deve sembrare una landing AI generica: gradiente, titolo enorme, finta immagine, nessun contenuto reale.
- Se si usa un'immagine hero, deve essere pertinente al brand e leggibile. Non un'immagine generica che potrebbe essere chiunque.
- Lasciare intuire il contenuto successivo quando possibile: un accenno di cio' che c'e' sotto incoraggia lo scroll.
- Niente hero enormi che nascondono tutto il resto senza motivo. Se non c'e' contenuto sotto, il hero e' troppo grande.

---

## Struttura Pagina

Ogni pagina ha una struttura con scopo. Nessuna sezione e' li' per riempire.

- Sezioni con scopo chiaro: chi siamo, cosa offriamo, come funziona, contatti. Ogni sezione risponde a una domanda.
- Ordine logico: dall'importante al dettaglio. L'utente non deve scavare per trovare l'informazione primaria.
- Gerarchia visiva: il piu' importante e' il piu' visibile. Titoli piu' grandi, contenuti chiave in posizioni prominence.
- Ritmo tra sezioni: alternanza di layout, spazi, densita'. Non 10 sezioni identiche una dopo l'altra.
- Evitare pagine fatte solo di card. Le card sono un componente, non una struttura.
- Evitare sezioni decorative senza funzione. Una sezione con un'icona e una frase generica non aggiunge valore.
- Contenuto principale prima del superfluo. Testimonianze e logo client dopo l'offerta, non prima.
- Navigazione prevedibile: menu dove l'utente se lo aspetta, link dove servono, footer informativo.

---

## Layout e Spaziatura

Il layout e' l'infrastruttura visiva. Deve essere solido e coerente.

- Griglie e container coerenti in tutto il sito. Non ogni sezione con larghezze diverse senza motivo.
- Spacing consistente: margini e padding seguono una scala, non sono casuali.
- Allineamenti puliti: elementi allineati tra loro, niente posizioni approssimative.
- Niente elementi che si sovrappongono involontariamente. Ogni overlap e' intenzionale e leggibile.
- Evitare layout fragili che si rompono con testo piu' lungo o schermo piu' piccolo.
- Card solo quando servono: per raggruppare informazioni correlate, non per mettere un bordo intorno a tutto.
- Sezioni full-width o contenute in modo coerente. Non alternare senza criterio.
- Non annidare card dentro card. E' confusione visiva, non organizzazione.

---

## Tipografia

La tipografia e' lo strumento principale di comunicazione. La leggibilita' viene prima dell'effetto.

- Gerarchia tipografica chiara: H1, H2, H3, corpo testo, didascalie distinguibili tra loro.
- Leggibilita' prima dell'effetto. Un font bellissimo ma illeggibile e' la scelta sbagliata.
- Font size adeguati al contesto: piu' grandi per titoli, leggibili per corpo testo (minimo 16px equivalenti).
- Line-height leggibile: 1.5-1.7 per corpo testo. Testo troppo serrato non viene letto.
- No testo troppo piccolo. Se serve una lente d'ingrandimento, e' troppo piccolo.
- No heading giganti dentro componenti piccoli. La scala deve essere proporzionata al contenitore.
- No letter-spacing negativo. Se le lettere si sovrappongono, la leggibilita' e' compromessa.
- Evitare troppe famiglie e font-weight. Due famiglie e tre o quattro pesi bastano per la maggior parte dei siti.

---

## Colore e Contrasto

Il colore comunica e organizza. Non decora a caso.

- Palette coerente col brand. Non introdurre colori non approvati per "dare un tocco".
- Contrasto sufficiente per leggibilita': testo su sfondo, icone, elementi interattivi. Minimo 4.5:1 per testo normale.
- Colore usato per funzione e gerarchia: primario per azioni principali, neutro per sfondo, accento per elementi specifici.
- Evitare palette monotone dove tutto si confonde, o palette casuali dove niente si coordina.
- CTA distinguibili dal contesto. Se il bottone si confonde con lo sfondo, non funziona.
- Stati hover e focus visibili. L'utente deve capire che un elemento e' cliccabile.
- Non affidare significato solo al colore. Un indicatore rosso deve avere anche un testo o un'icona.

---

## Immagini, Media e Visual

Le immagini rafforzano il messaggio. Non lo sostituiscono, non lo nascondono.

- Media pertinenti al contenuto reale del sito. Un'immagine deve mostrare cio' di cui si parla.
- Evitare immagini stock generiche: persone sorridenti in riunione, panorami irrilevanti, oggetti astratti. Se non aggiunge informazione, toglie credibilita'.
- Qualita' e proporzioni coerenti in tutto il sito. Non un'immagine professionale accanto a un placeholder sfocato.
- Niente immagini scure o sfocate se devono comunicare un prodotto, una persona o un luogo. L'utente deve vedere.
- Visual non devono coprire testo. Se il testo sopra l'immagine non si legge, il layout non funziona.
- Fallback quando media mancanti: un placeholder chiaro, non uno spazio vuoto che rompe il layout.
- Alt text descrittivo per immagini informative. Vuoto per immagini decorative.
- Evitare decorazioni pesanti e inutili: gradienti complessi, pattern, forme geometriche che appesantiscono senza comunicare.

---

## Componenti e Pattern

I componenti sono il vocabolario visivo del sito. Devono essere coerenti e usati bene.

- Bottoni coerenti: stesso stile per stessa funzione. Primario, secondario, ghost distinguibili tra loro.
- Card coerenti e non abusate. Una card raggruppa informazioni correlate con un bordo o sfondo. Non e' l'unico layout possibile.
- Form chiari: label visibili, campi ordinati, istruzioni dove servono, errori comprensibili.
- Menu prevedibili: posizione, comportamento e stile coerenti con le aspettative dell'utente.
- Sezioni portfolio e progetti leggibili: titolo, immagine, descrizione, link. Non solo thumbnail senza contesto.
- Testimonial, loghi e clienti reali, non inventati. Se non ci sono, non si mettono. Se sono placeholder, sono marcati chiaramente.
- Tabelle e listing usabili: colonne allineate, intestazioni chiare, dati ordinati.
- Componenti riutilizzabili: lo stesso elemento si ripresenta uguale in tutto il sito, non ridefinito ogni volta.

---

## Contenuto e Copy UX

Il contenuto e' il motivo per cui l'utente e' sul sito. Il design lo serve, non lo nasconde.

- Testo chiaro e concreto. Dire cosa si fa, per chi, come. Non "offriamo soluzioni innovative".
- Evitare slogan vaghi. Se una frase potrebbe andare bene su qualsiasi sito, e' troppo generica.
- Niente contenuto inventato se non richiesto. Non creare servizi, team, numeri, testimonianze non approvati.
- Placeholder marcati chiaramente. Usare `[LOREM IPSUM]` o marcatura visibile. Non mescolare testo finto con testo reale.
- CTA con azione reale: "Richiedi preventivo", "Vedi i progetti", "Contattaci". Non "Scopri di piu'" ovunque.
- Microcopy utile: label, hint, errori, conferme. Ogni testo aiuta l'utente a capire cosa succede.
- Coerenza di tono in tutto il sito. Se e' formale in homepage, e' formale nella pagina contatti.
- Non riempire layout con testo finto non dichiarato. Un layout con placeholder dichiarati e' meglio di uno con finto contenuto reale.

---

## Responsive Design

Il mobile non e' un adattamento del desktop. E' un'esperienza che va progettata.
- Usa approccio Mobile First
- Mobile progettato, non solo adattato. Non basta impilare le colonne: il contenuto va ripensato per schermo piccolo.
- Nessun overflow orizzontale. Se il sito scrolla lateralmente su mobile, c'e' un bug.
- Sezioni leggibili su mobile: testo sufficientemente grande, spaziature adeguate, niente contenuto schiacciato.
- Menu mobile utilizzabile: hamburger accessibile, voci toccabili, navigazione chiara.
- Bottoni e tap target adeguati: almeno 44x44px. Nessun link troppo piccolo per essere toccato.
- Immagini e card riorganizzate bene: non solo impilate, ma con ordine e priorita' corretta.
- Priorita' contenuto su mobile: il piu' importante prima. Elementi secondari possono essere nascosti o riorganizzati.
- Evitare colonne strette ingestibili. Se il contenuto non sta in una colonna su mobile, va ripensato.

---

## Accessibilita' Visiva

L'accessibilita' visiva e' parte della qualita' del design, non un retrofit.

- Contrasto sufficiente tra testo e sfondo. Se non si legge, non funziona.
- Focus visibile su elementi interattivi. Chi naviga con tastiera deve vedere dove e'.
- Stati interattivi chiari: hover, focus, active, disabled distinguibili tra loro.
- Testo sopra immagini sempre leggibile: overlay, ombra, sfondo semi-trasparente. Mai testo diretto su foto caotica.
- Animazioni non essenziali ridotte al minimo. Se non aiutano, disturbano.
- No motion eccessivo. Parallax, carousel automatici, transizioni continue affaticano e distraggono.
- Struttura heading coerente e logica. Un H1 per pagina, ordine gerarchico senza salti.
- Form comprensibili: label, istruzioni, errori chiari. Un form che non si capisce non viene compilato.

---

## Animazioni e Interazioni

Le animazioni devono servire l'esperienza, non dimostrare abilita' tecniche.

- Animazioni leggere e motivate: guidano l'attenzione, chiariscono transizioni, migliorano la percezione.
- Non bloccare la lettura. Se un'animazione copre contenuto o obbliga un'attesa, e' un problema.
- Non peggiorare performance. Un'animazione fluida su desktop ma scattante su mobile e' un difetto.
- Niente effetti solo decorativi pesanti: particelle, background animati, trasformazioni complesse senza scopo.
- Hover non deve essere l'unica interazione. Ogni azione disponibile via hover deve essere disponibile anche via click o tastiera.
- Transizioni coerenti in tutto il sito: stessa durata, stesso easing, stesso stile. Non ogni elemento con animazione diversa.
- Rispettare le preferenze di riduzione movimento (`prefers-reduced-motion`) quando possibile.

---

## Design Anti-Pattern

Questi pattern sono vietati. Non rendono il sito migliore. Lo rendono generico.

- **Hero generici con gradienti casuali**: sfumature viola-blu senza relazione col brand.
- **Orb e blob decorativi senza funzione**: forme arrotondate fluttuanti che non comunicano nulla.
- **Card ovunque**: ogni contenuto dentro una card, anche quando non serve.
- **Card dentro card**: annidamento visivo che confonde, non organizza.
- **Font giganteschi in componenti piccoli**: H1 da 80px in una card da 300px.
- **Testo sovrapposto**: contenuto che si sovrappone ad altro contenuto senza gerarchia chiara.
- **Colori casuali**: toni introdotti senza coerenza con la palette.
- **Layout che sembra template AI**: identico a mille landing page generate da strumenti automatici.
- **Immagini stock senza relazione col contenuto**: foto che potrebbero essere su qualsiasi sito.
- **Sezioni senza scopo**: blocchi riempitivi che non rispondono a nessuna domanda dell'utente.
- **CTA multiple tutte uguali**: tre bottoni "Scopri di piu'" identici che non dicono dove portano.
- **Redesign fuori scope**: modificare il layout di sezioni non coinvolte nel task.
- **Hero solo scenografici senza contenuto reale**: primo viewport bello ma incapace di spiegare chi sei, cosa offri e cosa fare dopo.

La presenza di uno solo di questi pattern e' un segnale che il design va rivisto.

---

## Verifiche Design Prima della Chiusura

Un task che coinvolge UI passa questa checklist prima della chiusura:

- [ ] L'obiettivo della pagina e' chiaro dal primo viewport.
- [ ] Il brand e' riconoscibile e coerente.
- [ ] La gerarchia visiva e' leggibile: si capisce cosa conta di piu'.
- [ ] Il responsive e' verificato su breakpoint principali.
- [ ] Il contrasto e' sufficiente per leggibilita'.
- [ ] I contenuti sono reali o i placeholder sono chiaramente marcati.
- [ ] Le CTA sono coerenti e dicono cosa succede dopo il click.
- [ ] Nessun elemento si sovrappone involontariamente.
- [ ] Nessun elemento decorativo e' presente senza funzione.
- [ ] Il risultato e' coerente con il resto del sito esistente.
- [ ] Codex puo' revisionare con screenshot o evidenze visive se richiesto.

La mancanza di una di queste verifiche significa che il task non e' pronto per la chiusura design.
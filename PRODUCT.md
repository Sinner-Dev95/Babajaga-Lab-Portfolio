# Product — Babajaga Lab

<!-- impeccable:product-schema 1 -->

Adapter di product context per le skill Impeccable. In caso di conflitto prevalgono `AGENTS.md` e `BABAJAGA_V2.md`.

## Platform

web

## Stack

- WordPress single site con parent theme Blocksy e child theme custom.
- PHP template, CSS mobile-first e JavaScript vanilla.
- CPT `portfolio`, archive e single project.
- ACF opzionale con fallback nativi.
- Nessuna pipeline npm o Composer presente nel repository.

## Users

Pubblico prioritario:

1. agenzie digitali, creative agency, software house e piccoli product team che valutano Marco e il suo lavoro;
2. recruiter e aziende per ruoli Frontend, Web e Digital Product;
3. secondariamente clienti diretti selezionati.

La visita deve permettere di capire rapidamente identità professionale, qualità del lavoro, capacità di unire design e sviluppo e modalità di contatto.

## Product Purpose

Portfolio professionale di Marco Marraro / Babajaga Lab. Presenta Marco come web designer & developer, rende i progetti il principale elemento di prova e conduce verso l'esplorazione dei case study o un contatto pertinente.

Il redesign ha successo quando il sito appare autoriale, preciso e credibile per interlocutori professionali, senza posizionarsi principalmente come vetrina di un freelance locale che vende siti web.

## Positioning

Design e sviluppo sono parti dello stesso lavoro autoriale: Marco progetta e costruisce esperienze web con controllo umano su architettura, composizione, implementazione e qualità.

L'AI e Codex possono far parte del workflow, ma non costituiscono il ruolo, il claim o la prova principale.

## Operating Context

- I visitatori valutano il lavoro attraverso homepage, Selected Works, archivio portfolio e singoli case study.
- Il progetto è sviluppato nel child theme e deve convivere con WordPress e Blocksy.
- Il redesign procede una macro-sezione alla volta con human review e approvazione prima del task successivo.
- La lingua master è l'italiano; English, French e Spanish sono adattamenti editoriali pianificati.

## Capabilities and Constraints

- Homepage runtime: `front-page.php`.
- Portfolio: CPT `portfolio`, archive `/progetti/` e single project.
- Progetti iniziali: Total Femininity, ENPA Torino, Jolly Joker e Lucrezia Stampi.
- Campi ACF esistenti restano opzionali; nessuna nuova dipendenza senza approvazione.
- Header e footer della homepage possono restare Blocksy oppure diventare una shell custom che riusa menu e dati WordPress; decisione aperta.
- Polylang è pianificato ma non ancora autorizzato.
- Copy, claim, risultati, testimonianze e metadati non possono essere inventati.
- Commit, push, merge, plugin, dipendenze, Customizer e modifiche runtime richiedono task e approvazione dedicati.

## Brand Commitments

- Nome: Babajaga Lab.
- Identità professionale approvata: `WEB DESIGNER & DEVELOPER`.
- Copy Hero approvato: `Il web è un lavoro di design, sviluppo e cura. Per me, anche un po’ d’arte.`
- Il lavoro guida l'esperienza e l'interfaccia recede.
- La homepage è project-led, editoriale, spaziosa e intenzionale.
- La Hero deve mantenere la grammatica apprezzata negli screenshot forniti dal PM: scala tipografica estrema, campo scuro, griglia verticale, spazio teatrale, testo sfalsato e transizione cromatica.
- La reference non va copiata: arancio dominante, proporzioni, layout, font e motion devono diventare specifici di Babajaga.
- Meno card, box, pill e decorazioni UI; più typography, whitespace, visual, composizione e ritmo.

## Evidence on Hand

- Quattro progetti reali già identificati: Total Femininity, ENPA Torino, Jolly Joker e Lucrezia Stampi.
- Struttura portfolio WordPress esistente con fallback nativi.
- Screenshot visuali di riferimento forniti dal PM nella conversazione.
- Copy pubblico approvato limitato alla Hero.
- Testimonianze, risultati misurabili, manifesto finale, Practice copy e Final Contact copy non risultano ancora approvati.

## Product Principles

1. Il lavoro è la prova principale.
2. Design e sviluppo vengono mostrati come un'unica pratica.
3. Precisione, gerarchia e spazio precedono la decorazione.
4. Ogni contenuto pubblico deve essere reale, verificabile e approvato.
5. Il sistema deve restare responsive, accessibile, manutenibile e compatibile con WordPress.

## Accessibility & Inclusion

- Target WCAG AA.
- Navigazione completa da tastiera e focus visibile.
- Reflow senza overflow orizzontale e QA fino a 320 CSS px.
- Target touch adeguati.
- Un unico H1 coerente e struttura semantica corretta.
- `prefers-reduced-motion` con alternativa intenzionale.
- Contenuti e azioni essenziali disponibili senza JavaScript.
- Verifica a 125% e 200% zoom e sulla matrice viewport definita in `BABAJAGA_V2.md`.

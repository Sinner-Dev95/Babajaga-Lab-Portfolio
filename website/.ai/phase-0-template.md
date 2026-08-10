# Website Phase 0 Template

## Scopo

Guida la Fase 0 dei progetti WEBSITE: trasforma il brief iniziale del PM in un Master Plan approvato. Nessuno sviluppo, design o modifica al sito prima della chiusura della Fase 0.

---

## Quando usarlo

- Nuovo sito.
- Landing page complessa.
- Portfolio o sito progetto.
- Redesign significativo.
- Migrazione CMS o tema.
- Nuova area o sezione grande.
- Cambio struttura, SEO o brand.
- Ripresa di un progetto disordinato.

Non usare per micro-task, singoli fix o modifiche puntuali. Per quelli usare `task-template.md`.

---

## Input iniziale del PM - Brief Website

```markdown
## Brief: [nome progetto/sito]

Obiettivo business/comunicativo: [cosa deve ottenere il sito]
Target: [chi lo visitera']
Brand/identita': [palette, font, logo, tono, riferimenti]
Tono: [formale/informale/tecnico/emozionale/istituzionale]
Offerta/servizi/prodotti: [cosa comunica il sito]
Pagine previste: [elenco pagine o sezioni attese]
Contenuti finali disponibili: [testi, immagini, media gia' pronti]
Contenuti mancanti: [cosa non e' ancora disponibile e quando sara' pronto]
Placeholder autorizzati: [cosa si puo' inserire come provvisorio e come marcarlo]
Media disponibili: [foto, video, loghi, icone pronti]
Riferimenti design approvati: [siti, layout, stili come direzione]
Cosa evitare: [stili, pattern, approcci esclusi]
CMS/stack/hosting previsto: [WordPress, statico, altro]
Plugin o integrazioni note: [plugin, CRM, analytics, strumenti esterni]
SEO requirements: [requisiti di ottimizzazione, meta, struttura URL]
Form/email/tracking requirements: [form di contatto, newsletter, pixel, analytics]
Privacy/cookie/GDPR: [requisiti legali, consensi, cookie banner]
Performance/accessibilita' expectations: [target velocita', compatibilita', usabilita']
Gestione credenziali/segreti: [come vengono gestiti, dove stanno, chi ha accesso]
Deadline/priorita': [tempistiche, urgenza relativa]
Out-of-scope: [cosa non rientra nel progetto]
Criteri di successo: [come si valuta se il progetto ha raggiunto l'obiettivo]
```

---

## Analisi Codex - Website Lead Architect

```markdown
## Analisi Codex: [nome progetto]

Comprensione obiettivo: [riassunto di cosa deve fare il sito]
Architettura informativa: [organizzazione contenuti e navigazione]
Sitemap proposta: [struttura pagine e gerarchia]
Struttura template/pagine: [template necessari, gerarchia, relazioni]
Design direction proposta: [approccio visivo, componenti, layout]
Componenti/sezioni principali: [elementi riutilizzabili, pattern]
CMS/theme strategy: [tema base, child theme, page builder, approach]
SEO architecture: [struttura URL, meta, heading, schema]
Performance/accessibilita' strategy: [approccio velocita', compatibilita', usabilita']
Rischi architetturali/design: [cosa potrebbe non funzionare]
Milestone suggerite: [suddivisione lavoro in blocchi]
Test/verifiche iniziali: [cosa verificare prima di sviluppare]
Decisioni da approvare: [punti che richiedono scelta del PM]
```

---

## Analisi GLM - Executor

```markdown
## Analisi GLM: [nome progetto]

Fattibilita' operativa: [si puo' fare? ci sono blocchi?]
File/aree probabili: [dove si lavorera']
Tema/plugin/CMS coinvolti: [strumenti necessari]
Complessita' stimata: [bassa/media/alta + motivazione]
Dipendenze tecniche: [cosa serve prima di poter procedere]
Task breakdown preliminare: [grossolanamente, come si divide il lavoro]
Verifiche previste: [quali test serviranno]
Rischi implementazione: [cosa potrebbe andare storto]
Ambiguita': [punti non chiari nel brief]
Blocchi potenziali: [cosa potrebbe impedire l'avvio]
```

---

## Analisi Claude - Website Security & QA Auditor

```markdown
## Analisi Claude: [nome progetto]

Rischi sicurezza: [vulnerabilita' potenziali]
Rischi WordPress/CMS: [problemi legati alla piattaforma]
Rischi plugin/dipendenze: [problemi legati a strumenti esterni]
Rischi credenziali/segreti: [gestione dati sensibili]
Rischi privacy/GDPR/cookie: [conformita' legale]
Rischi form/email/tracking: [problemi su dati utente e comunicazione]
Rischi SEO: [problemi di indicizzazione o posizionamento]
Rischi performance/accessibilita': [problemi di velocita' o usabilita']
Rischi contenuti/media: [problemi su immagine, qualita', diritti]
Possibili P0/P1 preventivi: [problemi gravi identificabili ora]
Raccomandazioni prima dello sviluppo: [cosa fare prima di iniziare]
```

---

## Sintesi Codex e Website Master Plan

```markdown
## Master Plan: [nome progetto]

Obiettivo validato: [obiettivo confermato dopo analisi]
Sitemap/struttura approvata: [pagine e gerarchia finali]
Design direction approvata: [approccio visivo confermato]
CMS/theme strategy: [scelte tecniche confermate]
Pagine/template/milestone: [elenco pagine e milestone associate]
Task breakdown iniziale: [suddivisione in task, ordine suggerito]
Contenuti/media necessari: [cosa serve dal PM e quando]
SEO plan: [azioni SEO previste]
Performance/accessibilita' plan: [azioni di ottimizzazione previste]
Sicurezza/privacy plan: [azioni di protezione previste]
Plugin/dipendenze approvate: [strumenti autorizzati]
Rischi accettati: [rischi identificati e accettati]
Decisioni aperte: [punti ancora da definire]
Criteri accettazione: [come si valuta il completamento]
Piano audit Claude: [quando Claude interviene, su quali milestone]
Condizioni per iniziare sviluppo: [cosa deve essere pronto prima della prima riga di codice]
```

---

## Decisioni del PM

```markdown
## Decisioni PM: [nome progetto]

Decisioni approvate: [cosa il PM ha confermato]
Decisioni respinte: [cosa il PM ha rifiutato e perche']
Contenuti/brand approvati: [contenuti e direzione visiva confermati]
Rischi accettati: [rischi che il PM ha deciso di accettare]
Modifiche richieste: [cambiamenti al Master Plan prima dell'approvazione]
Autorizzazione avvio sviluppo: [APPROVATO / MODIFICHE RICHIESTE / BLOCCATO]
```

---

## Checklist Chiusura Fase 0 WEBSITE

La Fase 0 e' chiusa solo se:

- [ ] Brief PM completo e senza ambiguita' critiche.
- [ ] Brand, target e obiettivo chiari e approvati.
- [ ] Contenuti e media mappati (finali, mancanti, placeholder).
- [ ] Analisi Codex raccolta e documentata.
- [ ] Analisi GLM raccolta e documentata.
- [ ] Analisi Claude raccolta e documentata.
- [ ] Master Plan prodotto e completo.
- [ ] Sitemap e milestone definite.
- [ ] Rischi principali dichiarati e gestiti.
- [ ] Criteri di accettazione presenti.
- [ ] PM approva il Master Plan e autorizza l'avvio sviluppo.

La mancanza di una condizione significa che la Fase 0 non e' chiusa.

---

## Avvio Sviluppo

1. Il PM apre la Milestone 1 usando i criteri dal Master Plan.
2. Codex prepara il Task 1 usando `task-template.md`.
3. Da quel punto si segue `workflow.md` per ogni task.

La Fase 0 non produce codice. Produce il piano con cui il codice verra' scritto.

---

## Regola finale

Se non c'e' Master Plan chiaro, non si sviluppa e non si disegna. Un sito iniziato senza architettura, contenuti, brand, SEO e criteri di accettazione e' un sito che andra' rifatto. La Fase 0 esiste per prevenire questo.
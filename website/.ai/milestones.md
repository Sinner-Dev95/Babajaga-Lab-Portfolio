# Website Milestones and Auditing

## Principio generale

Una milestone website non e' una lista di pagine o task completati. E' un blocco verificato: funzionale, visivo, responsive, accessibile, sicuro, SEO-safe e approvabile dal PM.

Una homepage che funziona su desktop ma non su mobile, un form che non invia, una pagina con heading rotti o un sito che espone percorsi server non sono milestone completate. La verifica definisce la chiusura, non l'impressione.

---

## Definizione di Milestone Website

Una milestone website e' un blocco di lavoro con confini chiari, verificabile e approvabile. Puo' corrispondere a:

- Homepage completa.
- Singola pagina o template.
- Sezione grande del sito (portfolio, servizi, chi siamo).
- Portfolio, CPT, archive e single.
- Form e contact flow.
- SEO, performance o accessibility hardening.
- Migration o redesign.
- Release o go-live.

Ogni milestone deve definire:
- Obiettivo: cosa deve essere raggiunto.
- Scope: cosa rientra nella milestone.
- Out-of-scope: cosa e' escluso.
- Pagine e sezioni coinvolte.
- Criteri di accettazione: come si valuta il completamento.
- Rischi noti.

---

## Tipi di Milestone

**Structure Milestone**: struttura del sito, navigazione, gerarchia pagine, routing, menu. Si usa all'inizio del progetto per definire l'architettura.

**Design/UI Milestone**: layout, componenti visivi, responsive, coerenza brand. Si usa per homepage, landing page, template key.

**Content Milestone**: inserimento o revisione di contenuti reali, media, copy. Si usa quando i contenuti definitivi arrivano dal PM.

**Technical/CMS Milestone**: configurazione WordPress, CPT, tassonomie, campi custom, plugin, template engine. Si usa per l'infrastruttura del sito.

**SEO/Performance Milestone**: ottimizzazione meta, heading, URL, velocita', Core Web Vitals, accessibilita'. Si usa come hardening dedicato.

**Security/Hardening Milestone**: escaping, sanitizzazione, nonce, permessi, protezione form, backup. Si usa per messa in sicurezza.

**Release/Go-Live Milestone**: deploy, verifica produzione, DNS, cache, tracking, form produzione. Si usa solo quando il sito e' pronto per il pubblico.

---

## Apertura di una Milestone

Prima di iniziare una milestone, questi elementi devono essere definiti e approvati:

- **Obiettivo**: cosa la milestone deve produrre.
- **Scope**: pagine, template, sezioni, funzionalita' coinvolte.
- **Out-of-scope**: cosa non rientra e non deve essere toccato.
- **Pagine e template**: elenco specifico.
- **Contenuti e media necessari**: cosa serve dal PM, cosa e' placeholder.
- **Plugin e CMS coinvolti**: plugin, CPT, configurazioni.
- **Vincoli di design**: brand, palette, riferimenti approvati.
- **Vincoli SEO, performance e accessibilita'**: requisiti specifici se rilevanti.
- **Rischi**: cosa potrebbe andare storto.
- **Criteri di accettazione**: come si verifica che la milestone e' completata.
- **Verifiche previste**: responsive, browser, form, SEO, performance.

Senza questi elementi, la milestone non apre.

---

## Durante la Milestone

Durante lo sviluppo della milestone, queste regole valgono:

- Ogni task segue `workflow.md`: piano, approvazione, esecuzione, review.
- GLM lavora un task alla volta. Nessun task parallelo non coordinato.
- Codex revisiona ogni task completato e verifica la coerenza con il resto del sito.
- Il PM approva contenuti, design direction e qualsiasi cambiamento di scope.
- Rischi nuovi emersi durante lo sviluppo vengono tracciati e segnalati al PM.
- Modifiche a SEO, tracking, form, email o produzione fermano la milestone se non previste nel piano approvato.

La milestone non e' un periodo di sviluppo libero. E' un perimetro controllato.

---

## Pacchetto di Chiusura Milestone Website

Prima di audit o chiusura, GLM prepara un pacchetto completo:

- Obiettivo della milestone e stato di completamento.
- Elenco task completati, con riferimento al piano.
- Pagine e template modificati o creati.
- File modificati, con percorso completo.
- Diff e riepilogo delle modifiche.
- Screenshot o evidenze visive se il task coinvolge UI.
- Risultati responsive e browser check se UI.
- Test form e email, se coinvolti.
- SEO checks, se coinvolti.
- Performance e accessibilita' checks, se richiesti.
- Contenuti e media modificati o inseriti.
- Plugin e dipendenze coinvolte o installate, con snapshot versioni attive (es. `wp plugin list --status=active --fields=name,version`).
- Rischi noti e residui.
- Istruzioni per verificare il lavoro.
- Domande specifiche per Claude, se audit previsto.

Senza pacchetto completo, la milestone non passa alla review.

---

## Quando Coinvolgere Claude

Claude interviene su milestone importanti, non su ogni task. Il suo intervento e' un audit, non una revisione visiva.

Coinvolgere Claude:

- A fine milestone importante: homepage, template key, release.
- Sempre prima di go-live.
- Sempre su sicurezza: escaping, sanitizzazione, permessi, vulnerabilita'.
- Sempre su form, email e dati utente.
- Sempre su SEO tecnico critico: meta, URL, sitemap, schema, redirect.
- Sempre su performance e accessibilita' critiche.
- Su richiesta del PM.
- Su richiesta di Codex per criticita' specifiche.

Non coinvolgere Claude per micro-fix visuali banali, fix CSS minori o task di contenuto semplice.

---

## Prompt Standard per Claude

Quando Codex o il PM richiedono un audit Claude, il prompt segue questa struttura:

```
Audit milestone: [nome milestone]
Sito: [nome progetto]
Pagine coinvolte: [elenco]

Verifica su:
- Sicurezza (escaping, sanitizzazione, nonce, permessi, credenziali)
- WordPress/CMS (gerarchia template, funzioni WP, CPT, plugin)
- PHP/Template (struttura, logica, separazione)
- CSS/JS (organizzazione, performance, dipendenze)
- Design consistency (brand, coerenza visiva, componenti)
- Responsive (breakpoint, overflow, leggibilita' mobile)
- Accessibilita' (heading, alt, contrasto, focus, tastiera)
- Performance (immagini, asset, blocchi render, peso pagine)
- SEO tecnico (title, meta, heading, URL, schema)
- Form/email/tracking (funzionamento, validazione, privacy)
- Contenuti/media (placeholder, coerenza, alt)
- Go-live readiness (se milestone di release)

Pacchetto milestone: [riepilogo o riferimento]
```

Il formato autoritativo per i finding e' definito in `audit-template.md`.

Claude non riscrive il sito. Claude audita, classifica e segnala.

---

## Classificazione Severity

I finding dell'audit sono classificati in quattro livelli:

**P0 - Bloccante**: blocca tutto. Risoluzione obbligatoria prima di procedere.
- Sito offline o pagina inaccessibile.
- Vulnerabilita' di sicurezza critica.
- Perdita o corruzione di dati o media.
- Form critico non funzionante (contatto, ordine, iscrizione).
- Go-live pericoloso: credenziali esposte, debug attivo, percorsi server visibili.

**P1 - Importante**: blocca go-live e milestone salvo accettazione esplicita del PM.
- SEO significativo compromesso (meta mancanti, URL rotti, heading fuori ordine).
- Performance gravemente degradata.
- Accessibilita' importante compromessa.
- Bug UX grave su browser o dispositivi principali.
- Regressione significativa rispetto allo stato precedente.

**P2 - Miglioramento**: non blocca. Da pianificare.
- Debito tecnico non urgente.
- Miglioramento performance o accessibilita' non critico.
- Refactoring o pulizia codice.
- Ottimizzazione minore.

**P3 - Polish**: opzionale.
- Dettagli visivi minori.
- Micro-ottimizzazioni.
- Preferenze stilistiche non funzionali.

---

## Gestione Risultati Audit

Dopo l'audit di Claude, i finding vengono gestiti cosi':

- **P0**: blocca sempre la milestone. Risoluzione obbligatoria prima di riprendere.
- **P1**: di norma blocca go-live e chiusura milestone. Il PM puo' accettare esplicitamente un P1 e posticipare la risoluzione.
- **P2**: pianificato in milestone successive. Non blocca.
- **P3**: opzionale. Il PM decide.

Processo:
1. Claude consegna audit con finding classificati.
2. Codex traduce i finding in task concreti (file, modifiche, test).
3. Il PM decide priorita' e tempistiche.
4. GLM esegue solo dopo nuovo piano approvato.

Nessun finding P0 o P1 viene ignorato senza decisione esplicita del PM.

---

## Criteri di Chiusura Milestone Website

Una milestone e' chiusa solo quando tutte queste condizioni sono soddisfatte:

1. Tutti i task previsti sono completati.
2. Pagine e template coinvolti sono verificati.
3. Responsive e' verificato se la milestone coinvolge UI.
4. Contenuti e media sono approvati dal PM se coinvolti.
5. Form e email sono testati se coinvolti.
6. SEO, performance e accessibilita' sono verificati se rilevanti.
7. La review di Codex e' completata.
8. L'audit di Claude e' eseguito se richiesto.
9. Tutti i P0 sono risolti.
10. Tutti i P1 sono risolti o accettati esplicitamente dal PM.
11. I rischi residui sono documentati.
12. Il PM approva la chiusura.

La mancanza di una sola condizione significa che la milestone resta aperta.

---

## Go-Live Readiness

Un sito e' pronto per go-live solo se soddisfa tutte queste condizioni:

- Backup verificato e ripristinabile.
- Procedura di rollback definita, con:
  - File modificati o sostituiti durante il deploy.
  - Comandi per ripristinare il backup del database (se coinvolto).
  - Comandi per ripristinare i file del sito.
  - Stima del tempo di recovery.
- Ambiente produzione o staging verificato.
- Credenziali protette e non esposte nel codice.
- SEO base verificata: title, meta, heading, URL, canonical.
- Redirect 301 pianificati e verificati per URL modificate o dismesse.
- Canonical verificati su pagine principali.
- Nessun 404 critico noto.
- Form e email funzionanti in produzione.
- Responsive e browser check completati.
- Performance accettabile: nessuna pagina pesantemente fuori target.
- Accessibilita' base verificata.
- Tracking, cookie e privacy verificati se presenti:
  - Banner cookie implementato e funzionante.
  - Script di terze parti bloccati prima del consenso.
  - Privacy policy linkata e raggiungibile.
  - Soluzione approvata dal PM.
- Nessun P0 aperto.
- Nessun P1 non accettato dal PM.
- Il PM approva il go-live separatamente dalla milestone.

Il go-live e' sempre un atto separato. L'approvazione della milestone non e' l'approvazione del go-live.

---

### Checklist Go-Live (copiabile)

- [ ] Backup verificato e ripristinabile.
- [ ] Procedura di rollback documentata (comandi, DB, stima recovery).
- [ ] Ambiente produzione verificato e separato da staging.
- [ ] Credenziali non esposte nel codice o in chat.
- [ ] `wp-config.php` di produzione separato e corretto.
- [ ] `siteurl` e `home` corretti per il dominio di produzione.
- [ ] Title e meta description verificati su pagine principali.
- [ ] Heading strutturati (un H1 per pagina, ordine corretto).
- [ ] URL e permalink corretti, nessun redirect non intenzionale.
- [ ] Redirect 301 pianificati e verificati per URL modificate o dismesse.
- [ ] Canonical verificati su pagine principali.
- [ ] Nessun 404 critico noto.
- [ ] Form e email testati in produzione.
- [ ] Responsive verificato su mobile (375px), tablet (768px), desktop (1280px).
- [ ] Browser check completato (Chrome mobile, Safari mobile, Firefox desktop).
- [ ] Performance accettabile (nessuna pagina pesantemente fuori target).
- [ ] Accessibilita' base verificata (heading, alt, contrasto, focus).
- [ ] Banner cookie implementato e funzionante (se presente).
- [ ] Script bloccati prima del consenso (se presente).
- [ ] Privacy policy linkata e raggiungibile.
- [ ] Tracking verificato (se presente).
- [ ] Debug disabilitato (`WP_DEBUG false`, nessun errore visibile).
- [ ] Percorsi server non visibili in output.
- [ ] Nessun P0 aperto.
- [ ] Nessun P1 non accettato esplicitamente dal PM.
- [ ] PM approva go-live separatamente.

---

## Registro Decisioni e Rischi

Ogni milestone aggiorna il registro del progetto, se presente. Il registro traccia:

- Decisioni di design prese e motivazione.
- Decisioni tecniche: plugin scelti, approcci adottati, alternative scartate.
- Plugin e dipendenze introdotte, con versione e motivazione.
- Rischi SEO identificati o mitigati.
- Rischi performance e accessibilita'.
- Contenuti non finali ancora presenti (placeholder, immagini provvisorie).
- Debito tecnico accumulato.
- TODO non bloccanti da affrontare in milestone successive.

Il registro e' uno strumento per il PM e per Codex. Non e' documentazione formale esterna, ma e' il contesto che mantiene il progetto coerente nel tempo.

---

## Regola finale

"Si vede bene sul mio schermo" non significa "chiuso".

Chiuso significa verificato su breakpoint principali, accessibile quanto richiesto, SEO-safe, performance non degradata, form funzionanti se coinvolti, contenuti approvati, revisionato da Codex e approvato dal PM.

Nessuna milestone si chiude per mancanza di tempo o per stima soggettiva. Si chiude quando i criteri sono soddisfatti.
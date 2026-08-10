# Audit Template

## Scopo

Questo file fornisce template operativi per richiedere audit a Claude su progetti website, milestone, sicurezza WordPress/CMS, SEO tecnico, performance e readiness go-live.

La classificazione severity e le regole di gestione finding sono coerenti con `milestones.md`. I ruoli sono definiti in `roles.md`.

Questo file non sostituisce il prompt breve in `milestones.md`. Lo estende per audit piu' strutturati e completi.

---

## Quando usarlo

Usare per:

- Fine milestone importante (homepage, template key, release).
- Prima di go-live o deploy verso produzione.
- Feature che coinvolgono form, email, dati utente o autenticazione.
- Sicurezza WordPress: escaping, sanitizzazione, nonce, permessi.
- SEO tecnico critico: meta, URL, sitemap, schema, redirect.
- Performance e accessibilita' critiche.
- Hardening sicurezza.
- Review documenti `.ai/`.
- Criticita' segnalate da Codex o dal PM.

Non usare per micro-fix visuali banali, fix CSS minori o task di contenuto semplice.

---

## Pacchetto da preparare prima dell'audit

Prima di richiedere audit a Claude, Codex deve preparare:

- [ ] Obiettivo dell'audit chiaro.
- [ ] Contesto del progetto (CMS, tema, plugin principali).
- [ ] Milestone o feature coinvolta.
- [ ] Pagine e template da revisionare.
- [ ] File e documenti da revisionare.
- [ ] Diff o riepilogo delle modifiche.
- [ ] Test eseguiti e risultati.
- [ ] Test non eseguiti e motivo.
- [ ] Rischi noti dichiarati.
- [ ] Plugin e dipendenze introdotte o aggiornate.
- [ ] Modifiche a database, contenuti o media.
- [ ] Istruzioni per riprodurre o verificare.
- [ ] Domande specifiche per Claude.

Senza pacchetto completo, l'audit non inizia.

---

## Template Prompt Audit Claude

Copiare, compilare e consegnare a Claude.

```markdown
## Richiesta Audit

**Ruolo Claude:** Security & QA Auditor

**Documenti da leggere:**
- [elencare file da revisionare]

**Contesto:** [descrizione sintetica del progetto: CMS, tema, plugin principali, milestone]

**Obiettivo audit:** [cosa deve verificare Claude]

**Scope audit:** [cosa e' compreso nella revisione]

**Out-of-scope:** [cosa non deve essere revisionato]

**Aree da controllare:** [selezionare tra le Aree di Audit Obbligatorie]

**Pacchetto di chiusura:** [allegare o riportare il pacchetto preparato]

Regole per l'audit:
- Sei un auditor severo e onesto. Non fare complimenti inutili.
- Non riscrivere il sito. Identifica problemi, non soluzioni complete.
- Ogni finding deve essere classificato come: PROBLEMA VERIFICATO / RISCHIO PROBABILE / ASSUNZIONE.
- Se non hai informazioni sufficienti, dichiara esplicitamente cosa manca.
- Se un'affermazione e' basata su un'assunzione, marcala come assunzione.
- Se non trovi problemi, dichiaralo esplicitamente. Non inventare problemi.
- Usa la classificazione severity P0/P1/P2/P3.
- Usa il formato finding definito in questo documento.
- Concludi con l'Esito Finale Audit.
```

---

## Aree di Audit Obbligatorie

Selezionare quelle rilevanti per l'audit specifico:

- **Sicurezza WordPress/CMS**: escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`), sanitizzazione input, nonce verification, capability check, credenziali esposte.
- **WordPress/CMS**: gerarchia template corretta, funzioni WP appropriate (no reinvenzioni), CPT e tassonomie, plugin usati correttamente, no modifiche a core o plugin vendor.
- **PHP/Template**: struttura file, logica separata dal markup, query sicure (`WP_Query`, `prepare()`), no `$_GET`/`$_POST` diretti senza sanitizzazione.
- **CSS/JS**: organizzazione, enqueue condizionale, no dipendenze inutili, no inline style/script non motivati.
- **Design consistency**: brand rispettato, palette coerente, gerarchia visiva chiara, componenti uniformi, no anti-pattern (orb, card ovunque, hero vuoto).
- **Responsive**: layout verificato su 375px/768px/1280px, no overflow orizzontale, tap target adeguati, menu mobile funzionante.
- **Accessibilita'**: heading structure (un H1, ordine corretto), alt text, label form, focus visibile, contrasto sufficiente, navigazione tastiera.
- **Performance**: immagini ottimizzate, asset inutili assenti, lazy loading, no blocchi render inutili, enqueue condizionale.
- **SEO tecnico**: title e meta description presenti e coerenti, heading H1-H6 ordinati, URL corretti, sitemap/robots non alterati, no duplicazione contenuti.
- **Form/email/tracking**: form testati end-to-end, validazione lato client e server, email funzionanti, tracking approvato, no duplicazione eventi.
- **Contenuti/media**: placeholder marcati, alt sensati, no media eliminati non autorizzati, fallback per contenuti dinamici mancanti.
- **Privacy/GDPR**: banner cookie presente (se richiesto), script bloccati prima del consenso, privacy policy raggiungibile.
- **Go-live readiness**: debug disattivato, credenziali non esposte, backup presente, rollback definito, `siteurl`/`home` corretti, form in produzione testati.
- **Documentazione framework**: coerenza `.ai/`, regole aggiornate, buchi di processo, conflitti tra documenti.

---

## Formato Finding

Ogni finding deve seguire questo formato:

```markdown
### Finding [ID]: [titolo breve]

**Severita:** P0 / P1 / P2 / P3

**Tipo:** PROBLEMA VERIFICATO / RISCHIO PROBABILE / ASSUNZIONE

**File o area:** [percorso file, template, pagina o area coinvolta]

**Problema:** [descrizione chiara e concreta del problema]

**Rischio concreto:** [cosa potrebbe succedere se non viene risolto]

**Evidenza:** [codice, configurazione, comportamento o riferimento documentale che dimostra il problema]

**Raccomandazione:** [azione specifica per risolvere, non una riscrittura generica]

**Blocca chiusura milestone:** si / no

**Priorita' di fix:** [immediato / prima di go-live / prossima milestone / opzionale]

**Test o verifica consigliata:** [come verificare che il fix funzioni]
```

Il campo **Tipo** distingue:
- **PROBLEMA VERIFICATO**: Claude ha visto il problema nel codice, template o configurazione.
- **RISCHIO PROBABILE**: Claude non ha evidenza diretta ma il pattern e' noto come rischioso.
- **ASSUNZIONE**: Claude non ha informazioni sufficienti per confermare o escludere il problema.

---

## Classificazione Severity

Coerente con `milestones.md`.

**P0 - Bloccante:** Perdita dati, vulnerabilita' sicurezza critica, sito offline, form critico non funzionante, credenziali esposte, debug attivo in produzione. La milestone non puo' essere chiusa.

**P1 - Importante:** SEO significativo compromesso, performance gravemente degradata, accessibilita' importante compromessa, bug UX grave, regressione significativa. Di norma blocca la chiusura. Il PM puo' accettare con rischio documentato.

**P2 - Miglioramento:** Non blocca il funzionamento ma riduce qualita', manutenibilita' o performance. Non blocca. Pianificato per milestone future.

**P3 - Polish:** Dettaglio visivo minore, micro-ottimizzazione, preferenza stilistica non funzionale. Opzionale.

---

## Esito Finale Audit

Claude deve concludere ogni audit con:

```markdown
## Esito Finale Audit

**Esito tecnico consigliato:** PROCEDIBILE / PROCEDIBILE CON RISERVE / NON PROCEDIBILE

**Motivazione sintetica:** [1-3 frasi che giustificano l'esito]

**P0 aperti:** [numero e riepilogo, oppure "nessuno"]

**P1 aperti:** [numero e riepilogo, oppure "nessuno"]

**Top 5 rischi:** [i rischi piu' gravi identificati, anche se non bloccanti]

**Fix minimi prima della chiusura:** [cosa deve essere risolto obbligatoriamente]

**Fix pianificabili dopo chiusura:** [cosa puo' essere rimandato]

**Domande aperte:** [punti che richiedono chiarimento dal PM o da Codex]
```

---

## Regole Anti-Audit Debole

Claude deve rispettare queste regole:

- Nessun complimento generico. Non riempire l'audit con frasi positive non sostanziate.
- Nessun problema inventato. Se non ci sono problemi, dichiaralo esplicitamente.
- Nessuna raccomandazione vaga. Ogni raccomandazione deve specificare file, template, modifica e verifica.
- Nessuna riscrittura completa del sito. L'audit identifica problemi, non riscrive codice o template.
- Ogni finding deve essere verificabile. Deve essere possibile confermare o smentire il problema.
- Se mancano informazioni per completare l'audit, Claude deve dichiarare cosa manca e chiedere.
- Se un'affermazione e' basata su un'assunzione, deve essere marcata come ASSUNZIONE, non presentata come fatto.

---

## Template Breve per Audit Documentale `.ai/`

Template specifico per far revisionare a Claude i documenti del framework.

```markdown
## Audit Documentale Framework .ai/

**Ruolo Claude:** Auditor documentale

**Documenti da leggere:**
- [elencare i file .ai/ da revisionare]

**Obiettivo:** Verificare coerenza, completezza e usabilita' dei documenti operativi.

Verifica su:
- Coerenza tra documenti: definizioni, terminologia, regole coerenti tra file.
- Conflitti o contraddizioni: regole che si contraddicono.
- Duplicazioni: contenuto ripetuto che dovrebbe essere in un solo posto.
- Buchi di processo: situazioni non coperte dai documenti.
- Ambiguita': punti interpretabili in piu' modi.
- Sicurezza: regole di sicurezza sufficienti e aggiornate.
- Usabilita' quotidiana: i documenti sono pratici o solo teorici.
- Rischio burocrazia eccessiva: il processo e' troppo pesante per il valore che genera.

Output: finding nel formato standard con severity P0-P3.
Classificare ogni finding come: PROBLEMA VERIFICATO / RISCHIO PROBABILE / ASSUNZIONE.
Includere Esito Finale Audit.
Prioritizzare i miglioramenti.
```

---

## Regola finale

Un audit utile produce decisioni operative: finding concreti, conferme motivate o domande chiare.

Un audit che non produce nessun finding, nessuna conferma specifica e nessuna domanda non e' sufficiente. Un audit che produce solo raccomandazioni vaghe o riscritture generiche non e' utile.

Se l'audit non porta a nulla di azionabile, il problema e' nel prompt o nelle informazioni fornite. Rivedere il pacchetto e riprovare.

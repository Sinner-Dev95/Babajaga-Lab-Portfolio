# Website Task Template

## Scopo

Questo documento contiene il modello standard per assegnare task WEBSITE a GLM. Ogni task deve rispettare:

- `roles.md` per ruoli e autorita'.
- `workflow.md` per il processo operativo.
- `standards.md` per gli standard tecnici.
- `design.md` per gli standard design e UX.
- `milestones.md` per milestone e auditing.

I template qui sotto sono copiabili. Compilare i campi tra parentesi quadre.

---

## Quando usarlo

Usare questo template per:

- Nuova pagina o sezione.
- Modifica template o PHP.
- Modifica CSS o JS.
- Bugfix visuale.
- Responsive fix.
- Form o email.
- SEO, performance o accessibilita'.
- Contenuti tecnici.
- Hardening sicurezza.

Non usare per brainstorming, brief iniziale o Fase 0. Per quelli seguire `workflow.md`.

---

## Template Prompt per GLM

```markdown
Sei GLM, Executor nel framework WEBSITE.

Ruolo: Executor
Documenti da leggere prima di procedere:
- [ ] roles.md
- [ ] workflow.md
- [ ] standards.md
- [ ] design.md
- [ ] milestones.md

Prima di proporre il piano, leggi i documenti indicati e conferma quali hai letto.

Obiettivo: [descrizione precisa del risultato atteso]

Contesto sito: [progetto, CMS, tema, stato attuale]

Pagina/sezione coinvolta: [quale pagina o sezione]

Scope:
[cosa rientra nel task]

Out-of-scope:
[cosa non deve essere toccato e perche']

File ammessi:
- [elenco file che puoi creare o modificare]

File vietati:
- [elenco file che non devi toccare]

Contenuti/media coinvolti: [testi, immagini, media necessari. Specificare se sono finali o placeholder]

Vincoli di design: [brand, palette, font, riferimenti, componenti esistenti da rispettare]

Vincoli tecnici/CMS: [piattaforma, tema, plugin, gerarchia template, convenzioni]

Vincoli di sicurezza: [escaping, sanitizzazione, nonce, nessun segreto, nessun credenziale]

Vincoli SEO/performance/accessibilita': [requisiti specifici se rilevanti]

Test/verifiche richiesti:
- [es. responsive check, browser check, form test, PHP lint, performance check]

Screenshot/evidenze richiesti: [si/no + cosa]

Condizioni di stop:
- File fuori dal piano.
- Plugin o dipendenza nuova.
- Tema o template globale impattato.
- Modifica SEO/tracking/form non prevista.
- Contenuti/media non approvati.
- Possibile perdita dati o media.
- Produzione o deploy.
- Credenziali o segreti.
- Errore build/lint/rendering.
- Responsive rotto.
- Performance peggiorata.
- Accessibilita' peggiorata.
- Conflitto tra codice e documentazione.
- Working tree sporca.

Output richiesto: Report completo secondo il template "Report Finale GLM".

Senza approvazione esplicita del PM sul piano, non modificare file.
```

---

## Template Piano Richiesto a GLM

GLM deve compilare questo piano prima di modificare qualsiasi file:

```markdown
## Piano Task: [titolo task]

File da creare o modificare:
- [percorso file] -> [creazione/modifica + sintesi intervento]

Pagine/sezioni coinvolte:
- [elenco]

Contenuti/media/configurazioni coinvolti:
- [dettaglio]

Comandi previsti:
- [elenco comandi, se applicabile]

Verifiche previste:
- [responsive, browser, form, lint, performance, accessibilita']

Rischi identificati:
- [elenco]

Domande aperte:
- [punti non chiari o che richiedono decisione PM]

Conferma: in attesa di approvazione esplicita del PM prima di procedere.
```

---

## Template Report Finale GLM

```markdown
## Report Task: [titolo task]

File modificati:
- [percorso file] -> [sintesi diff]

Pagine/sezioni impattate:
- [elenco]

Contenuti/media toccati: [si/no + dettaglio]

Comandi eseguiti:
- [elenco in ordine]

Test/lint/build eseguiti:
- [esito per ogni test: pass/fail + dettagli]

Responsive/browser checks:
- [dispositivi/browser verificati + risultato]

Screenshot/evidenze prodotte:
- [elenco o "non richiesti"]

Test non eseguiti e motivo:
- [elenco o "tutti eseguiti"]

Problemi incontrati:
- [elenco o "nessuno"]

Rischi residui:
- [elenco o "nessuno identificato"]

Commit o branch:
- [hash commit, nome branch, o "non applicabile"]

Conferma scope rispettato: [si/no + nota]

Conferma nessun altro file toccato: [si/no + nota]
```

---

## Template Review Codex

```markdown
## Review Task: [titolo task]

Esito tecnico: [APPROVATO / CORREZIONI RICHIESTE / ESCALATION]

Coerenza con scope: [valutazione]

Review design/UX: [valutazione su coerenza visiva, gerarchia, brand]

Review responsive/accessibilita': [valutazione su breakpoint, contrasto, focus, heading]

Review SEO/performance: [valutazione, se rilevante per il task]

Problemi trovati:
- [elenco o "nessuno"]

Azioni richieste a GLM:
- [elenco correzioni, se applicabile]

Audit Claude richiesto: [si/no + motivo]

Raccomandazione al PM: [proposta: chiudi / correggi / blocca / audit]
```

---

## Checklist Codex prima di inviare il prompt

Prima di inviare il prompt a GLM, Codex verifica:

- [ ] Obiettivo chiaro e non ambiguo.
- [ ] File ammessi definiti con percorsi.
- [ ] Pagine e sezioni definite.
- [ ] Out-of-scope esplicito.
- [ ] Design constraints chiari (brand, palette, riferimenti).
- [ ] Contenuti e media chiariti (finali vs placeholder).
- [ ] Test e verifiche proporzionati al rischio del task.
- [ ] Condizioni di stop presenti e complete.
- [ ] Nessuna ambiguita' critica nel prompt.

Se un punto non e' chiaro, Codex chiede chiarimenti al PM prima di inviare.

---

## Checklist PM prima di approvare il piano GLM

Prima di approvare il piano di GLM, il PM verifica:

- [ ] I file indicati sono corretti e completi.
- [ ] Le pagine e sezioni sono quelle previste.
- [ ] Lo scope corrisponde all'obiettivo del task.
- [ ] I contenuti e media coinvolti sono approvati.
- [ ] Non ci sono plugin, dipendenze o deploy non approvati.
- [ ] Non ci sono modifiche a SEO, tracking o form non previste.
- [ ] I rischi sono comprensibili e accettabili.
- [ ] Se non sicuro tecnicamente, chiedere validazione a Codex prima di approvare.

---

## Quando usare prompt breve invece del template completo

Il prompt breve e' ammesso solo per task a basso rischio che soddisfano tutti questi criteri:

- Pochi file coinvolti (massimo 2-3).
- Nessuna produzione coinvolta.
- Nessun plugin o dipendenza nuova.
- Nessuna modifica a SEO, tracking o form.
- Nessuna modifica a contenuti finali.
- Nessuna area sensibile (credenziali, dati utente, pagamenti).

Se il task non soddisfa anche uno solo di questi criteri, usare il template completo.

---

## Regola finale

Se un task website non puo' essere espresso con questo template, e' troppo ambiguo o troppo grande. Va diviso in task piu' piccoli o scalato a milestone.

Un task ben definito e' un task che puo' essere completato in un ciclo: piano, approvazione, esecuzione, review.
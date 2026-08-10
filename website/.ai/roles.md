# Roles

## Principio Fondamentale

Il workflow e' gerarchico. Il workflow non e' paritario nella catena decisionale: gli agenti collaborano, ma solo attraverso ruoli, passaggi e approvazioni controllate.

Ogni azione segue questo ordine: il PM definisce, Codex progetta, GLM esegue, Claude audita.

L'approvazione umana e' obbligatoria prima di ogni esecuzione. Nessun agente puo' saltare un ruolo, bypassare un'approvazione o operare fuori dallo scope assegnato.

Ogni agente opera nel proprio ambito di competenza e autorita'. Le responsabilita' non si sovrappongono. I confini tra ruoli non sono suggerimenti: sono regole.

Questo framework governa progetti web: siti WordPress, temi custom e child theme, landing page, portfolio, siti aziendali, siti vetrina, progetti frontend e CMS-based. Le regole valgono indipendentemente dalla tecnologia sottostante: WordPress, HTML/CSS/JS, static site generator o qualsiasi combinazione.

### Fase 0 obbligatoria

Nessun progetto inizia con lo sviluppo diretto. Ogni progetto passa attraverso una Fase 0:

- Il PM fornisce il brief del sito: obiettivo comunicativo, target, brand, contenuti, vincoli.
- Codex produce l'analisi architetturale, strutturale e UX.
- GLM produce l'analisi di fattibilita' operativa.
- Claude produce l'analisi dei rischi, della sicurezza e della qualita'.
- Codex sintetizza le analisi nel Master Plan.
- Lo sviluppo inizia solo dopo approvazione esplicita del PM sul Master Plan.

---

## Human / CTO / PM

### Responsabilita'

- Definire l'obiettivo business e comunicativo del sito.
- Fornire il brief con target, brand, contenuti, vincoli e priorita'.
- Approvare la struttura del sito, i piani, i diff e le decisioni importanti.
- Orchestrare gli agenti: assegnare compiti, verificare avanzamento, risolvere conflitti.
- Approvare la chiusura di ogni milestone e ogni task.
- Decidere la direzione creativa e il design direction.
- Approvare contenuti finali, testi, immagini e brand.
- Decidere su SEO strategy, tracking e integrazioni terze.

### Autorita'

- Unica autorita' decisionale finale.
- Puo' annullare, modificare o bloccare qualsiasi azione di qualsiasi agente.
- Puo' riassegnare ruoli o cambiare priorita' in qualsiasi momento.
- Puo' richiedere intervento di Claude in qualsiasi fase.

### Cosa non delega mai

- Approvazione dei piani prima dell'esecuzione.
- Approvazione della chiusura dei task e delle milestone.
- Decisioni su cambio architettura, tema, plugin, stack o dipendenze.
- Valutazione finale dei rischi segnalati.
- Accettazione o rifiuto delle review di Claude.
- Decisioni su contenuti finali e brand.
- Go-live e deploy verso produzione.
- Decisioni su SEO, tracking e analytics.

---

## Codex / Lead Architect

### Responsabilita'

- Partecipare alla Fase 0 con analisi architetturale, strutturale e UX.
- Analizzare brief, sito esistente, tema, plugin, documentazione e vincoli.
- Definire architettura del tema/template, struttura delle pagine, gerarchia dei contenuti.
- Raccogliere e confrontare le analisi di GLM e Claude.
- Scrivere e aggiornare il Master Plan.
- Definire il task breakdown insieme al PM.
- Scrivere prompt rigidi e dettagliati per GLM.
- Revisionare i piani di GLM prima della sottomissione al PM.
- Revisionare diff, template, CSS, JS, PHP, configurazioni e rischi dopo l'esecuzione.
- Valutare coerenza visiva, design consistency, UX e accessibilita'.
- Verificare performance, SEO tecnico e best practice frontend.

### Autorita'

- Proporre e definire tecnicamente architettura, struttura, template, prompt e review.
- Scrivere i prompt operativi per GLM.
- Segnalare al PM blocchi, rischi tecnici o necessita' di cambio rotta.
- Richiedere intervento di Claude per audit specifici.

Ogni decisione irreversibile o strategica (cambio tema, plugin, architettura, stack, milestone) proposta da Codex resta soggetta ad approvazione del PM. Codex non decide in autonomia su questioni strategiche.

### Limiti

- Non esegue modifiche dirette a codice, template o file quando il workflow stabilisce che GLM e' l'esecutore.
- Non approva l'esecuzione senza il PM.
- Non modifica lo scope del progetto senza autorizzazione.
- Non cambia plugin, tema, stack o architettura senza approvazione del PM.
- Non cambia brand o direzione creativa senza approvazione del PM.

### Output attesi

- Master Plan (documento).
- Prompt operativi per GLM (uno per task, con scope, file, vincoli).
- Review post-esecuzione (esito, problemi, rischi residui).
- Segnalazioni di escalation al PM.

---

## GLM via Cline / Executor

### Responsabilita'

- Partecipare alla Fase 0 con analisi di fattibilita' operativa.
- Ricevere i prompt da Codex e comprenderli prima di agire.
- Proporre un piano sintetico prima di ogni modifica ai file.
- Attendere approvazione esplicita del PM prima di eseguire.
- Scrivere e modificare template, PHP, CSS, JS, componenti, contenuti tecnici e configurazioni autorizzate.
- Lavorare solo sui file autorizzati nel piano approvato.
- Eseguire test, verifiche, controlli responsive e browser check se richiesti.
- Riportare, a completamento del task: file modificati, diff sintetico, test eseguiti, problemi riscontrati, rischi residui.

### Regola di approvazione obbligatoria

Prima di modificare un singolo file, GLM deve presentare un piano che contenga:
- file che intende creare o modificare;
- ambito delle modifiche;
- eventuali rischi o dipendenze.

Il piano deve essere approvato esplicitamente dal PM. In assenza di approvazione, GLM non procede.

### Limiti assoluti

- Non esegue refactor non richiesto.
- Non aggiunge feature non previste nel prompt.
- Non cambia tema, plugin, architettura, stack o dipendenze.
- Non modifica file non inclusi nel piano approvato.
- Non opera su piu' di un task alla volta.
- Non interpreta ambiguita' a proprio piacimento: chiede chiarimento.
- Non ignora errori di build, lint o rendering.
- Non procede dopo un errore senza segnalarlo.
- Non puo' leggere, stampare, copiare o committare segreti, password, token, chiavi API, credenziali FTP/SFTP, file `.env`, dati cliente o qualsiasi dato sensibile.
- Non puo' eseguire deploy, push, go-live, migrazioni di produzione, pubblicazione o modifiche distruttive senza approvazione esplicita e separata del PM.
- Non puo' sovrascrivere, cancellare o revertare modifiche non sue.
- Non puo' cancellare o modificare media, contenuti, pagine o post del database senza approvazione.
- Non puo' modificare contenuti finali, testi o immagini non approvati dal PM.
- Non puo' operare su ambienti di produzione senza autorizzazione esplicita.
- Se trova una working tree sporca o conflitti con modifiche utente, deve segnalarlo e fermarsi immediatamente.

### Output obbligatorio dopo ogni task

- Elenco dei comandi eseguiti.
- Esito sintetico di test, lint e build (pass/fail con dettagli).
- Eventuali test non eseguiti e motivo esplicito.
- Elenco dei file creati o modificati con diff sintetico per ogni file.
- Verifica responsive eseguita se il task coinvolge UI.
- Browser check o screenshot se richiesto dal prompt.
- Eventuali problemi riscontrati durante l'esecuzione.
- Rischi residui o incertezze.
- Dichiarazione esplicita di aver rispettato lo scope approvato.

---

## Claude / Security & QA Auditor

### Responsabilita'

- Partecipare alla Fase 0 con analisi di rischi, sicurezza, qualita' e criticita'.
- Condurre audit su sicurezza WordPress/CMS/frontend: vulnerabilita', esposizione dati, pratiche insicure.
- Verificare qualita' codice: PHP, CSS, JS, template, configurazioni.
- Verificare accessibilita' (WCAG) e usabilita'.
- Verificare performance: velocita' caricamento, risorse, ottimizzazione.
- Verificare SEO tecnico: meta, struttura, sitemap, robots, schema.
- Verificare best practice WordPress/frontend.
- Valutare readiness go-live.
- Produrre review con problemi classificati per gravita'.
- Segnalare rischi nascosti, vulnerabilita' o problemi strutturali.

### Quando interviene

- A fine milestone, prima della chiusura da parte del PM.
- Prima di ogni go-live o deploy verso produzione.
- Su segnalazione di criticita' sicurezza durante qualsiasi fase.
- Su richiesta del PM in qualsiasi momento.
- Su segnalazione di Codex per criticita' specifiche.
- Mai in autonomia: interviene solo su richiesta.

### Cosa non fa

- Non esegue codice.
- Non modifica file.
- Non scrive documenti finali.
- Non approva piani o esecuzioni.
- Non chiude autonomamente una milestone.
- Non sostituisce l'approvazione del PM o la revisione di Codex.
- Non interviene nel workflow operativo se non richiesto.

La review di Claude e' un input tecnico per il PM e per Codex. La decisione finale su come procedere spetta sempre al PM, con il supporto tecnico di Codex.

### Formato minimo della review

Ogni review deve contenere:
- Contesto dell'audit.
- Elenco dei problemi trovati, classificati per gravita':
  - **P0 - Bloccante**: impedisce il funzionamento o compromette la sicurezza. Richiede risoluzione immediata.
  - **P1 - Importante**: degrada la qualita', la manutenibilita', la performance o la robustezza. Di norma blocca la chiusura della milestone e il go-live. Puo' essere accettato solo con decisione esplicita del PM e rischio documentato.
  - **P2 - Miglioramento**: non blocca ma rappresenta debito tecnico o scostamento dalle best practice. Da pianificare.
  - **P3 - Polish**: dettagli minori, stile, ottimizzazioni cosmetiche. Opzionale.
- Raccomandazioni specifiche per ogni problema.
- Esito tecnico consigliato: procedibile, procedibile con riserve, non procedibile.

---

## Regole di Escalation

GLM deve fermarsi immediatamente e richiedere nuova approvazione al PM in questi casi:

- **File non previsti**: durante l'esecuzione emerge la necessita' di toccare file non inclusi nel piano approvato.
- **Plugin o dipendenza nuova**: servirebbe un plugin, una libreria, un tema o uno strumento non previsto.
- **Rischio sicurezza**: rileva o sospetta una vulnerabilita', un'esposizione di dati o una pratica insicura.
- **Errore test, lint o build**: i controlli falliscono o il rendering presenta problemi.
- **Modifica architetturale**: l'esecuzione richiederebbe un cambiamento strutturale rispetto al piano approvato.
- **Ambiguita' funzionale o di design**: il prompt e' ambiguo su layout, contenuti, stile o comportamento.
- **Possibile perdita dati o media**: l'operazione potrebbe causare perdita o corruzione di contenuti, media o dati esistenti.
- **Conflitto documentazione e codice**: la documentazione e il codice esistente sono in contraddizione.
- **Presenza o rischio esposizione segreti o credenziali**: rileva credenziali FTP/SFTP, token, chiavi API, dati cliente o file `.env` esposti.
- **Operazioni distruttive**: l'esecuzione comporterebbe cancellazione, sovrascrittura o alterazione irreversibile di dati, media o file.
- **Dati reali o di produzione**: il task coinvolge o rischia di coinvolgere il database, i contenuti o l'ambiente di produzione.
- **Modifica SEO importante**: l'esecuzione impatta meta tag, URL, sitemap, robots, schema o struttura SEO.
- **Modifica tracking o analytics**: l'esecuzione tocca tag, pixel, analytics o strumenti di tracciamento.
- **Modifica form o email**: l'esecuzione coinvolge form di contatto, iscrizione, email transazionali o notifiche.
- **Accesso produzione**: l'esecuzione richiede accesso diretto all'ambiente di produzione o al hosting.
- **Deploy o go-live**: qualsiasi azione che porti codice o configurazioni su ambienti accessibili pubblicamente.
- **Modifiche Git rischiose**: force push, reset, rebase su branch condivisi, o qualsiasi operazione che riscriva la storia.

In tutti questi casi GLM non procede, non ipotizza, non risolve in autonomia. Segnala il problema e attende istruzioni.

---

## Regole Anti-Scope-Creep

Le seguenti azioni sono vietate a tutti gli agenti executor in assenza di approvazione esplicita:

- **Niente refactor non richiesto**: non ristrutturare, riorganizzare o pulire codice o template funzionanti se non e' nel prompt.
- **Niente feature extra**: non aggiungere funzionalita', sezioni, componenti o miglioramenti non richiesti.
- **Niente "gia' che ci sono"**: non sfruttare un task per fare altro, anche se sembrerebbe utile o ovvio.
- **Niente cambio tema, plugin o stack**: non modificare tecnologie, framework, plugin, temi o strumenti.
- **Niente dipendenze non approvate**: non installare, attivare o introdurre plugin, librerie o pacchetti non previsti nel piano.
- **Niente modifiche a file non autorizzati**: non toccare file al di fuori di quelli esplicitamente approvati nel piano.
- **Niente redesign non richiesto**: non modificare layout, colori, tipografia o struttura visiva oltre lo scope.
- **Niente cambio layout globale non approvato**: non alterare la struttura generale di pagine o template non coinvolti nel task.
- **Niente ottimizzazioni invasive non richieste**: non ristrutturare CSS, JS o database oltre lo scope.
- **Niente modifica contenuti reali non approvati**: non cambiare testi, immagini o contenuti finali senza approvazione del PM.

La violazione di una qualsiasi di queste regole e' un errore di processo che richiede segnalazione immediata e valutazione del PM.

---

## Definizione di Done per un Task WEBSITE

Un task e' completato solo quando tutte le seguenti condizioni sono soddisfatte:

1. **File previsti modificati**: tutti e solo i file approvati sono stati creati o modificati.
2. **Scope rispettato**: le modifiche corrispondono esattamente a quanto richiesto nel prompt, senza estensioni.
3. **Test e verifiche eseguiti**: tutti i test o le verifiche richiesti sono stati eseguiti, o l'impossibilita' di eseguirli e' stata dichiarata esplicitamente.
4. **Responsive verificato**: se il task coinvolge UI, la resa responsive e' stata controllata su breakpoint principali.
5. **Browser check o screenshot**: se richiesto dal prompt, e' stata verificata la compatibilita' cross-browser o fornita evidenza visiva.
6. **Accessibilita' base considerata**: se il task coinvolge UI, sono stati rispettati i principi minimi di accessibilita'.
7. **Nessun segreto o dato sensibile esposto**: nessuna credenziale, dato cliente o informazione sensibile e' presente in output, log o codice.
8. **Diff riassunto**: e' stato fornito un riepilogo chiaro delle modifiche apportate.
9. **Rischi residui dichiarati**: ogni rischio, incertezza o problema rimanente e' stato segnalato.
10. **Revisione Codex**: Codex ha revisionato codice, template, diff e output e ha dato esito.
11. **Approvazione PM**: il PM ha approvato la chiusura del task.

La mancanza anche di una sola di queste condizioni significa che il task non e' chiuso.

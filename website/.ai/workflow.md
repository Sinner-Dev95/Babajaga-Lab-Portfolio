# Workflow

## Principio operativo

Nessun progetto sito e nessun task inizia direttamente con modifiche a file, template, CSS, JS, contenuti, plugin o configurazioni.

Ogni azione segue una catena obbligata: brief, analisi, piano, approvazione, esecuzione, review.

La definizione dei ruoli, delle autorita' e dei limiti di ogni agente e' in `roles.md`. Questo documento definisce il processo operativo: le fasi, la sequenza, gli input e gli output.

---

## Fase 0 - Avvio Progetto Website

Ogni progetto website passa attraverso una Fase 0 obbligatoria. Nessuna riga di codice, nessun template, nessun contenuto viene creato prima del completamento di questa fase.

La Fase 0 serve per:
- Nuovo sito o landing page.
- Redesign significativo.
- Migrazione da un tema, CMS o piattaforma a un'altra.
- Nuova sezione grande o area funzionale.
- Cambio stack, tema o plugin principale.

Sequenza:

1. Il PM fornisce il brief iniziale (obiettivo comunicativo, target, brand, contenuti, vincoli).
2. Codex produce l'analisi architetturale, strutturale e UX.
3. GLM produce l'analisi di fattibilita' operativa.
4. Claude riceve il brief e le analisi disponibili, poi produce l'analisi dei rischi, della sicurezza e della qualita'.
5. Codex confronta le tre analisi e produce il Master Plan (architettura, struttura pagine, template, plugin, milestone, task breakdown, rischi).
6. Il PM approva il Master Plan o richiede modifiche.
7. Lo sviluppo inizia solo dopo approvazione esplicita del PM.

La Fase 0 puo' essere iterata. Se il PM richiede modifiche al Master Plan, Codex rielabora e ripresenta.

---

## Input del PM

Per avviare un task, il PM deve fornire un input valido. Un input valido contiene:

- **Obiettivo**: cosa deve essere ottenuto, in termini business o comunicativi.
- **Target**: pubblico di riferimento.
- **Brand e direzione visiva**: linee guida, riferimenti, tono.
- **Contenuti disponibili**: testi, immagini, media pronti o da produrre.
- **Pagine e sezioni coinvolte**: quali parti del sito sono interessate.
- **Vincoli tecnici e CMS**: piattaforma, tema, plugin, hosting, limiti.
- **Vincoli SEO**: requisiti di ottimizzazione, meta, struttura URL.
- **Vincoli performance e accessibilita'**: requisiti di velocita', compatibilita', usabilita'.
- **Out-of-scope**: cosa non deve essere fatto.
- **Priorita'**: urgenza relativa rispetto ad altri task.
- **Zone vietate**: file, sezioni o configurazioni che non devono essere toccati.

Un input incompleto o ambiguo non avvia il processo. Codex o GLM possono richiedere chiarimenti al PM prima di procedere.

---

## Prompt di Codex per GLM

Codex traduce l'input del PM in un prompt operativo per GLM. Il prompt e' il contratto di esecuzione: definisce esattamente cosa GLM deve fare e cosa non deve fare.

Il prompt deve contenere:

- **Obiettivo del task**: descrizione precisa del risultato atteso.
- **Scope**: confine chiaro dell'intervento.
- **File ammessi**: elenco dei file che GLM puo' creare o modificare.
- **File vietati**: elenco dei file che GLM non deve toccare.
- **Pagine e sezioni coinvolte**: parti del sito interessate.
- **Vincoli di design**: regole su layout, colori, tipografia, spaziature.
- **Vincoli tecnici**: pattern, convenzioni, struttura template, compatibilita'.
- **Vincoli di sicurezza**: restrizioni su dati, credenziali, operazioni rischiose.
- **Vincoli SEO, accessibilita' e performance**: requisiti specifici se rilevanti.
- **Test e verifiche richiesti**: cosa GLM deve eseguire per validare il lavoro.
- **Condizioni di stop**: situazioni in cui GLM deve fermarsi senza procedere.
- **Output finale richiesto**: formato e contenuto del report di chiusura.

Nessun prompt incompleto arriva a GLM. Codex revisiona il prompt prima della consegna.

---

## Piano obbligatorio di GLM

Prima di modificare qualsiasi file, GLM deve presentare un piano al PM.

Il piano deve contenere:

- File da creare o modificare, con percorso completo.
- Modifiche previste per ogni file, in forma sintetica.
- Contenuti, media o configurazioni coinvolti.
- Comandi che prevede di eseguire.
- Verifiche previste (responsive, browser, performance, accessibilita').
- Rischi identificati.
- Domande aperte o punti non chiari.

Codex revisiona il piano di GLM prima della sottomissione al PM.

Senza approvazione esplicita del PM, GLM non puo' procedere.

Il piano e' vincolante: se durante l'esecuzione GLM devia dal piano, deve fermarsi e richiedere nuova approvazione.

---

## Formato Approvazione PM

L'approvazione del PM deve seguire queste regole:

- Deve essere scritta e inequivocabile.
- Deve fare riferimento al piano specifico che sta approvando.
- Deve usare una formula chiara, ad esempio "approvo il piano".
- Nessuna approvazione generica, implicita o basata su silenzio.
- Go-live, deploy, pubblicazione o modifiche a produzione richiedono approvazione separata e esplicita del PM, anche se il piano operativo e' stato approvato.

---

## Esecuzione di GLM

Durante l'esecuzione, GLM rispetta queste regole:

- Tocca solo i file approvati nel piano.
- Esegue un solo task alla volta.
- Non esegue redesign o modifiche visive al di fuori dello scope.
- Non modifica contenuti finali, testi o immagini non approvati dal PM.
- Non introduce plugin, dipendenze o librerie nuove non approvate.
- Non esegue modifiche a SEO, tracking, analytics, form o email fuori dallo scope approvato.
- Non esegue deploy, push, go-live o operazioni distruttive senza approvazione separata del PM.
- Non legge, stampa, copia o committa credenziali FTP/SFTP, token, password, chiavi API o dati sensibili.
- Si ferma in caso di errore, ambiguita' o rischio.
- Si ferma se la working tree e' sporca o se rileva conflitti con modifiche utente.

Qualsiasi violazione di queste regole durante l'esecuzione e' un errore di processo.

---

## Output finale di GLM

Al completamento del task, GLM deve riportare:

- File modificati o creati, con percorso completo.
- Sintesi diff per ogni file.
- Comandi eseguiti, in ordine.
- Esito di test, lint e build (pass/fail con dettagli).
- Browser check e responsive check eseguiti, se il task coinvolge UI.
- Screenshot forniti, se richiesti dal prompt.
- Eventuali test non eseguiti e motivo esplicito.
- Problemi incontrati durante l'esecuzione.
- Rischi residui o incertezze.
- Conferma esplicita di aver rispettato lo scope approvato.
- Conferma che nessun altro file e' stato toccato.

L'output e' il rendiconto del task. Senza output completo, il task non passa alla review.

---

## Review di Codex

Codex revisiona l'output di GLM: diff, template, PHP, CSS, JS, configurazioni e coerenza con il piano approvato.

La review copre:

- Diff e correttezza tecnica del codice.
- Template e struttura delle pagine.
- Coerenza visiva e design consistency.
- UX e flussi utente.
- Verifica responsive su breakpoint principali.
- Accessibilita' base.
- Performance (peso pagine, risorse, velocita').
- SEO tecnico (meta, heading, URL, schema se rilevante).
- Sicurezza (escape, sanitizzazione, esposizione dati).
- Rispetto dello scope approvato.

Dopo la review, Codex puo':

- Approvare tecnicamente il task e proporre la chiusura al PM.
- Richiedere correzioni a GLM (nuovo piano, nuova approvazione).
- Richiedere un audit a Claude per criticita' specifiche.
- Segnalare un blocco al PM se riscontra problemi gravi.

La review di Codex e' tecnica. La chiusura del task resta sotto l'autorita' del PM.

---

## Chiusura del Task

Un task e' chiuso solo quando tutte le seguenti condizioni sono soddisfatte:

1. GLM ha completato l'esecuzione e fornito l'output completo.
2. Codex ha revisionato codice, template, diff e test.
3. Eventuali correzioni richieste da Codex sono state eseguite e verificate.
4. I controlli richiesti (responsive, browser, performance, accessibilita') sono stati eseguiti.
5. Il PM approva la chiusura.

La mancanza di una sola di queste condizioni significa che il task resta aperto.

La Definition of Done completa e' in `roles.md`.

---

## Intervento di Claude

Claude non interviene in ogni task. Il suo intervento e' mirato e su richiesta.

Claude interviene:

- A fine milestone, per audit completo prima della chiusura.
- Prima di ogni go-live o deploy verso produzione.
- Su segnalazione di criticita' sicurezza durante qualsiasi fase.
- Su criticita' performance o accessibilita'.
- Su criticita' SEO tecnico.
- Su richiesta diretta del PM.
- Su richiesta di Codex per questioni tecniche specifiche.

Claude produce audit tecnici con classificazione dei problemi per gravita'. Non modifica file, non approva piani, non chiude task. Il suo output e' un input per le decisioni del PM e di Codex.

---

## Regole di Stop

Il workflow si ferma immediatamente in questi casi:

- **File non previsti**: necessita' di toccare file fuori dal piano approvato.
- **Plugin o dipendenza nuova**: necessita' di un plugin, libreria o strumento non previsto.
- **Tema o template globale**: l'intervento impatta il tema base o template trasversali.
- **Contenuti, media o database**: l'intervento coinvolge o rischia di alterare contenuti, media o tabelle del database.
- **SEO importante**: l'operazione impatta meta tag, URL, sitemap, robots, schema o struttura SEO.
- **Tracking o analytics**: l'operazione tocca tag, pixel, analytics o strumenti di tracciamento.
- **Form o email**: l'operazione coinvolge form di contatto, iscrizione, email transazionali o notifiche.
- **Produzione o accesso hosting**: il task richiede o rischia di coinvolgere l'ambiente di produzione.
- **Deploy o go-live**: qualsiasi azione verso ambienti accessibili pubblicamente.
- **Credenziali o segreti**: presenza o rischio di esposizione di FTP/SFTP, password, token, chiavi API, dati cliente.
- **Errore build, lint o rendering**: i controlli falliscono o il rendering presenta problemi evidenti.
- **Responsive rotto**: il layout non funziona su breakpoint principali dopo le modifiche.
- **Accessibilita' peggiorata**: le modifiche riducono l'accessibilita' rispetto allo stato precedente.
- **Performance peggiorata**: le modifiche aumentano significativamente il peso o i tempi di caricamento.
- **Conflitto tra codice e documentazione**: contraddizione non risolvibile in autonomia.
- **Working tree sporca**: file non previsti o conflitti con modifiche utente.
- **Possibile perdita dati o media**: l'operazione potrebbe causare perdita o corruzione di contenuti, media o dati.

In tutti questi casi l'agente attivo si ferma, segnala il problema e attende istruzioni dal PM.

---

## Procedura Emergenza / Hotfix Website

Questa procedura si applica quando il sito e' in stato di emergenza:

- Sito offline o inaccessibile.
- Form o email critico non funzionante.
- Vulnerabilita' di sicurezza attiva o sotto attacco.
- Errore grave in produzione che impatta gli utenti.
- Problema SEO critico emerso dopo il go-live.

Processo:

1. Il PM dichiara formalmente l'emergenza.
2. Codex propone un fix minimo e circoscritto.
3. Il PM approva il fix rapido.
4. GLM esegue solo il fix approvato, nient'altro.
5. GLM documenta cosa e' stato fatto, cosa e' cambiato e lo stato attuale.
6. Dopo la stabilizzazione, Codex fa review e, se necessario, si richiede audit Claude.

La procedura di emergenza non sostituisce il workflow normale. E' un'eccezione controllata, documentata e seguita da review.

---

## Gestione Working Tree Sporca

Se GLM rileva che la working tree contiene file non previsti o modifiche non allineate al piano:

1. GLM si ferma e segnala i file coinvolti.
2. Codex fa il triage: identifica cosa e' sicuro conservare, cosa va ripristinato, cosa richiede decisione.
3. Il PM decide come procedere.
4. Il cleanup viene eseguito solo dopo autorizzazione esplicita.
5. GLM riparte solo con un nuovo piano approvato.

Nessun agente opera su una working tree sporca senza autorizzazione.

---

## Ambienti: Locale, Staging e Produzione

Il workflow website distingue tre ambienti. GLM opera solo negli ambienti approvati.

**Locale**: ambiente di sviluppo del developer. GLM puo' operare in locale con piano approvato.

**Staging**: ambiente di pre-produzione. GLM puo' operare in staging con piano e approvazione separata del PM.

**Produzione**: ambiente pubblico. GLM non puo' operare in produzione senza approvazione separata ed esplicita del PM. L'approvazione del piano operativo non include mai l'approvazione a operare in produzione.

### Trasferimento da Staging a Produzione (WordPress)

Il passaggio staging → produzione e' un task dedicato, non parte dell'esecuzione normale. Richiede:

1. Approvazione esplicita del PM per il deploy.
2. Backup verificato dell'ambiente di produzione prima del trasferimento.
3. Rollback pianificato e documentato.

Considerazioni WordPress specifiche per il trasferimento:

- `siteurl` e `home` vanno aggiornati per riflettere il dominio di produzione.
- Il `wp-config.php` di produzione usa credenziali e configurazioni separate da staging. Non copiare il `wp-config.php` di staging in produzione.
- I percorsi assoluti nei content del database (URL immagini, link) vanno aggiornati con Search & Replace per il dominio di produzione. Usare strumenti approvati (es. WP-CLI `search-replace`).
- Le migrazioni di database devono essere eseguite con backup pre e post.
- Cache e CDN vanno svuotati dopo il deploy.
- I plugin di cache e sicurezza vanno configurati per l'ambiente di produzione.
- Trasferire e sincronizzare `wp-content/uploads` quando necessario.
- Verificare integrita' dei media dopo il trasferimento.
- Verificare che gli URL dei media puntino al dominio corretto dopo il search-replace.
- Nessun go-live se immagini o media critici risultano rotti.

Nessun trasferimento staging → produzione avviene senza piano specifico approvato dal PM.

---

## Regola Anti-Autopilota

Nessun agente deve continuare per iniziativa propria quando il task cambia rispetto al piano approvato.

Il buon senso non sostituisce l'autorizzazione. L'iniziativa personale non sostituisce l'approvazione.

Ogni deviazione dal piano, ogni estensione dello scope, ogni modifica a layout, contenuto, SEO, plugin, tracking, form o produzione richiede un nuovo passaggio attraverso PM e Codex.

Un agente che prosegue oltre i confini del piano approvato sta violando il workflow, anche se il risultato sembra corretto.
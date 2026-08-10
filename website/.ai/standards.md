# Website Technical Standards

## Relazione con design.md

Per ogni task che coinvolge UI, sia `standards.md` che `design.md` devono essere letti. I due documenti si complementano:

- `standards.md` definisce i requisiti tecnici: sicurezza, performance, accessibilita', SEO, responsive.
- `design.md` definisce gli standard visivi: brand, layout, tipografia, componenti.

In caso di conflitto tra i due documenti, il PM decide. La risoluzione va riportata nel piano del task.

---

## Principio generale

Ogni sito deve essere sicuro, veloce, accessibile, responsive, manutenibile, coerente col brand e pronto per uso reale.

Un sito che funziona solo su desktop del developer, che espone dati sensibili, che peggiora il SEO o che rompe su mobile non e' pronto. La qualita' tecnica non e' un optional: e' il requisito minimo.

Questi standard si applicano a tutti i progetti website: WordPress, temi custom, child theme, landing page, portfolio, siti aziendali, siti vetrina, frontend e CMS-based.

---

## Sicurezza by Default

La sicurezza non si aggiunge dopo. Deve essere presente dalla prima riga.

- Nessun segreto, credenziale FTP/SFTP, token, chiave API, file `.env` o dato sensibile nel codice, nei log, nell'output o nelle chat.
- Nessun dato cliente nei log, nell'output o nelle risposte degli agenti.
- Le configurazioni sensibili stanno fuori dal codice: environment variables, file di configurazione non versionati, secret manager.
- Principio del minimo privilegio: ogni componente, utente o processo ha solo i permessi necessari.
- Debug e modalita' sviluppo disabilitati in produzione. Nessuna informazione di debug visibile all'utente finale.
- Gli errori non devono rivelare percorsi server, stack trace, configurazioni o dettagli interni.
- Backup verificato prima di qualsiasi operazione rischiosa su contenuti, database o configurazioni.
- Plugin e dipendenze installati solo se approvati dal PM e verificati per sicurezza e manutenzione.

---

## Gestione Operativa Credenziali

- Credenziali FTP/SFTP/SSH, hosting, API e database non devono mai essere condivise in chat, prompt, log o codice.
- Usare password manager, vault o strumento sicuro approvato dal PM.
- GLM non deve chiedere o stampare segreti.
- L'accesso operativo deve avvenire tramite ambiente gia' configurato, variabili ambiente non versionate o intervento diretto del PM.
- Accessi temporanei vanno revocati o ruotati quando non servono piu'.
- Ogni dubbio su credenziali ferma il task.

---

## WordPress / CMS Standards

Quando il progetto usa WordPress o un CMS, queste regole sono obbligatorie.

- Usare child theme o struttura approvata dal Master Plan. Non modificare mai il tema parent direttamente.
- Non modificare mai il core di WordPress. Non modificare mai file di plugin vendor. Queste modifiche vengono perse al primo aggiornamento e creano vulnerabilita'.
- I template devono rispettare la gerarchia WordPress. Nomi file, struttura e priorita' corretti.
- Usare le funzioni WordPress appropriate: `wp_enqueue_style`, `wp_enqueue_script`, `get_template_part`, `the_permalink`, `home_url`, ecc. Non reinventare funzioni che WordPress fornisce.
- Custom Post Type, tassonomie e campi custom devono essere documentati: dove sono definiti, come si usano, quali dati gestiscono.
- Shortcode e plugin hardcoded solo se approvati e con fallback quando possibile. Un sito non deve rompersi se un plugin viene disattivato.
- Nessuna modifica diretta al database di produzione. Qualsiasi alterazione passa da script, migration o procedura approvata.
- Aggiornamenti di plugin, tema o core solo come task dedicato, con backup preventivo e test post-aggiornamento.

---

## PHP / Template Security

Ogni riga PHP deve trattare i dati come non fidati fino a prova contraria.

- Escaping obbligatorio su ogni output: `esc_html()` per testo, `esc_attr()` per attributi, `esc_url()` per URL, `wp_kses()` per HTML, `esc_js()` per inline JS. Nessun echo diretto di dati non fidati.
- Sanitizzazione obbligatoria su ogni input: `sanitize_text_field()`, `sanitize_email()`, `absint()`, `wp_kses_post()`, ecc. Validare e pulire prima di salvare.
- Nonce verification (`wp_verify_nonce`) e capability check (`current_user_can()`) per ogni azione sensibile: form, AJAX, operazioni su dati.
- Query sicure: usare `WP_Query`, `prepare()` per query dirette, mai concatenare input utente in SQL.
- Nessun include o require dinamico basato su input utente senza validazione rigorosa.
- Nessun file upload senza validazione di tipo, dimensione e nome.
- Nessun `echo` diretto di variabili da `$_GET`, `$_POST`, `$_REQUEST` o cookie senza sanitizzazione ed escaping.
- Separare logica PHP e markup HTML dove possibile. Template puliti, logica nei file appropriati.

---

## Frontend Structure

Il codice frontend deve essere organizzato, manutenibile e non invadente.

- HTML semantico: usare tag corretti (`header`, `nav`, `main`, `section`, `article`, `footer`). Non usare `div` quando esiste un tag semantico.
- CSS organizzato e coerente: nomenclatura chiara (BEM o convenzione approvata), no selettori fragili, no override con `!important` salvo necessita' motivata.
- JavaScript progressivo e non invasivo: il contenuto deve essere accessibile anche senza JS quando possibile. Interazioni come enhancement.
- Evitare dipendenze frontend inutili: non importare una libreria intera per un effetto CSS o una singola funzione.
- Componenti e sezioni riutilizzabili: se qualcosa si ripete, diventa un componente, non un copia-incolla.
- Nessun CSS globale invasivo senza approvazione. Una regola che impatta tutto il sito e' un rischio.
- Evitare inline style e inline script salvo necessita' tecnica specifica e documentata.
- Rispettare il design system esistente se presente. Se non esiste, mantenere coerenza con lo stile corrente.

---

## Design Consistency

La coerenza visiva e' parte della qualita' tecnica.

- Rispettare brand, palette, tipografia, spacing e componenti definiti. Non introdurre colori, font o stili non previsti.
- Non introdurre redesign non richiesto. Se il layout funziona, non cambiarlo per estetica.
- Sezioni nuove coerenti con il resto del sito: stessi margini, stessi componenti, stessa lingua visiva.
- Immagini e media coerenti con il contenuto reale del sito. Niente foto generiche che stonano col brand.
- Evitare effetti decorativi inutili: animazioni, parallax, transizioni complesse che non aggiungono valore e peggiorano performance.
- Mantenere gerarchia visiva chiara: H1 per titolo pagina, heading ordinati, testo leggibile, sezioni distinguibili.
- CTA e navigazione chiare: l'utente deve capire dove e' e dove puo' andare.
- Non sacrificare leggibilita' per estetica. Testo troppo piccolo, contrasto insufficiente, spaziature assenti sono difetti tecnici.

---

## Responsive e Cross-Browser

Un sito che funziona solo su un browser o solo su desktop non e' pronto.

- Layout verificato su mobile, tablet e desktop. Breakpoint principali considerati e testati.
- Breakpoint minimi di riferimento: 375px (mobile), 768px (tablet), 1280px (desktop).
- Browser di riferimento: Chrome (mobile), Safari (mobile), Firefox (desktop), Chrome (desktop).
- Nessun overflow orizzontale involontario. Se il sito scrolla lateralmente, c'e' un bug.
- Testo leggibile su mobile: dimensione minima, line-height sufficiente, niente testo illeggibile in colonne strette.
- Immagini e media responsive: `srcset`, `sizes`, aspect-ratio, nessuna immagine che esce dal contenitore.
- Menu, header e footer verificati su tutti i breakpoint. La navigazione deve funzionare su mobile.
- Browser check quando richiesto dal prompt o dal workflow.
- Screenshot o evidenze visive quando richiesti dal prompt.
- Non rompere layout esistenti. Se una modifica impatta altre pagine, verificarlo.

---

## Accessibilita'

L'accessibilita' non e' un extra. E' un requisito di qualita'.

- Heading structure coerente: un H1 per pagina, heading ordinati senza saltare livelli.
- Alt text per immagini informative. Immagini decorative con alt vuoto. Mai alt generici come "immagine".
- Label per ogni campo form. Il campo deve essere associato alla sua label.
- Focus visibile su tutti gli elementi interattivi. Se si naviga con tastiera, si deve vedere dove si e'.
- Contrasto sufficiente: testo, icone, elementi interattivi. Rispettare i ratio minimi.
- Navigazione tastiera per elementi interattivi: link, bottoni, menu, modali, tab.
- Attributi ARIA solo quando servono. Non aggiungere aria-label a elementi che gia' hanno testo visibile.
- Niente interazioni solo hover. Ogni azione disponibile via hover deve essere disponibile anche via click o tastiera.
- Errori form accessibili: messaggi di errore associati al campo, annunciati agli screen reader.
- WCAG come riferimento. Non serve compliance completa su ogni task, ma le basi sono obbligatorie.

---

## SEO Tecnico

Il SEO tecnico e' responsabilita' dello sviluppo, non solo del marketing.

- Title e meta description coerenti con il contenuto della pagina. Non lasciare title vuoti o generici.
- Heading H1-H6 ordinati e gerarchici. Un H1 per pagina.
- URL e permalink non modificati senza approvazione esplicita. Un URL che cambia perde indicizzazione.
- Sitemap, robots.txt e schema markup non toccati senza scope esplicito.
- Immagini con alt sensati e descrittivi, non keyword-stuffed.
- Performance considerata come fattore SEO: velocita' di caricamento, Core Web Vitals.
- Canonical e redirect solo se approvati. Un redirect errato danneggia il posizionamento.
- Se cambiano URL, permalink o struttura sito, serve una mappa redirect old -> new approvata dal PM.
- Redirect 301 approvati e verificati prima del go-live.
- Canonical verificati su pagine principali.
- 404 principali controllati dopo modifiche a URL o struttura.
- Strumenti WordPress per redirect (plugin, rewrite rules) solo se approvati nel piano.
- Verifica con crawl o manual check prima del go-live quando la struttura URL cambia.
- Evitare duplicazione contenuti evitabile: contenuto accessibile da un solo URL canonical.
- Dati strutturati (schema) se richiesti dal brief, implementati correttamente e validati.
- Tracking SEO (Search Console, plugin SEO) non alterato fuori dallo scope approvato.

---

## Performance

Un sito lento perde utenti e posizionamento.

- Immagini ottimizzate: formato giusto, dimensioni corrette, compressione ragionevole. Nessuna immagine 2MB per un thumbnail.
- Evitare asset inutili: CSS, JS, font, immagini non usati non devono essere caricati.
- CSS e JS caricati solo dove servono. Conditional enqueue quando applicabile.
- Enqueue condizionale: se uno script serve solo in una pagina, caricarlo solo li'.
- Lazy loading dove sensato: immagini sotto il fold, iframe, contenuti pesanti.
- Evitare librerie pesanti per piccoli effetti. Un carousel non ha bisogno di un framework completo.
- Attenzione a font e terze parti: Google Fonts, analytics, chat, social widget. Ogni risorsa esterna ha un costo.
- Non introdurre blocchi render inutili: CSS critico inline, JS defer o async quando possibile.
- Misurare quando possibile: Lighthouse, PageSpeed, peso pagina, numero richieste. Non ottimizzare a naso.

---

## Form, Email e Tracking

Form, email e tracking sono aree sensibili: coinvolgono dati utente e comunicazione.

- Form testati end-to-end: compilazione, validazione, invio, ricezione. Un form che non arriva e' un difetto critico.
- Validazione lato client e lato server. Messaggi errore chiari, specifici e vicini al campo.
- Protezione spam e captcha se rilevante. Honeypot, reCAPTCHA, o soluzione approvata.
- Email e notifiche testate: conferma utente, notifica admin, email transazionali.
- Dati form trattati con cautela: sanitizzazione, escaping, nessun log di dati sensibili.
- Tracking, analytics e pixel installati solo se approvati dal PM. Niente tracking non autorizzato.
- Non duplicare eventi tracking. Un evento tracciato due volte e' un dato corrotto.
- Consenso privacy e cookie considerato se rilevante. Banner, opt-in, blocco script prima del consenso.

---

## Contenuti e Media

I contenuti sono responsabilita' del PM. Gli agenti li gestiscono con cautela.

- Non modificare contenuti finali senza approvazione del PM. Testi, titoli, descrizioni sono del PM.
- Non cancellare media dal filesystem o dal database senza approvazione.
- Immagini con dimensioni e peso ragionevoli per il contesto. Adattare al formato d'uso.
- Nomi file sensati quando possibile: descrittivi, lowercase, senza spazi o caratteri speciali.
- Contenuti coerenti con brand e target. Se il tono e' formale, non usare linguaggio informale.
- Placeholder evidenti e non confondibili con contenuti finali. Usare `[LOREM IPSUM]` o marcatura chiara.
- Hardcoded ID media o post solo se motivati e documentati. I numeri magici sono fragili.
- Fallback quando contenuti dinamici mancano: nessuna sezione vuota senza gestione.

---

## Plugin, Dipendenze e Terze Parti

Ogni dipendenza e' un rischio. Ogni plugin e' manutenzione futura.

- Preferire strumenti e plugin gia' presenti nello stack. Non introdurre duplicati.
- Plugin nuovi solo se necessari, approvati e valutati.
- Valutare manutenzione, sicurezza, peso, compatibilita' e licenza prima di introdurre una dipendenza.
- Evitare plugin per funzioni banali: un snippet PHP o un po' di CSS spesso bastano.
- Aggiornamenti major di plugin o tema solo come task dedicato, con backup e test.
- CDN e risorse terze versionate quando possibile. Niente `@latest` non fissato.
- Nessun codice esterno non verificato: copiare snippet da Stack Overflow senza verificarli e' un rischio.
- Licenze considerate: niente software con licenza incompatibile nel progetto.

---

## Hosting, Deploy e Configurazione

L'infrastruttura e' area sensibile. Errori qui sono costosi.

- Separare locale, staging e produzione. Configurazioni specifiche per ambiente.
- Nessun deploy o go-live senza approvazione separata e esplicita del PM.
- Backup verificato prima di deploy rischiosi. Il backup esiste ed e' ripristinabile.
- Rollback considerato: se il deploy va male, come si torna indietro?
- Credenziali mai in codice, chat o log. Mai.
- Percorsi locali hardcoded vietati nel codice. Usare path relativi o configurazione ambiente.
- Configurazioni ambiente documentate: cosa serve, dove gira, quali variabili.
- Cache e CDN considerate: configurazioni corrette, purge quando necessario.
- Produzione non usata per esperimenti. Le prove si fanno in locale o staging.

---

## Test e Verifiche

Nessun task e' pronto senza verifiche proporzionate al rischio.

- Controlli proporzionati al rischio: un fix CSS richiede meno verifiche di un plugin nuovo.
- PHP lint, build e lint quando disponibili e rilevanti.
- Browser e responsive check per ogni modifica UI.
- Form test end-to-end quando coinvolti.
- Performance check quando la modifica impatta risorse o caricamento.
- Accessibility check base per modifiche UI: heading, alt, contrasto, focus.
- SEO check quando la modifica impatta struttura, URL, meta o contenuti indicizzabili.
- Dichiarare test non eseguiti e motivo esplicito. Non tacere su cosa non e' stato verificato.
- Niente "pronto" senza verifiche. Se non e' stato verificato, non e' pronto.

---

## Definition of Website Technical Ready

Una modifica e' tecnicamente pronta solo se soddisfa tutte queste condizioni:

1. **Scope rispettato**: le modifiche corrispondono al piano approvato, senza estensioni.
2. **Nessun segreto esposto**: nessuna credenziale, token o dato sensibile nel codice, nei log o nell'output.
3. **Sicurezza base rispettata**: escaping, sanitizzazione, nonce, permission check dove richiesto.
4. **Responsive verificato**: se il task coinvolge UI, la resa su breakpoint principali e' stata controllata.
5. **Accessibilita' considerata**: se il task coinvolge UI, heading, alt, contrasto e focus sono stati verificati.
6. **SEO non peggiorato**: la modifica non rompe title, meta, heading, URL o struttura esistente.
7. **Performance non degradata**: la modifica non introduce regressione evidente di velocita' o peso.
8. **Form e tracking testati**: se coinvolti, form, email e tracking funzionano come previsto.
9. **Contenuti e media protetti**: nessun contenuto finale o media cancellato o alterato senza approvazione.
10. **Test e verifiche dichiarati**: tutti i controlli eseguiti e non eseguiti sono nel report.
11. **Rischi residui dichiarati**: ogni incertezza o problema rimanente e' segnalato.
12. **Codex puo' revisionare con evidenze**: l'output contiene diff, test e informazioni sufficienti per una review tecnica completa.

La mancanza di una sola di queste condizioni significa che la modifica non e' tecnicamente pronta.
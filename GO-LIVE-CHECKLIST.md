# Babajaga V2 — Release e go-live checklist

Usare solo dopo il completamento della roadmap in `BABAJAGA_V2.md`. Release candidate, merge su `main` e go-live sono approvazioni distinte.

## Repository e release

- [ ] Working tree pulita e branch atteso verificato.
- [ ] Release candidate revisionata sul branch `redesign/babajaga-v2`.
- [ ] Diff verso `main` revisionato; nessun file inatteso, segreto o artefatto locale.
- [ ] Nessuna credenziale, `.env`, `wp-config.php` o configurazione SFTP tracciata.
- [ ] Commit atomici e messaggi coerenti.
- [ ] Human review completata.
- [ ] Audit finale completato, con nessun P0 e nessun P1 non accettato.
- [ ] Merge su `main` approvato separatamente.
- [ ] Piano di backup e rollback verificato prima del deploy.

## Contenuti e portfolio

- [ ] Copy pubblico approvato dal PM; nessun marker tecnico o testo legacy residuo.
- [ ] Total Femininity, ENPA Torino, Jolly Joker e Lucrezia Stampi verificati nel CMS.
- [ ] Ogni case study ha ruolo, contesto, contributo, media, stack e risultati solo se verificabili.
- [ ] Featured image, poster, fallback e ordine progetti verificati.
- [ ] Alt text informativi o decorativi corretti; nessun duplicato inutile.
- [ ] Nessun contenuto o media cancellato/migrato senza approvazione.

## Rotte e WordPress

- [ ] `/`, `/progetti/`, ogni single project, `/servizi/` se mantenuta e `/#contatti` raggiungibili.
- [ ] Navigation, logo, CTA, anchor e footer verificati.
- [ ] CPT e permalink funzionanti; flush rewrite rules solo se necessario e approvato.
- [ ] ACF opzionale: output valido sia con campi presenti sia con fallback.
- [ ] Parent Blocksy e plugin non modificati direttamente.
- [ ] `WP_DEBUG` disattivato in produzione e nessun errore PHP/JS visibile.
- [ ] HTTPS, `siteurl` e `home` corretti.

## Responsive brutal QA

- [ ] 320 × 568.
- [ ] 360 × 640.
- [ ] 375 × 667 — iPhone SE 2020, CRITICAL.
- [ ] 390 × 844.
- [ ] 430 × 932.
- [ ] 768, 834 e 1024 di larghezza.
- [ ] 1024 × 600 — CRITICAL height stress test.
- [ ] 1280 × 720 — CRITICAL.
- [ ] 1366 × 768 — CRITICAL.
- [ ] 1440 × 900, 1536 × 864 e 1920 × 1080.
- [ ] 125% browser zoom su small laptop.
- [ ] 200% zoom accessibility.
- [ ] Nessun overflow orizzontale, contenuto nascosto o composizione dipendente da altezza enorme.

## Accessibilita' e browser

- [ ] Un H1 per pagina e gerarchia heading coerente.
- [ ] Landmark, link, button e form semanticamente corretti.
- [ ] Navigazione tastiera completa, focus visibile e nessun keyboard trap.
- [ ] Target touch adeguati e menu usabile a 320 × 568.
- [ ] Contrasto WCAG AA verificato con la palette finale.
- [ ] `prefers-reduced-motion` mantiene contenuto, gerarchia e azioni comprensibili.
- [ ] Chrome desktop/mobile, Firefox desktop e Safari mobile verificati quando disponibili.

## Motion e performance

- [ ] Brand intro solo prima visita/sessione, senza attesa artificiale o replay page-to-page.
- [ ] Hero e contenuto visibili in caso di errore/disabilitazione JavaScript.
- [ ] Nessun layout shift causato da intro, font o media.
- [ ] Nessun scroll hijacking o motion che ritarda lettura e azione.
- [ ] ScrollTrigger, se usato, verificato su resize, zoom, reduced-motion e contenuti dinamici.
- [ ] Immagini responsive, dimensioni dichiarate, lazy loading sotto la piega e peso adeguato.
- [ ] Font e script terzi approvati, versionati quando possibile e valutati per privacy/performance.
- [ ] Nessun CSS/JS legacy o dipendenza inutilizzata nel bundle finale.

## Form, privacy e SEO

- [ ] Form contatti testato end-to-end in staging e produzione: invio, ricezione, errori e successo.
- [ ] Fallback valido se Forminator o l'ID form non sono disponibili.
- [ ] Privacy Policy raggiungibile vicino al form o nel footer.
- [ ] Cookie/consenso verificati per CDN, analytics, tracking, captcha e servizi terzi.
- [ ] Nessun tracking o script non approvato prima del consenso richiesto.
- [ ] Title, meta description, canonical, Open Graph, sitemap e robots verificati.
- [ ] Redirect 301 definiti e testati per ogni URL modificato o rimosso.
- [ ] Nessun 404 critico o contenuto duplicato noto.

## Go-live

- [ ] Backup staging e produzione completati e ripristinabili.
- [ ] Procedura di rollback assegnata e verificata.
- [ ] Deploy approvato separatamente dal PM.
- [ ] Smoke test post-deploy completato su rotte, form, media, navigation e console.
- [ ] Monitoraggio iniziale concordato.

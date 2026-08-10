# Go-Live Checklist

Checklist breve per chiudere il portfolio Babajaga-Lab. Non sostituisce `BABAJAGA_DEPLOY_MASTER_PLAN.md` o `website/.ai/milestones.md`.

## P0 - Bloccanti

- [ ] Verificare che `.vscode/sftp.json` non sia tracciato o condiviso, senza leggerne/stamparne il contenuto.
- [ ] Se c'e' dubbio su credenziali FTP/SFTP, ruotarle prima del go-live.
- [ ] Confermare che non ci siano credenziali, token, API key o dati sensibili nel progetto.
- [ ] Verificare form contatti end-to-end: invio, ricezione email, messaggi errore/successo.
- [ ] Linkare Privacy Policy vicino al form o nel footer.
- [ ] Verificare cookie/privacy se sono presenti CDN, analytics, tracking, captcha o servizi terzi.
- [ ] Verificare che home, `/progetti/`, singoli progetti e `/#contatti` siano raggiungibili.
- [ ] Nessun P0 aperto da audit Codex/Claude.

## P1 - Prima del go-live

- [ ] Copy hero coerente con Marco: personale, concreto, non da agenzia generica.
- [ ] Servizi allineati a competenze reali e lavori dimostrabili.
- [ ] Case study con ruolo, obiettivo, stack, scelte e risultato.
- [ ] Title e meta description definiti sulle pagine principali tramite plugin SEO o configurazione WP.
- [ ] Heading verificati: un H1 per pagina, ordine coerente.
- [ ] Alt immagini verificati: informativi dove serve, decorativi vuoti dove duplicano testo.
- [ ] Focus visibile e navigazione tastiera verificati.
- [ ] Responsive check su 375px, 768px, 1280px.
- [ ] Browser check almeno su Chrome desktop/mobile e Safari mobile se disponibile.
- [ ] Performance immagini e asset verificata: niente risorse inutilmente pesanti.
- [ ] Nessun P1 non accettato esplicitamente dal PM.

## P2 - Pianificabili

- [ ] Uniformare microcopy CTA tra home, servizi e portfolio.
- [ ] Decidere se pagina servizi resta pubblica, entra in nav o resta solo raggiungibile da URL.
- [ ] Valutare fallback piu' robusto per form se Forminator o ID form non sono disponibili.
- [ ] Documentare campi ACF portfolio usati davvero.
- [ ] Valutare self-host font/asset terzi post go-live.
- [ ] Preparare screenshot finali per archivio interno.

## Rotte da verificare

- [ ] `/`
- [ ] `/#contatti`
- [ ] `/servizi/`
- [ ] `/progetti/`
- [ ] ogni singolo progetto portfolio
- [ ] Privacy Policy
- [ ] eventuale Cookie Policy

## Approvazione

- [ ] Review Codex completata.
- [ ] Audit Claude completato se richiesto o prima del go-live.
- [ ] Rischi residui documentati.
- [ ] PM approva milestone.
- [ ] PM approva go-live separatamente.


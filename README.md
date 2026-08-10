# Babajaga Lab Portfolio

Child theme WordPress/Blocksy per il portfolio di Marco Marraro. Il redesign V2 e' sviluppato sul branch `redesign/babajaga-v2`; `main` resta la baseline stabile.

## Source of truth

Un agente deve leggere, in questo ordine:

1. `AGENTS.md` — workflow, autorita', sicurezza e standard operativi;
2. `BABAJAGA_V2.md` — target, art direction, architettura, copy/motion policy, responsive matrix e roadmap;
3. `BABAJAGA_HOMEPAGE_V2.md` — blueprint approvabile di homepage, griglia, gallery, spazi e responsive;
4. `BABAJAGA_GSAP.md` — source of truth del motion system V2;
5. il task corrente approvato;
6. `GO-LIVE-CHECKLIST.md` solo per release candidate e go-live.

La history Git conserva piani, prompt e copy precedenti. Non usarli come regole attive.

## Stack

- WordPress con parent theme Blocksy;
- PHP template;
- CSS custom, mobile-first;
- JavaScript vanilla;
- CPT `portfolio` con archive e single;
- ACF opzionale con fallback nativi.

Non e' presente una pipeline npm/composer nel repository.

## File principali

- `front-page.php` — homepage;
- `template-parts/home/` — hero e Selected Work correnti;
- `archive-portfolio.php` — archivio `/progetti/`;
- `single-portfolio.php` — case study;
- `page-servizi.php` — pagina servizi legacy;
- `functions.php` — enqueue e integrazione tema;
- `assets/inc/cpt-porfolio.php` — CPT portfolio;
- `assets/css/design-system.css` — foundation CSS corrente, non ancora V2;
- `assets/css/homepage.css`, `portfolio.css`, `services.css` — stili per superficie;
- `assets/js/main.js` — configurazione USAL legacy;
- `assets/js/custom-cursor.js` — cursor legacy/candidate for removal.

## Workflow essenziale

Ogni task termina con QA, report e stop per human review. Commit, push, merge e deploy richiedono istruzioni separate. Per le regole complete leggere `AGENTS.md`.

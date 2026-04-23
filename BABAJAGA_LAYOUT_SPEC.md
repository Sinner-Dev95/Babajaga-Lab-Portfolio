# BABAJAGA PORTFOLIO
Specifica di Layout — Per Roo Code
WordPress · Blocksy Child · HTML/CSS/JS · Vanilla · Plugin Forms

# 0. Contesto del Progetto


| Progetto | Babajaga Portfolio — Tema Child Blocksy |
| --- | --- |
| Obiettivo | Portfolio professionale per junior Web Developer (6-12 mesi) |
| Tecnologie | WordPress, PHP, HTML, CSS (no framework), JS vanilla |
| Tema Parent | Blocksy |
| Form | Contact Form 7 o WPForms (shortcode in PHP) |
| Stile | Editoriale-minimalista ispirato a Tinloof.com |
| File entry CSS | design-system.css → homepage.css (in questo ordine) |
| File JS | assets/js/main.js (vanilla, modulare) |
| Template WP | front-page.php (pagina principale) |


# 1. Design System — design-system.css


## 1.1 Font

Font principale: "Syne" (Google Fonts) — sans-serif geometrica, carattere forte e moderno.
Alternativa accettata: "DM Sans" se Syne non disponibile.
NON usare: Inter, Roboto, Arial, system-ui.
Import Google Fonts da mettere in functions.php (wp_enqueue_style):
```
https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&display=swap
```

## 1.2 Colori

Palette rigorosa, solo bianco/nero/grigio. Zero colori brand. Zero gradienti.
```css
--color-bg:          #FFFFFF;
--color-text:        #0A0A0A;    /* quasi-nero per headline */
--color-text-body:   #1A1A1A;    /* testo paragrafi */
--color-text-muted:  #6B6B6B;    /* descrizioni, meta, label */
--color-border:      #E5E5E5;    /* linee divisorie orizzontali */
--color-border-dark: #0A0A0A;    /* bordi bottoni e loghi */
--color-btn-bg:      #0A0A0A;    /* sfondo bottone CTA */
--color-btn-text:    #FFFFFF;    /* testo bottone CTA */
```

## 1.3 Tipografia

```css
--font-family:       'Syne', sans-serif;
```
/* Headline principale Hero */
--text-hero:         clamp(3.5rem, 9vw, 7.5rem);
--weight-hero:       800;
--leading-hero:      1.05;
```
/* Titoli sezione (Featured work, Tech stack...) */
--text-h2:           clamp(2.2rem, 5vw, 4.5rem);
--weight-h2:         700;
--leading-h2:        1.1;
```
/* Sottotitoli card */
--text-h3:           1.125rem;   /* 18px */
--weight-h3:         700;
```
/* Corpo testo */
--text-body:         1rem;       /* 16px */
--weight-body:       400;
--leading-body:      1.6;
```
/* Label / Meta / Navigazione */
--text-sm:           0.875rem;   /* 14px */
```

## 1.4 Spacing

Sistema a 8px. Usa SOLO questi valori.
```css
--space-1:   0.5rem;    /*   8px */
--space-2:   1rem;      /*  16px */
--space-3:   1.5rem;    /*  24px */
--space-4:   2rem;      /*  32px */
--space-6:   3rem;      /*  48px */
--space-8:   4rem;      /*  64px */
--space-12:  6rem;      /*  96px */
--space-16:  8rem;      /* 128px */
--space-24: 12rem;      /* 192px */
```

## 1.5 Layout Container

```css
--container-max:     1440px;
--container-pad:     clamp(1.5rem, 5vw, 5rem);
```
/* Classe container globale */
.container {
width: 100%;
max-width: var(--container-max);
margin: 0 auto;
padding: 0 var(--container-pad);
}
```

## 1.6 Componenti Base — Reset e Bottoni

```css
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--color-bg); color: var(--color-text-body); font-family: var(--font-family); }
```
/* Bottone CTA principale — pill nera */
.btn {
display: inline-flex; align-items: center; justify-content: center;
padding: 0.6em 1.4em;
border-radius: 999px;
font-family: var(--font-family); font-size: var(--text-sm); font-weight: 700;
cursor: pointer; text-decoration: none; transition: opacity 0.2s;
}
.btn--dark  { background: var(--color-btn-bg); color: var(--color-btn-text); border: none; }
.btn--dark:hover { opacity: 0.8; }
.btn--link  { background: transparent; color: var(--color-text-muted); text-decoration: underline; }
```

# 2. Struttura Pagina — front-page.php

Ordine esatto delle sezioni dall'alto verso il basso:
- 1. <header> — Navigation bar
- 2. <section id="hero"> — Headline gigante
- 3. <section id="featured-work"> — Slider progetti
- 4. <section id="about"> — Chi sono (aggiunta rispetto Tinloof)
- 5. <section id="skills"> — Tecnologie che uso (= 'What we build' adattato)
- 6. <section id="tech-stack"> — Stack tecnico con icone
- 7. <section id="testimonials"> — Opzionale
- 8. <section id="contact"> — Form contatto
- 9. <footer> — Link e social

# 3. Sezione: Navigation


## 3.1 Layout Visual

Barra fissa in alto. Sfondo bianco. Bordo bottom sottile #E5E5E5 (appare dopo scroll via JS).
Desktop: logo a sinistra, menu a destra con CTA "Contact" pill nera.
Mobile: logo a sinistra, hamburger icon a destra (menu si apre in overlay o drawer).

## 3.2 HTML Semantico

```html
<header class="site-header" role="banner">
<div class="container site-header__inner">
<a href="/" class="site-header__logo" aria-label="Home">
<!-- SVG logo o testo 'babajaga' -->
</a>
<nav class="site-nav" aria-label="Navigazione principale">
<ul class="site-nav__list">
<li><a href="#about" class="site-nav__link">About</a></li>
<li><a href="#skills" class="site-nav__link">Skills</a></li>
<li><a href="#featured-work" class="site-nav__link">Work</a></li>
<li><a href="#contact" class="site-nav__link btn btn--dark">Contact</a></li>
</ul>
</nav>
<button class="hamburger" aria-label="Menu" aria-expanded="false">
<span></span><span></span>
</button>
</div>
</header>
```

## 3.3 CSS

```css
.site-header {
position: fixed; top: 0; left: 0; right: 0; z-index: 100;
background: var(--color-bg);
transition: border-color 0.3s;
border-bottom: 1px solid transparent;
}
.site-header.scrolled { border-bottom-color: var(--color-border); }
.site-header__inner {
display: flex; align-items: center; justify-content: space-between;
height: 64px;
}
.site-nav__list { display: flex; align-items: center; gap: var(--space-4); list-style: none; }
.site-nav__link { font-size: var(--text-sm); color: var(--color-text); text-decoration: none; }
.hamburger { display: none; }   /* visibile solo mobile */
```

## 3.4 JS

Aggiungi classe .scrolled all'header dopo 50px di scroll. Gestisci apertura/chiusura menu mobile con toggle classe .nav-open sul body.

# 4. Sezione: Hero


## 4.1 Layout Visual

Sezione altissima (min 80vh). Sfondo bianco. Zero immagini, zero decorazioni.
Headline occupa tutta la larghezza con font gigante (clamp 3.5rem → 7.5rem).
Sotto la headline: una riga di sottotitolo descrittivo (max 600px larghezza).
Sotto il sottotitolo: grande spazio vuoto prima della sezione successiva.
Mobile: stessa struttura, testo più piccolo ma ancora boldissimo.

## 4.2 Contenuto

- H1: breve e impattante — es. 'Costruisco esperienze web che funzionano.'
- Sottotitolo p: 1-2 frasi — chi sei, cosa fai, livello
- Nessun CTA nell'hero (il nav ha già Contact)

## 4.3 HTML

```html
<section id="hero" class="hero">
<div class="container hero__inner">
<h1 class="hero__headline">
Costruisco esperienze<br>web che funzionano.
</h1>
<p class="hero__sub">
Junior Web Developer — HTML, CSS, JS, WordPress.
Appassionato di performance e design pulito.
</p>
</div>
</section>
```

## 4.4 CSS

```css
.hero { padding: var(--space-24) 0 var(--space-16); }
.hero__headline {
font-size: var(--text-hero);
font-weight: var(--weight-hero);
line-height: var(--leading-hero);
color: var(--color-text);
max-width: 14ch;
margin-bottom: var(--space-6);
}
.hero__sub {
font-size: 1.125rem;
color: var(--color-text-muted);
max-width: 52ch;
line-height: var(--leading-body);
}
```

# 5. Sezione: Featured Work


## 5.1 Layout Visual

Titolo sezione h2 grande a sinistra + frecce navigazione < > a destra sulla stessa riga.
Sotto il titolo: linea divisoria orizzontale piena larghezza.
Ogni card progetto ha: nome progetto a sinistra, 'View project' link a destra, preview screenshot sotto.
Desktop: si vedono 1.5 card (la seconda è tagliata per indicare scroll orizzontale).
Mobile: scroll orizzontale touch, 1 card visibile alla volta.

## 5.2 Section Header (componente riutilizzabile)

Questo pattern header+divider si ripete in OGNI sezione. Estrarlo come componente:
```html
<div class="section-header">
<h2 class="section-header__title">Featured work</h2>
<div class="section-header__actions">
<button class="slider-prev" aria-label="Precedente">&#8249;</button>
<button class="slider-next" aria-label="Successivo">&#8250;</button>
</div>
</div>
<hr class="section-divider">
```

## 5.3 HTML Slider

```html
<section id="featured-work" class="section">
<div class="container">
<!-- section-header qui -->
<div class="projects-slider" role="list">
<article class="project-card" role="listitem">
<div class="project-card__meta">
<span class="project-card__name">Nome Progetto</span>
<a href="#" class="project-card__link">View project</a>
</div>
<div class="project-card__preview">
<img src="..." alt="Screenshot Nome Progetto" loading="lazy">
</div>
</article>
<!-- ripeti per ogni progetto -->
</div>
</div>
</section>
```

## 5.4 CSS Slider

```css
.projects-slider {
display: flex;
gap: var(--space-4);
overflow-x: auto;
scroll-snap-type: x mandatory;
-webkit-overflow-scrolling: touch;
scrollbar-width: none;   /* Firefox */
}
.projects-slider::-webkit-scrollbar { display: none; }
.project-card {
flex: 0 0 calc(65% - var(--space-2));  /* 1.5 card visibili */
scroll-snap-align: start;
}
@media (max-width: 768px) {
.project-card { flex: 0 0 90%; }
}
.project-card__meta {
display: flex; justify-content: space-between; align-items: baseline;
padding: var(--space-2) 0;
border-bottom: 1px solid var(--color-border);
margin-bottom: var(--space-2);
}
.project-card__name { font-weight: 700; font-size: var(--text-h3); }
.project-card__link { font-size: var(--text-sm); color: var(--color-text-muted); text-decoration: underline; }
.project-card__preview img { width: 100%; display: block; border-radius: 4px; }
```

## 5.5 Dati: Statico o Dinamico

Usa WordPress Custom Post Type 'portfolio'. In front-page.php usa WP_Query per estrarre i featured (meta _featured = 1). Se non usi CPT, hardcoda i progetti in PHP.

# 6. Sezione: About


## 6.1 Layout Visual

Sezione semplice. Titolo h2 grande + linea. Due colonne desktop: testo a sinistra (60%), foto/placeholder a destra (40%). Mobile: 1 colonna, testo prima.

## 6.2 HTML

```html
<section id="about" class="section">
<div class="container">
<!-- section-header -->
<div class="about__grid">
<div class="about__text">
<p>Paragrafo presentazione...</p>
</div>
<div class="about__image">
<img src="foto.jpg" alt="[Nome] — Web Developer" loading="lazy">
</div>
</div>
</div>
</section>
```

## 6.3 CSS

```css
.about__grid { display: grid; grid-template-columns: 3fr 2fr; gap: var(--space-8); align-items: start; margin-top: var(--space-6); }
.about__image img { width: 100%; display: block; filter: grayscale(20%); }
@media (max-width: 768px) { .about__grid { grid-template-columns: 1fr; } }
```

# 7. Sezione: Skills (= 'What I Build')


## 7.1 Layout Visual

Titolo h2 'Skills' o 'What I do' + link 'View all' a destra + linea divisoria.
Griglia di service-card. Desktop: 3 colonne. Tablet: 2. Mobile: 1.
Ogni card ha: bordo top sottile, titolo h3, descrizione breve.
Nessun box, nessun shadow, nessun background colorato.

## 7.2 HTML (service-card, componente riutilizzabile)

```html
<section id="skills" class="section">
<div class="container">
<!-- section-header con 'View all' link -->
<div class="services-grid">
<article class="service-card">
<hr class="service-card__rule">
<h3 class="service-card__title">Frontend Development</h3>
<p class="service-card__desc">HTML semantico, CSS moderno, JavaScript vanilla.</p>
</article>
<!-- altri service-card -->
</div>
</div>
</section>
```

## 7.3 CSS

```css
.services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--space-6) var(--space-4); margin-top: var(--space-6); }
.service-card__rule { border: none; border-top: 1px solid var(--color-border-dark); margin-bottom: var(--space-3); }
.service-card__title { font-size: var(--text-h3); font-weight: var(--weight-h3); margin-bottom: var(--space-2); }
.service-card__desc { font-size: var(--text-body); color: var(--color-text-muted); line-height: var(--leading-body); }
@media (max-width: 1024px) { .services-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px)  { .services-grid { grid-template-columns: 1fr; } }
```

## 7.4 Contenuto Suggerito (adatta alle tue competenze)

- Frontend Development — HTML, CSS, JS, responsive design
- WordPress Development — Temi custom, plugin, ACF, WooCommerce
- SEO Tecnico — Performance, Core Web Vitals, structured data
- Web Performance — Ottimizzazione caricamento, Lighthouse

# 8. Sezione: Tech Stack


## 8.1 Layout Visual

Titolo h2 + linea. Poi righe orizzontali, una per categoria.
Ogni riga: nome categoria a sinistra, icone + nomi tecnologie a destra. Bordo bottom tra ogni riga.
Desktop: tutto su una riga. Mobile: categoria sopra, tech sotto.

## 8.2 HTML

```html
<section id="tech-stack" class="section">
<div class="container">
<!-- section-header -->
<div class="tech-stack__list">
<div class="tech-row">
<span class="tech-row__category">Frameworks & CMS</span>
<div class="tech-row__items">
<span class="tech-item">
<img src="icon-wp.svg" alt="" aria-hidden="true"> WordPress
</span>
<!-- altri tech-item -->
</div>
</div>
<!-- altre tech-row -->
</div>
</div>
</section>
```

## 8.3 CSS

```css
.tech-stack__list { margin-top: var(--space-4); }
.tech-row {
display: flex; align-items: center;
padding: var(--space-4) 0;
border-bottom: 1px solid var(--color-border);
gap: var(--space-6);
}
.tech-row__category { flex: 0 0 220px; font-size: var(--text-body); color: var(--color-text-muted); }
.tech-row__items { display: flex; flex-wrap: wrap; gap: var(--space-3); }
.tech-item { display: flex; align-items: center; gap: 6px; font-size: var(--text-sm); font-weight: 600; }
.tech-item img { width: 18px; height: 18px; }
@media (max-width: 640px) {
.tech-row { flex-direction: column; align-items: flex-start; }
.tech-row__category { flex: none; }
}
```

# 9. Sezione: Contact


## 9.1 Layout Visual

Titolo h2 'Contact' a sinistra grande. Email cliccabile a destra allineata verticalmente al titolo.
Sotto: linea divisoria, poi form minimal.
Form: campo Nome, campo Email (fianco a fianco desktop / stacked mobile), poi textarea Messaggio, poi bottone Submit pill nera.
Nessun box, sfondo bianco, bordo solo bottom sotto ogni campo (no border box classico).

## 9.2 HTML (shortcode CF7 o WPForms)

```html
<section id="contact" class="section">
<div class="container">
<div class="contact-header">
<h2 class="section-header__title">Contact</h2>
<a href="mailto:tua@email.com" class="contact-email">tua@email.com</a>
</div>
<hr class="section-divider">
<div class="contact-form">
<?php echo do_shortcode('[contact-form-7 id="123"]'); ?>
<!-- oppure: echo do_shortcode('[wpforms id="456"]'); -->
</div>
</div>
</section>
```

## 9.3 CSS Override Form Plugin

Il plugin genera classi proprie. Fai override in homepage.css per allineare allo stile Tinloof:
```
/* Override Contact Form 7 */
.contact-header { display: flex; justify-content: space-between; align-items: baseline; }
.contact-email { font-size: var(--text-sm); color: var(--color-text-muted); }
.contact-form { margin-top: var(--space-6); }
```
/* Campi input stile Tinloof — solo bordo bottom */
.wpcf7 input[type="text"],
.wpcf7 input[type="email"],
.wpcf7 textarea {
width: 100%; background: transparent;
border: none; border-bottom: 1px solid var(--color-border);
padding: var(--space-2) 0;
font-family: var(--font-family); font-size: var(--text-body);
color: var(--color-text);
outline: none;
}
.wpcf7 input:focus, .wpcf7 textarea:focus {
border-bottom-color: var(--color-text);
}
.wpcf7-form .row-fields { display: flex; gap: var(--space-4); }
@media (max-width: 640px) { .wpcf7-form .row-fields { flex-direction: column; } }
.wpcf7 input[type="submit"] {
/* stile .btn--dark */
background: var(--color-btn-bg); color: var(--color-btn-text);
border: none; border-radius: 999px;
padding: 0.6em 1.8em; font-family: var(--font-family); font-weight: 700;
cursor: pointer; margin-top: var(--space-4);
}

> ⚠️  Se usi WPForms cambia .wpcf7 con .wpforms-form nelle classi CSS override.

```

# 10. Sezione: Footer


## 10.1 Layout Visual

Linea divisoria top. Due righe: prima riga con copyright a sinistra, link social a destra. Tutto su sfondo bianco.
Mobile: stacked, social linksu riga separata.

## 10.2 HTML

```html
<footer class="site-footer">
<div class="container site-footer__inner">
<span class="site-footer__copy">&copy; <?php echo date('Y'); ?> Babajaga</span>
<nav class="site-footer__social" aria-label="Social">
<a href="#">GitHub</a>
<a href="#">LinkedIn</a>
<a href="#">Behance</a>
</nav>
</div>
</footer>
```

## 10.3 CSS

```css
.site-footer {
border-top: 1px solid var(--color-border);
padding: var(--space-6) 0;
margin-top: var(--space-16);
}
.site-footer__inner { display: flex; justify-content: space-between; align-items: center; }
.site-footer__copy { font-size: var(--text-sm); color: var(--color-text-muted); }
.site-footer__social { display: flex; gap: var(--space-4); }
.site-footer__social a { font-size: var(--text-sm); color: var(--color-text-muted); text-decoration: none; }
.site-footer__social a:hover { color: var(--color-text); }
```

# 11. CSS Globali — Pattern Ripetuti


## 11.1 Section wrapper

Ogni sezione ha la stessa struttura padding. Usa .section come classe base:
```css
.section { padding: var(--space-16) 0; }
@media (max-width: 768px) { .section { padding: var(--space-8) 0; } }
```

## 11.2 Section Header (componente riutilizzabile in ogni sezione)

```css
.section-header {
display: flex; justify-content: space-between; align-items: baseline;
margin-bottom: var(--space-2);
}
.section-header__title {
font-size: var(--text-h2);
font-weight: var(--weight-h2);
line-height: var(--leading-h2);
color: var(--color-text);
}
.section-header__link { font-size: var(--text-sm); color: var(--color-text-muted); text-decoration: underline; }
.section-divider {
border: none; border-top: 1px solid var(--color-border);
margin-bottom: var(--space-6);
}
```

# 12. JavaScript — main.js


## 12.1 Struttura Modulare

```css
const App = {
init() {
this.navScroll();
this.mobileMenu();
this.projectSlider();
this.scrollReveal();
},
/* ... metodi sotto */
};
document.addEventListener('DOMContentLoaded', () => App.init());
```

## 12.2 navScroll — classe .scrolled sull'header

```css
navScroll() {
const header = document.querySelector('.site-header');
if (!header) return;
window.addEventListener('scroll', () => {
header.classList.toggle('scrolled', window.scrollY > 50);
}, { passive: true });
},
```

## 12.3 mobileMenu — hamburger toggle

```css
mobileMenu() {
const btn = document.querySelector('.hamburger');
const nav = document.querySelector('.site-nav');
if (!btn || !nav) return;
btn.addEventListener('click', () => {
const open = btn.getAttribute('aria-expanded') === 'true';
btn.setAttribute('aria-expanded', String(!open));
nav.classList.toggle('is-open');
});
},
```

## 12.4 projectSlider — frecce < > per navigare

```css
projectSlider() {
const slider = document.querySelector('.projects-slider');
const btnPrev = document.querySelector('.slider-prev');
const btnNext = document.querySelector('.slider-next');
if (!slider) return;
const scrollBy = () => slider.offsetWidth * 0.65;
btnNext?.addEventListener('click', () => slider.scrollBy({ left: scrollBy(), behavior: 'smooth' }));
btnPrev?.addEventListener('click', () => slider.scrollBy({ left: -scrollBy(), behavior: 'smooth' }));
},
```

## 12.5 scrollReveal — fade-in sezioni allo scroll

```css
scrollReveal() {
const items = document.querySelectorAll('.section, .service-card, .project-card');
if (!('IntersectionObserver' in window)) return;
const obs = new IntersectionObserver((entries) => {
entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); obs.unobserve(e.target); } });
}, { threshold: 0.1 });
items.forEach(el => { el.classList.add('reveal'); obs.observe(el); });
},
CSS per reveal:
.reveal { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease, transform 0.5s ease; }
.reveal.revealed { opacity: 1; transform: none; }
```

# 13. Breakpoints Responsive

Mobile-first. Definisci le variabili e stili base per mobile, poi aggiungi media query per schermi più grandi.

| Mobile | 0px+ — 1 colonna, testo più piccolo, nav hamburger, slider 90% width |
| --- | --- |
| Tablet | 768px+ — 2 colonne per servizi/about, nav ancora hamburger |
| Desktop | 1024px+ — 3 colonne servizi, nav orizzontale, slider 65% width |
| Wide | 1440px+ — container max-width attivo, tutto centrato |

```
/* In homepage.css — Mobile first */
@media (min-width: 640px)  { /* sm */ }
@media (min-width: 768px)  { /* md */ }
@media (min-width: 1024px) { /* lg */ }
@media (min-width: 1440px) { /* xl */ }
```

# 14. WordPress — Note per front-page.php


## 14.1 Struttura file

```html
<?php get_header(); ?>
```
<main id="main" class="site-main">
<!-- sezioni hero, work, about, skills, tech, contact -->
</main>
```
<?php get_footer(); ?>
```

## 14.2 Enqueue font Google in functions.php

```php
wp_enqueue_style(
'google-fonts-syne',
'https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&display=swap',
array(), null
);
```

## 14.3 CPT Portfolio (opzionale)

Se vuoi progetti dinamici, registra un CPT 'portfolio' in functions.php e usa WP_Query in front-page.php per mostrare i featured. Se sei ancora in fase di studio, hardcoda i progetti direttamente in HTML.

## 14.4 Form Contact

Installa Contact Form 7. Crea un form con: Nome, Email, Messaggio, Submit. Copia lo shortcode [contact-form-7 id="X"] nel PHP. Fai override CSS come mostrato nella sezione 9.

# 15. Struttura File da Creare

```
blocksy-child/
├── style.css              ← già fatto
├── index.php              ← già fatto
├── functions.php          ← già fatto (aggiungi Syne font)
├── front-page.php         ← DA SCRIVERE (tutto il layout HTML)
└── assets/
├── css/
│   ├── design-system.css  ← DA SCRIVERE (variabili, reset, btn)
│   └── homepage.css       ← DA SCRIVERE (stili sezioni)
└── js/
└── main.js            ← DA SCRIVERE (4 moduli)
```
Fine documento — Babajaga Portfolio Spec v1.0
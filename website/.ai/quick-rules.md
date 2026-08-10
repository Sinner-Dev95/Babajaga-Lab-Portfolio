# Quick Rules

## Scopo

Riassunto operativo del framework WEBSITE. Non sostituisce i documenti completi. In caso di conflitto, prevalgono `roles.md`, `workflow.md`, `standards.md`, `design.md` e `milestones.md`.

---

## Regole essenziali

1. Il PM decide obiettivi, contenuti, design direction e approva ogni piano.
2. Codex progetta l'architettura, prepara i prompt, revisiona ogni task completato.
3. GLM propone un piano prima di modificare file e attende approvazione esplicita.
4. Codex revisiona il piano GLM prima che arrivi al PM.
5. Claude audita milestone importanti, go-live e criticita' di sicurezza.
6. Nessun file toccato fuori dal piano approvato.
7. Nessun redesign o modifica visiva fuori dallo scope approvato.
8. Nessun contenuto o media inserito senza approvazione del PM.
9. Nessun plugin, dipendenza o strumento esterno senza approvazione.
10. Nessuna modifica a SEO, tracking, form o email fuori dallo scope.
11. Nessun intervento su produzione o go-live senza approvazione separata del PM.
12. Nessuna credenziale, FTP/SFTP, token o dato cliente nel codice o nel prompt.
13. Responsive, accessibilita' e performance sono considerate in ogni task che coinvolge UI.
14. Test e verifiche sono proporzionati al rischio del task.
15. Errori, ambiguita', responsive rotto o working tree sporca fermano il task.
16. Ogni task termina con un report finale completo.
17. Una milestone e' chiusa solo se verificata, revisionata, auditata se richiesto e approvata dal PM.
18. Il go-live e' sempre un atto separato dall'approvazione della milestone.

---

## Quando usare prompt breve

Il prompt breve e' ammesso solo per task a basso rischio che soddisfano tutti questi criteri:

- Pochi file coinvolti (massimo 2-3).
- Nessuna produzione coinvolta.
- Nessun plugin o dipendenza nuova.
- Nessuna modifica a SEO, tracking o form.
- Nessuna modifica a contenuti finali.
- Nessun dato sensibile.

Se il task non soddisfa anche un solo criterio, usare `task-template.md`.

---

## Prompt breve da incollare

```markdown
Leggi e applica sempre `roles.md`, `workflow.md` e `standards.md`.
Per task UI leggi e applica anche `design.md`.
Per milestone o go-live leggi e applica anche `milestones.md`.
Proponi un piano prima di modificare file.
Attendi approvazione esplicita del PM.
Esegui solo lo scope approvato.
Report finale obbligatorio con: file modificati, diff, verifiche eseguite e rischi.
```

---

## Regola finale

In caso di conflitto tra questo documento e i documenti completi, prevalgono i documenti completi. Questo file e' un riassunto operativo, non un sostituto.
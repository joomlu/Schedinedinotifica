# Correzione del flash completo all’ingresso in Access — 22 dicembre 2026

Correzione applicata al candidato parallelo e alla demo privata, senza pubblicazione. BASELINE IN AUDIT invariata.

## Causa e intervento

Dopo la prima visualizzazione, `dist/app.mjs` impostava la visibilità dell’intero elemento HTML a hidden, quindi attendeva `checkSession()`. La verifica della sessione ripristinava la visibilità: la pagina già apparsa veniva oscurata e mostrata nuovamente. Non si trattava di una seconda richiesta del documento nel percorso verificato.

Rimossa esclusivamente quell’istruzione iniziale di oscuramento globale. La chiamata `checkSession()`, le verifiche server, i rifiuti, le revoche e l’oscuramento previsto per una sessione non valida rimangono invariati. Nessuna modifica al menu approvato, ai suoi tempi di inizializzazione, alle icone, ai dialoghi, ai pulsanti o alla grafica Schedine. Il caricamento progressivo dei moduli resta; non si attesta l’assenza di qualsiasi variazione di layout o una soglia di latenza.

## Riproduzione e prove

Il controllo browser è stato esteso con un osservatore attivo dall’inizio del documento e il conteggio delle sole richieste di navigazione del frame principale. La risposta sintetica di `/api/session` è ritardata di 250 ms per rendere riproducibile il passaggio. Gli aggiornamenti della cronologia senza ricarica non sono contati come navigazioni.

Prima della correzione: fallimento atteso, un oscuramento completo invece di zero. Dopo la correzione: Chromium positivo a 1440/768/390, zero oscuramenti durante l’avvio e una sola richiesta del documento per ingresso. Conservati i controlli su sei icone, riga mobile compatta, chiusura del dialogo durante lo scorrimento, verifica immagini, ritorno, check-in, revoca, assenza di overflow ed errori JavaScript.

Suite Node: 122 test positivi, zero fallimenti. Sintassi e `git diff --check` positivi. Sulle vere origini HTTPS della demo: tre cicli consecutivi di ritorno/nuovo ingresso senza oscuramento, login unico, chiusura a tre larghezze, ritorno e uscita verso login, sessione precedente rifiutata con 401 e accesso SuperAdmin positivi; zero errori JavaScript. Accesso finale HTTP 200, certificato TLS verificato. Nessuna email o trasmissione effettuata; dati sintetici esistenti riutilizzati.

## Perimetro

Unica modifica applicativa di questo intervento: rimozione di una riga nel modulo documenti del worktree Access. Aggiornati anche il controllo browser ripetibile e la sua copia nella VM. Il file statico della demo è stato sostituito senza riavvio di servizi o cancellazione di dati. Nessun codice originale Schedine modificato, test Laravel sul Mac, migrazione, dato reale, commit, push o deploy. La produzione resta invariata.

Le evidenze prima/dopo, il controllo HTTPS e le impronte dei due file aggiornati sono in `docs/evidenze/flash-ingresso-access-2026-12-22/`. L’esito è circoscritto al percorso provato e non costituisce una nuova qualifica integrale dell’integrazione.

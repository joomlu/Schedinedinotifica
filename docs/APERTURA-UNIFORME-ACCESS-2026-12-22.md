# Apertura uniforme di Access — 22 dicembre 2026

Aggiornata la sola demo privata e il candidato parallelo. Nessuna pubblicazione. BASELINE IN AUDIT invariata.

## Comportamento

La pagina statica mostrava subito menu e contenuto base, mentre il contesto aggiungeva successivamente hotel e ritorno a Schedine; altri moduli trasformavano i campi del documento. Dopo la precedente rimozione dell’oscuramento globale rimaneva quindi un’apertura progressiva percepibile.

Ora l’HTML dichiara lo stato iniziale prima della prima visualizzazione e mostra Preparazione della reception. Intestazione, menu e contenuto mantengono la propria disposizione ma diventano visibili insieme, dopo contesto autorizzato, inizializzazione dei moduli, selezione della sezione richiesta e disponibilità del carattere. Il messaggio iniziale viene rimosso nello stesso passaggio; nessuna barra aggiuntiva resta nell’interfaccia. Non viene mostrata una pagina parziale per poi oscurarla nuovamente.

Lo sblocco avviene al termine dell’avviatore integrato; per l’apertura senza avviatore, il modulo documenti completa lo stato iniziale. Gli errori gestiti dall’avviatore aggiornano il messaggio di caricamento e aprono il dialogo esistente senza rendere utilizzabile una pagina parziale. La scelta iniziale della struttura conserva le proprie regole. Menu, preferenza di espansione, intestazione compatta approvata, ritorno, logout e controlli di sessione/tenancy restano invariati.

## Verifiche

Controllo browser ripetibile esteso, con risposte sintetiche di contesto, sessione e modulo principale ritardate di 250 ms ciascuna. Campionamento tramite requestAnimationFrame dall’inizio del documento: attesa iniziale effettivamente osservata, zero fotogrammi campionati con shell o menu visibili durante lo stato iniziale. Nel primo fotogramma campionato dell’interfaccia completa sono già presenti ritorno, hotel corretto, selettore del documento trasformato, sei icone e carattere pronto. Tre larghezze 1440/768/390 positive, una sola richiesta del documento per ingresso, zero oscuramenti successivi, overflow ed errori JavaScript.

Conservati i controlli dei dialoghi durante lo scorrimento, della riga mobile delle icone, della verifica immagini e dell’uscita con revoca. Provato anche un errore sintetico 503 del contesto: messaggio esplicito e interfaccia operativa ancora non visibile. Il controllo non attesta la gestione di ogni possibile guasto di rete, del caricamento del documento HTML o di dipendenze antecedenti all’avviatore.

Suite Node finale: 122 test positivi. Sintassi e controllo diff positivi. Vere origini HTTPS della demo: tre cicli di ritorno/ingresso con zero interfacce parziali rilevate, accesso unico, chiusura dei dialoghi alle tre larghezze, ritorno e logout verso login, vecchia sessione 401 e SuperAdmin positivi. Nessuna email o trasmissione inviata; documento sintetico esistente riutilizzato.

Le prove misurano gli stati osservati dal browser, non garantiscono l’assenza di ogni variazione visiva futura. Gli elenchi e le risposte operative continuano ad aggiornarsi secondo la logica esistente; il cambiamento riguarda la presentazione iniziale, non un’accelerazione attestata della rete o dell’OCR.

## Perimetro e ripresa

Modificati cinque file UI Access: HTML iniziale, tema, avviatore contesto, modulo documenti e nuovo helper ui/avvio.mjs; esteso un controllo browser. Copie parallele Mac/VM allineate; aggiornamento dei file statici della demo senza riavvio, cambi di dati o sessioni. Nessuna modifica applicativa al repository originale Schedine, migrazione, trasmissione, commit, push o deploy. Nessun test Laravel sul Mac. Produzione invariata.

Log, controllo HTTPS, schermate sintetiche e impronte dei file sono nella cartella docs/evidenze/apertura-uniforme-access-2026-12-22/. La demo continua a richiedere Mac, VM e tunnel attivi, con la scadenza già registrata.

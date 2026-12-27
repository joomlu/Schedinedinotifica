# Correzioni dell’interfaccia e dei cicli di accesso — 22 dicembre 2026

Correzioni richieste applicate nelle copie parallele e nella demo privata HTTPS. Nessuna pubblicazione, modifica di dati reali, migrazione o trasmissione. BASELINE IN AUDIT invariata.

## Risultato

La sidebar contiene già nell’HTML tutte le sei icone e le etichette accessibili: non viene ricostruita dopo il caricamento dell’applicazione. La preferenza di espansione viene letta prima della visualizzazione; l’inizializzazione dei comandi precede quella dei moduli operativi. Rimossa la ricarica completa automatica per selezionare l’unico hotel al primo ingresso. Nel menu compatto mobile le sei icone occupano una riga; il controllo visivo ha rilevato e fatto correggere l’iniziale impilamento causato dalla larghezza dei pulsanti.

I dialoghi operativi di Access usano un’intestazione condivisa con Chiudi nell’angolo superiore destro, stabile durante lo scorrimento. Gestori e nodi già esistenti conservati, nessuna modifica ai prototipi nativi del browser. Coperti invito, messaggi, riepiloghi, eccezioni, verifica documento, duplicati e conferme di invio. Il selettore iniziale obbligatorio dell’hotel mantiene la propria regola di annullamento. La compilazione asincrona dell’invio documento ristabilisce l’intestazione anche dopo il caricamento e in caso di errore.

Torna a Schedine di Notifica mantiene la sessione e rientra nella pagina integrata della struttura. Esci invalida la sessione Access e apre il logout nativo di Schedine, quindi il login. Questa nuova semantica sostituisce la precedente descrizione di Esci da Access verso la dashboard nel rapporto di ripristino. Il percorso di uscita autonomo conserva il proprio login.

Pulsanti della sola pagina d’integrazione Schedine corretti con regole circoscritte: testo leggibile anche con focus/stato attivo e Apri le bozze riconoscibile come pulsante senza passare il mouse. Il collegamento Accedi da Schedine di Notifica nel login Access assume aspetto coerente di pulsante, senza sottolineatura. Nessuna modifica agli stili condivisi o alle altre pagine native di Schedine.

## Verifiche

- Suite Node finale: 122 test positivi, zero fallimenti; sintassi e `git diff --check` positivi.
- Chromium sintetico a 1440/768/390: ingresso unico, sei icone, chiusura dell’invito dopo lo scorrimento, riga mobile compatta, ritorno e invalidazione della sessione; zero errori JavaScript e overflow.
- Vere origini HTTPS della demo: login, tre cicli consecutivi di ritorno/nuovo ingresso senza seconda password, uscita verso login nativo e vecchia sessione Access rifiutata con 401, accesso SuperAdmin. Controllati stile del login, contrasto del pulsante in focus e bordo di Apri le bozze. Chiudi verificato durante lo scorrimento a tre larghezze. Documento dimostrativo già presente riutilizzato, nessun duplicato intenzionalmente aggiunto.
- Schermate desktop e mobile ispezionate. Nessuna email, messaggio o richiesta a enti inviata. La prova dei dialoghi non attesta una consegna email né l’interoperabilità con applicazioni di posta esterne.

I log delle prove finali e le schermate sintetiche sono nella cartella di evidenze. Durante il collaudo corretti anche due problemi del solo adattatore browser: intercettazione delle risorse con attesa circolare e chiusura del contesto prima del completamento di una risposta. Non sono difetti attestati dell’applicazione. La verifica sintetica del logout controlla richiesta e revoca; destinazione e navigazione complete sono verificate sulle vere origini HTTPS.

## Ambiente e limiti

Demo già attiva nella VM ufficiale, namespace senza rete e risorse sintetiche proprie. Aggiornati a caldo i soli file statici e la vista integrata, conservando processi, dati e sessioni della demo. I moduli server aggiornati sono conservati nel candidato VM per il successivo avvio; il gateway già in esecuzione mantiene i moduli caricati in memoria. Il comando Esci dell’interfaccia esegue esplicitamente la chiusura Access e il logout nativo anche con tale gateway precedente; il nuovo comportamento server diretto è coperto dalla suite Node sul candidato. Non sono stati riavviati i servizi per questa correzione.

Le prove riguardano il candidato e la demo privata, non la produzione. Nessun test Laravel eseguito sul Mac. Integrazione generale e controlli di tenancy restano quelli qualificati nel rapporto precedente; questo intervento non li ricertifica integralmente. Copie originali applicative e produzione conservate; nessun commit, push o deploy.

Accesso di prova: https://demo.schedinedinotifica.test:18443/tanggo-access?struttura_id=13 ; ingresso da Schedine con l’account sintetico già fornito. La demo richiede il Mac, la VM e il tunnel attivi; scadenza registrata 29/12/2026 alle 01:27 America/Argentina/Tucuman.

# Attività pendente — integrazione imposta di soggiorno Rimini

**ID:** RIMINI-IDS-001  
**Stato:** IN ATTESA DELLA DOCUMENTAZIONE OESIS — SVILUPPO NON AVVIATO  
**Apertura:** 27 dicembre 2026  
**Priorità:** alta, da riprendere alla disponibilità della risposta tecnica. Nessuna scadenza inventata.

## Obiettivo concordato

Preparare un motore fiscale Rimini indipendente da Bellaria-Igea Marina. Un selettore esterno dovrà usare il Comune della struttura e la data del soggiorno per scegliere il motore e la versione delle regole. Conservare il funzionamento di Bellaria e l'interfaccia operativa esistente. Tenere separati calcolo comunale e adattatore di importazione/trasmissione verso Soggiorniamo.

L'utente ha chiesto per ora informazioni e la richiesta della documentazione: questa attività pendente non costituisce un ordine di implementazione, migrazione, deploy o trasmissione fiscale automatica alla ricezione della posta. La documentazione ricevuta dovrà prima essere esaminata e il perimetro operativo confermato.

## Azione già completata

Il 27/12/2026 è stata inviata, con autorizzazione esplicita del titolare, una risposta al referente tecnico Oesis individuato nello scambio del 3–4 luglio 2025. La richiesta presenta Experience S.r.l. e SchedinaNotifica, include il [sito pubblico](https://schedinedinotifica.tanggo.software/) verificato HTTP200, descrive il modulo Bellaria esistente e chiede il raccordo specifico per Rimini e tutte le categorie ricettive previste.

Gmail conferma «Messaggio inviato». Verificati sulla vista originale del nuovo messaggio: destinatario unico corretto, risposta al messaggio del referente, testo corrispondente alla richiesta preparata, nessun allegato e nessuna citazione delle vecchie credenziali. Questo conferma l'invio, non la consegna o la lettura da parte del destinatario.

Testo completo, corrispondenza storica, indirizzo del referente, Message-ID, ricevuta e copia EML sono custoditi privatamente nella cartella di lavoro `output/analisi-tassa-rimini-20261227/email-riferimento-rimini`, fuori Git. Non copiare credenziali, dati ospite o corrispondenza integrale nel repository o nel manuale pubblico.

## Materiale richiesto e criterio di ripresa

- [x] Richiesta tecnica inviata al referente, nello stesso filo storico.
- [ ] Ricevere la risposta e identificarne mittente, data, allegati, versione e ambito comunale.
- [ ] Acquisire tracciati accettati, eventuali XSD, codifica, formati, campi e un esempio valido con dati sintetici.
- [ ] Chiarire identificativi di gestore/struttura e cataloghi delle categorie, classificazioni, esenzioni/esclusioni, notti oltre limite e tariffe zero.
- [ ] Confermare regole operative per età al soggiorno, residenza, famiglia/stagione, disabilità/accompagnatori, continuità su più schede e cambi mese/anno.
- [ ] Precisare il trattamento degli importi riscossi da intermediari e le modalità per evitare duplicazioni.
- [ ] Documentare importazione/API, autenticazione, bozze, duplicati, rettifiche/sostituzioni/annullamenti e ricevute.
- [ ] Distinguere versioni 2026/2027 e decorrenze delle modifiche fiscali e tecniche.
- [ ] Concordare ambiente/procedura di prova, struttura pilota autorizzata, criteri di accettazione ed eventuali condizioni/costi di abilitazione.
- [ ] Confrontare la risposta con l'analisi già svolta e classificare le lacune prima di proporre l'implementazione.

L'arrivo della risposta è il presupposto per riprendere questa attività. Non è stato attivato un monitoraggio automatico della casella, né una schedulazione o un invio di solleciti.

## Confini del futuro lavoro

La presenza di una tariffa nella documentazione non prova l'accettazione di un file da parte del Comune. Non riutilizzare automaticamente i codici o il CSV StayTour di Bellaria. Non interpretare la provincia RN, la località o la residenza dell'ospite come Comune fiscale della struttura. I casi privi di mappatura documentata devono restare espliciti, senza assegnare valori per analogia.

L'eventuale sviluppo richiederà prove nella VM ufficiale, fixture sintetiche, isolamento dei tenant e regressione Bellaria. Niente test su ospiti reali, riscrittura di ricevute consolidate o trasmissioni comunali durante il collaudo senza il relativo scope autorizzato.

## Riferimenti e chiusura dell'attività corrente

- [Analisi normativa e tecnica Rimini](ANALISI-TASSA-RIMINI-2026-12-27.md).
- [Dati documentali non applicati](evidenze/tassa-rimini-2026-12-27/dati-rimini-documentali.json).
- [Fonti e ricevuta della lettura produttiva](evidenze/tassa-rimini-2026-12-27/verifica.json).

Stato corrente VERIFICATO per invio e registrazione del pendente; integrazione fiscale PENDENTE. Obiettivo/file: richiesta email, custodia privata, questo registro e Maestro. Rischio dell'intervento BASSO; rischio del futuro rilascio da valutare prima dell'implementazione. Controlli: URL pubblico, destinatario e testo prima dell'invio, conferma Gmail e lettura dell'EML dopo l'invio, collegamenti e diff documentale. Nessun test applicativo necessario o eseguito, nessun cambiamento a tenancy, configurazioni o dati produttivi. Le modifiche documentali dell'analisi precedente restano conservate.

CODICE MODIFICATO: NO. TEST MODIFICATI: NO. DOCUMENTAZIONE MODIFICATA: SI. CONFIGURAZIONE MODIFICATA: NO. SCHEMA/DATI PRODUTTIVI MODIFICATI: NO. TEST APPLICATIVI ESEGUITI: NO. CONTROLLI DOCUMENTALI/INVIO: SI. COMMIT: NO. PUSH: NO. DEPLOY: NO. EMAIL ESTERNA: SI, una richiesta tecnica espressamente autorizzata. TRASMISSIONI AGLI ENTI: NO. MAESTRO: AGGIORNATO. BASELINE IN AUDIT generale invariata.

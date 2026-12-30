# Tassa di soggiorno Rimini — analisi del 27 dicembre 2026

## Esito e perimetro

**PARAMETRI BASE 2026 COERENTI; CONFORMITÀ COMPLETA RIMINI NON DIMOSTRATA.** La lettura produttiva, eseguita in transazione MariaDB READ ONLY, trova una struttura attiva di Rimini classificata Hotel, 3 stelle. I valori già presenti sono €2,50/persona/notte, massimo 7 notti, periodo 01/01–31/12/2026, età massima bambini 13 ed età minima imponibile 14. Non occorre riscriverli. Non sono stati letti ospiti, documenti o credenziali.

La richiesta è analizzare/documentare Rimini preservando programma e flusso esistenti, modificando eventualmente soltanto dati. In questa attività non si applica alcun cambiamento fiscale: la configurazione economica esistente è corretta, ma i dati da soli non possono estendere a Rimini gli automatismi specifici Bellaria presenti nel codice. Interfaccia e ricevuta possono essere riutilizzate; equivalenza delle regole e accettazione del tracciato esterno richiedono prove proprie.

Base esaminata: `d4e09cd24a7d3ac2208300e2c360ef2f9d353cf5`. I sei file fiscali verificati online hanno SHA256 identici alla copia locale. [Ricevuta anonimizzata](evidenze/tassa-rimini-2026-12-27/verifica.json). Nessuna verifica funzionale con dati reali, nuovo pagamento, comunicazione comunale o trasmissione è stata eseguita.

## Fonti e decorrenze: distinguere 2026 e 2027

Fonti primarie consultate:

1. [Servizio IdS del Comune](https://www.comune.rimini.it/servizi/tributi-finanze-e-contravvenzioni/pagare-limposta-di-soggiorno-ids), per tariffe e istruzioni operative.
2. [Regolamento pubblicato dal Comune, vigente dal 01/02/2023](https://www.comune.rimini.it/sites/default/files/2024-05/Regolamento%20per%20l%27applicazione%20dell%27Imposta%20di%20Soggiorno%20in%20vigore%20dal%2001-02-2023.pdf), letto anche mediante immagini delle pagine 2–4.
3. [Tabella GC359/2023, dal 01/01/2024](https://www.comune.rimini.it/sites/default/files/2023-11/Tabella%20tariffe%20ids%20da%2001.01.2024.pdf) e [GC426 del 27/10/2026, allegato A e conferma delle altre tariffe](https://www1.finanze.gov.it/finanze2/dipartimentopolitichefiscali/fiscalitalocale/nuova_at/download_lib.php?key=0900f23080d13b08&nome=473508_DIMUNIC-05rn27h294d.pdf).
4. [Portale comunale Soggiorniamo](https://rimini.entrateonline.net/), documenti pubblici «GUIDA INFORMATIVA 2026», «Procedura comunicazione mensile», «Esenzioni: dichiarazione sostitutiva atto notorio» e «Informazioni su esenzione per invalidità». Consultati e acquisiti i quattro PDF, senza autenticazione personale. L'aggiornamento della scheda della guida è settembre 2026, ma il PDF reca febbraio 2026: distinguere data della scheda e del contenuto.
5. [Regolamento coordinato CC59 del 03/11/2026](https://www1.finanze.gov.it/finanze2/dipartimentopolitichefiscali/fiscalitalocale/nuova_at/download_lib.php?key=0900f23080d28e65&nome=474957_CIMUNIC-05rn27h294AM.pdf) e [deliberazione con allegati](https://www1.finanze.gov.it/finanze2/dipartimentopolitichefiscali/fiscalitalocale/nuova_at/download_lib.php?key=0900f23080d28e86&nome=474957_CIMUNIC-05rn27h294d.pdf).
6. Indici ufficiali MEF: [delibere 2027](https://www1.finanze.gov.it/finanze2/dipartimentopolitichefiscali/fiscalitalocale/nuova_at/dati/download_csv_nuova_at.php?anno=2027&tipo=D) e [regolamenti 2027](https://www1.finanze.gov.it/finanze2/dipartimentopolitichefiscali/fiscalitalocale/nuova_at/dati/download_csv_nuova_at.php?anno=2027&tipo=R). Conservate le sole righe Rimini e gli hash degli originali, eliminati i CSV generali dopo la lettura.

L'indice MEF registra GC426 pubblicata il **06/11/2026** e CC59/regolamento il **09/11/2026**. Gli atti prevedono efficacia dal primo giorno del secondo mese successivo alla pubblicazione MEF: **01/01/2027**, conclusione derivata da date ufficiali e clausole degli atti, non dalla sola approvazione comunale. Non applicare le nuove fattispecie anticipatamente ai soggiorni 2026. GC426 aggiunge i condhotel alle tariffe alberghiere e conferma il resto; le modifiche tecniche delle convenzioni con intermediari hanno una distinta data di implementazione legata alla sottoscrizione, da non confondere con la decorrenza fiscale.

Tre download diretti dal sito comunale hanno restituito timeout; tali documenti sono stati consultati tramite ricerca/immagini, senza inventare una copia locale o un hash. Acquisiti sette PDF ufficiali da MEF/portale. [Provenienza, esiti e hash](evidenze/tassa-rimini-2026-12-27/fonti.json). Non si dichiara che la ricerca escluda qualsiasi futuro provvedimento.

## Dati economici di Rimini

Importi per persona e pernottamento; massimo 7 notti consecutive. La tariffa dipende dalla categoria fiscale effettiva, non dal nome commerciale dell'alloggio. La tabella deriva da GC359/2023, richiamata e confermata da GC426/2026; la guida operativa 2026 è coerente per le categorie preesistenti.

| Categoria | Classe | Euro/notte |
|---|---|---:|
| Alberghi e RTA | 1 stella | 1,50 |
| Alberghi e RTA | 2 stelle | 2,00 |
| Alberghi e RTA | 3 stelle / superior | 2,50 |
| Alberghi e RTA | 4 stelle / superior | 4,00 |
| Alberghi e RTA | 5 stelle | 5,00 |
| Villaggi turistici | 2 / 3 / 4 stelle | 1,00 / 2,00 / 3,00 |
| Campeggi | 1 / 2 / 3 / 4 stelle | 0,40 / 0,60 / 0,80 / 1,00 |
| Marina resort | 1 / 2 / 3 / 4 stelle | 0,50 / 1,00 / 1,50 / 2,00 |
| CAV in forma d'impresa | 2 / 3 / 4 soli | 2,00 |
| Case per ferie, ostelli, affittacamere | unica | 1,00 |
| B&B | unica | 2,00 |
| Appartamenti ammobiliati uso turistico | unica | 2,00 |
| Agriturismi | 1 / 2 / 3 / 4 / 5 girasoli | 0,70 / 0,80 / 1,50 / 2,50 / 3,00 |

Dal 01/01/2027 i condhotel seguono la classificazione alberghiera secondo GC426. Non estendere una categoria per analogia prima della sua decorrenza.

Non esiste nelle fonti esaminate una limitazione generale Rimini al solo giugno–settembre come nel profilo Bellaria: va considerato l'intero anno, compatibilmente con l'apertura effettiva della struttura. Le aperture stagionali sono una caratteristica dell'attività e non una tariffa stagionale comunale.

Per locazioni brevi non imprenditoriali ammesse alle convenzioni, la pagina comunale indica Airbnb/Misterb&b e il 5% del canone con tetto di €5/persona/notte. È un circuito distinto dalla tariffa fissa del gestore: evitare doppia riscossione e separare importi riscossi dall'intermediario. Non trattare tutte le prenotazioni Airbnb di hotel/B&B/CAV come esenti o già versate. Base imponibile, ripartizione e rendicontazione vanno riconciliate con la convenzione applicabile, senza introdurre una formula inventata nel motore corrente.

## Esenzioni, esclusioni e documenti

Per il 2026 occorre distinguere almeno:

- minori di 14 anni; residenti nel Comune di Rimini; day use senza pernottamento; notti oltre la settima;
- figli minorenni dal secondo in poi, insieme ai genitori, soltanto giugno–agosto: non equivale a esentare indistintamente tutti i minori di 18 anni;
- assistenza a degenti nelle strutture sanitarie comunali, massimo un accompagnatore/paziente;
- personale in servizio dei corpi previsti, autisti in servizio, accompagnatore turistico ogni 24 partecipanti, dipendenti nella propria struttura;
- gruppi di almeno 65enni organizzati da enti pubblici locali, in alberghi 1–3 stelle, esclusi luglio/agosto;
- disabilità e accompagnatore nei limiti documentati, protezione internazionale nei piani previsti e soggiorni a carico del Comune.

La nota operativa comunale del **19/05/2026** già considera invalidità civile 100% e handicap grave art.3 comma3 L.104, richiede idonea documentazione e chiarisce che una Disability Card generica non basta. Non presentare l'intera materia come novità esclusiva 2027. Dal 01/01/2027 il nuovo art.4 esplicita ulteriori fattispecie, tra cui sordità civile, cecità totale e Disability Card valida contrassegnata «A»; per l'accompagnatore restano condizioni documentate. Conservare separatamente fonte, requisito e decorrenza, segnalando la differenza tra vecchio testo e istruzione operativa 2026.

Il modello comunale di dichiarazione sostitutiva copre assistenza sanitaria, servizio dei corpi, autista, accompagnatore turistico e dipendente. Comprende firma e allegato identificativo; non è intercambiabile automaticamente con un modulo Bellaria. Per gruppi, invalidità, accoglienza e soggiorni comunali valgono i rispettivi giustificativi. Nel gestionale bastano i dati necessari all'attestazione, evitando diagnosi e altri dati sanitari eccedenti: nessun documento reale è stato acquisito nell'analisi.

## Adempimenti e moduli operativi

Secondo guida e procedura mensile del portale: registrare la struttura su Soggiorniamo, consegnare la quietanza nominativa, dichiarare pernottamenti per causale, salvare in bozza e trasmettere. Il portale restituisce riepilogo e avviso pagoPA; la comunicazione e il versamento sono mensili entro il 16 successivo. Per attività annuali si comunica anche a zero; per stagionali nei mesi di apertura dichiarati, anche senza presenze. La dichiarazione annuale all'Agenzia delle Entrate è distinta e ha termine ordinario 30 giugno successivo.

Il riepilogo interno e la ricevuta del prodotto sono riutilizzabili come strumenti operativi, ma non sostituiscono trasmissione, ricevuta comunale, pagoPA o dichiarazione ministeriale. Non ricopiare automaticamente obblighi storici di Modello21: CC59 elimina l'obbligo del conto giudiziale nel nuovo quadro, con efficacia da gestire per annualità.

L'accesso corrente al portale prevede SPID/CIE per persone fisiche e credenziali nei casi ammessi. Non confondere tale identità comunale con Tanggo ID. Nessun accesso personale, invio, pagamento o richiesta all'ufficio è stato eseguito.

## Confronto con il codice effettivo

| Area | Riscontro | Esito per Rimini |
|---|---|---|
| Parametri hotel 3 stelle 2026 | Online già 2,50 / 7 / anno intero / 13–14 | COERENTI, nessuna modifica necessaria |
| Risoluzione per Comune | `risolviProfiloFiscale()` restituisce null fuori Bellaria; `configurazioneAutomatica()` riusa il record manuale | Rimini è configurazione manuale, non profilo automatico equivalente |
| Archivio/regole | `config/tassa_profili.php`, `profiliBellaria()` e superadmin espongono il profilo verificato Bellaria | Aggiungere una riga con tariffe Rimini non introduce un selettore sicuro per Comune |
| Ricerca normativa | `tassa_fonti.php` contiene soltanto Bellaria; analizzatore richiede Bellaria e segnala cap diverso da 6 | Verifica automatica Rimini assente; un PDF caricato non attiva il profilo |
| Età | Percorso generico usa `etaOperativa()` senza data del soggiorno; percorso Bellaria gestisce i giorni con soglia 18 | Rischio sui soggiorni storici e compleanni: 13/14 nei dati non corregge il riferimento temporale |
| Residenza | Il ramo Bellaria verifica il residente; il percorso generico non ne determina automaticamente l'esclusione | Non dimostrata l'esclusione automatica del residente Rimini |
| Esenzioni condizionate | Generico usa un motivo per persona per l'intero soggiorno; regole familiari/mesi/rapporti non dedotte | Servono dichiarazione e verifica della fattispecie; non basta rinominare 400 |
| Notti e continuità | Limite generico applicato a ciascuna schedina | Verificare soggiorni consecutivi suddivisi su più schede, cambi mese/anno, casi di esenzione parziale |
| Riepilogo mensile | `buildRows()` e `buildControlDataset()` selezionano gli arrivi del periodo e poi il soggiorno | Raccordo non dimostrato con i pernottamenti mensili richiesti da Rimini; casi a cavallo da qualificare, senza adottare una convenzione presunta |
| CSV | Tracciato del prodotto costruito per StayTour; 777 e altri codici del sistema non attestati come codici Rimini | Nessuna prova di importazione su Soggiorniamo; non presentare il CSV come trasmissione valida |
| Ricevuta/storico | Modelli e snapshot esistenti | Riutilizzabili, conservando documenti consolidati e senza ricalcolo retroattivo automatico |
| Collaudo dedicato | Test Bellaria e generici presenti; nessun test fiscale Rimini dedicato trovato nei file Tassa esaminati | Conformità end-to-end NON DIMOSTRATA |

Riferimenti: [servizio fiscale](../app/Services/TassaDiSoggiornoService.php), [età operativa](../app/Support/Anagrafica/EtaOperativa.php), [report e CSV](../app/Http/Controllers/TassaReportController.php), [profili](../config/tassa_profili.php), [fonti](../config/tassa_fonti.php), [analizzatore](../app/Services/TassaConfig/AnalisiDocumentoTassa.php), [archivio](../app/Services/TassaConfig/ProfiloTassaRepository.php), [superadmin](../app/Http/Controllers/Superadmin/ConfigurazioneTassaController.php).

## Casi da collaudare prima della conformità

Per hotel 3 stelle, ospite non esente e senza condizioni particolari: 3 notti = €7,50; 10 notti consecutive = €17,50 e 3 notti oltre limite; due adulti e un unico figlio tredicenne per 5 notti = €25; con unico figlio quindicenne, senza altre esenzioni, = €37,50. Sono esempi aritmetici di riferimento, non risultati di test dell'applicazione.

Nella VM ufficiale andranno verificati: 13/14 anni e compleanno durante il soggiorno; date di nascita mancanti; residente Rimini contro residente in Comune vicino; secondo figlio e genitori, anche al confine agosto/settembre; gruppo over65 e giugno/luglio; accompagnatori e limiti numerici; cap7 su soggiorni spezzati e cambio anno; mensili a zero e soggiorni tra due mesi; importi riscossi da intermediari senza doppio addebito; equivalenza ricevuta/snapshot e regressione Bellaria. Servono almeno due tenant sintetici e ruoli diversi; nessun riuso del DB reale. Codici/importazione e prova di accettazione Soggiorniamo restano da documentare con specifica ufficiale o campione autorizzato.

## Consegna e decisione

Preparati [dati Rimini documentali](evidenze/tassa-rimini-2026-12-27/dati-rimini-documentali.json), non importabili né applicati al programma. Restano separati da `config/tassa_profili.php` proprio per non contaminare Bellaria o attivare regole incomplete. Il fascicolo locale con sette PDF e ricevute è in `output/analisi-tassa-rimini-20261227`, fuori Git; gli identificativi della struttura non sono nel rapporto pubblico.

**Si può mantenere la stessa interfaccia e lo stesso percorso operativo. Non è corretto attestare «Rimini completo e conforme» cambiando soltanto importi e testi:** i valori base sono già giusti, mentre i punti della matrice richiedono qualificazione ed eventualmente un intervento applicativo mirato. Questo intervento non viene eseguito contro il vincolo dell'utente «non cambiare nulla, solo i dati».

Obiettivo: analisi normativa/tecnica. File coinvolti: questo rapporto, evidenze documentali e Maestro. Rischio dell'intervento: BASSO; rischio fiscale di un'attivazione non qualificata: ALTO. Controlli eseguiti: fonti primarie, pubblicazioni MEF, hash locali/remoti e lettura configurazione READ ONLY. Regressioni: nessun cambiamento applicativo; suite non eseguite. Tenant/sicurezza: nessun dato ospite letto o modificato, nessuna credenziale pubblicata. Stato generale BASELINE IN AUDIT invariato.

CODICE MODIFICATO: NO. TEST MODIFICATI: NO. DOCUMENTAZIONE MODIFICATA: SI. CONFIGURAZIONE MODIFICATA: NO. SCHEMA/DATI PRODUTTIVI MODIFICATI: NO. TEST APPLICATIVI ESEGUITI: NO. CONTROLLI DOCUMENTALI/STATICI: SI. COMMIT: NO. PUSH: NO. DEPLOY: NO. TRASMISSIONI ESTERNE OPERATIVE: NO. Prossimo passo: delimitare il completamento fiscale Rimini conservando l'interfaccia, dopo la decisione sul vincolo di sola configurazione; non occorre cambiare i parametri base già corretti.

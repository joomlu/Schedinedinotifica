# Abilitazione Tanggo Access ai clienti esistenti — 20 dicembre 2026

## Richiesta corrente e stato

Il titolare chiede di integrare l’esito nel Maestro ufficiale e abilitare Tanggo Access a tutti i clienti già esistenti. Il candidato è collaudato in parallelo; il server serve ancora Schedine `8fb01d85bf27a77221125d9a4e262e98fdd36492` e Access release `20261126-documento-invito-bozza`. Servizi attivi, checkout Schedine pulito. **ABILITAZIONE ONLINE NON ANCORA ESEGUITA.** BASELINE IN AUDIT invariata.

## Inventario corrente, sola lettura

Lettura del20dicembre in transazione READ ONLY conclusa con rollback. Nessuna anagrafica ospite o credenziale estratta. Sette strutture non eliminate, tutte attive con proprietario e operatori attivi e servizio non scaduto:

| ID | Struttura | Proprietario | Operatori attivi | Servizio fino al |
|---:|---|---:|---:|---|
| 9 | Hotel Amalfi | 8 | 2 | 01/04/2027 |
| 10 | Affittacamere Casa Gori | 8 | 2 | 01/04/2027 |
| 11 | Amalfi dream | 8 | 2 | 01/04/2027 |
| 12 | HOTEL GIOIELLA | 9 | 3 | 31/12/2027 |
| 94 | Hotel Tanggo Igea Marina | 61 | 2 | 31/12/2027 |
| 95 | Hotel Tanggo Bellaria | 61 | 2 | 31/12/2027 |
| 96 | Hotel Tanggo Rimini | 61 | 2 | 31/12/2027 |

Quattro strutture clienti e tre demo. La richiesta corrente comprende anche Rimini, esclusa dal collegamento dimostrativo precedente. Nessuna modifica a scadenze, stato del servizio, pagamenti o account; nessuna importazione retroattiva di documenti o clienti.

## Operazione concreta da autorizzare

Pubblicazione coordinata dei due candidati, con GitHub/main e server secondo Maestro, riferita ai pacchetti e al manifest aggiornati nell’output privato della worktree. Aggiunta della sola migrazione Schedine `2026_12_20_120000_create_access_abilitazioni_table.php`: due nuove tabelle `access_abilitazioni` e `access_abilitazioni_eventi`, senza modifica di colonne o dati delle tabelle gestionali esistenti. Access aggiunge la tabella `identita_schedina` nella propria directory SQLite; nessuna riassegnazione di archivi già esistenti.

Configurazioni riservate del collegamento nei due servizi, preservando APP_KEY, connessioni precedenti, account e password. Attivazione generale e sette abilitazioni esplicite `struttura:9,10,11,12,94,95,96`; nessun addebito o condizione commerciale. Il SuperAdmin conserva i comandi globali/per hotel. Gli archivi integrati e le identità limitate vengono predisposti al primo ingresso autorizzato, senza trasferire vecchi documenti.

Controllo aggiunto prima dell’estensione: il trasporto automatico è vincolato anche al proprietario verificato, attraverso l’intestazione autenticata `X-Access-Proprietario`. Un vecchio archivio non può continuare a consegnare a un hotel passato a un altro proprietario. Connessioni precedenti conservate.

## Gate prima dell’esecuzione

Il Maestro richiede: «migrazioni solo esplicitamente approvate». L’abilitazione richiesta stabilisce il perimetro funzionale; l’esecuzione della nuova migrazione richiede approvazione specifica. Non è stata usata la richiesta per applicare implicitamente DDL o pubblicare il codice.

Dopo approvazione: identificare i commit finali dei candidati, pubblicare e confrontare le revisioni autorizzate; riconfermare perimetro e stato server; qualificare il recupero del nuovo pacchetto; checkpoint fresco cifrato di DB/codice/configurazioni/cache e SQLite, con recupero indipendente nella VM ufficiale prima di mutazioni. Barriera e guardiano per i soli due servizi, preservando gli altri siti; sola migrazione dichiarata, cache appropriate e accettazione privata/pubblica. Nessuna trasmissione agli enti o invito a ospiti reali.

In caso di errore prima dell’accettazione: recupero coordinato dal checkpoint qualificato e verifica della baseline. Dopo nuove scritture: niente ripristino cieco del DB o degli archivi; disabilitare l’integrazione e conservare bozze, ricevute e attività. Nessuna nuova tabella contenente dati accettati va eliminata automaticamente.

## Documentazione e limiti

Il Maestro della copia parallela include già esito e prove; l’aggiornamento viene riportato anche nel Maestro del repository originale, preservando tutto il lavoro documentale precedente. [Consuntivo del candidato](INTEGRAZIONE-ACCESS-COLLAUDATA-2026-12-20.md) · [Manuale](TANGGO-ACCESS-INTEGRATO.md).

La ricognizione del server ha prodotto un avviso CLI ionCube sul codice letto da stdin; la lettura DB richiesta è terminata correttamente, senza scritture. Nessun test Laravel sul server, nessuna credenziale esposta.

STATO PARZIALE: MAESTRO aggiornato, perimetro inventariato e candidato predisposto; abilitazione produttiva pendente. CODICE MODIFICATO SÌ (solo copie parallele, vincolo proprietario) · TEST MODIFICATI SÌ · DOCUMENTAZIONE MODIFICATA SÌ · CONFIGURAZIONE PRODUTTIVA NO · SCHEMA/DATI PRODUTTIVI NO · COMMIT/PUSH/DEPLOY NO · INVII ENTI NO.

## Qualifica finale del vincolo proprietario

Revisione finale positiva:118test Node;34test PHP/162asserzioni nel runner ufficiale, compreso rifiuto del vecchio collegamento dopo trasferimento dell’hotel a un altro proprietario. Build/GEO e23rifiuti positivi. Ripetuti due check-in completi su due hotel con stesse bozze e zero duplicati; revoca locale/logout e tre Chromium1440/768/390positivi. Nessun test Laravel sul server produttivo. I risultati86/1030del consuntivo precedente restano storici, non vengono sommati come una nuova suite unica.

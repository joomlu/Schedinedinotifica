# Rilascio integrato Schedina e Tanggo ID — 27 dicembre 2026

## Mandato e stato

Il titolare richiede prima la pubblicazione dell’ultima integrazione completa Schedina/Tanggo ID e delle correzioni di dicembre; successivamente registrazione, recupero password, pagamento e due licenze annuali automatiche per il pacchetto Schedina. Tanggo ID autonomo conserva soltanto la propria licenza. **CANDIDATI RICONCILIATI, PUBBLICAZIONE PENDENTE.** Nessuna modifica produttiva in questa preparazione.

## Modifiche preparate

Copie separate nella cartella della task: `source` su base Schedina `8fb01d85`, `tanggo-id` su base ID `c85b9601`, entrambe ramo `codex/schedina-id-rilascio-commercio`. Conservate integralmente le worktree originali del20–22dicembre e la copia operativa ID. Recuperati ingresso senza seconda password, autorizzazioni per hotel, revoche e comandi SuperAdmin, ritorno al gestionale/bozza, dialoghi, icone, intestazione compatta e apertura uniforme con clessidra.

Riconciliati i conflitti con gli sviluppi successivi Tanggo ID: email personale, recupero password, Ricordami, registrazione, pagamenti e registro vendite. Conservati il Cestino corrente e le quantità facoltative del soggiorno. Nel nuovo gateway ID abilitate le sole due rotte di ingresso federato; redirect della ricezione con azione check-in conservato e navigazione che mantiene `/ricezione`. Aggiornato il nome visibile a Tanggo ID. Sito Schedina: ID incluso nel piano con licenza distinta; nessuna variazione ai prezzi esistenti né promessa di doppia attivazione automatica già pubblicata.

Le nove righe aggiunte agli HTML già online sono state acquisite in una patch privata e risultano tutte presenti nel candidato. Nessun reset del checkout produttivo.

## Prove e limiti

- Node locale e Node24/Linux:166test positivi del candidato riconciliato. Nuova regressione gateway/sessioni:12test locali e17test mirati Linux positivi. Prove con provider simulati e dati sintetici, senza addebiti o email reali.
- VM ufficiale con namespace senza rete, MariaDB effimero, build/GEO e23rifiuti di override:100test PHP/1.184asserzioni positivi;3browser del gestionale a1440/768/390positivi.
- Browser Tanggo ID diretto:3larghezze positive, apertura uniforme, ingresso unico, ritorno, revoca, errore di avvio gestito, zero errori JavaScript/overflow. Schermate sintetiche raccolte e desktop ispezionato.
- Circuito congiunto del ricevente con la versione ID riconciliata:2hotel,2check-in completi,2bozze,0duplicati, revoca locale/logout condiviso positivi. Il primo R3 usava ancora la copia ID storica indicata dalla fixture: non attribuito al nuovo ID; fixture corretta e circuito R5 sul candidato corrente positivo.
- Verifica congiunta R5:6browser Schedina/sito pubblico positivi, a1440/768/390. Gateway ID finale R7:3browser positivi con ingresso, check-in, ritorno, logout/revoca, errore di apertura simulato e zero errori JavaScript/overflow. Le tre prove sul dominio compatibile restano distinte da quelle sul gateway ID; le ripetizioni non vengono sommate come casi nuovi.

Fallimenti conservati in `output/rilascio-schedina-id`: socket Node rifiutato dal sandbox, schema sintetico mancante nella nuova copia VM, browser cache non indicata, aspettativa CRM sul vecchio nome, mancanza del pulsante Cestino nella riconciliazione e immagine lazy non portata in vista dalla prova mobile. Corrette rispettivamente condizioni d’esecuzione, copia dello schema di collaudo, percorso Chromium già installato, aspettative del nome, HTML/UI e adattatore browser. La prima prova gateway browser ha completato le tre larghezze ma puntava alla home commerciale per simulare un errore della ricezione: corretto il solo percorso della prova, R7positivo. Nessun controllo di autorizzazione o asserzione di business rimosso.

Il laboratorio inizialmente restituiva errore I/O: arresto ordinato, scollegamento non forzato dell’immagine rimasta senza filesystem montato e riavvio con avviatore ufficiale, identità del volume verificata. Nessuna riparazione disco, eliminazione dati o modifica ai servizi produttivi.

## Schema produttivo da approvare

Unica migrazione Laravel: `database/migrations/2026_12_20_120000_create_access_abilitazioni_table.php`, crea `access_abilitazioni` e `access_abilitazioni_eventi`. Tanggo ID aggiunge `identita_schedina` nella directory SQLite. Nessuna rimozione o modifica di colonne gestionali esistenti. Configurazioni riservate fra i due servizi; preservare APP_KEY, account, password, configurazione pagamenti e connessioni documentali precedenti.

Ricognizione corrente in transazione READ ONLY: strutture9/10/11/12/94/95/96 attive e scadenze esistenti conservate; nuove tabelle Laravel assenti. Attivazione generale e per i sette hotel secondo richiesta già registrata. Il Maestro prescrive «migrazioni solo esplicitamente approvate»: prima dell’applicazione produttiva è necessaria l’approvazione specifica di questo schema. Il mandato di pubblicazione e sviluppo è ricevuto; non viene richiesto nuovamente.

[Piano concreto](PIANO-RILASCIO-SCHEDINA-ID-2026-12-27.json): prima della finestra servono commit finali, preflight e checkpoint fresco cifrato con recupero indipendente qualificato, guardiano e accettazione coordinata dei due prodotti. Nessun riuso di vecchi piani o restore cieco dopo nuove scritture.

## Circuito commerciale successivo

Da implementare dopo la pubblicazione della prima fase, come richiesto: SKU/piani Schedina dal catalogo esistente, registrazione e associazione del cliente, conferma pagamento, provisioning dei diritti dei due prodotti e due licenze annuali coerenti, notifiche, recupero e revoca/rinnovo con tentativi ripetuti senza duplicati. Il circuito ID corrente viene riutilizzato; prezzo e licenza ID autonoma non determinano automaticamente tariffa o diritti Schedina.

## Consuntivo provvisorio

Codice/test/documentazione/configurazione di esempio modificati: SÌ, soltanto nei candidati. Schema e dati sintetici dei test: SÌ. Commit applicativi locali: SÌ (`c80afa3` Schedina, `df30323` Tanggo ID); successivo consuntivo soltanto documentale. Configurazioni/schema/dati produttivi, push/deploy e invii email/enti/pagamenti: NO. SSH e HTTP osservazionali già autorizzati eseguiti. Stato generale BASELINE IN AUDIT invariato.

## Impedimenti autorizzativi alla consegna

Il push sui rami dedicati di `joomlu/Schedinedinotifica` (pubblico) e `joomlu/tanggo-access` (privato) è stato rifiutato dalla revisione automatica: l’esportazione di codice/test/documentazione richiede autorizzazione esplicita a quei destinatari, in particolare per la visibilità pubblica. Comando non eseguito; nessun tentativo alternativo o aggiramento. Autorizzazione specifica richiesta al titolare, distinta dall’approvazione delle tre tabelle produttive già richiesta secondo Maestro. Entrambe ancora in attesa al momento della consegna. Rischio dichiarato: visibilità pubblica dei nuovi sorgenti e documenti nel repository Schedina; database, segreti e documenti reali esclusi.

Ultimo R6 sito pubblico:3browser positivi e circuito congiunto corrente positivo. Ultimo R7 gateway ID:3browser positivi. Tutti i runtime di prova conclusi e risorse effimere rimosse dai runner; VM ufficiale conservata attiva. La fase commerciale successiva non è stata anticipata alla pubblicazione, rispettando l’ordine richiesto dal titolare.

## Autorizzazione ricevuta e ripresa

Il titolare ha approvato esplicitamente le tre tabelle, l’attivazione delle sette strutture e il push di codice/test/documentazione nei due repository nominati, riconoscendo la visibilità pubblica di Schedina. Pubblicati i rami dedicati soltanto dopo tale consenso. Gli impedimenti autorizzativi precedenti sono superati; restano tutti i gate tecnici di checkpoint/recupero/accettazione prima della pubblicazione online. Nessuna nuova autorizzazione richiesta per gli stessi interventi.

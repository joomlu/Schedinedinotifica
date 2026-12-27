# Rilascio integrato Schedina e Tanggo ID — 27 dicembre 2026

## Stato e perimetro

**PUBBLICATO ONLINE E ACCETTATO.** PR [69 Schedina](https://github.com/joomlu/Schedinedinotifica/pull/69) e [46 Tanggo ID](https://github.com/joomlu/tanggo-access/pull/46) fuse nei rispettivi main dopo l’autorizzazione esplicita del titolare. Schedina online `f63db0e9a84fcc4fa1c16b39ea898c8a10ff8087`; gateway e applicativo ID online `993e6b1362915b0f22723974cc0638e0fd24bc0b`. Servizi attivi, checkout produttivo Schedina pulito, barriere aperte e operazione accettata. **BASELINE IN AUDIT generale invariata.**

Pubblicata la prima fase richiesta: integrazione federata e correzioni UI del20–22dicembre, riconciliate con il Tanggo ID corrente. La fase commerciale con doppia licenza automatica resta distinta e da implementare. Regola confermata: **Schedina include ID e genera due licenze annuali distinte; ID autonomo genera soltanto ID.** Nessun pagamento di collaudo né doppia licenza commerciale generati da questo rilascio.

## Funzioni rilasciate

Ingresso da Schedina senza seconda password, autorizzazione per hotel, comandi globali/per struttura del SuperAdmin e registro delle variazioni; revoche, ritorno al gestionale/bozza e logout condiviso. Intestazione compatta, dialoghi/icone/menu e apertura uniforme con clessidra. Conservati Cestino, quantità facoltative del soggiorno, account/email, recupero password, Ricordami, registrazione e commercio ID già esistenti. Gateway del nuovo dominio: sole rotte federate previste, destinazione `/ricezione`, azione check-in preservata. Nome attuale Tanggo ID; prezzi del sito Schedina invariati e inclusione ID esplicitata.

Tre sole tabelle additive approvate e applicate: `access_abilitazioni`, `access_abilitazioni_eventi`, `identita_schedina`. Attivazione generale e per strutture9/10/11/12/94/95/96, otto abilitazioni attive. Nessuna nuova scadenza commerciale assegnata agli hotel esistenti.

## Qualifica

- VM ufficiale/namespace senza rete, MariaDB effimero:100PHP/1.184asserzioni, build/GEO e23rifiuti di override positivi.
- Node:166prove del candidato prima dell’ultimo delta,17mirate gateway/sessioni; **167prove complete positive** del pacchetto finale su Node24.22.3/Linux, eseguite come utente non privilegiato con ambiente isolato. Nessun provider reale invocato dai test.
- Browser sintetici: tre larghezze1440/768/390 per gestionale, sito, ID diretto e gateway; zero overflow/errori JavaScript nel campione. Circuito congiunto corrente:2hotel,2check-in,2bozze,0duplicati, revoca/logout positivi. Le ripetizioni non sono sommate come casi nuovi.
- Sei accettazioni Rocky/Bubblewrap positive nel clone riservato di collaudo, separato dall’applicazione operativa. Nessuna suite Laravel sul database produttivo.
- Dieci prove di recupero del coordinatore nella VM ufficiale positive: interruzioni, barriera estranea, HEAD inatteso, cifratura/decifratura, conservazione dati e ripristino nativo MariaDB/file.
- Accettazione online con account demo preesistente: login, selezione hotel94, modulo, tre ingressi unici e ritorni a1440/768/390, apertura check-in e uscita. Revoca ID401, modulo Schedina non autenticato rinviato al login; zero overflow/errori JavaScript. Nessun documento salvato, invito creato, email richiesta, pagamento o invio agli enti.

## Operazione e preservazione

Preflight aggiornato, pacchetto immutabile ID e main esatti; nove modifiche HTML preesistenti archiviate privatamente e tutte già incluse nel nuovo codice, senza reset del checkout. Checkpoint fresco dei file, configurazioni, Git, MariaDB e directory SQLite, cifrato e custodito anche fuori server. Ripristino indipendente MariaDB:75tabelle, conteggi corrispondenti e controllo nativo positivo; snapshot SQLite con ripristini indipendenti. Copia esterna: impronta, decifratura e lettura integrale dell’archivio positive. Backup, chiavi, credenziali e schermate operative restano fuori Git.

Barriera per i due prodotti, servizi fermati durante lo snapshot e guardiano indipendente. Il primo tentativo si è fermato **prima di qualsiasi mutazione** per la proprietà Git del percorso `.git`; baseline riaperta e verificata. Correzione limitata alla singola invocazione e ai due percorsi esatti, copia provata a servizi attivi; nessuna eccezione Git globale. Secondo tentativo distinto, nuovo checkpoint e recupero nuovamente qualificato. Finestra estesa una sola volta da10a20minuti per il trasferimento cifrato lento; guardiano sempre mantenuto, rilascio concluso entro il limite. Nessun restore produttivo o drop automatico.

Applicata soltanto la migrazione approvata; aggiunta configurazione federata riservata, preservati APP_KEY e valori precedenti. Dopo l’installazione: password Schedina, account ID nativi, connessioni documentali precedenti e impronte delle configurazioni dei provider invariati. Dopo il browser: stessi invarianti positivi, una nuova identità federata attesa per il demo, nessuna cancellazione dei dati accettati. Siti riaperti solo dopo accettazione privata; accettazione finale registrata dopo browser, poi fermato il timer del guardiano.

## Diagnostici conservati

Evidenze private in `output/rilascio-schedina-id`, comprese tutte le prove non positive: condizioni iniziali del sandbox/VM/schema/cache browser, aspettative sul vecchio nome, Cestino mancante poi reintegrato, immagine lazy portata in vista, sonda errore gateway corretta. Il laboratorio è stato riavviato con la procedura ufficiale dopo errore I/O, senza force, riparazioni o eliminazioni.

Accettazione online iniziale: la sonda attendeva una conferma login della fixture non presente online; il login era già riuscito. Successiva sonda attendeva il titolo mentre la conferma effettiva di selezione hotel rendeva inerte la pagina. Corrette esclusivamente le interazioni della sonda; controllo finale completo positivo, nessuna asserzione sui diritti o sul funzionamento eliminata.

## Autorizzazioni e prosecuzione

Ricevuti separatamente: pubblicazione richiesta, approvazione delle tre tabelle e dei sette hotel, push di codice/test/documentazione al repository pubblico Schedina e privato ID, quindi consenso esplicito ai merge69/46 e rilascio. I precedenti rifiuti della revisione automatica sono stati rispettati e superati soltanto dopo tali consensi.

Fase successiva: riuso del circuito ID per catalogo Schedina, registrazione/conferma email, associazione cliente, password/recupero, pagamento verificato, due licenze annuali e attivazione coerente dei due prodotti, notifiche, revoca/rinnovo e ripetizioni senza duplicati. I prezzi del catalogo Schedina restano quelli pubblicati; nessuna equivalenza automatica con il prezzo ID autonomo. Questa fase non è attestata come operativa dal presente rilascio.

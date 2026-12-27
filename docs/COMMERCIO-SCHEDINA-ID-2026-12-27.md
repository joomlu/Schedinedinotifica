# Circuito commerciale SchedinaNotifica e Tanggo ID — 27 dicembre 2026

## Stato e risultato

**SVILUPPATO E COLLAUDATO; CANDIDATO NON PUBBLICATO ONLINE.** Seconda fase richiesta dal titolare dopo il rilascio dell’integrazione. La versione online della prima fase resta Schedina `f63db0e9` e ID `993e6b13`, servizi attivi; nessuna nuova migrazione, attivazione commerciale o operazione di pagamento reale in questa fase. **BASELINE IN AUDIT generale invariata.**

Schedina include Tanggo ID: **un pagamento, due codici di licenza distinti, stessa annualità**. ID autonomo conserva la propria licenza e non abilita Schedina. Riutilizzati account, conferma email, provider, controllo del pagamento, recupero password, outbox e registro vendite del circuito ID esistente.

## Percorso del cliente

Dal sito Schedina si sceglie Solo/Duo/Multi/Strutture; con l’attivazione esplicita, i collegamenti conducono alla registrazione Tanggo con il piano già selezionato. La registrazione raccoglie identità, sede fiscale e dati effettivi della prima struttura. Conferma email monouso, accesso e riepilogo precedono il pagamento. Nessun addebito alla registrazione; prodotto, importi e quantità sono determinati sul server.

| Piano | Canone annuo imponibile | Unità comprese |
| --- | ---: | --- |
| Solo | 50 € | 1 appartamento |
| Duo | 100 € | 2 appartamenti |
| Multi | 200 € | Fino a 7 appartamenti |
| Strutture | 320 € complessivi | 1 o 2 strutture |

IVA22%, tariffe del catalogo già pubblicato. Oltre7appartamenti, oltre2strutture e attività miste restano su preventivo. Il piano è una capacità: si configura la prima unità alla registrazione e si aggiungono le altre nel gestionale. Nuove unità entro la quota del pacchetto vengono attivate nel suo periodo di validità. Riduzione del piano o cambio categoria richiedono un passaggio concordato; nessuna riduzione silenziosa dei diritti esistenti.

Dopo pagamento verificato, generazione persistente di licenzaTSN e licenzaTID e attivazione coordinata: cliente/proprietario/struttura, due assegnazioni nel gestionale, collegamento documentale e diritti dei prodotti. L’email finale contiene i due codici, le date e i collegamenti d’accesso; restano le notifiche per fatturazione esterna. La fattura fiscale non viene inventata dall’email. Ordini, dati fiscali accettati e codici sono tracciati nel report amministrativo.

L’accesso a Schedina passa dall’account Tanggo e da un codice monouso legato alla richiesta del browser. Password e recupero sono gestiti nell’identità ID; nessuna password ID copiata in Laravel. Dal gestionale continua l’ingresso federato ID già pubblicato. Cambio password/versione, revoca e scadenza bloccano i diritti su entrambi i lati. L’uscita da Schedina revoca il ticket e l’accesso ricordato del browser d’origine, conservando una diversa postazione. Account e password precedenti restano invariati.

## Ripetizioni, interruzioni e scadenze

Il ritorno dal provider non equivale al pagamento. Restano le verifiche di firma, ambiente, ordine, beneficiario, valuta e importo dei provider esistenti. Webhook, ritorni concorrenti e riconciliazioni riusano lo stesso ordine e non estendono né duplicano le licenze.

Se Schedina non risponde dopo il pagamento, il cliente vede l’attivazione in corso: codici e pagamento sono persistenti e la coda riprende anche dopo riavvio. ID incluso resta vincolato all’attivazione del pacchetto. Il cambio selezione verso ID autonomo non consente un secondo pagamento dell’ID già incluso in attivazione. Il report conserva la vendita anche prima della risposta finale del gestionale.

Rimborso/storno revoca entrambi i diritti; la revoca arrivata prima dell’attivazione non viene annullata da un messaggio precedente ritrasmesso. Nessuna cancellazione di clienti o documenti per applicare una revoca. Rinnovo manuale negli ultimi30giorni, nuova annualità dalla scadenza ancora valida; nessun addebito ricorrente. Stessi istanti per i due prodotti; date visibili coerenti con Europe/Rome anche vicino alla mezzanotte UTC.

Le identità manuali preesistenti non vengono fuse per sola email. Il preflight blocca il pagamento se trova un account Schedina non ancora associato: l’associazione va verificata con l’assistenza. Una collisione comparsa dopo il preflight resta un’attivazione pendente tracciata, senza sovrascrivere la password o richiedere un altro pagamento. Le sette strutture della prima fase restano operative secondo i propri accessi e scadenze.

## Schema e configurazione da approvare

Quattro nuove tabelle additive, distinte dalle tre già approvate e pubblicate nella prima fase:

- Laravel: `tanggo_clienti`, `tanggo_licenze`, migrazione `2026_12_27_060000_create_tanggo_commercio_tables.php`.
- SQLite ID: `licenze_schedina`, `accessi_commerciali_schedina`, create soltanto all’attivazione commerciale esplicita.

La tabella clienti vincola l’identità al proprietario; le licenze hanno ordine e codici univoci, impronta dei dati immutabili e revoca irreversibile. Riutilizzate `licenza_articoli` e `licenza_assegnazioni`, con due assegnazioni distinte: prezzo del pacchetto aTSN, TID incluso a0. Nessuna modifica/distruzione di colonne gestionali o ordini precedenti.

Configurazione nuova disabilitata per impostazione predefinita. Origini HTTPS fissate dall’operatore e nuova credenziale riservata, distinta dalla SSO. Schedina: `TANGGO_COMMERCE_ENABLED`, `TANGGO_COMMERCE_ORIGIN`, `TANGGO_COMMERCE_TOKEN`, `TANGGO_COMMERCE_ADMIN_ID`. ID: `TANGGO_SCHEDINA_COMMERCE_ENABLED=1`, `TANGGO_SCHEDINA_COMMERCE_ORIGIN`, `TANGGO_SCHEDINA_COMMERCE_TOKEN`; token documentale SSO già esistente conservato. Il referente per i soli nuovi clienti è il superamministratore attivo individuato nella ricognizione READ ONLY, specificato nel piano. Provider, posta, APP_KEY e account esistenti non vengono sostituiti.

[Piano concreto di attivazione](PIANO-COMMERCIO-SCHEDINA-ID-2026-12-27.json). Il Maestro prescrive «migrazioni solo esplicitamente approvate»; la precedente autorizzazione copriva altre tre tabelle. Servono approvazione di queste quattro e dei nuovi merge in main, poi checkpoint fresco cifrato/ripristino indipendente/custodia esterna, barriera, guardiano e accettazione coordinata. Nessun riuso cieco dell’operazione della prima fase né downgrade/restore dopo nuove scritture valide.

## Evidenze e limiti

[Qualifica strutturata](evidenze/commercio-schedina-id-2026-12-27/qualifica.json): **191test Node** completi su Linux/Node24.14.0 e **81test PHP/610asserzioni** nella VM ufficiale, compresi sessioni, password, tenancy, quote, rollback da guasto parziale, fatturazione, scadenza precisa e fuso orario. Build/GEO e23rifiuti di override positivi. I45test commerciali/sessioni mirati sono compresi nei191 e non si sommano.

Browser HTTPS sintetico a1440/768/390: registrazione, conferma email, login, scelta PayPal con Stripe disponibile, checkout simulato, due codici, ritorno e uscita positivi; zero errori JavaScript/overflow. Certificato privato effimero nel solo browser di collaudo; origini esterne bloccate, nessuna modifica alla fiducia TLS del sistema. Schermata mobile ispezionata. Nessun provider esterno o email reale invocati.

Circuito HTTP congiunto con Laravel/MariaDB e Node/SQLite effettivi nel namespace: un pagamento simulato, una licenza per prodotto, due assegnazioni gestionali, ingresso centrale senza seconda password, ingresso federato, una bozza, zero duplicati e revoca centrale positiva. Controllo indipendente finale del database effettuato dalla fixture PHP. Nessun invio agli enti. Queste prove non attestano un nuovo addebito live/Sandbox reale per gli SKU Schedina o readiness generale dei servizi esterni.

Diagnostici non positivi conservati privatamente nella task: socket Mac rifiutati, percorso npm/Chromium iniziale, regola fiscale Laravel con alternativa regex poi corretta in array, normalizzazione dello stub Stripe, porta effimera sotto la soglia, directory fixture mancante e gestione dell’esito CLI. Browser con intercettazione/redirect sostituito da HTTPS locale reale nel namespace. Il circuito completo ha individuato l’adattatore commerciale non inoltrato dal compositore: corretto il collegamento applicativo, poi browser e circuito positivi. Nessuna asserzione sui diritti o sul pagamento eliminata; mantenuto il blocco delle destinazioni esterne. Backup, log integrali, credenziali, dati operativi e chiavi fuori Git.

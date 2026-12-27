# Vendita Schedina e Tanggo ID — 27 dicembre 2026

## Risultato attuale

**ONLINE, ATTIVATO E ACCETTATO NEL PERIMETRO.** Applicativi Schedina42ee7e0149b9273cdad03865120be1132cfd6498 e ID5dd52d3e3beab1d82b42e3964ac97d2a49786de4, PR70/47/49 integrate. Quattro tabelle additive commerciali presenti, tre servizi attivi, barriere aperte e guardiano fermato dopo l’accettazione. Account, password, connessioni documentali, APP_KEY, provider, posta e sette strutture precedenti conservati. Il manuale completo ID pubblicato da altra revisione è conservato.

I main ricevono questo consuntivo e vengono allineati alle copie locali e al server con sole differenze documentali, verificate rispetto agli applicativi accettati. Nessun ulteriore riavvio o modifica di schema/dati per i documenti.

## Vendita e percorso del cliente

| Piano Schedina | Imponibile annuo | IVA22% | Totale annuo | Unità |
| --- | ---: | ---: | ---: | --- |
| Solo |50€|11€|61€|1 appartamento|
| Duo |100€|22€|122€|2 appartamenti|
| Multi |200€|44€|244€|Fino a7 appartamenti|
| Strutture |320€|70,40€|390,40€|1 o2 strutture|

Tariffe del catalogo già esistente; quantità superiori e attività miste su preventivo. ID autonomo resta200€+IVA22%, totale244€ annui, senza Schedina. Categorie e capacità del piano sono verificate dal server.

Il sito Schedina apre la registrazione Tanggo con il piano selezionato. Conferma email, accesso, riepilogo fiscale/condizioni e pagamento precedono l’attivazione. Stripe live già configurato è attivo; PayPal conserva lo stato precedente e non è abilitato live da questo rilascio. Un pagamento Schedina genera due codici TSN/TID distinti con la stessa annualità; le assegnazioni nel gestionale e il collegamento documentale sono automatici. L’email finale e il registro vendite riportano entrambi i codici. ID incluso non richiede un secondo pagamento.

Account e recupero password centralizzati per i nuovi clienti; ingresso in Schedina senza copiare la password, poi accesso integrato ID. Conferme, ripetizioni, attivazioni pendenti e revoche riusano l’ordine senza duplicare diritti. Rinnovo manuale negli ultimi30giorni, dall’eventuale scadenza ancora valida, senza addebito ricorrente. Fatturazione fiscale esterna conservata: l’email di attivazione non costituisce una fattura SDI.

Le identità manuali preesistenti non sono fuse per email: associazione verificata con l’assistenza prima di pagare. Credenziali, scadenze e funzionamento dei clienti precedenti restano conservati.

## Lavoro quotidiano e manuali

Dashboard: Clienti, Schedine, Web Check-in, Tanggo ID, Tassa, Tavola A, Questura, Calendario e Notifiche. Le voci rispettano struttura, servizio e abilitazioni esistenti. Il calendario mantiene agenda, note, scadenze e compleanni degli ospiti effettivamente presenti.

Manuale Aiuto conservato: recuperate otto guide che una sovrapposizione degli elenchi nascondeva; aggiunti orientamento quotidiano e percorso documenti→controllo dati→bozza→conferma in Schedina. Collegamento al manuale completo ID anche dalla stampa. Il trasferimento di una bozza non invia dati agli enti e non certifica automaticamente documento o presenza.

## Prove concluse

- 103PHP/898asserzioni nella VM ufficiale Rocky/PHP8.3.36/MariaDB11.8.9 effimero; build/GEO e23rifiuti positivi.
- 199Node completi nella VM Node24.14.0/ARM e199 sul runtime effettivo Node24.22.3/x64, con nobody e namespace senza rete esterna. Selezioni ripetute non sommate.
- Tre browser gestionali e tre commerciali HTTPS isolati a1440/768/390; circuito HTTP Laravel/MariaDB↔Node/SQLite effettivo con1cattura simulata,2licenze,2assegnazioni,1bozza,0duplicati, ingresso centrale/federato e revoca positivi.
- Tre browser online alle stesse larghezze:9aree quotidiane, manuale e collegamenti, accesso ID senza seconda password, ritorno, apertura check-in, logout/revoca401,4piani selezionati e manuale ID conservato. Zero errori JavaScript e overflow nel campione; schermate desktop/mobile ispezionate.
- Disponibilità commerciale HTTPS reale con piani/importi coerenti e credenziale distinta dalla SSO; chiamata effettiva Laravel→ID con configurazione produttiva, sessione inesistente rifiutata401. Nessun account/ordine creato per queste sonde.
- Verifica finale di password degli account precedenti, utenti ID e collegamenti preesistenti, impronte provider, Git pulito, quattro tabelle e servizi/barriere positiva.

Stripe live verificato tramite sola lettura: charges/payouts attivi e profilo completo. **Nessun nuovo addebito reale Schedina, email/invito o invio agli enti effettuato per il collaudo online.** La cattura completa dei nuovi SKU è simulata nel laboratorio, non attestata come una nuova transazione bancaria live.

## Backup, recupero e diagnostici conservati

Nuovo checkpoint coerente:77tabelle MariaDB ripristinate e controllate in istanza indipendente,11SQLite con integrità e secondo ripristino nativo, file/env corrispondenti. Archivio cifrato497794672byte e relativa chiave trasferiti nella custodia privata sul Mac dopo consenso specifico; SHA-256 e decifratura con lettura completa di6817file positivi. Permessi della cartella0700 e dei file0600, tutto fuori Git.14scenari sintetici di recupero positivi, compreso il divieto di downgrade dopo nuove registrazioni/vendite.

Il primo tentativo si era fermato al rifiuto automatico della copia esterna: consenso alla pubblicazione ritenuto insufficiente per payload sensibile e destinazione. Baseline riaperta senza applicare codice/schema; poi consenso esplicito ricevuto e nuova operazione/checkpoint eseguiti. Una prima sonda subito dopo start aveva ricevuto503 transitorio; successiva200. Migliorato il recupero con attesa limitata e richiusura su errore persistente, verificato senza ridurre i gate.

Durante l’accettazione conclusiva il gateway ID rifiutava403 le chiamate Laravel con Bearer e senza Origin. Manutenzione richiusa, difetto riprodotto nel laboratorio, corretta la sola ammissione dei quattro POST tecnici JSON autenticati. Token errato, origini esterne, Sec-Fetch-Site, form browser e altri percorsi restano rifiutati. PR49 qualificata199Node in entrambi gli ambienti; aggiornato il solo gateway, backend e dati conservati. Veri trasporti HTTPS e browser conclusivi positivi, poi accettazione e arresto guardiano.

Conservati anche diagnostici del caricamento iniziale non ancora pronto e della fixture UI che attendeva200 invece del corretto403 per servizio scaduto. Nessuna asserzione eliminata per ottenere verde. L’avviso ionCube sul codice PHP ricevuto tramite stdin è limitato alla sonda CLI, conclusa positivamente; nessuna configurazione globale modificata.

## Limiti del verdetto

Il rilascio abilita il circuito commerciale e operativo verificato. Non certifica universalmente OCR/lettori, accettazione di Questura/ISTAT, conformità esterna generale o una nuova cattura live dei nuovi SKU. Restano validi i controlli documentali dell’operatore, le credenziali degli enti e la fatturazione esterna. BASELINE IN AUDIT generale invariata.

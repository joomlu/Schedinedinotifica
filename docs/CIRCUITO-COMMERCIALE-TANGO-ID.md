# Circuito commerciale Schedina e Tango ID

## Stato

PARZIALE: circuito Tanggo ID esistente identificato e verificato nei sorgenti e nelle evidenze del progetto `Tanggo-Access`. Resta da collegare il prodotto Schedina e il rilascio congiunto delle due licenze. Nessuna nuova verifica online eseguita in questa ricognizione.

## Mandato del titolare

Mantenere l’integrazione e l’associazione dell’account esistenti. Acquistando Schedina, il cliente riceve anche Tango ID incluso nel servizio. Riutilizzare il circuito Tango ID per registrazione, accesso, recupero password, pagamento e invio automatico del codice. Registrare cliente, prodotto, pagamento e due licenze collegate con scadenza annuale uniforme.

## Flusso richiesto

1. Dal sito il cliente sceglie Schedina con Tango ID incluso.
2. Accede con il proprio account o completa la registrazione secondo il circuito Tango ID esistente, senza creare identità duplicate.
3. Procede al pagamento usando gli stessi strumenti e modalità del circuito esistente.
4. Alla conferma del pagamento, il sistema associa cliente, ordine e prodotto e attiva entrambe le licenze, con decorrenza e scadenza annuale coerenti.
5. Invia automaticamente il codice previsto dal circuito esistente e le istruzioni di accesso. Il formato e la funzione del codice devono essere ricavati dall’implementazione Tango ID.
6. Il recupero password segue il sistema di identità già adottato, mantenendo le associazioni dell’account.
7. Anche i pagamenti ricevuti con altre modalità devono confluire nella stessa attivazione dopo la conferma amministrativa dell’incasso.

## Evidenze del repository disponibile

Base esaminata: `joomlu/Schedinedinotifica`, ramo `main`, commit `8fb01d85bf27a77221125d9a4e262e98fdd36492`. Checkout inizialmente pulito.

- `routes/web.php` registra `Auth::routes()`.
- `app/Http/Controllers/Auth/RegisterController.php` contiene registrazione Laravel locale; non mostra il passaggio a un pagamento o il rilascio congiunto delle due licenze.
- `app/Notifications/Auth/ResetPasswordNotification.php` costruisce il link locale `password.reset`.
- `app/Http/Controllers/RegistrazioneStrutturaController.php` crea una struttura inattiva e indica l’attivazione riservata all’amministrazione.
- `app/Models/LicenzaAssegnazione.php` contiene numero licenza, articolo, proprietario, struttura, stato pagamento e date di inizio/scadenza.
- `app/Http/Controllers/Admin/PagamentiController.php` gestisce assegnazioni amministrative e sincronizzazione commerciale della struttura.
- La ricerca statica in `app`, `config` e `routes` non identifica un adattatore Tango ID o un circuito di pagamento automatico. Questa evidenza riguarda soltanto la copia disponibile e non smentisce integrazioni presenti altrove o sul servito.
- Rettifica della prima ricognizione: `joomlu/tanggo-access` è il repository ufficiale Tanggo ID. La copia operativa è `/Users/jorgeluccitelli/Documents/ChatGPT/Tanggo-Access`, HEAD osservato `c85b960184ec9bfd206abe429778e56ffc9436c4`, checkout pulito. Il nome storico del repository aveva causato una ricerca incompleta.

## Circuito già sviluppato: verifica successiva

Fonti lette: `MAESTRO-TANGGO-ID.md`, `CIRCUITO-COMMERCIALE-TANGGO-SOFTWARE.md`, `PAGOS-Y-LICENCIAS-TANGGO-ID.md`, `INTEGRAZIONI-TANGGO-ID.md`, `selfie/catalogo-prodotti.mjs`, `selfie/commercio.mjs`, `selfie/multitenant.mjs` e `docs/estado-actual/commercio/stripe-live.json`, nella copia operativa Tanggo ID. Le sezioni finali correnti prevalgono sulle descrizioni storiche dei provider ancora chiusi.

Già presenti: registrazione, conferma email, accesso e recupero password personali, carrello, provider PayPal/Stripe, riconciliazione, licenza annuale, attivazione monouso di 48 ore, notifiche cliente/titolare, registro vendite e fatturazione esterna. Evidenza del 26 dicembre: release `3e2651caa740f87c1ed614d82329da9b41ecc861`, 155 test locali/Linux registrati, Stripe Live abilitato, PayPal checkout disabilitato, acquisto/rimborso Sandbox e consegna email verificati; nessun addebito reale di prova. Sono evidenze preesistenti lette, non test o interrogazioni al provider ripetuti in questa task.

Il collegamento documentale Schedina esiste: API profilo/check-in, credenziali per struttura, verifica proprietario e invio in bozza. La federazione di sessione del candidato 20–22 dicembre è documentata separatamente e non va dichiarata pubblicata sulla sola presenza del collegamento documentale.

Differenza residua concreta: `catalogo-prodotti.mjs` elenca TSN/SchedinaNotifica, ma `creaCatalogo()` usa per default soltanto `prodottoID`, SKU `TID-HOTEL-ANNUALE`. `commercio.mjs` usa quel catalogo e registra in `licenze_id`; il documento dei pagamenti dichiara che il registro contrattuale Schedina non è sincronizzato. Non manca il circuito commerciale: manca, nelle fonti esaminate, la concessione/revoca congiunta dei diritti Schedina e Tanggo ID sullo stesso ordine.

Proseguire riutilizzando questi componenti, preservando account e collegamenti esistenti; definire lo SKU/piano Schedina dalla sua offerta e collegare l’adattatore delle due licenze con date coerenti. Il prezzo Tanggo ID indipendente non determina automaticamente il prezzo Schedina.

## Criteri di accettazione da collaudare

Registrazione e acquisto con fixture sintetiche; cliente esistente senza duplicati; pagamento non confermato senza attivazione; conferma ripetuta senza doppia licenza o doppio rinnovo; due licenze annuali coerenti; recupero dopo errore parziale di attivazione o invio; pagamento alternativo confermato dall’amministrazione; recupero password e isolamento tra due clienti/strutture. Regole di rinnovo e gestione del 29 febbraio da ricavare dal circuito esistente e rendere esplicite nelle prove.

Test Laravel e browser esclusivamente nella VM ufficiale prevista da `docs/TESTING_ISOLATION.md`, con provider simulati e dati effimeri.

## Consuntivo

Solo ricognizione e documentazione. Nessuna modifica applicativa, ai test, alla configurazione, allo schema o ai dati; nessun test applicativo, commit, push, deploy, pagamento o invio email. Lettura GitHub e acquisizione del codice effettuate. Stato generale BASELINE IN AUDIT invariato.

## Verifica diretta locale / GitHub / online — 27 dicembre 2026

Regola commerciale confermata dal titolare: **Schedina include Tanggo ID e genera due licenze distinte; Tanggo ID venduto autonomamente non include Schedina e genera soltanto la propria licenza.** Durata richiesta di un anno, associazione allo stesso cliente/struttura e date coerenti per il pacchetto.

### Identità e versioni

Tanggo ID è il nome attuale del prodotto precedentemente chiamato Tanggo Access; repository ufficiale ancora `joomlu/tanggo-access`. Verifica GitHub diretta dei rami: main Tanggo ID `c85b960184ec9bfd206abe429778e56ffc9436c4`, coincidente con la copia operativa locale pulita; main Schedina `8fb01d85bf27a77221125d9a4e262e98fdd36492`, coincidente con la base locale e con HEAD del checkout online letto come proprietario Unix.

Online, gateway Tanggo ID e backend Access entrambi attivi, entrambi sul rilascio applicativo `3e2651caa740f87c1ed614d82329da9b41ecc861`. I file `catalogo-prodotti.mjs` e `commercio.mjs` hanno SHA-256 identici fra locale e online: il successivo HEAD locale/GitHub è documentale per questi componenti.

Schedina online presenta nove HTML commerciali modificati fuori commit; non dichiarare il checkout online pulito. Nessuno di questi file è stato modificato dalla presente verifica. Primo tentativo Git remoto come root rifiutato per ownership: ripetuto correttamente tramite `runuser -u tanggosoftware`, senza cambiare safe.directory o configurazioni.

### Collegamento documentale effettivamente verificato

Directory SQLite aperta in sola lettura, credenziali decifrate soltanto nella memoria del server e mai stampate. Due collegamenti attivi: strutture Schedina 94 e95, proprietario61. Per ciascuno, chiamata autenticata al solo endpoint osservazionale POST `/api/access/v1/profilo`: **HTTP200, struttura e proprietario corrispondenti**. Nessun check-in o bozza creati, nessuna password cambiata. I file riceventi `AutenticaAccess.php`, `routes/api.php`, `config/access.php` hanno impronte identiche fra copia locale main e servito.

GET HTTPS `/login` su id.tanggo.software, access.tanggo.software e schedinedinotifica.tanggo.software: **200** per tutti e tre. Questa verifica non sostituisce un nuovo circuito browser autenticato o una prova di importazione completa.

### Ingresso integrato di dicembre ritrovato

Worktree `/Users/jorgeluccitelli/.codex/worktrees/access-schedine-20261220/Schedinedinotifica` e relativa worktree `tanggo-access`: lavoro applicativo di dicembre presente, con numerosi file modificati/non versionati. Manuale e rapporto riportano ingresso senza seconda password, revoca e abilitazioni per hotel; evidenze storiche 86 test PHP/1.030 asserzioni,118 Node e circuito congiunto sintetico. Non rieseguiti ora.

I documenti `INTEGRAZIONE-ACCESS-COLLAUDATA-2026-12-20.md` e `TANGGO-ID-2026-12-23.md` dichiarano esplicitamente il candidato federato non pubblicato. Riscontro online corrente: assenti `AccessPortaleController.php`, `AccessSessioni.php` e migration `2026_12_20_120000_create_access_abilitazioni_table.php`. Questi file sono modifiche locali non versionate nel candidato e non risultano nel main GitHub corrente. Non confondere questo candidato con la connessione documentale già online.

### Licenze e prosecuzione

Query aggregate online in sola lettura: zero righe in `ordini_id` e `licenze_id` al momento del controllo. Questo conteggio non misura né revoca gli accessi operativi preesistenti. Catalogo e orchestrazione online corrispondono al circuito TID già esaminato; nessuna prova di rilascio congiunto TSN/TID. Riprendere il candidato integrato conservandolo, riconciliare con il Tanggo ID corrente e realizzare il pacchetto commerciale secondo la regola confermata prima di proporre il rilascio coordinato.

Esito: **PARZIALE**. Collegamento documentale online verificato; candidato di ingresso integrato ritrovato ma non distribuito; doppia licenza ancora da implementare/verificare. Rischi residui: divergenza candidato/main, HTML online fuori commit, mancata prova nuova di login federato e acquisto congiunto. Nessuna mutazione applicativa, credenziale, schema o dato; solo documentazione locale aggiornata. Nessun nuovo test applicativo, commit, push, deploy, email o pagamento. Accesso SSH e richieste HTTP di verifica effettuati.

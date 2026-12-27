# Tanggo Access integrato con Schedine

## Utilizzo dalla reception

1. Accedere normalmente a Schedine e selezionare l’hotel.
2. Aprire **Tanggo Access**, nel menu immediatamente sopra **Clienti**.
3. Scegliere **Acquisisci documenti** oppure **Invita al check-in**. Access si apre in una nuova scheda con l’identità corrente: non serve inserire una seconda password.
4. Controllare i dati letti, le immagini e il soggiorno. Il riconoscimento documentale non conferma automaticamente identità o presenza.
5. Inviare la bozza al gestionale. Documento, invito e successivo check-in della stessa pratica riusano il collegamento esistente; modifiche incompatibili richiedono riconciliazione, senza sovrascritture silenziose.
6. Usare **Apri bozza in Schedina** oppure **Torna a Schedine di Notifica**. Il rientro verifica hotel e permessi prima di aprire il lavoro.
7. Completare e confermare la schedina con le procedure consuete. La bozza non costituisce trasmissione a Questura o ISTAT.

L’accesso integrato è limitato all’hotel selezionato. Per lavorare in un altro hotel, selezionarlo in Schedine e riaprire Access. Una pagina Access rimasta sul contesto precedente non può eseguire operazioni nel nuovo contesto con una versione obsoleta.

## Comandi del superamministratore

**SuperAdmin → Abilitazioni Tanggo Access**:

- disponibilità generale abilitata per tutte le strutture per impostazione iniziale;
- possibilità di disabilitare l’integrazione globalmente;
- abilitazione o disabilitazione separata per ciascun hotel;
- il blocco generale prevale sulle scelte locali; riabilitare globalmente conserva gli hotel disabilitati singolarmente;
- le variazioni sono registrate con utente, ambito, stato e data.

Il modulo non modifica tariffe, pagamenti o licenze commerciali. La sua effettiva utilizzabilità richiede anche collegamento tecnico configurato, struttura e proprietario attivi, servizio valido e utente autorizzato.

Disabilitare il modulo revoca le sessioni integrate al successivo controllo sul contenuto protetto e blocca le nuove consegne API per quella struttura. I dati già ricevuti restano conservati. Le operazioni già concluse non vengono annullate. Riabilitare il modulo richiede un nuovo ingresso: le vecchie sessioni revocate non tornano valide.

## Autonomia dei prodotti

Schedine continua a gestire inserimento manuale, anagrafiche definitive e adempimenti. Access conserva l’accesso autonomo e i propri archivi. Le password esistenti non sono copiate né confrontate tra sistemi.

Il primo accesso integrato associa i soli identificativi verificati di proprietario e hotel. Un archivio Access già collegato a quei riferimenti viene riutilizzato senza sostituire credenziali o documenti. Gli archivi indipendenti senza collegamento non vengono attribuiti in base al nome, né importati o uniti automaticamente.

L’identità integrata è distinta dagli account autonomi Access, limitata alla struttura e priva di privilegi amministrativi impliciti. La sua disattivazione locale viene rispettata. Logout da Schedine revoca tutte le sessioni integrate dello stesso utente; non chiude accessi autonomi Access già aperti con altre credenziali. Cambio password, revoca dell’utente, scadenza del servizio e perdita dell’appartenenza impediscono l’uso delle sessioni integrate. I contenuti statici non sensibili possono restare in cache; dati e comandi richiedono verifica corrente.

## Configurazione tecnica del candidato

Queste impostazioni non sono state applicate alla produzione.

Schedine: `ACCESS_PORTAL_ENABLED=true`, `ACCESS_PORTAL_ORIGIN` con origine HTTPS Access e `ACCESS_PORTAL_TOKEN_HASH` con impronta SHA-256 della credenziale di servizio. `APP_URL` deve essere l’origine HTTPS canonica di Schedine; `ACCESS_PORTAL_ISSUER` è un eventuale riferimento canonico esplicito. Nessun percorso, query o credenziale nei nomi di origine. Con configurazione assente il collegamento è inattivo e viene mostrato il messaggio di preparazione.

Access: `TANGGO_SCHEDINA_SSO_ORIGIN` con la stessa origine canonica Schedine e `TANGGO_SCHEDINA_SSO_TOKEN` con la credenziale riservata corrispondente. Usare un valore casuale di almeno43caratteri, massimo128, nell’alfabeto alfanumerico/base64url; custodirlo in configurazioni private0600, mai nel repository, nelle URL o nei messaggi.

Il servizio Access è un componente fidato: la sua credenziale autorizza lo scambio delle sessioni e il collegamento API degli hotel abilitati. Non distribuirla agli hotel o al browser. Le connessioni automatiche usano l’identificativo riservato `portale-ID`; le connessioni precedenti restano utilizzabili e non vengono sostituite automaticamente.

Prima attivazione: migrazione additiva `2026_12_20_120000_create_access_abilitazioni_table.php` con tabelle delle abilitazioni e degli eventi. Access crea la sola tabella additiva `identita_schedina` nel proprio archivio directory. Il collegamento automatico usa un utente operativo attivo già appartenente alla struttura/proprietario per il ricevente esistente: nessun account tecnico viene aggiunto in Schedine.

Usare una cache Laravel persistente e condivisa tra i worker, con supporto ai lock (per esempio file sul singolo server già esistente). La cache array non è adatta a richieste produttive distinte. Nessuna modifica alla cache produttiva è stata eseguita.

## Protocollo e limiti

Il browser riceve un codice opaco monouso valido60secondi. Lo stato iniziale è legato al browser per5minuti. Access scambia il codice direttamente con Schedine tramite HTTPS autenticato; il token della sessione rimane lato server. Durata massima della delega: la durata configurata della sessione Schedine, con limite8ore e senza rinnovo silenzioso. Logout, disabilitazione e cambi di autorizzazione vengono verificati a ogni richiesta protetta; un ricevente irraggiungibile non concede accesso ai dati.

Non sono state aggiunte decisioni biometriche, serrature o promesse sull’efficacia universale dell’OCR. Foto, selfie e chat restano nel circuito Access e non nel payload della bozza. Una richiesta di disabilitazione non elimina documenti o bozze già creati.

## Verifica e pubblicazione

Il candidato è sviluppato su due worktree autonome e collaudato con dati sintetici. L’aggiornamento online richiede un rilascio coordinato dei due prodotti, checkpoint fresco verificato, migrazioni approvate e procedure Maestro. Non ripristinare ciecamente il database dopo nuove scritture: conservare bozze, ricevute e archivi. Per ritirare l’integrazione disabilitare il modulo e il collegamento, conservando i dati e gli account autonomi.

BASELINE IN AUDIT invariata.

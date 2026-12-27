# Ripristino accesso demo e ritorno al gestionale — 22 dicembre 2026

## Esito

**DEMO RIPRISTINATA E VERIFICATA; PRODUZIONE INVARIATA.** Il titolare richiede di provare prima della pubblicazione e segnala login non funzionante e necessità di ritorno/uscita. La demo precedente era scaduta il20dicembre alle18:53; il gateway non era più in ascolto. La VM risultava Running ma rifiutava una nuova connessione SSH: arresto ordinato concluso e riavvio con l’avviatore ufficiale, volume verificato, senza force o modifiche ai dischi. Nessuna causalità ulteriore attribuita.

## Accesso di prova

[Apri direttamente Tanggo Access nel gestionale](https://demo.schedinedinotifica.test:18443/tanggo-access?struttura_id=13). Login normale: `access-ui`, password `Password-Fixture-Access-123!`. SuperAdmin: `access-root`, stessa password, accesso da `/login` e menu SuperAdmin → Abilitazioni Tanggo Access.

Due hotel sintetici e documento Mario Dimostrativo, marcato DOCUMENTO FITTIZIO · NON VALIDO, disponibile in Documenti salvati. Usare soli dati di prova. La demo è locale al Mac, con VM e Mac accesi, e rimane predisposta fino al **29/12/2026 01:27 America/Argentina/Tucuman**; il limite precedente di sei ore è sostituito da sette giorni per consentire la revisione.

## Ritorno e uscita

- **Torna a Schedine di Notifica**: comando visibile con stile pulsante; rientro nella struttura verificata. Non equivale a un logout.
- **Esci da Access**: chiude e invalida la sessione Access e apre la dashboard di Schedine, senza richiedere la password autonoma Access. Funziona anche se la delega viene revocata durante la sessione.
- **Esci dal gestionale**: conclude il login Schedine e revoca gli ingressi integrati dello stesso utente.
- Il login Access offre **Accedi da Schedine di Notifica** quando il collegamento è configurato; l’accesso autonomo conserva il proprio modulo e la propria uscita verso `/login`.

Il ritorno dopo l’uscita è un indirizzo fissato dal servizio, non una destinazione ricevuta dal browser. Nessuna apertura dei permessi o condivisione di password introdotta.

## Verifiche

**122 test Node positivi**, zero fallimenti o casi saltati, incluse le nuove prove di uscita integrata, uscita dopo revoca, uscita autonoma e collegamento di ingresso da Schedine. Browser sintetico a1440/768/390: ritorno e apertura check-in, invio del comando di uscita, risposta303 alla dashboard e vecchia sessione rifiutata401; zero errori JavaScript e overflow.

Browser sulle vere origini HTTPS della demo: login operatore, ingresso senza seconda password, documento fittizio disponibile, ritorno a Schedine, Esci da Access con rientro alla dashboard, vecchia sessione rifiutata401, logout del gestionale e nuovo login SuperAdmin positivi. Certificato verificato; per le sonde API Node usata la CA di sistema, senza disabilitare TLS. Due tentativi del browser sintetico con destinazione fittizia sono stati fermati dal limite di intercettazione delle redirezioni; separata l’asserzione della risposta dalla navigazione reale, poi provata sull’ambiente HTTPS effettivo. Un primo controllo APIRequestContext non aveva la CA locale: ripetuto correttamente con `--use-system-ca`.

Nessuna modifica PHP o nuova suite Laravel necessaria in questa correzione Access. Demo avviata dal runner ufficiale in namespace senza rete, identità processi/DB/HTTP e23rifiuti positivi, build/GEO positivi. Database e tabelle solo effimeri sintetici; codice applicativo del checkout originale e produzione non modificati. Le qualifiche precedenti del ricevente rimangono circoscritte alle revisioni documentate, senza nuova attestazione OCR universale.

## Gestione e ripresa

Servizi propri VM: `schedine-access-demo-20261222.service` e `schedine-access-demo-relay-20261222.service`. Relay solo loopback, socket proprio e tunnel SSH Mac solo loopback, gateway18443 con certificati locali già esistenti. Sottodomini/cookie separati dai siti quotidiani. Nessuna modifica a DNS, trust o configurazione dei servizi reali.

Area privata Mac `/private/tmp/access-demo-20261220`; tunnel nuovo `tunnel-20261222.sock`. Stato VM `/home/collaudo.guest/access-schedine-parallelo-20261220/output/demo-access-20261220/stato.json`. Il file `ferma` nella stessa directory richiede la chiusura delle sole risorse dimostrative. Dati conservati solo nella demo fino alla sua chiusura; non usare documenti reali.

Le copie parallele restano sui rami `codex/access-integrazione-parallela` (Schedine, base8fb01d85) e `codex/schedine-integrazione-parallela` (Access, base9e99a64). Codice e test nuovi non pubblicati. Nuova qualifica del ritorno riportata nel Maestro originale e parallelo; manifest ed evidenze sotto `docs/evidenze/ritorno-access-2026-12-22/`, diagnostici privati sotto `output/ritorno-demo-20261222/` nella worktree Schedine. Il precedente manifest del20dicembre resta storico e non identifica queste correzioni.

STATO VERIFICATO nel perimetro demo/ritorno · CODICE MODIFICATO SÌ (solo Access parallelo) · TEST MODIFICATI SÌ · DOCUMENTAZIONE SÌ · STRUMENTI DEMO SÌ · DATI SINTETICI SÌ · CONFIGURAZIONE/DATI PRODUTTIVI NO · COMMIT/PUSH/DEPLOY NO · TRASMISSIONI ENTI NO. BASELINE IN AUDIT invariata. La pubblicazione e l’abilitazione delle sette strutture restano pendenti della revisione del titolare e delle approvazioni già documentate.

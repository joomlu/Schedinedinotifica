# Accesso alla demo integrata — 20 dicembre 2026

## Accesso pronto

Indirizzo dal Mac del titolare: https://demo.schedinedinotifica.test:18443/login

Account reception/proprietario: `access-ui`. Account dei comandi SuperAdmin: `access-root`. Password di entrambi i soli account fittizi: `Password-Fixture-Access-123!`.

Entrare in Schedine, selezionare Hotel Access Uno sintetico e aprire Tanggo Access sopra Clienti. Acquisisci documenti apre Access nella struttura corretta senza una seconda password. In Documenti salvati è già disponibile Mario Dimostrativo, con immagine «DOCUMENTO FITTIZIO · NON VALIDO», per provare la preparazione e l’invio di una bozza. Anche Invita al check-in e i comandi del superamministratore sono disponibili nella sola demo. Usare esclusivamente dati di prova.

Disponibilità temporanea fino al **20/12/2026 18:53**, fuso America/Argentina/Tucuman, con Mac acceso e VM in esecuzione. Gli indirizzi sono locali al Mac e non sono un servizio pubblicato su Internet.

## Isolamento e verifica

Due hotel, utenti e documenti sintetici. Database/HTTP nella VM ufficiale, namespace senza rete e supervisore vivo; identità processi/DB/HTTP e23rifiuti di override positivi prima delle migrazioni effimere. Build/GEO positivi. Endpoint esposto mediante socket proprio, relay esclusivamente loopback e tunnel SSH, TLS locale con certificato già attendibile. Tre sottodomini nuovi della demo, senza sovrapposizione ai cookie dei siti quotidiani. Nessuna modifica DNS, trust, configurazione Herd o certificati.

Verifica browser reale sulle origini HTTPS: login positivo, ingresso Access senza seconda password, struttura13 corretta, ritorno a Schedine positivo, documento fittizio creato; zero errori JavaScript. Pagina login HTTP200 e TLS0. Il browser di verifica è stato chiuso; i servizi dimostrativi restano disponibili per il titolare. Nessun account o dato produttivo utilizzato.

Primo avvio fermato dalla guardia sul nome del router HTTP, con recupero delle sole risorse temporanee; corretto il percorso nella copia privata del launcher, senza escludere controlli. Successivi avvii preparatori chiusi prima della consegna per separare cookie e siti e mantenere le origini nello stesso dominio, come in produzione. Diagnostici custoditi nella sola area privata della VM. Codice applicativo del candidato invariato.

## Gestione della demo

Unità VM: `schedine-access-demo-20261220-r4.service` e `schedine-access-demo-relay-20261220.service`. Stato privato: `/home/collaudo.guest/access-schedine-parallelo-20261220/output/demo-access-20261220/stato.json`. Il file `ferma` nella stessa directory richiede al supervisore la chiusura e rimozione delle sole risorse effimere. Arresto massimo automatico dopo sei ore. Gateway/tunnel Mac: `/private/tmp/access-demo-20261220`, processi e socket propri.

Sorgenti, configurazioni e dati dei servizi reali preservati. Attivazione delle sette strutture reali ancora pendente, come richiesto per vedere prima il funzionamento. Nessun commit/push/deploy produttivo, messaggio a terzi o invio a enti. Nuove tabelle e scritture soltanto nel circuito dimostrativo.

STATO VERIFICATO nel perimetro della demo · CODICE APPLICATIVO MODIFICATO NO · STRUMENTI PRIVATI DEMO SI · TEST BROWSER SI · DOCUMENTAZIONE SI · CONFIGURAZIONE/DATI PRODUTTIVI NO · RILASCIO PRODUTTIVO NO. BASELINE IN AUDIT invariata.

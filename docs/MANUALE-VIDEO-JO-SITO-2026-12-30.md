# Manuali video con Jo nel sito — 30 dicembre 2026

## Perimetro

**Stato corrente: pubblicato e accettato online.** [Consuntivo finale](PUBBLICAZIONE-IMPARA-JO-2026-12-30.md). Le sezioni successive conservano le fasi preparatorie. Richiesta del titolare: integrare il manuale completo di SchedinaNotifica nel sito esistente, stessa UI, mantenendo Schermate, con Jo e spiegazioni clic per clic. Nessuna modifica al gestionale o ai dati operativi.

## Fonte e contenuto

Fonte consegnata da Tanggo Video Studio: `J-Tango/corso-schedina/manuale.html`, SHA-256 `985f824036778240b2b80b075f4668659d7086b59046d020559b439ba4deea62`. Stato finale nel Maestro dello Studio: 215/215 video pubblicati e verificati; il precedente piano locale di 35 lezioni e il primo render documentano fasi storiche e non descrivono più il corso attuale.

Importati 215 collegamenti MP4 univoci, 17 sezioni e 649 passaggi con testo integrale e tempi originali. Circa 246 minuti di contenuto. Conservati i video, la voce Jo, l’ordine e i testi didattici; esclusi interfaccia Studio, render, progetti, stato upload e percorsi interni. Nessun iframe o collegamento allo Studio. I media restano sull’host del corso già fornito dal titolare; la pagina e la navigazione appartengono al sito SchedinaNotifica.

## Integrazione

Nuova pagina pubblica `/manuali`, registrata nel renderer e nella versione del sito. Intestazione, footer, caratteri, colori e fogli UI del sito riutilizzati; CSS aggiuntivo circoscritto al manuale. Voce «Manuali video con Jo» nel menu delle nove pagine esistenti, richiamo nella home dopo Schermate. I contenuti preesistenti sono byte-identici dopo la rimozione delle sole aggiunte autorizzate; nessun CSS o JavaScript precedente modificato.

Ricerca locale in titoli, obiettivi e testi, con sinonimi IT/ES e refusi, riutilizzata dal manuale consegnato. Jo accompagna attraverso le lezioni pertinenti; non è stato aggiunto un chatbot generativo o un servizio esterno. Filtro per sezione, collegamenti diretti `?lezione=…`, precedente/successiva, salvataggio locale del punto di riproduzione, ripresa, salto al singolo passaggio senza autoplay, gestione errore e testo consultabile senza JavaScript. Nessun invio di query o dati al gestionale.

Ampliate le istruzioni di consultazione, preparazione, controllo del ruolo e della struttura e verifica dell’esito. Tutti i 649 testi spiegano le azioni effettive della lezione; nessun nuovo clic applicativo inventato. Gli esempi restano dimostrativi, le conferme sul gestionale reale restano azioni dell’operatore.

Rigenerazione riproducibile: `python3 scripts/manuale/importa-corso-jo.py /percorso/del/manuale.html`. Le tre nuove risorse hanno copie byte-identiche in `web/assets` e `public/site-assets`.

## Verifiche

Controlli locali positivi: 215 ID e URL univoci, 17 sezioni, 649 passaggi, origine e hash coerenti, sintassi JavaScript, confronto esatto dei contenuti precedenti, `git diff --check`.

Collaudo Laravel e browser eseguito esclusivamente nella VM ufficiale, in una nuova copia `manuale-jo-20261230`: la copia quotidiana preesistente ha HEAD e 34 file diversi dallo snapshot ed è stata lasciata intatta dopo il rifiuto della sincronizzazione. Nuova copia dal bundle del candidato, template ufficiali con SHA corrente, dipendenze fisiche con reflink e baseline sintetica della VM. Nessun indebolimento delle guardie; il solo messaggio diagnostico del link esterno è stato ampliato nella copia temporanea.

Primo collaudo: 13 test PHP / 965 asserzioni e 5 browser positivi. Revisione delle schermate: corretta la precedenza CSS dell’attributo `hidden` nel solo manuale, per nascondere Riprendi quando manca una lettura precedente. Secondo collaudo: PHP positivo, quattro attese browser improprie sul pulsante Riprova fallite perché il runner vieta intenzionalmente la rete esterna. Attesa corretta per verificare lo stato di errore reale e il testo sempre disponibile, senza disabilitare rete o guardie. Terzo collaudo sul candidato finale positivo: **13 test PHP / 965 asserzioni e 5 prove browser**, a 1440, 1281, 768 e 390 px più consultazione senza JavaScript. Ricerca IT/ES, filtro, link diretti, ricarica, precedente/successiva, assenza di overflow, voci del menu, errori media recuperabili e assenza di errori JavaScript verificati. Build, GEO immutabile e 23 rifiuti di override positivi. Risorse effimere chiuse dal runner; VM riportata allo stato iniziale di arresto.

Disponibilità remota attuale: 215/215 HEAD HTTP 200 e tipo video/mp4; campioni 01.06, 14.04 e 17.06 con Range HTTP 206, 1.024 byte e CORS esplicito per `https://schedinedinotifica.tanggo.software`. Il primo verificatore Python generico ha ricevuto 403; la documentazione originale dello Studio identifica già questo limite. Ripetizione con il verificatore trasparente documentato `JoTanggoVideoVerifier/1.0` positiva, senza impersonare browser o modificare protezioni. Queste sono verifiche HTTP, non una nuova visione integrale dei 215 video. Nel browser isolato i media esterni restano bloccati: verificati UI, navigazione, testo e recupero, non playback remoto completo.

Log e schermate finali nel workspace `output/manuale-jo-2026-12-30/finale/`; prove HTTP nella cartella superiore. Nessun commit, push, deploy, migration produttiva, messaggio esterno o trasmissione agli enti.

## Correzione della visibilità locale Herd

Il titolare non trovava il manuale neppure in locale: la prima integrazione era soltanto nella cartella di lavoro, mentre Herd serve una copia distinta in `~/Herd/Schedinedinotifica`. Applicate nella copia servita esclusivamente le aggiunte del manuale, senza sostituire route o HTML con versioni complete diverse: 19 file compreso l’aggiornamento del Maestro locale, originali e impronte conservati in `output/manuale-jo-2026-12-30/integrazione-herd`. Rimozione delle sole aggiunte negli HTML confrontata con gli originali: contenuti preesistenti identici. Nessuna modifica al database, configurazione o servizi Herd. Lettura HTTPS del vero indirizzo locale: home HTTP200 con nuova voce, `/manuali` HTTP200 con 215 lezioni. Accesso: `https://schedinedinotifica.test/manuali`. Questa è verifica di disponibilità in sola lettura, non esecuzione di test Laravel sul Mac. Produzione online invariata.

## Rifinitura richiesta: Impara con Jo, hero e due schede

Nome pubblico aggiornato a «Impara con Jo» nel menu, nella home, nei metadati e nel titolo della pagina. Stessa struttura `interior-hero`, immagine, titolo, descrizione e azioni delle altre pagine; riutilizzata la fotografia di assistenza già presente, senza modificare fogli UI condivisi. Rimossa la lunga introduzione separata.

Due schede contigue nella colonna della lezione: «Guarda il video» e «Passo per passo, clic per clic». Una sola vista attiva, testo con scorrimento interno massimo 70vh, dettagli iniziali/finali espandibili. Il cambio alla scheda scritta mette in pausa il video; il comando del singolo passaggio riattiva la scheda video e prepara il punto corrispondente senza autoplay. Frecce, Home/End, focus e ARIA qualificati. Precedente/successiva condivise; i 215 video e tutti i 649 testi/tempi sono esattamente conservati. Aggiornato anche il generatore per rendere riproducibile l’impaginazione.

VM ufficiale: 13 test PHP / 969 asserzioni e 5 prove browser positivi, a 1440/1281/768/390 px più fallback senza JavaScript; build/GEO/23 rifiuti positivi. Verificati header, ricerca, cambio scheda, tastiera, pannello scorrevole, ritorno dal testo al video e assenza di overflow/errori JavaScript. Rete media esterna intenzionalmente bloccata nel runner, come nel collaudo precedente. Schermate/log: `output/manuale-jo-2026-12-30/rifinitura`.

Allineati selettivamente 15 file della copia Herd con backup in `output/manuale-jo-2026-12-30/rifinitura-herd`. Lettura del vero `/manuali` locale HTTP200: nome nuovo, hero e due schede presenti. Nessun database, configurazione, route, pubblicazione online o contenuto estraneo modificato da questa rifinitura. VM fermata dopo il collaudo.

## Pubblicazione autorizzata — 30 dicembre 2026

Il titolare ha autorizzato esplicitamente Git, pubblicazione e allineamento finale. Baseline sorgente, GitHub e server osservata `d4e09cd24a7d3ac2208300e2c360ef2f9d353cf5`; server pulito, tre servizi attivi e barriera aperta. Si conserva separatamente la documentazione pendente di Rimini e del piano iniziale; non si implementa alcuna funzione fiscale.

Rilascio limitato a codice e risorse del sito, nuova route e documentazione. Nessuna migration, configurazione applicativa o modifica di dati/account/pagamenti. Previsti checkpoint fresco di codice dei soli file interessati, Git e cache route, verifica indipendente di recupero, barriera temporanea di proprietà dell’operazione, guardiano, rigenerazione della sola cache route e ricarica del solo FPM Schedina. Ambiente, altre cache e servizi ID conservati. Collaudo finale con cache route nel laboratorio e accettazione pubblica prima della chiusura del guardiano. Pubblicazione conclusa e accettata: si veda il consuntivo finale.

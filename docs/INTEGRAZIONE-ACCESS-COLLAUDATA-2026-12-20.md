# Integrazione parallela Tanggo Access e Schedine — 20 dicembre 2026

## Esito

**IMPLEMENTATA E COLLAUDATA NELLE COPIE PARALLELE. NON PUBBLICATA ONLINE.** Mandato: accesso e lavoro integrati, prodotti indipendenti, abilitazione iniziale per tutte le strutture e comando del solo superamministratore per abilitare/disabilitare il modulo globalmente o per hotel. Nessuna logica commerciale o di pagamento aggiunta. **BASELINE IN AUDIT invariata.**

Worktree Schedine: `/Users/jorgeluccitelli/.codex/worktrees/access-schedine-20261220/Schedinedinotifica`, ramo `codex/access-integrazione-parallela`, base `8fb01d85bf27a77221125d9a4e262e98fdd36492`.
Worktree Access: `/Users/jorgeluccitelli/.codex/worktrees/access-schedine-20261220/tanggo-access`, ramo `codex/schedine-integrazione-parallela`, base `9e99a64ede5afbe3fef61f106faf6e23bc4304be`.

## Funzioni consegnate

- Voce Tanggo Access immediatamente sopra Clienti; pagina coerente con il gestionale, azioni Acquisisci documenti/Invita al check-in e apertura delle bozze.
- Ingresso Access in nuova scheda senza seconda password, limitato all’identità e alla struttura autorizzate in Schedine. Azione check-in instradata alla sezione esistente.
- Codice opaco monouso e stato legato al browser; scambio autenticato fra server e verifica corrente delle autorizzazioni. Nessuna condivisione delle password o dei cookie nativi fra programmi.
- Associazione automatica soltanto attraverso identificativi verificati. Riutilizzo degli archivi già collegati, senza unione per nome/email, assegnazione di vecchi documenti o sostituzione delle credenziali preesistenti. Nuove identità integrate limitate a un hotel e senza privilegi amministrativi.
- Ritorno alla bozza corretta con controllo della struttura; indirizzo esplicito distinto dalla radice del gestionale per entrambe le interfacce documenti/check-in.
- Comandi SuperAdmin per disponibilità generale e singoli hotel. Il blocco generale prevale, le esclusioni locali sono conservate; registro di utente, ambito, stato e data.
- Revoca al logout Schedine, disabilitazione modulo, cambio password o perdita delle autorizzazioni; indisponibilità del ricevente non concede accesso ai contenuti protetti. Il logout revoca tutte le sessioni integrate dello stesso utente, lasciando indipendenti gli account nativi Access.
- Access e Schedine continuano a funzionare autonomamente. Nessun pagamento, consenso, anagrafica definitiva o invio agli enti viene creato dall’ingresso integrato.

[Manuale e configurazione](TANGGO-ACCESS-INTEGRATO.md). Il ricevente usa il circuito di bozze già presente; il nuovo collegamento tecnico automatico resta subordinato alla disponibilità del modulo, al proprietario e alla struttura attivi e a un utente operativo valido della stessa destinazione.

## Verifica PHP

VM ufficiale `schedine-sviluppo-interno`, candidato proprio `/home/collaudo.guest/access-schedine-parallelo-20261220`. Namespace senza rete, processi/DB/HTTP attestati, MariaDB effimero e sole risorse sintetiche; copia quotidiana non sincronizzata.

**86 test PHP / 1.030 asserzioni positivi**, selezione AccessPortaleTest, AccessImportazioneTest, AccountSessionSecurityTest, StrutturaAuthorizationTest e WebCheckinLifecycleTest. Build e verifica GEO positive;23rifiuti di override positivi. Nuove sessioni, codici scaduti/riutilizzati, stato errato, credenziale errata, revoche e isolamento coperti. Questa selezione non è una nuova suite generale di tutto il prodotto.

## Verifica Access

**118 test Node24 positivi**, zero fallimenti o casi saltati. Inclusi7nuovi casi di ingresso integrato: identità limitata, stato browser, revoca remota, due hotel, archivio disabilitato, metodi rifiutati e trasporto HTTP con due cookie distinti nel ritorno federato. Accesso autonomo e funzioni precedenti conservati nel perimetro della suite.

## Verifica congiunta e browser

Circuito R6 nella rete isolata: ingresso Schedine → sessione Access → due hotel distinti → documento fittizio → consegna HTTP reale al ricevente Laravel → ricevuta bozza → invito → documenti ospite → approvazione operatore → selfie fittizia → confronto umano simulato → check-in. La stessa bozza viene riusata: **2check-in completi,2bozze,0duplicati**. Prova di disabilitazione di un hotel senza bloccare l’altro e logout condiviso positiva; lettura DB indipendente conferma strutture corrette, circuito bozza, nessun consenso inventato o invio Questura/ISTAT.

Le origini HTTPS fittizie sono riscritte dal trasporto di prova verso il solo ricevente HTTP loopback attestato: interoperabilità reale delle applicazioni, non nuova qualifica del TLS produttivo.

Schedine: **3test Chromium positivi a1440/768/390px**, ciascuno sulle pagine operatore e superamministratore; ordine del menu, comandi, link, zero errori JavaScript e overflow. Access: **3verifiche Chromium positive alle stesse larghezze**, ingresso già autenticato, struttura, ritorno e apertura della sezione check-in; zero errori JavaScript e overflow. Schermate sintetiche conservate e ispezionate, compresa la nuova disposizione mobile dei comandi amministrativi.

## Diagnostici intermedi

Conservati i tentativi non positivi. R1 PHP: nuove viste non incluse nell’indice del candidato e revoca al logout da rafforzare; viste incluse esplicitamente e controllo per versione d’identità, R2positivo33test/159asserzioni. R3: circuito documentale e tre browser positivi. R4: selezione estesa86/1030positiva, fixture UI fermata su avatar nullo non ammesso; corretta la sola fixture con valore vuoto e uscita esplicita nonzero sugli errori. R5: documento ospite fittizio privo dell’indirizzo richiesto; fixture completata e rifiuto dettagliato conservato. R6finale positivo. Un errore iniziale di delimitazione nel nuovo test JS è stato corretto; suite completa inizialmente impedita dai socket loopback negati nel sandbox, poi eseguita con permesso appropriato. Nessuna guardia indebolita.

Nel riesame corretto anche l’inoltro separato dei cookie nel server HTTP Access: prova HTTP e browser reali positive. Il runner permette evidenze private selettive e, solo con flag sintetico esplicito, cache file nel checkout HTTP effimero per il collaudo fra richieste distinte; identità, namespace e divieti di override restano applicati.

## Evidenze e ripresa

Schermate: `docs/evidenze/integrazione-access-2026-12-20/`. Diagnostici estesi sintetici e pacchetti selettivi: `output/integrazione-access-20261220/` nella sola worktree Schedine, esclusi da Git. Manifest sorgenti dei due candidati nel file `manifest-sorgenti.json` della cartella evidenze. Runtime Node Linux24.14.0 verificato sul manifesto ufficiale e custodito nella sola area candidata VM, senza sostituire il runtime quotidiano.

Le risorse effimere dei collaudi sono state fermate e rimosse dal runner; sorgenti, dipendenze e runtime propri del candidato restano nella directory parallela. Non è stato lasciato un nuovo servizio dimostrativo permanente in ascolto. La VM resta avviata come ambiente di sviluppo richiesto.

Le copie originali restano ai rami e alle modifiche documentali preesistenti: nessun sorgente applicativo originale modificato. Nessun accesso server produttivo in questa implementazione, dato reale, migrazione online, configurazione operativa, email/WhatsApp, invio enti, commit, push o deploy. La preparazione e il successivo rilascio online devono seguire il Maestro su un candidato identificato, con checkpoint/recupero freschi e autorizzazione specifica. Le migrazioni aggiuntive qui sono state applicate soltanto ai database effimeri.

OCR universale, riconoscimento documenti reali, biometria, serrature e accettazione degli enti non sono oggetto di questo collaudo e non vengono attestati.

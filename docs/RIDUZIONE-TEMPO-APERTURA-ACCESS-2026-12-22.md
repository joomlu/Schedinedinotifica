# Riduzione del tempo di apertura Access — 22 dicembre 2026

Candidato parallelo e demo privata aggiornati. Nessuna pubblicazione; BASELINE IN AUDIT invariata.

## Risultato misurato

Tre aperture prima: 1.881, 2.041, 2.061 ms. Tre aperture sul candidato finale: 1.595, 1.569, 1.484 ms. Mediana dal clic su Acquisisci documenti all’interfaccia pronta: **2.041 → 1.569 ms, riduzione del 23,1%**. Dal caricamento del documento Access alla presentazione pronta: mediana 2.027 → 1.547 ms.

Stesso script Chromium, stessa demo HTTPS privata, stessa struttura sintetica, contesto browser nuovo per ciascun gruppo di tre prove; sessione Schedine già aperta. Ogni apertura crea un nuovo accesso federato e una nuova scheda. Nessun ritardo artificiale nelle misure reali. Campione piccolo, con cache e infrastruttura locali nelle condizioni osservate: non è uno SLA né una previsione dei tempi produttivi. Conservati anche i rilievi intermedi; la prima ottimizzazione aveva un beneficio più contenuto.

## Intervento

- Eliminata la rilettura GET del contesto immediatamente successiva al POST autorizzato: vengono riusati versione e selezione restituiti da quel POST. Nessuna selezione dedotta lato client o verifica server saltata. Primo avvio automatico: due richieste invece di tre; avvio con contesto già selezionato: una richiesta.
- Anticipato lo scaricamento del carattere e dei moduli già necessari mediante preload/modulepreload, senza eseguire i moduli applicativi prima dell’autorizzazione. Preparazione parallela dei moduli operativi compatibili dopo il contesto verificato.
- Script tradizionali differiti senza bloccare la lettura dell’HTML. Quattro librerie già presenti — flatpickr, locale italiano, jQuery e Select2 — raccolte in un unico file: quattro richieste diventano una. Versioni, ordine e intestazioni di licenza conservati; file originali mantenuti. Tesseract e risorse OCR restano invariati.
- Nuovo generatore riproducibile `node scripts/build-reception-vendor.mjs`; generazione identica verificata. Il file generato è conservato nel candidato e nella demo.

Non è stata introdotta cache delle risposte autorizzative né ridotta la frequenza dei controlli di sessione. L’interfaccia continua a essere mostrata in un solo passaggio dopo contesto, moduli, sezione e carattere pronti. Menu e intestazione approvati invariati.

## Verifiche e perimetro

122 test Node positivi. Chromium a 1440/768/390 positivo con contesto inizialmente non selezionato: selezione automatica, numero delle richieste, calendario italiano, campi pronti, sei icone, zero interfacce parziali campionate, un solo documento per ingresso, gestione errore, dialoghi, ritorno e revoca. Zero errori JavaScript e overflow. Vere origini HTTPS: tre cicli di ingresso/ritorno, apertura uniforme, dialoghi, uscita verso login e vecchia sessione 401 positivi. Sintassi, diff e rigenerazione del file librerie positivi; cinque impronte Mac/VM identiche.

Aggiornati soltanto HTML, avviatore, file librerie, generatore e controllo browser nelle copie parallele e nella demo. Nessun riavvio, dato reale, trasmissione/email, migrazione, test Laravel sul Mac, commit, push o deploy. Produzione e applicazione originale Schedine invariati. Le prove sui tempi non sostituiscono la qualifica generale dell’integrazione.

Evidenze e script: docs/evidenze/avvio-rapido-access-2026-12-22/.

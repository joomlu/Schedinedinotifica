# Tanggo Access nel sito SchedinaNotifica — 22 dicembre 2026

Contenuti preparati nella worktree parallela e disponibili nella demo privata. Nessuna pubblicazione su Internet. BASELINE IN AUDIT invariata.

## Risultato

Home: nuovo richiamo a Tanggo Access come modulo collegato al lavoro della reception. Funzionalità: sezione Documenti con acquisizione da foto/fotocamera, riconoscimento nei formati supportati, controllo e correzione dei campi, soggiorno e componenti, invito all’ospite e passaggio alla bozza da completare. Servizi e requisiti: accesso unico, struttura e permessi, abilitazione Superamministratore, opzionalità e condizioni da definire nella proposta; autonomia dei due prodotti conservata. Contatti: nuova voce Tanggo Access · Documenti e check-in, preselezionata dai collegamenti e registrata nel CRM attraverso il catalogo e la logica già esistenti.

La conferma della schedina, il check-in e gli adempimenti mantengono i percorsi attuali. Nessuna promessa di riconoscimento infallibile, identificazione certa automatica o trasmissione automatica agli enti. Le descrizioni Access costituiscono una base editoriale riutilizzabile per il futuro sito dedicato; non è stato creato un nuovo dominio o un sito Access separato.

## Vincolo sui contenuti e sulla UI

Aggiunte soltanto: nessuna riscrittura di Home, Web Check-in, schedine, Alloggiati Web, ISTAT/Ross1000, tassa di soggiorno, servizi o condizioni già presenti. Verifica automatica: rimossi i nuovi blocchi e le nuove voci, gli HTML precedenti coincidono dopo la normalizzazione dei soli spazi tra tag. Rimosso il solo nuovo interesse, il catalogo coincide integralmente con la versione precedente: tariffe, piani e Max Full invariati.

Riutilizzate esclusivamente classi, tipografia, palette, icona documento e componenti già presenti. Nessun CSS o JavaScript modificato; cinque risorse UI canoniche e copie pubbliche byte-identiche. Schermata autentica della pagina documenti Access, con hotel sintetico e campi vuoti, senza dati personali reali. Etichetta esplicita ambiente/dati dimostrativi. Nome risorsa secondo la convenzione prodotto- già prevista dal CSS, per mostrarla intera senza cambiare lo stile.

## Verifiche

VM ufficiale, namespace senza rete, database e processi effimeri propri: identità attestata e 23 rifiuti di override positivi; build e GEO immutabile positivi. CommercialContactTest, PublicSiteCompletionTest e PublicSiteRenewalTest: **38 test / 745 asserzioni positivi**. Compresa nuova prova di preselezione Access e registrazione effettiva nel CRM/attività, esclusivamente nel database di collaudo.

Primo Chromium a 1440/768/390 positivo su Home, Funzionalità, Servizi e passaggio al contatto preselezionato. Rifinito soltanto il nome della risorsa per adottare il trattamento esistente delle schermate e la posizione delle catture: ripetuti i tre Chromium finali, tutti positivi. Immagine completa caricata, calendario e funzioni applicative non modificati; nessun overflow o errore JavaScript nel campione del sito. Schermate desktop e mobile ispezionate. Le suite pregresse non aggiornate non costituiscono una nuova qualifica generale del prodotto.

Otto impronte sorgenti Mac/VM identiche, diff positivo. Verifica HTTPS finale: nuova sezione presente, interesse selezionato nel form e immagine servita byte-identica al candidato. Nessun invio di email o messaggi; nessun contatto creato fuori dal DB effimero dei test. Risorse del collaudo fermate e rimosse, log/JUnit/schermate sintetiche conservati.

## Stato operativo

Demo: https://demo.schedinedinotifica.test:18443/moduli#tanggo-access ; richiamo anche in Home e Servizi. Aggiornati a caldo i soli quattro HTML, catalogo e immagine della demo esistente, senza riavvio o cancellazione dati. Nessuna nuova route, modifica a controller, schema, autorizzazioni, tariffe, trasporti o asset UI condivisi. Applicazione originale e produzione invariate. Nessun commit, push, fusione o deploy; immagine nuova registrata soltanto come intent-to-add nelle copie parallele, senza contenuto preparato per un commit. Nessun test Laravel sul Mac.

Evidenze: docs/evidenze/sito-access-2026-12-22/. I testi sono pronti per revisione nella demo e non attestano l’attivazione produttiva del modulo Access per le strutture reali.

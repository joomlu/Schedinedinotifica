# Avvio integrazione parallela — 20 dicembre 2026

> Aggiornamento: integrazione implementata e collaudata nelle copie parallele. Stato corrente nel [consuntivo](INTEGRAZIONE-ACCESS-COLLAUDATA-2026-12-20.md); la preparazione seguente è il punto di partenza storico.

## Perimetro autorizzato

Ambiente separato per Tanggo Access e Schedine, accesso unico, modulo abilitabile per struttura e raccordo grafico. Pubblicazione online successiva a collaudo e autorizzazione specifica. Struttura commerciale rinviata; gratuità e pagamento non devono determinare la logica di autorizzazione tecnica.

## Preparazione eseguita

Due repository autonomi e worktree, collegati alla chat, senza modificare i repository originali:

- Schedine: `/Users/jorgeluccitelli/.codex/worktrees/access-schedine-20261220/Schedinedinotifica`, ramo `codex/access-integrazione-parallela`, base `8fb01d85bf27a77221125d9a4e262e98fdd36492`.
- Access: `/Users/jorgeluccitelli/.codex/worktrees/access-schedine-20261220/tanggo-access`, ramo `codex/schedine-integrazione-parallela`, base `9e99a64ede5afbe3fef61f106faf6e23bc4304be`.

Basi clonate da main GitHub. Nessun file `.env` operativo nelle copie; nessuna copia dei database o documenti degli hotel. Nessun nuovo commit, push, deploy o contatto al server produttivo in questa preparazione. Metadati Git autonomi sotto la stessa directory di lavoro: non dipendono dal Git esterno del progetto originale.

Volume cifrato montato e VM ufficiale `schedine-sviluppo-interno` avviata con l'avviatore del repository. Avvio completato, collegamento shell riuscito, filesystem guest circa33GiB liberi. Nessuna sincronizzazione sul progetto quotidiano né test Laravel eseguito. Il primo controllo Lima nel sandbox mostrava Broken per permessi sysctl: fuori sandbox lo stato reale era Stopped, poi avvio positivo. Cartella strumenti protetta non leggibile dall'utente shell: occorre verificare l'accesso attraverso il runner previsto; nessun permesso allargato.

## Passi di implementazione

1. Predisporre una directory candidata dedicata nella VM e risorse effimere con il runner ufficiale, separate dalla copia quotidiana; dati sintetici, posta e invii disabilitati, connessioni ai servizi di produzione escluse. Verificare identità processi, database, directory e rete prima di eseguire test. I runtime di prova delle due applicazioni non sono ancora predisposti.
2. Definire il contratto dell'accesso unico con meccanismi e librerie consolidati, identità personale, associazione esplicita degli utenti esistenti, struttura verificata e revoca. Nessuna autenticazione personalizzata improvvisata o condivisione delle password/sessioni.
3. Introdurre abilitazione Access per struttura e voce sopra Clienti; nessuna gestione del pagamento nella prima fase. Access autonomo conservato.
4. Collegare apertura autenticata, scelta struttura e ritorno alla bozza, preservando idempotenza e controlli del circuito API corrente.
5. Collaudare utente autorizzato/non autorizzato, più hotel, cambio contesto, revoca e scadenza, duplicati, indisponibilità, documento e invito/check-in, navigazione a tre larghezze.
6. Presentare il candidato funzionante e le evidenze; solo successivamente preparare rilascio e ripristino secondo Maestro.

## Stato

PREPARAZIONE DELLE COPIE COMPLETATA; VM AVVIATA. AMBIENTE APPLICATIVO PARALLELO ANCORA DA CONFIGURARE. ACCESSO UNICO E MODIFICHE UI NON IMPLEMENTATI. BASELINE IN AUDIT invariata.

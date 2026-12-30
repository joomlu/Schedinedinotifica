# Impara con Jo — pubblicazione e allineamento, 30 dicembre 2026

## Risultato

**PUBBLICATO ONLINE E ACCETTATO NEL PERIMETRO RICHIESTO.** Pagina [Impara con Jo](https://schedinedinotifica.tanggo.software/manuali), voce nel menu e richiamo nella home. Hero fotografico coerente con il sito, indice e ricerca IT/ES, 215 video in 17 sezioni, 649 passaggi temporizzati. Schede contigue per video e testo scorrevole, uso da tastiera e ritorno dal singolo passo al punto del video. Schermate e contenuti precedenti conservati.

PR [73](https://github.com/joomlu/Schedinedinotifica/pull/73) integrata: applicativo `ff7fba21e8e6460ccd4bea04a8830af70c15aa89`, albero identico al candidato qualificato `c32ee76c0bd2c49548f43a0fa76e532b88dc7264`. Documentazione Rimini/piano storico conservata in commit separato; nessuna nuova funzione fiscale implementata. La successiva registrazione di questo consuntivo modifica soltanto documenti e conserva lo stesso codice applicativo.

## Verifiche concluse

- VM ufficiale: 13 test PHP / 969 asserzioni, generazione cache route prima delle 5 prove browser a 1440/1281/768/390 px più consultazione senza JavaScript. Build, GEO immutabile e 23 rifiuti di override positivi.
- Recupero su Git e cache sintetici: cinque interruzioni (barriera, Git, cache assente, cache scritta, riapertura) e percorso completo positivi, ripetuti con umask restrittiva e verifica 0644 dell’asset pubblico. Servizi e HTTP simulati in queste sei prove, non confusi con l’accettazione reale.
- Disponibilità dei 215 MP4 e Range/CORS per l’origine Schedina verificati nella fase di integrazione; URL e contenuti del corso conservati.
- Browser pubblico reale a 1440/768/390: home/menu, titolo/hero, 215 lezioni, ricerca spagnola «crear un cliente», schede video/testo e ritorno al video dal singolo passo, zero errori JavaScript e overflow nel campione. Nessuna richiesta HTTP mutante durante le prove.
- Playback reale 01.06: durata 10,121354 s, riproduzione avanzata a 0,314030 s, nessun errore. Video 14.04: durata 94,154687 s; secondo passo aperto a 17,433333 s, in pausa come previsto, nessun errore. Non è una nuova visione integrale di tutti i 215 video.
- Sorgente, GitHub, server e copia Herd allineati al medesimo applicativo; stato Git pulito. Copie pubbliche/canoniche delle tre risorse confrontate. Lettura HTTPS della pagina locale Herd HTTP200.

## Rilascio e recuperabilità

Baseline `d4e09cd24a7d3ac2208300e2c360ef2f9d353cf5`, server inizialmente pulito e tre servizi attivi. Pacchetto Git e strumenti verificati per impronta, checkpoint fresco dei soli file di codice interessati, riferimenti Git e cache route. Archivio e cache ripristinati e confrontati indipendentemente sul server prima della mutazione; checkpoint privato conservato sul server. Nessun backup o trasferimento di dati produttivi richiesto da questa operazione.

Barriera temporanea verificata HTTP503, guardiano periodico, avanzamento Git, sola cache route rigenerata e riavvio del solo FPM Schedina. Configurazione `.env` e altre cache sigillate per impronta e conservate. Nessuna migration, modifica intenzionale a dati/account/password/pagamenti o trasmissione agli enti; servizi Tanggo ID e Access conservati attivi.

La prima accettazione pubblica ha trovato l’indice assente: inizialmente ipotizzata un’attesa insufficiente della fixture, poi confermati HTTP403 e permessi0600 sui tre nuovi asset pubblici. Causa: umask privata dello strumento di rilascio ereditata dal checkout Git. Corretti soltanto i tre asset pubblici a0644 sotto barriera; strumento aggiornato con umask022 per Git e verifica esplicita dei permessi pubblici, sei recuperi sintetici ripetuti positivamente. Nessuna protezione globale, account o permesso di dati privati modificato. Successiva accettazione pubblica completa positiva; stato accettato registrato e guardiano fermato. Diagnostici iniziali conservati, non reinterpretati come esiti positivi.

## Copia locale Herd e custodia

Herd era su un ramo storico `codex/codice-cliente-modifica`, con documenti e integrazione Jo non registrati. Prima dell’allineamento conservati il vecchio commit e tutte le modifiche/non tracciati in rami locali raggiungibili: `archivio/herd-prima-impara-jo-20261230`, `archivio/herd-modifiche-20261230` e copia del vecchio main. Nessun lavoro storico scartato o inviato indiscriminatamente a GitHub. Nuovo main dalla revisione ufficiale; ambiente e cache locali conservati per impronta, nessuna migration o prova Laravel sul database locale.

Prove e schermate nel workspace `output/pubblicazione-jo-20261230/`; checkpoint remoto nella custodia privata dell’operazione. La VM viene riportata allo stato iniziale di arresto dopo le verifiche.

## Limiti

Accettazione circoscritta al sito pubblico e al corso integrato. Nessuna certificazione globale del gestionale, delle trasmissioni agli enti o della conformità fiscale; BASELINE IN AUDIT generale invariata. Query di ricerca locali, nessun chatbot generativo o nuova integrazione esterna aggiunta.

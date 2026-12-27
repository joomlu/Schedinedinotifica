# Punto di ripartenza — 27 dicembre 2026

La versione operativa di riferimento è il rilascio commerciale accettato del 27 dicembre: Schedina `90f0528f095d10259ecfe018e60ef617445bd4d6`, Tanggo ID `df47b53ba6524769a33db45d678fe5c6e3255789`, seguito dalla sola pulizia documentale qui descritta. I rapporti precedenti descrivono fasi storiche e non sostituiscono questo punto di partenza né il consuntivo del rilascio.

Schedina include Tanggo ID: un acquisto genera due licenze annuali distinte e allineate. Tanggo ID autonomo non include Schedina. Registrazione, recupero password, pagamenti, attivazione, documenti→bozza→check-in, calendario e notifiche restano invariati.

## Pulizia eseguita e criteri

| Ambiente | Eliminazioni verificate | Misura |
|---|---|---|
| Mac, artefatti privati | 84 file: sette pacchetti/copie di backup superati e 77 copie identiche verificate SHA256 contro gli originali | 1.037.405.869 byte logici |
| Server | 17 percorsi di tre operazioni del 27/12: copie temporanee di ripristino inattive, pacchetti riproducibili e checkpoint ridondanti | 3.642.847.232 byte allocati |
| VM ufficiale | 45 cartelle di fixture sintetiche recuperate/sincronizzazioni; vendor e node_modules del candidato precedente, lock identici al corrente | 433.807.360 byte allocati |
| Git locale | Tre rami Schedina e quattro ID già integrati | Main e cronologia conservati |
| GitHub | Tre rami Schedina e 23 ID già antenati dei rispettivi main; SHA remoto ricontrollato prima della cancellazione atomica | Nessuna riscrittura della cronologia |
| Documentazione corrente | 336 anteprime PNG di tre fasi grafiche superate di ottobre | 103.742.365 byte logici per copia aggiornata |

La somma delle prime tre misure è circa 5,11 GB, ma combina byte logici sul Mac e allocati su filesystem distinti: non è una misura unica di spazio fisico restituito al Mac. I 104 MB delle anteprime sono aggiuntivi per ogni copia aggiornata; gli oggetti Git restano recuperabili. Nessuna promessa di accelerazione senza benchmark; nessuna compattazione del disco cifrato della VM.

## Conservazione e recupero

- Custodia privata sul Mac: backup corrente cifrato, chiave e SHA conservati fuori Git; SHA e decifratura completa nuovamente verificati, 6.817 file leggibili. Anche il precedente backup compresso resta conservato.
- Server: checkpoint corrente sia in chiaro sia cifrato, precedente compresso con chiave e archivio del tentativo recuperato conservati. Entrambi gli archivi selezionati verificati SHA256 e decifrati integralmente prima della pulizia.
- I vecchi coordinatori di operazioni concluse non vanno rieseguiti dopo la rimozione delle loro copie di lavoro. Per un recupero storico si deve ricostruire il checkpoint dall'archivio conservato e qualificare una nuova procedura; nessun ripristino cieco dei dati.
- Conservati dati operativi, clienti, documenti, pagamenti, licenze, password, chiavi, configurazioni, runtime, dipendenze correnti e manuali. Nessuna modifica a schema o dati applicativi.
- Le release ancora caricate dai due processi ID restano presenti anche se i collegamenti current puntano alla revisione documentale più recente. Nessun riavvio necessario per la pulizia.
- Copie originali Mac, vecchi candidati e rami con modifiche non consolidate sono conservati; dieci fixture VM non classificate non sono state cancellate. L'età e il nome non bastano a provarne l'inutilità. I backup delle altre operazioni storiche e i riferimenti tecnici non classificati restano conservati.
- Le sole anteprime rimosse dalla copia corrente sono elencate con SHA e dimensioni nell'inventario di archivio. Sono recuperabili dal commit precedente alla pulizia; i tre avvisi ARCHIVIO-ANTEPRIME spiegano dove trovarle. Nessun riferimento da applicazione, test o strumenti ai tre percorsi.

## Controlli e limiti

Inventari e ricevute dettagliate conservati nella cartella privata di lavoro `output/pulizia-20261227`, fuori dai repository. Prima delle eliminazioni: controllo dei processi/cwd/file aperti; per le dipendenze VM controllo dei collegamenti e dei lock; per le copie Mac confronto SHA256; per Git verifica dell'ascendenza, senza force push. La prima richiesta automatica di pulizia server è stata respinta perché l'elenco appariva troncato: nessuna cancellazione in quel tentativo; successivo inventario completo e controlli non mutanti hanno consentito l'operazione verificabile.

Dopo la pulizia: tre servizi produttivi attivi, checkout Schedina pulito, current ID coerenti, quattro URL pubblici con HTTP 200 (login Schedina, prezzi, login ID, manuale ID). Nessun pagamento, email o invio agli enti di collaudo. Non eseguite nuove suite applicative: il codice non cambia. I test e i limiti del rilascio accettato restano quelli del consuntivo commerciale; BASELINE IN AUDIT generale invariata.

**Stato:** pulizia VERIFICATA degli artefatti classificati; conservati i materiali non dimostrati obsoleti. Nessuna cancellazione massiva di dati dei clienti. Prossimo passo per eventuale ulteriore riduzione: classificare le modifiche uniche e la conservazione dei backup storici prima di eliminarli.

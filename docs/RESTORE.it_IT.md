# RESLVD Easy Backup: Guida alla creazione e al ripristino del backup

Backup manuali per **installazioni WordPress singole**. Nessun Bash, nessun `mysqldump`, nessun job cron del server, nessun iscrizione esterna e nessun dipendenza cloud.

## Installazione

[Vedi il flusso di backup e le immagini](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. In WordPress, apri **Plugin → Aggiungi plugin → Carica plugin** e seleziona `reslvd-easy-backup.2.0.1.zip`.
2. Attiva il plugin e seleziona **Easy Backup** vicino all’alto della sidebar di amministrazione di WordPress.
3. Verifica la cartella suggerita per il backup. Deve essere **esterna al percorso pubblico del sito web** e scrivibile da PHP. Se WordPress non riesce a creare automaticamente la cartella, inserisci un percorso assoluto del server appropriato e clicca su **Salva le impostazioni**.
4. Scegli se esportare solo le tabelle con il prefisso di WordPress o tutte le tabelle del database. Puoi cambiare l’indirizzo email per le notifiche. Per impostazione predefinita RESLVD Easy Backup usa quello dell’amministratore di WordPress. Puoi disattivare le notifiche in Impostazioni.
5. Fai clic su **Crea backup** e lascia aperta la scheda del browser. Al termine del backup, scarica il file ZIP. Se la connessione si interrompe, riapri la pagina e fai clic su **Riprendi**. Se il server rileva un’interruzione della scrittura, il backup parziale viene eliminato e devi ricominciare.

## Cosa è incluso nel backup?

- `site/`: Tutti i file regolari e le cartelle vuote **all’interno di `ABSPATH`** (il directory di installazione di WordPress).
- `database.sql.gz` contiene un’esportazione SQL delle tabelle con il prefisso di WordPress o, se preferisci, di tutte le tabelle di base dello stesso database.
- `external-config/wp-config.php`: Incluso anche quando il file di configurazione di WordPress si trova in una directory superiore a `ABSPATH`.
- `manifest.json`: Dati base sul backup, come l’URL del sito, l’orario di creazione, la versione di WordPress, lo spazio delle tabelle e il numero di file.

**Importante:** I file del sito vengono memorizzati senza compressione aggiuntiva in modo che l’archivio possa essere scritto in passi rapidi e ripristinabili. Il dump SQL è compresso con gzip e tecnicamente consiste in più membri standard gzip. Per estrarre l’esportazione del database è possibile utilizzare un comando come `gzip -dc database.sql.gz > database.sql` su un sistema con gzip. I file di sito esterni al di fuori di `ABSPATH` (eccezion fatta per un `wp-config.php` esterno rilevato) non sono inclusi.

## Ripristino manuale

**Prova prima il ripristino in un ambiente di staging o di sviluppo.** La versione 2.0.1 **non** include un pulsante di ripristino e non è stata verificata in produzione.

1. Estrai il file ZIP in locale e leggi `manifest.json`. Verifica che l’archivio riguardi il sito giusto e contenga le tabelle desiderate.
2. Prima di apportare modifiche, crea un ulteriore backup del sito di destinazione e del suo database.
3. Copia il contenuto di `site/` nella directory di installazione corretta di WordPress. Se `wp-config.php` si trovava un livello più in alto, ricopia `external-config/wp-config.php` nella posizione originale. **Non spostare automaticamente il file nella radice pubblica del sito.**
4. Decomprimi completamente `database.sql.gz` con un programma compatibile con gzip. Importa il dump SQL nel database MySQL o MariaDB corretto con un client adatto. Il dump contiene istruzioni `DROP TABLE IF EXISTS` e **sostituisce le tabelle incluse**. L’importazione su un sito in produzione può sovrascrivere i dati in modo irreversibile.
5. Verifica le credenziali del database, il prefisso delle tabelle e gli URL. Se ripristini il sito su un dominio diverso, usa uno strumento di ricerca e sostituzione compatibile con i dati serializzati.

Il database di WordPress può cambiare durante le varie fasi del backup. L’esportazione **non è un’istantanea transazionale del database**. Se l’integrità delle transazioni è essenziale, attiva la modalità di manutenzione o sospendi le scritture ed esegui anche un backup esterno coerente del server.

## Requisiti e limitazioni

- WordPress 6.4+ e PHP 7.4+.
- È richiesta una versione **64 bit di PHP** perché è necessario il supporto ZIP64 per backup più grandi.
- È necessario che l’estensione PHP **zlib** sia disponibile per esportazioni database in formato gzip.
- È richiesto un directory locale scrivibile **esterno alla radice web pubblica** con spazio di archiviazione libero sufficiente. Le autorizzazioni file e l’accesso potenziale tramite alias del server web dipendono dall’ambiente di hosting.
- **Nessun link simbolico** – Se nella directory di installazione viene trovato un link simbolico, la procedura si interrompe per evitare che un backup incompleto venga segnalato come riuscito.
- Le viste del database non vengono ancora esportate. Se la selezione contiene una vista, il plugin mostra un messaggio di errore.
- Campi di database estremamente grandi, tabelle immense, limiti di proxy, memoria PHP ridotta o elenchi di directory estremamente grandi potrebbero ancora impedire il backup, anche se il design è a blocchi.
- I controlli CRC ZIP vengono calcolati durante la scrittura. Il plugin **non** esegue una verifica automatica del ripristino.
- Nessun backup automatico, archiviazione in cloud, backup incrementali, backup per multisite o ripristino con un solo clic nella versione 2.0.1.
- Sono richieste autorizzazioni amministrative (`manage_options`) per eseguire, scaricare e eliminare i backup. vengono utilizzati anche i nonce di WordPress.
- La cartella dei backup rimane sul server dopo la disattivazione o la disinstallazione del plugin. **Non eliminare i backup se non ne hai una copia esterna.**

## Note tecniche

- Il plugin conserva i file temporanei e lo stato dell’operazione solo nella cartella privata dei backup. Il nuovo backup è disponibile solo quando la scrittura dell’intero archivio è riuscita. A quel punto viene eliminato il backup precedente.
- I dati dell’archivio vengono scritti in blocchi. Se la connessione di rete viene interrotta, i lavori recuperabili possono essere ripresi. Se il plugin rileva un’operazione di scrittura incompleta, il backup parziale viene eliminato.
- L’uso del disco è circa la dimensione dei file di WordPress non compressi **plus** il backup SQL e i dati dell’archivio temporaneo. Poiché i payload dei file non sono compressi all’interno dell’archivio ZIP, deve essere disponibile spazio libero sufficiente.
- Le notifiche di successo e errore utilizzano `wp_mail()`. Usa il pulsante **Invia email di prova** per verificare se WordPress accetta un messaggio. Un risultato positivo non garantisce il ricevimento nell’inbox; configura un trasporto SMTP affidabile e controlla il filtro spam se l’email manca.

## Assistenza privata

RESLVD offre assistenza solo in inglese e in tedesco.

I backup vengono eseguiti in locale senza connessione all’assistenza. Per contattare RESLVD tramite HTTPS, apri **Easy Backup → Assistenza**. L’invio del modulo trasmette a RESLVD l’URL del sito, un identificativo pseudonimo dell’amministratore e i dati della richiesta. Il plugin non allega backup né registri. Non inserire mai password o altri dati riservati nei ticket.

L’inclusione dei dettagli del sistema è opzionale. Apri **I miei ticket** per leggere le risposte e seguire il follow-up, oppure invia un’email a [hello@reslvd.com](mailto:hello@reslvd.com). Vedi [Supporto e privacy](https://reslvd.com/support/).

## Sostieni Easy Backup

**[Offrimi un caffè, magari due!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Grazie di cuore ♥

## Licenza

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check e nome della cartella del plugin

Se Plugin Check si aspetta `reslvd-manual-backup` ma il dominio di traduzione è `reslvd-easy-backup`, verifica di aver selezionato il nuovo plugin in **Strumenti → Plugin Check**. Il file deve trovarsi in `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Disattiva il vecchio plugin e installa il file ZIP più recente da **Plugin → Aggiungi plugin → Carica plugin**. Dopo aver verificato che la nuova installazione funzioni, rimuovi la cartella del vecchio plugin inattivo. Non eliminare mai la cartella privata dei backup.

Per la pubblicazione su WordPress.org, il gruppo di revisione deve assegnare il permalink richiesto, `reslvd-easy-backup`. Un file ZIP non può modificare il permalink riservato su WordPress.org. Il nome del plugin rimane **RESLVD Easy Backup** e il dominio di traduzione rimane `reslvd-easy-backup`.

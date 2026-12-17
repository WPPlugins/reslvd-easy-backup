# RESLVD Easy Backup – Backup e ripristino

Prima di un aggiornamento, salva i file di WordPress e il database in uno ZIP. Salva uno ZIP sul computer o scegli una cartella del server nelle impostazioni.

[Guarda la guida di 20 secondi](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Prima configurazione

1. Installa **RESLVD Easy Backup** dalla directory di WordPress o carica `reslvd-easy-backup.2.1.1.zip` da **Plugin → Aggiungi plugin → Carica plugin**. Attiva il plugin.
2. **Easy Backup → Impostazioni** · **Scegli automaticamente la cartella dei backup**.
3. In **Tabelle del database** di solito basta **Con prefisso WordPress**. Con **Tutte le tabelle** includi anche le tabelle di altre applicazioni nello stesso database. L’importazione sostituisce anche quelle.
4. Vuoi ricevere avvisi? Controlla l’indirizzo e attiva le notifiche. Usa **Invia email di prova** per provare l’invio senza salvare le modifiche.
5. Fai clic su **Salva le impostazioni**.

## Salva ZIP sul computer

**Easy Backup → Backup → Salva ZIP sul computer**. Tieni aperta questa scheda durante l’esportazione. Conserva lo ZIP non cifrato in un luogo sicuro.

Per il download diretto usa HTTPS e un browser aggiornato. Questo browser può memorizzare temporaneamente fino a 256 MiB. Per backup più grandi usa un browser con accesso diretto ai file.

## Creare un backup

1. Apri **Easy Backup → Backup** e controlla cosa è incluso in **Fai il backup del sito**.
2. Fai clic su **Crea backup**. Tieni aperta la scheda e non modificare il sito fino al termine del backup.
3. Fai clic su **Scarica backup**. In seguito usa **Ultimo backup → Scarica ZIP**.
4. Conserva una copia al sicuro fuori dal server. Lo ZIP può contenere credenziali e dati personali.

**Connessione interrotta?** Riapri Easy Backup e scegli **Riprendi**. Se si è interrotta una scrittura, potrebbe servire un nuovo backup.

**Annulla** scarta il backup in corso. **Elimina** rimuove lo ZIP completato dal server. Le copie scaricate restano intatte.

## Contenuto dello ZIP

- `site/` contiene i file normali e le cartelle di `ABSPATH`, comprese quelle vuote.
- `database.sql.gz` contiene l’esportazione SQL compressa delle tabelle selezionate.
- `manifest.json` indica sito, data, versione di WordPress, selezione delle tabelle e numero di file.
- `external-config/wp-config.php` è incluso se la configurazione viene rilevata un livello sopra `ABSPATH`.

## Ripristinare il sito manualmente

**Fai prima una prova su un’installazione separata.**

**Salva prima i file e il database di destinazione.** L’importazione sostituisce le tabelle omonime tramite `DROP TABLE IF EXISTS`. I dati più recenti potrebbero andare persi definitivamente.

1. Estrai lo ZIP. Verifica sito, data e contenuto in `manifest.json`.
2. Copia il contenuto di `site/` nella cartella di WordPress. Se `wp-config.php` era un livello sopra, rimetti lì `external-config/wp-config.php`.
3. Decomprimi **tutti** i flussi gzip di `database.sql.gz`. In una cartella vuota esegui `gzip -dc database.sql.gz > database.sql`.
4. Controlla il **database di destinazione**. Importa il file SQL con un client MySQL o MariaDB.
5. Verifica le credenziali e il prefisso delle tabelle in `wp-config.php` e controlla gli URL del sito. Se cambi dominio, usa uno strumento di ricerca e sostituzione che gestisca i dati serializzati.
6. Accedi. Controlla pagine, articoli, immagini e funzioni principali.

## Requisiti

- WordPress 6.4 o successivo su sito singolo, PHP 7.4 o successivo a 64 bit e zlib con `gzencode()`. Gli archivi grandi usano ZIP64.
- **ZIP locale** — Cartella privata scrivibile. Su Unix deve consentire i permessi `0700`. Verifica che gli alias del server web non la rendano pubblica.
- Permessi di amministrazione (`manage_options`). I nonce di WordPress proteggono le richieste. **Salva ZIP sul computer** (`install_plugins`).
- Dopo la disinstallazione la cartella rimane sul server. Salva una copia esterna prima di eliminarla.

## Note tecniche

**ZIP locale** · **Spazio.** Considera i file non compressi, l’esportazione SQL in gzip, i file temporanei e il backup precedente.

**ZIP locale** · **Avanzamento.** Il backup procede per fasi senza Bash, `mysqldump` o cron. I file di lavoro restano nella cartella privata. L’ID dell’operazione in corso è escluso dall’esportazione.

**Coerenza.** Le tabelle vengono lette in sequenza. I nuovi ordini possono modificare i dati. Se necessario, sospendi le scritture e crea anche un backup coerente del server. I controlli CRC dello ZIP non sostituiscono una prova di ripristino.

**Email.** L’accettazione da parte di `wp_mail()` non garantisce la consegna. Controlla indirizzo, spam e impostazioni SMTP.

## Assistenza

Assistenza solo in inglese e tedesco.

Apri **Easy Backup → Assistenza** o scrivi a [hello@reslvd.com](mailto:hello@reslvd.com). Trovi le risposte in **I miei ticket**.

Il modulo invia a RESLVD tramite HTTPS l’URL del sito, un identificativo pseudonimo dell’account e i dati del ticket. RESLVD verifica la richiesta tramite il sito. Le versioni di plugin, WordPress e PHP e lo stato di zlib sono facoltativi. I backup non richiedono il collegamento all’assistenza.

Nessun backup o registro viene allegato. Non inviare password, registri o file privati. [Assistenza e privacy](https://reslvd.com/support/)

## Sostieni Easy Backup

**[Offrimi un caffè, magari due!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Grazie di cuore! ♥

## Licenza

GPL-2.0-or-later · [Testo della licenza](../LICENSE.txt)

## Plugin Check segnala il vecchio nome della cartella

Se Plugin Check si aspetta `reslvd-manual-backup`, seleziona l’installazione attuale in **Strumenti → Plugin Check**. Il percorso corretto è `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Disattiva la vecchia versione e installa lo ZIP aggiornato. Verifica l’installazione prima di rimuovere la vecchia cartella del plugin. **Conserva la cartella privata dei backup.**

Il nome resta **RESLVD Easy Backup** e il dominio di testo `reslvd-easy-backup`. Il team di WordPress.org assegna il nome nella directory. Rinominare lo ZIP non lo modifica.

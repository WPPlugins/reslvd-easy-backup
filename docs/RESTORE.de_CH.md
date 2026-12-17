# RESLVD Easy Backup – Sichern und wiederherstellen

Sichere vor einem Update deine WordPress-Dateien und die Datenbank als ZIP auf deinem Computer oder Server.

[20-Sekunden-Tour ansehen](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Einmal einrichten

1. Installiere **RESLVD Easy Backup** über das WordPress-Verzeichnis. Alternativ wählst du `reslvd-easy-backup.2.1.2.zip` unter **Plugins → Neues Plugin hinzufügen → Plugin hochladen** aus. Aktiviere das Plugin.
2. Öffne **Easy Backup → Einstellungen**. Für Server-Backups kannst du **Backup-Ordner automatisch auswählen** aktiviert lassen. Für einen eigenen Pfad deaktiviere die Option und gib unter **Backup-Ordner** einen privaten, beschreibbaren Ordner ausserhalb von WordPress und des öffentlichen Webverzeichnisses an.
3. Unter **Datenbanktabellen** genügt meist **Mit WordPress-Präfix**. **Alle Tabellen** sichert auch Tabellen anderer Anwendungen in derselben Datenbank. Beim Import werden diese ebenfalls ersetzt.
4. Möchtest du E-Mails erhalten? Prüfe die Adresse und aktiviere die Benachrichtigungen. Mit **Test-E-Mail senden** prüfst du den Versand, ohne Änderungen zu speichern.
5. Klicke auf **Einstellungen speichern**.

## ZIP auf dem Computer speichern

**Easy Backup → Backups → ZIP auf dem Computer speichern**. Lass den Tab offen und warte mit Änderungen an deiner Website, bis das Backup fertig ist. Bewahre die unverschlüsselte ZIP-Datei sicher auf.

Nutze HTTPS und einen aktuellen Browser. Ohne direkten Dateizugriff kann der Browser bis zu 256 MiB zwischenspeichern. Für grössere Backups nutze einen Browser mit direktem Dateizugriff oder speichere das ZIP auf dem Server.

## ZIP auf deinem Server

1. Öffne **Easy Backup → Backups**. Prüfe den Umfang unter **Deine Website sichern**.
2. Klicke auf **Backup erstellen**. Lass den Tab offen und ändere währenddessen nichts an deiner Website.
3. Klicke auf **Backup herunterladen**. Später findest du die Datei unter **Letztes Backup → ZIP herunterladen**.
4. Bewahre eine Kopie sicher ausserhalb des Servers auf. Das Archiv kann Zugangsdaten und personenbezogene Daten enthalten.

**Verbindung abgebrochen?** Öffne Easy Backup erneut und wähle **Fortsetzen**. Nach einem unterbrochenen Schreibvorgang musst du das Backup gegebenenfalls neu starten.

**Abbrechen** verwirft das angefangene Backup. **Löschen** entfernt die fertige ZIP-Datei vom Server. Heruntergeladene Kopien bleiben erhalten.

## Inhalt der ZIP-Datei

- `site/` enthält die regulären Dateien und alle Ordner unter `ABSPATH`, auch leere Ordner.
- `database.sql.gz` enthält die ausgewählten Tabellen als komprimierten SQL-Export.
- `manifest.json` nennt Website, Zeitpunkt, WordPress-Version, Tabellenumfang und Dateianzahl.
- `external-config/wp-config.php` ist enthalten, wenn das Plugin die Konfiguration eine Ebene über `ABSPATH` erkennt. Andere externe Dateien sind ausgeschlossen.

## Website manuell wiederherstellen

**Teste die Wiederherstellung zuerst auf einer separaten Installation.**

**Sichere vorab Dateien und Datenbank am Ziel.** Der Import löscht gleichnamige Tabellen mit `DROP TABLE IF EXISTS` und ersetzt sie durch den gesicherten Stand. Neuere Daten können unwiederbringlich verloren gehen.

1. Entpacke das ZIP. Prüfe Website, Datum und Umfang in `manifest.json`.
2. Kopiere den Inhalt von `site/` ins WordPress-Verzeichnis. Lag die `wp-config.php` eine Ebene darüber, lege `external-config/wp-config.php` wieder dort ab.
3. Entpacke **alle** gzip-Datenströme aus `database.sql.gz`. In einem leeren Arbeitsordner geht das mit `gzip -dc database.sql.gz > database.sql`.
4. Prüfe die **Zieldatenbank**. Importiere die SQL-Datei mit einem MySQL- oder MariaDB-Client.
5. Prüfe Datenbankzugang und Tabellenpräfix in `wp-config.php` sowie die Website-Adressen. Nutze beim Domainwechsel ein Werkzeug, das serialisierte Daten korrekt ersetzt.
6. Melde dich an. Prüfe Seiten, Beiträge, Bilder und die wichtigsten Funktionen.

## Voraussetzungen und Grenzen

- WordPress ab 6.4 als Einzelinstallation, 64-Bit-PHP ab 7.4 und zlib mit `gzencode()`. Grosse Archive nutzen ZIP64.
- **ZIP auf deinem Server** — Ein beschreibbarer, privater Backup-Ordner. Unter Unix muss `0700` möglich sein. Prüfe auch, ob Webserver-Aliase den Ordner öffentlich zugänglich machen.
- Administratorrechte (`manage_options`). WordPress-Nonces schützen die Aktionen zusätzlich. **ZIP auf dem Computer speichern** (`install_plugins`).
- Die kostenlose Version erstellt vollständige, manuelle Backups. Sie unterstützt keine Zeitpläne, inkrementellen Backups, Cloud-Speicher oder Multisite.
- Symbolische Links und ausgewählte Datenbankansichten (Views) führen zum Abbruch. Sehr grosse Tabellen, Felder und Ordner können Speicher- oder Zeitlimits überschreiten.
- Bei der Deinstallation bleibt der Backup-Ordner erhalten. Lösche ihn erst, wenn du eine externe Kopie hast.

## Technische Hinweise

**ZIP auf deinem Server** · **Speicherplatz.** Plane Platz für die unkomprimierten Website-Dateien, den gzip-komprimierten SQL-Export, temporäre Dateien und das bisherige Backup ein.

**ZIP auf deinem Server** · **Ablauf.** Das Plugin arbeitet in kurzen Schritten ohne Bash, `mysqldump` oder Cronjob. Die Arbeitsdateien liegen im privaten Backup-Ordner. Die Kennung des laufenden Backups wird nicht exportiert.

**Datenkonsistenz.** Die Tabellen werden nacheinander gelesen. Neue Bestellungen können den Datenstand währenddessen verändern. Pausiere bei Bedarf Schreibzugriffe und erstelle zusätzlich eine konsistente Serversicherung. CRC-Prüfsummen im ZIP ersetzen keine Testwiederherstellung.

**E-Mail.** Die Übergabe an `wp_mail()` bestätigt keine Zustellung. Fehlt die Testnachricht, prüfe Adresse, Spamordner und SMTP-Einstellungen.

## Support

Support nur auf Deutsch und Englisch.

Öffne **Easy Backup → Support** oder schreibe an [hello@reslvd.com](mailto:hello@reslvd.com). Antworten findest du unter **Meine Tickets**.

Beim Absenden eines Supportformulars erhält RESLVD über HTTPS die Website-Adresse, eine pseudonyme Kontokennung und die Ticketdaten. RESLVD prüft die Anfrage über deine Website. Plugin-, WordPress- und PHP-Version sowie zlib-Status sind optional. Für ein Backup ist keine Supportverbindung nötig.

Das Plugin hängt keine Backups oder Protokolle an. Sende keine Passwörter, Protokolle oder privaten Dateien. [Support und Datenschutz](https://reslvd.com/support/)

## Easy Backup unterstützen

**[Ein Kaffee für mich? Oder zwei?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Herzlichen Dank! ♥

## Lizenz

GPL-2.0-or-later · [Lizenztext](../LICENSE.txt)

## Plugin Check meldet den alten Ordnernamen

Falls Plugin Check `reslvd-manual-backup` erwartet, wähle unter **Werkzeuge → Plugin Check** die aktuelle Installation. Der korrekte Pfad lautet `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Deaktiviere die alte Version und installiere das aktuelle Plugin-ZIP. Entferne den alten Plugin-Ordner erst nach erfolgreicher Prüfung. **Behalte den privaten Backup-Ordner.**

Der Plugin-Name bleibt **RESLVD Easy Backup**, die Textdomain `reslvd-easy-backup`. Den Verzeichnisnamen auf WordPress.org vergibt das Prüfteam. Das Umbenennen der ZIP-Datei ändert ihn nicht.

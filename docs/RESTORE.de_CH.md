# RESLVD Easy Backup – Anleitung für Backup und Wiederherstellung

Manuelle Backups für **WordPress-Einzelinstallationen**. Du brauchst weder Bash noch `mysqldump`, einen Cronjob auf dem Server, ein externes Konto oder einen Cloud-Dienst.

## Installation

[Ablauf eines Backups und Screenshots ansehen](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. Öffne in WordPress **Plugins → Neues Plugin hinzufügen → Plugin hochladen** und wähle `reslvd-easy-backup.2.0.1.zip` aus.
2. Aktiviere das Plugin und wähle oben in der Seitenleiste des WordPress-Administrationsbereichs **Easy Backup** aus.
3. Prüfe den vorgeschlagenen Backup-Ordner. Er muss **ausserhalb des öffentlichen Web-Stammverzeichnisses** liegen und für PHP beschreibbar sein. Kann WordPress ihn nicht automatisch erstellen, gib einen geeigneten absoluten Serverpfad ein und klicke auf **Einstellungen speichern**.
4. Wähle, ob du nur Tabellen mit dem WordPress-Präfix oder alle Tabellen der Datenbank exportieren möchtest. Bei Bedarf kannst du die E-Mail-Adresse für Benachrichtigungen ändern. Standardmässig verwendet RESLVD Easy Backup die in WordPress hinterlegte Administratoradresse. In den Einstellungen kannst du Benachrichtigungen deaktivieren.
5. Klicke auf **Backup erstellen** und lass den Browser-Tab geöffnet. Lade die ZIP-Datei herunter, sobald das Backup fertig ist. Bricht die Verbindung ab, öffne die Seite erneut und klicke auf **Fortsetzen**. Erkennt der Server einen unterbrochenen Schreibvorgang, wird das unvollständige Backup verworfen. Starte das Backup in diesem Fall neu.

## Was enthält das Backup?

- `site/`: Alle regulären Dateien und leeren Ordner **innerhalb von `ABSPATH`** (dem WordPress-Installationsverzeichnis).
- `database.sql.gz` enthält einen SQL-Export. Standardmässig umfasst er die Tabellen mit dem WordPress-Präfix, auf Wunsch alle Basistabellen derselben Datenbank.
- `external-config/wp-config.php` wird zusätzlich gesichert, wenn die WordPress-Konfigurationsdatei eine Verzeichnisebene über `ABSPATH` liegt.
- `manifest.json` enthält Angaben zum Backup wie Website-URL, Erstellungszeit, WordPress-Version, Tabellenauswahl und Dateianzahl.

**Wichtig** – Die regulären Website-Dateien werden ohne zusätzliche Komprimierung gespeichert. So lässt sich das Archiv in kurzen, fortsetzbaren Schritten schreiben. Der SQL-Export besteht aus mehreren standardkonformen gzip-Datenströmen. Auf einem System mit gzip kannst du ihn beispielsweise mit `gzip -dc database.sql.gz > database.sql` entpacken. Dateien ausserhalb von `ABSPATH` sind vom Backup ausgeschlossen. Die einzige Ausnahme ist eine dort erkannte `wp-config.php`.

## Manuelle Wiederherstellung

**Teste die Wiederherstellung zuerst in einer Staging- oder Entwicklungsumgebung.** Version 2.0.1 hat **keine** Schaltfläche zur Wiederherstellung und wurde auf Produktivsystemen noch nicht überprüft.

1. Entpacke die ZIP-Datei lokal und lies `manifest.json`. Prüfe, ob das Archiv zur richtigen Website gehört und die gewünschten Tabellen enthält.
2. Erstelle vor jeder Änderung ein zusätzliches Backup der Ziel-Website und ihrer Datenbank.
3. Kopiere den Inhalt von `site/` zurück in das richtige WordPress-Installationsverzeichnis. Lag `wp-config.php` ursprünglich eine Ebene darüber, kopiere `external-config/wp-config.php` zurück an den ursprünglichen Ort. **Verschiebe die Datei nicht automatisch ins Web-Stammverzeichnis.**
4. Entpacke `database.sql.gz` vollständig mit einem gzip-kompatiblen Programm. Importiere den SQL-Export mit einem geeigneten Client in die richtige MySQL- oder MariaDB-Datenbank. Der Export enthält `DROP TABLE IF EXISTS` und **ersetzt die im Export enthaltenen Tabellen**. Beim Import auf einer produktiven Website können Daten unwiederbringlich überschrieben werden.
5. Prüfe die Zugangsdaten der Datenbank, das Tabellenpräfix und die URLs. Beim Wechsel auf eine andere Domain benötigst du zum Suchen und Ersetzen ein Werkzeug, das serialisierte Daten korrekt verarbeitet.

Die WordPress-Datenbank kann sich während des mehrstufigen Backups ändern. Der Export ist **kein transaktionskonsistenter Schnappschuss der Datenbank**. Sind Transaktionen für deine Website entscheidend, verwende den Wartungsmodus oder stoppe die Schreibzugriffe und erstelle zusätzlich ein konsistentes externes Server-Backup.

## Voraussetzungen und Einschränkungen

- WordPress 6.4+ und PHP 7.4+.
- Für grössere Backups wird ZIP64 benötigt. Dafür ist **64-Bit-PHP** erforderlich.
- Für gzip-komprimierte Datenbankexporte muss die PHP-Erweiterung **zlib** verfügbar sein.
- Du brauchst einen beschreibbaren lokalen Ordner **ausserhalb des öffentlichen Web-Stammverzeichnisses** mit ausreichend freiem Speicherplatz. Die Dateiberechtigungen und mögliche Zugriffe über zusätzliche Alias-Pfade des Webservers hängen von der Hosting-Umgebung ab.
- **Keine symbolischen Links** – Erkennt das Plugin im Installationsverzeichnis einen solchen Link, bricht es das Backup ab. So wird ein unvollständiges Backup nicht als erfolgreich gemeldet.
- Datenbankansichten (Views) werden noch nicht exportiert. Enthält die Auswahl solche Ansichten, erhältst du eine Fehlermeldung.
- Trotz der schrittweisen Verarbeitung können sehr grosse Datenbankfelder, Tabellen oder Verzeichnisse, Proxy-Beschränkungen und zu wenig PHP-Speicher das Backup verhindern.
- Beim Schreiben des ZIP-Archivs werden CRC-Prüfsummen berechnet. Das Plugin prüft die Wiederherstellung **nicht** automatisch.
- Version 2.0.1 bietet keine automatischen oder inkrementellen Backups, Cloud-Speicherung, Multisite-Backups oder Wiederherstellung per Klick.
- Zum Erstellen, Herunterladen und Löschen von Backups sind Administratorrechte (`manage_options`) erforderlich. Zusätzlich verwendet das Plugin WordPress-Nonces.
- Der Backup-Ordner bleibt nach der Deaktivierung oder Deinstallation auf dem Server. **Lösche Backups nur, wenn du eine eigene externe Kopie hast.**

## Technische Hinweise

- Das Plugin speichert temporäre Dateien und den Fortschritt ausschliesslich im privaten Backup-Ordner. Erst wenn das Archiv vollständig geschrieben wurde, steht das neue Backup zur Verfügung. Danach wird das vorherige Backup entfernt.
- Das Plugin schreibt die Archivdaten blockweise. Nach einer Verbindungsunterbrechung kannst du fortsetzbare Aufträge wieder aufnehmen. Erkennt das Plugin einen unvollständigen Schreibvorgang, verwirft es das angefangene Backup.
- Der Speicherbedarf entspricht ungefähr der Grösse der unkomprimierten WordPress-Dateien **zuzüglich** des SQL-Backups und der temporären Archivdaten. Plane ausreichend Platz ein, da das ZIP-Archiv die Dateien unkomprimiert speichert.
- Erfolgs- und Fehlermeldungen werden über `wp_mail()` versendet. Mit **Test-E-Mail senden** prüfst du, ob WordPress eine Nachricht annimmt. Das garantiert noch keine Zustellung. Bleibt die E-Mail aus, richte einen zuverlässigen SMTP-Versand ein und prüfe den Spamfilter.

## Privater Support

RESLVD bietet Support nur auf Englisch und Deutsch an.

Backups laufen lokal ohne Verbindung zum Support. Um RESLVD per HTTPS zu kontaktieren, öffne **Easy Backup → Support**. Beim Absenden des Formulars erhält RESLVD die Website-URL, eine pseudonyme Administrator-ID und deine Anfrage. Das Plugin hängt keine Backups oder Protokolle an. Gib in Tickets niemals Passwörter oder andere vertrauliche Daten an.

Systemdetails kannst du optional mitsenden. Unter **Meine Tickets** kannst du Antworten lesen und Rückfragen stellen. Du erreichst uns auch unter [hello@reslvd.com](mailto:hello@reslvd.com). Mehr dazu unter [Support und Datenschutz](https://reslvd.com/support/).

## Easy Backup unterstützen

**[Möchtest du mir einen Kaffee offerieren? Oder zwei?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Herzlichen Dank ♥

## Lizenz

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check und Name des Plugin-Ordners

Erwartet Plugin Check `reslvd-manual-backup`, obwohl die Textdomain `reslvd-easy-backup` lautet, prüfe unter **Werkzeuge → Plugin Check**, ob du die neue Version ausgewählt hast. Die Plugin-Datei muss unter `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php` liegen. Deaktiviere das alte Plugin und installiere die aktuelle ZIP-Datei über **Plugins → Neues Plugin hinzufügen → Plugin hochladen**. Wenn die neue Installation funktioniert, entferne den Ordner des deaktivierten alten Plugins. Lösche niemals das private Backup-Verzeichnis.

Bei der Einreichung auf WordPress.org muss das Prüfteam den gewünschten Permalink `reslvd-easy-backup` zuweisen. Eine ZIP-Datei kann den reservierten Permalink auf WordPress.org nicht ändern. Plugin-Name und Textdomain bleiben **RESLVD Easy Backup** und `reslvd-easy-backup`.

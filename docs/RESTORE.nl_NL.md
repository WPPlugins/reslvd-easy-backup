# RESLVD Easy Backup: Handleiding back-up en herstel

Handmatige back-ups voor **één WordPress-installatie**. Geen Bash, geen `mysqldump`, geen server cron job, geen externe inschrijving en geen cloudafhankelijkheid.

## Installatie

[Zie de back-up workflow en schermen](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. Ga in WordPress naar **Plugins → Nieuwe plugin toevoegen → Plugin uploaden** en kies `reslvd-easy-backup.2.0.1.zip`.
2. Activeer de plugin en kies **Easy Backup** in de bovenste regel van de WordPress beheer sidebar.
3. Controleer de aangerdeerde backup map. Deze moet **buiten de openbare webroot** liggen en schrijfbaar zijn voor PHP. Als WordPress de map niet automatisch kan aanmaken, voer dan een juiste absolute serverpad in en klik op **Instellingen opslaan**.
4. Kies of je alleen de tabellen met het WordPress-voorvoegsel of alle tabellen in de database wilt exporteren. Je kunt ook het e-mailadres voor meldingen wijzigen. Standaard gebruikt RESLVD Easy Backup het adres van de WordPress-beheerder. Je kunt meldingen uitschakelen bij Instellingen.
5. Klik op **Back-up maken** en laat het browsertabblad open. Download het ZIP-bestand zodra de back-up klaar is. Als de verbinding wegvalt, open je de pagina opnieuw en klik je op **Hervatten**. Als de server merkt dat het schrijven is onderbroken, wordt de gedeeltelijke back-up verwijderd en moet je opnieuw beginnen.

## Wat is opgenomen in de back-up?

- `site/`: Alle reguliere bestanden en lege mappen **binnen `ABSPATH`** (de WordPress-installatie map).
- `database.sql.gz` bevat een SQL-export van de tabellen met het WordPress-voorvoegsel of, als je dat kiest, van alle basistabellen in dezelfde database.
- `external-config/wp-config.php`: Inclusie extra wanneer de WordPress configuratiebestand een map boven `ABSPATH` ligt.
- `manifest.json`: Basis metadata over de back-up, zoals site-URL, creatietijd, WordPress-versie, tabelschaal en bestandsaantal.

**Belangrijk:** Reguliere websitebestanden worden opgeslagen zonder extra compressie, zodat de archiefbestanden in korte, herstelbare stappen kunnen worden geschreven. De SQL-uitvoering is gzip-compressed en bestaat technisch gezien uit meerdere standaard gzip-fragmenten. Om de database-export te ontkompen kunt u een opdracht zoals `gzip -dc database.sql.gz > database.sql` gebruiken op een systeem met gzip. Bestanden van externe websites buiten `ABSPATH` (met uitzondering van een gedetecteerd externe `wp-config.php`) worden niet opgenomen.

## Handmatig herstellen

**Test het herstel eerst in een staging- of ontwikkelomgeving.** Versie 2.0.1 heeft **geen** herstelknop en is nog niet getest op productiesystemen.

1. Pak het ZIP-bestand lokaal uit en lees `manifest.json`. Controleer of het archief bij de juiste site hoort en de gewenste tabellen bevat.
2. Maak vóór elke wijziging een extra back-up van de doelsite en de bijbehorende database.
3. Kopieer de inhoud van `site/` terug naar de juiste WordPress-installatiemap. Stond `wp-config.php` oorspronkelijk één niveau hoger, zet `external-config/wp-config.php` dan terug op de oorspronkelijke locatie. **Verplaats het bestand niet automatisch naar de publieke webroot.**
4. Pak `database.sql.gz` volledig uit met een programma dat gzip ondersteunt. Importeer de SQL-dump met een geschikte client in de juiste MySQL- of MariaDB-database. De dump bevat `DROP TABLE IF EXISTS`-instructies en **vervangt de opgenomen tabellen**. Bij import op een live site kunnen gegevens onherroepelijk worden overschreven.
5. Controleer de inloggegevens van de database, het tabelvoorvoegsel en de URL’s. Gebruik bij herstel op een ander domein een zoek-en-vervangfunctie die geserialiseerde gegevens ondersteunt.

De WordPress-database kan tijdens de verschillende stappen van de back-up veranderen. De export is **geen transactionele momentopname van de database**. Is de consistentie van transacties cruciaal voor je site, gebruik dan de onderhoudsmodus of onderbreek schrijfbewerkingen en maak ook een consistente externe back-up van de server.

## Voorwaarden en beperkingen

- WordPress 6.4+ en PHP 7.4+.
- **64-bit PHP** is vereist omdat ZIP64-ondersteuning nodig is voor grotere back-ups.
- De PHP-uitbreiding **zlib** moet beschikbaar zijn voor gzip-database-exports.
- Een schrijfbare lokale map **buiten de openbare webroot** met voldoende vrije opslagruimte is vereist. De werkelijke bestandsrechten en mogelijke toegang via extra webserver-alias hangen af van de hostingomgeving.
- **Geen symbolische links** – Bij een symbolische link in de installatiemap stopt het proces. Zo wordt een onvolledige back-up niet ten onrechte als geslaagd gemeld.
- Databaseviews worden nog niet geëxporteerd. Als je selectie een view bevat, krijg je een foutmelding.
- Zeer grote databasevelden, enorme tabellen, proxybeperkingen, laag PHP-geheugen of zeer grote directorylijsten kunnen de back-up nog steeds belemmeren, ondanks het gedeelde ontwerp.
- Tijdens het schrijven van het ZIP-bestand worden CRC-controlesommen berekend. De plugin controleert **niet** automatisch of de back-up kan worden teruggezet.
- Geen automatische back-ups, cloudopslag, incrementele back-ups, multisite-back-ups of één-klik herstel in versie 2.0.1.
- Administratieve rechten (`manage_options`) zijn nodig om back-ups te starten, te downloaden en te verwijderen. WordPress-nonces worden gebruikt.
- De back-upmap blijft na deactivering of verwijdering van de plugin op de server staan. **Verwijder back-ups alleen als je zelf een externe kopie hebt.**

## Technische opmerkingen

- De plugin bewaart tijdelijke bestanden en de voortgang alleen in de privémap voor back-ups. De nieuwe back-up wordt pas beschikbaar als het hele archief is geschreven. Daarna wordt de vorige back-up verwijderd.
- Archiefgegevens worden in stukken geschreven. Als de netwerkverbinding verbroken is, kunnen herstelbare taken worden voortgezet. Als de plugin een onvolledige schrijfoperatie detecteert, wordt de onvolledige back-up verwijderd.
- De schijfgebruik is ongeveer gelijk aan de grootte van de ongecomprimeerde WordPress-bestanden **plus** de SQL-back-up en tijdelijke archiefgegevens. Omdat bestandsinhoud niet wordt gecomprimeerd binnen de ZIP-archief, moet voldoende vrije ruimte beschikbaar zijn.
- Succes- en foutmeldingen gebruiken `wp_mail()`. Gebruik de knop **Testmail verzenden** om te controleren of WordPress een bericht accepteert. Een succesvolle resultaat garandeert niet dat het bericht in de inbox terecht komt; stel een betrouwbare SMTP-transport in en controleer de spamfiltering als het bericht ontbreekt.

## Privé ondersteuning

RESLVD biedt alleen ondersteuning in het Engels en Duits.

Back-ups worden lokaal uitgevoerd zonder verbinding met ondersteuning. Om contact op te nemen met RESLVD via HTTPS, open **Easy Backup → Ondersteuning**. Het indienen van een ondersteuningsvorm stuurt de site-URL, een pseudonome beheerder-ID en de aanvraagdetails naar RESLVD. De plugin verwerkt geen back-ups of logbestanden. Pas nooit wachtwoorden of andere geheime informatie in een ticket.

Systeemgegevens kunnen worden opgenomen of niet. Open **Mijn tickets** om antwoorden te lezen en te volgen, of stuur een e-mail naar [hello@reslvd.com](mailto:hello@reslvd.com). Zie [Ondersteuning en privacy](https://reslvd.com/support/).

## Steun Easy Backup

**[Trakteer me op een kop koffie. Of twee!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Hartelijk dank ♥

## Licentie

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check en de naam van de pluginmap

Verwacht Plugin Check `reslvd-manual-backup` terwijl het tekstdomein `reslvd-easy-backup` is? Controleer dan onder **Gereedschap → Plugin Check** of je de nieuwe plugin hebt gekozen. Het bestand moet in `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php` staan. Deactiveer de oude plugin en installeer het nieuwe ZIP-bestand via **Plugins → Nieuwe plugin toevoegen → Plugin uploaden**. Als de nieuwe installatie werkt, verwijder je de map van de oude, inactieve plugin. Verwijder nooit de privémap met je back-ups.

Bij het indienen op WordPress.org moet het beoordelingsteam de aangevraagde permalink `reslvd-easy-backup` toewijzen. Een ZIP-bestand kan de gereserveerde permalink op WordPress.org niet wijzigen. De plugin blijft **RESLVD Easy Backup** heten en het tekstdomein blijft `reslvd-easy-backup`.

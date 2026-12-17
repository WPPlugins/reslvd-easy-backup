# RESLVD Easy Backup – Back-up maken en terugzetten

Bewaar vóór een update de WordPress-bestanden en database in één ZIP-bestand op je computer of server.

[Bekijk de rondleiding van 20 seconden](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Eenmalig instellen

1. Installeer **RESLVD Easy Backup** vanuit de WordPress-pluginbibliotheek of upload `reslvd-easy-backup.2.1.2.zip` via **Plugins → Nieuwe plugin toevoegen → Plugin uploaden**. Activeer de plugin.
2. Open **Easy Backup → Instellingen**. Laat **Back-upmap automatisch kiezen** aan voor back-ups op de server. Wil je zelf het pad kiezen? Zet de optie uit en vul bij **Back-upmap** een beschrijfbare privémap buiten WordPress en de openbare webmap in.
3. Bij **Databasetabellen** volstaat meestal **Met WordPress-voorvoegsel**. Met **Alle tabellen** neem je ook tabellen van andere toepassingen in dezelfde database mee. Bij het terugzetten worden die ook vervangen.
4. Wil je e-mail ontvangen? Controleer het adres en schakel meldingen in. Met **Testmail verzenden** test je de verzending zonder wijzigingen op te slaan.
5. Klik op **Instellingen opslaan**.

## ZIP op computer opslaan

**Easy Backup → Back-ups → ZIP op computer opslaan**. Houd dit tabblad open en wacht met het bewerken van je site tot de back-up klaar is. Bewaar het onversleutelde ZIP-bestand op een veilige plek.

Gebruik HTTPS en een actuele browser. Zonder directe bestandstoegang kan de browser tot 256 MiB in het geheugen bewaren. Gebruik voor grotere back-ups een browser met directe bestandstoegang of sla het ZIP-bestand op de server op.

## ZIP-bestand op je server

1. Open **Easy Backup → Back-ups** en controleer de selectie onder **Maak een back-up van je site**.
2. Klik op **Back-up maken**. Laat het tabblad open en wacht met wijzigingen tot de back-up klaar is.
3. Klik op **Back-up downloaden**. Later kun je ook **Laatste back-up → ZIP downloaden** gebruiken.
4. Bewaar een kopie op een veilige plek buiten de server. Het ZIP-bestand kan inloggegevens en persoonsgegevens bevatten.

**Verbinding verbroken?** Open Easy Backup opnieuw en kies **Hervatten**. Als het schrijven is onderbroken, moet je soms opnieuw beginnen.

Met **Annuleren** stop je de lopende back-up. Met **Verwijderen** verwijder je de voltooide back-up van de server. Gedownloade kopieën blijven bewaard.

## Inhoud van het ZIP-bestand

- `site/` bevat alle gewone bestanden en mappen onder `ABSPATH`, ook lege mappen.
- `database.sql.gz` bevat de gecomprimeerde SQL-export van de gekozen tabellen.
- `manifest.json` vermeldt de site, datum, WordPress-versie, tabelkeuze en het aantal bestanden.
- `external-config/wp-config.php` wordt opgenomen als het configuratiebestand één niveau boven `ABSPATH` staat. Andere externe bestanden vallen buiten de back-up.

## Je site handmatig terugzetten

**Test dit eerst op een aparte installatie.**

**Maak eerst een back-up van de bestanden en database op de bestemming.** Bij de import vervangt `DROP TABLE IF EXISTS` tabellen met dezelfde naam. Nieuwere gegevens kunnen definitief verloren gaan.

1. Pak het ZIP-bestand uit. Controleer site, datum en selectie in `manifest.json`.
2. Kopieer de inhoud van `site/` naar de WordPress-map. Stond `wp-config.php` één niveau hoger? Plaats `external-config/wp-config.php` daar terug.
3. Pak **alle** gzip-gegevensstromen in `database.sql.gz` uit. Gebruik in een lege werkmap `gzip -dc database.sql.gz > database.sql`.
4. Controleer de **doeldatabase**. Importeer het SQL-bestand met een MySQL- of MariaDB-client.
5. Controleer de databasegegevens en het tabelvoorvoegsel in `wp-config.php` en de URL’s van de site. Gebruik bij een domeinwissel een zoek-en-vervangtool die geserialiseerde gegevens ondersteunt.
6. Log in en controleer pagina’s, berichten, afbeeldingen en belangrijke functies.

## Vereisten en beperkingen

- Eén WordPress-site vanaf 6.4, 64-bits PHP vanaf 7.4 en zlib met `gzencode()`. Grote archieven gebruiken ZIP64.
- **ZIP-bestand op je server** — Een beschrijfbare privémap. Op Unix moet `0700` mogelijk zijn. Controleer of aliassen van de webserver de map openbaar maken.
- Beheerdersrechten (`manage_options`). WordPress-nonces beveiligen de aanvragen ook. **ZIP op computer opslaan** (`install_plugins`).
- De gratis versie maakt handmatig volledige back-ups. Geen planning, incrementele back-ups, cloudopslag of multisite.
- Symbolische links en geselecteerde databaseviews stoppen de back-up. Grote tabellen, velden en mappen kunnen tijd- of geheugenlimieten overschrijden.
- Na de-installatie blijft de map bestaan. Bewaar een externe kopie voordat je de map verwijdert.

## Technische informatie

**ZIP-bestand op je server** · **Ruimte.** Reken op de ongecomprimeerde bestanden, de SQL-export in gzip, tijdelijke bestanden en de vorige back-up.

**ZIP-bestand op je server** · **Voortgang.** De back-up verloopt in korte stappen zonder Bash, `mysqldump` of cron. Werkbestanden blijven in de privémap. De ID van de lopende taak wordt niet geëxporteerd.

**Consistentie.** Tabellen worden na elkaar gelezen. Nieuwe bestellingen kunnen de gegevens wijzigen. Pauzeer zo nodig schrijfacties en maak ook een consistente serverback-up. CRC-controles in het ZIP-bestand vervangen geen hersteltest.

**E-mail.** Acceptatie door `wp_mail()` garandeert geen bezorging. Controleer het adres, de spammap en de SMTP-instellingen.

## Ondersteuning

Ondersteuning alleen in het Engels en Duits.

Open **Easy Backup → Ondersteuning** of mail naar [hello@reslvd.com](mailto:hello@reslvd.com). Antwoorden vind je onder **Mijn tickets**.

Via HTTPS ontvangt RESLVD de site-URL, een pseudonieme account-ID en de ticketgegevens. RESLVD verifieert de aanvraag via je site. Versies van de plugin, WordPress en PHP en de zlib-status zijn optioneel. Voor back-ups is geen verbinding met de supportdienst nodig.

Er worden geen back-ups of logbestanden bijgevoegd. Stuur geen wachtwoorden, logbestanden of privébestanden. [Ondersteuning en privacy](https://reslvd.com/support/)

## Steun Easy Backup

**[Trakteer me op een kop koffie. Of twee!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Dank je wel! ♥

## Licentie

GPL-2.0-or-later · [Licentietekst](../LICENSE.txt)

## Plugin Check meldt de oude mapnaam

Verwacht Plugin Check `reslvd-manual-backup`? Selecteer de huidige installatie onder **Gereedschap → Plugin Check**. Het juiste pad is `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Deactiveer de oude versie en installeer het actuele ZIP-bestand. Controleer de installatie voordat je de oude pluginmap verwijdert. **Bewaar de privémap met back-ups.**

De naam blijft **RESLVD Easy Backup** en het tekstdomein `reslvd-easy-backup`. Het WordPress.org-team wijst de mapnaam toe. Een andere ZIP-bestandsnaam verandert die niet.

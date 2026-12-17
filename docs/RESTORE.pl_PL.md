# RESLVD Easy Backup – Tworzenie i przywracanie kopii zapasowej

Przed aktualizacją zapisz pliki i bazę danych WordPressa w jednym archiwum ZIP na komputerze lub serwerze.

[Zobacz 20-sekundową prezentację](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Pierwsza konfiguracja

1. Zainstaluj **RESLVD Easy Backup** z katalogu WordPressa lub prześlij `reslvd-easy-backup.2.1.2.zip` w sekcji **Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer**. Włącz wtyczkę.
2. Otwórz **Easy Backup → Ustawienia**. Przy zapisie na serwerze pozostaw włączoną opcję **Automatycznie wybierz folder kopii zapasowych**. Aby podać własną ścieżkę, wyłącz tę opcję. W polu **Katalog kopii** wskaż prywatny katalog z prawem zapisu poza WordPressem i publicznym katalogiem witryny.
3. W sekcji **Tabele bazy danych** zwykle wystarczy opcja **Z prefiksem WordPressa**. Opcja **Wszystkie tabele** obejmuje też tabele innych aplikacji w tej bazie. Import zastąpi również te tabele.
4. Chcesz otrzymywać powiadomienia? Sprawdź adres i zaznacz pole wyboru. Opcja **Wyślij e-mail testowy** sprawdza wysyłkę bez zapisywania zmian.
5. Kliknij **Zapisz ustawienia**.

## Zapisz ZIP na komputerze

**Easy Backup → Kopie zapasowe → Zapisz ZIP na komputerze**. Zostaw tę kartę otwartą. Z edycją witryny poczekaj na zakończenie tworzenia kopii. Przechowuj niezaszyfrowany plik ZIP w bezpiecznym miejscu.

Użyj HTTPS i aktualnej przeglądarki. Bez bezpośredniego dostępu do plików przeglądarka może przechować w pamięci do 256 MiB. Przy większych kopiach użyj przeglądarki z bezpośrednim dostępem lub zapisz ZIP na serwerze.

## ZIP na serwerze

1. Otwórz **Easy Backup → Kopie zapasowe**. Sprawdź zakres w sekcji **Utwórz kopię witryny**.
2. Kliknij **Utwórz kopię**. Nie zamykaj karty ani nie zmieniaj witryny do zakończenia operacji.
3. Kliknij **Pobierz kopię**. Później wybierz **Ostatnia kopia → Pobierz ZIP**.
4. Przechowuj kopię w bezpiecznym miejscu poza serwerem. Archiwum może zawierać dane logowania i dane osobowe.

**Przerwano połączenie?** Otwórz ponownie Easy Backup i kliknij **Wznów**. Po przerwaniu zapisu może być konieczne rozpoczęcie od nowa.

Opcja **Anuluj** odrzuca niedokończoną kopię. **Usuń** usuwa gotowe archiwum z serwera. Pobrane kopie pozostają bez zmian.

## Zawartość archiwum ZIP

- `site/` zawiera zwykłe pliki i wszystkie katalogi w `ABSPATH`, także puste.
- `database.sql.gz` zawiera skompresowany eksport SQL wybranych tabel.
- `manifest.json` podaje adres witryny, datę, wersję WordPressa, zakres tabel i liczbę plików.
- `external-config/wp-config.php` trafia do archiwum, jeśli konfiguracja znajduje się poziom wyżej niż `ABSPATH`. Pozostałe pliki zewnętrzne są pomijane.

## Ręczne przywracanie witryny

**Najpierw przeprowadź próbę na osobnej instalacji.**

**Najpierw zabezpiecz pliki i bazę danych w miejscu docelowym, tworząc ich kopię.** Import używa `DROP TABLE IF EXISTS` i zastępuje tabele o tych samych nazwach. Nowsze dane mogą zostać bezpowrotnie utracone.

1. Rozpakuj ZIP. Sprawdź witrynę, datę i zakres w `manifest.json`.
2. Skopiuj zawartość `site/` do katalogu WordPressa. Jeśli `wp-config.php` był poziom wyżej, umieść tam `external-config/wp-config.php`.
3. Rozpakuj **wszystkie** strumienie gzip z `database.sql.gz`. W pustym katalogu roboczym wykonaj `gzip -dc database.sql.gz > database.sql`.
4. Sprawdź **docelową bazę danych**. Zaimportuj plik SQL za pomocą klienta MySQL lub MariaDB.
5. Sprawdź dane logowania i prefiks tabel w `wp-config.php` oraz adresy URL witryny. Przy zmianie domeny użyj narzędzia do wyszukiwania i zamiany obsługującego dane serializowane.
6. Zaloguj się i sprawdź strony, wpisy, obrazki oraz najważniejsze funkcje.

## Wymagania i ograniczenia

- Pojedyncza witryna z WordPressem 6.4 lub nowszym, 64-bitowy PHP od wersji 7.4 i zlib z `gzencode()`. Duże archiwa korzystają z ZIP64.
- **ZIP na serwerze** — Prywatny katalog z prawem zapisu. W systemie Unix musi obsługiwać uprawnienia `0700`. Sprawdź, czy aliasy serwera WWW nie udostępniają katalogu publicznie.
- Uprawnienia administratora (`manage_options`). WordPress dodatkowo zabezpiecza żądania za pomocą tokenów nonce. **Zapisz ZIP na komputerze** (`install_plugins`).
- Wersja bezpłatna tworzy pełne kopie ręcznie. Nie obsługuje harmonogramów, kopii przyrostowych, chmury ani sieci witryn.
- Dowiązania symboliczne i wybrane widoki bazy danych przerywają tworzenie kopii. Duże tabele, pola i katalogi mogą przekroczyć limity czasu lub pamięci.
- Po odinstalowaniu wtyczki katalog pozostaje na serwerze. Przed usunięciem zachowaj kopię poza serwerem.

## Informacje techniczne

**ZIP na serwerze** · **Miejsce.** Uwzględnij nieskompresowane pliki, eksport SQL w gzip, pliki tymczasowe i poprzednią kopię.

**ZIP na serwerze** · **Przebieg.** Kopia powstaje etapami bez użycia Bash, `mysqldump` ani cron. Pliki robocze pozostają w prywatnym katalogu. Eksport pomija identyfikator bieżącego zadania.

**Spójność.** Tabele są odczytywane kolejno. Nowe zamówienia mogą zmienić dane. W razie potrzeby wstrzymaj zapis i wykonaj dodatkową spójną kopię serwera. Sumy CRC w ZIP nie zastępują próby przywrócenia.

**E-mail.** Przyjęcie wiadomości przez `wp_mail()` nie gwarantuje dostarczenia. Sprawdź adres, spam i ustawienia SMTP.

## Pomoc

Pomoc tylko w języku angielskim i niemieckim.

Otwórz **Easy Backup → Pomoc** lub napisz na [hello@reslvd.com](mailto:hello@reslvd.com). Odpowiedzi znajdziesz w sekcji **Moje zgłoszenia**.

Formularz przesyła do RESLVD przez HTTPS adres witryny, pseudonimowy identyfikator konta i dane zgłoszenia. RESLVD weryfikuje żądanie za pośrednictwem witryny. Wersje wtyczki, WordPressa i PHP oraz stan zlib są opcjonalne. Tworzenie kopii nie wymaga połączenia z pomocą techniczną.

Kopie i dzienniki nie są dołączane. Nie wysyłaj haseł, dzienników ani prywatnych plików. [Pomoc i prywatność](https://reslvd.com/support/)

## Wesprzyj Easy Backup

**[Postaw mi kawę. A może dwie?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Dziękuję! ♥

## Licencja

GPL-2.0-or-later · [Treść licencji](../LICENSE.txt)

## Plugin Check zgłasza starą nazwę katalogu

Jeśli Plugin Check oczekuje `reslvd-manual-backup`, wybierz bieżącą instalację w sekcji **Narzędzia → Plugin Check**. Prawidłowa ścieżka to `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Wyłącz starą wersję i zainstaluj aktualne archiwum ZIP. Sprawdź instalację przed usunięciem starego katalogu wtyczki. **Zachowaj prywatny katalog kopii.**

Nazwa to **RESLVD Easy Backup**, a domena tłumaczeń to `reslvd-easy-backup`. Nazwę katalogu przydziela zespół WordPress.org. Zmiana nazwy pliku ZIP na nią nie wpływa.

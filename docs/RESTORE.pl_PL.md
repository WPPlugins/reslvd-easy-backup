# RESLVD Easy Backup – Tworzenie i przywracanie kopii zapasowych

Ręczne kopie zapasowe **pojedynczych instalacji WordPressa**. Nie potrzebujesz powłoki Bash, narzędzia `mysqldump`, zadań cron na serwerze, konta w zewnętrznej usłudze ani dostępu do chmury.

## Instalacja

[Zobacz, jak powstaje kopia zapasowa, i obejrzyj zrzuty ekranu](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. W WordPressie, otwórz **Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer** i wybierz `reslvd-easy-backup.2.0.1.zip`.
2. Włącz wtyczkę i wybierz **Easy Backup** u góry bocznego menu w panelu administracyjnym WordPressa.
3. Sprawdź proponowany katalog kopii zapasowych. Musi znajdować się **poza publicznym katalogiem głównym witryny**, a PHP musi mieć w nim prawo zapisu. Jeśli WordPress nie może go utworzyć automatycznie, podaj odpowiednią bezwzględną ścieżkę na serwerze i kliknij **Zapisz ustawienia**.
4. Wybierz, czy chcesz wyeksportować tylko tabele z prefiksem WordPressa, czy wszystkie tabele w bazie danych. Możesz zmienić adres e-mail do powiadomień. Domyślnie RESLVD Easy Backup używa adresu administratora WordPressa. Powiadomienia możesz wyłączyć w sekcji Ustawienia.
5. Kliknij **Utwórz kopię** i pozostaw otwartą kartę przeglądarki. Po zakończeniu tworzenia kopii pobierz plik ZIP. Jeśli połączenie zostanie przerwane, ponownie otwórz stronę i kliknij **Wznów**. Jeśli serwer wykryje przerwę w zapisie, niepełna kopia zostanie usunięta i trzeba będzie zacząć od nowa.

## Co zawiera kopia zapasowa?

- `site/`: Wszystkie regularne pliki i puste katalogi **wewnątrz `ABSPATH`** (katalogu instalacji WordPress).
- `database.sql.gz` zawiera zrzut SQL tabel z prefiksem WordPressa lub, jeśli wybierzesz tę opcję, wszystkich tabel bazowych w tej samej bazie danych.
- Plik `external-config/wp-config.php` jest dodawany do kopii, gdy plik konfiguracyjny WordPressa znajduje się o jeden poziom powyżej katalogu `ABSPATH`.
- `manifest.json`: Podstawowe dane metadane dotyczące kopii zapasowej, takie jak adres strony, czas utworzenia, wersja WordPress, zakres tabel i liczba plików.

**Ważne:** Regularne pliki strony są przechowywane bez dodatkowego kompresji, dzięki czemu plik archiwum może być zapisywany w krótkich, odnowialnych etapach. Eksport SQL jest kompresowany w formacie gzip i technicznie składa się z wielu standardowych członów gzip. Aby rozpakować eksport bazy danych, można użyć polecenia typu `gzip -dc database.sql.gz > database.sql` na systemie z narzędziem gzip. Pliki zewnętrzne strony poza `ABSPATH` (z wyjątkiem wykrytego zewnętrznego `wp-config.php`) nie są uwzględniane.

## Ręczne przywracanie

**Najpierw przetestuj przywracanie w środowisku testowym lub programistycznym.** Wersja 2.0.1 **nie ma** przycisku przywracania i nie została zweryfikowana w środowisku produkcyjnym.

1. Rozpakuj lokalnie archiwum ZIP i przeczytaj `manifest.json`. Sprawdź, czy archiwum dotyczy właściwej witryny i zawiera odpowiednie tabele.
2. Przed wprowadzeniem zmian utwórz dodatkową kopię zapasową witryny docelowej i jej bazy danych.
3. Skopiuj zawartość `site/` do właściwego katalogu instalacji WordPressa. Jeśli plik `wp-config.php` znajdował się o poziom wyżej, skopiuj `external-config/wp-config.php` z powrotem do pierwotnej lokalizacji. **Nie przenoś go automatycznie do publicznego katalogu głównego witryny.**
4. Całkowicie rozpakuj `database.sql.gz` programem obsługującym gzip. Za pomocą odpowiedniego klienta zaimportuj zrzut SQL do właściwej bazy MySQL lub MariaDB. Zrzut zawiera instrukcje `DROP TABLE IF EXISTS` i **zastępuje uwzględnione w nim tabele**. Import w działającej witrynie może nieodwracalnie nadpisać dane.
5. Sprawdź dane dostępowe do bazy danych, prefiks tabel i adresy URL. Przy zmianie domeny użyj narzędzia do wyszukiwania i zamiany, które obsługuje dane serializowane.

Baza danych WordPressa może się zmienić podczas wieloetapowego tworzenia kopii zapasowej. Eksport **nie jest spójną transakcyjnie migawką bazy danych**. Jeśli spójność transakcji ma kluczowe znaczenie, włącz tryb konserwacji lub wstrzymaj zapis i wykonaj dodatkową, spójną kopię zapasową serwera w zewnętrznej lokalizacji.

## Wymagania i ograniczenia

- WordPress 6.4+ i PHP 7.4+.
- Wymagane jest **PHP 64-bit**, ponieważ konieczne jest wsparcie ZIP64 dla większych kopii.
- Wymagana jest biblioteka PHP **zlib**, aby można było eksportować bazę danych w formacie gzip.
- Wymagana jest lokalna katalog, który jest **zewnętrzny względem publicznego katalogu serwera**, z dostatecznymi wolnymi miejscami na dysku. Właściwości plików i dostępność przez dodatkowe aliasy serwera zależą od środowiska hostingowego.
- **Bez dowiązań symbolicznych** – Po wykryciu dowiązania symbolicznego w katalogu instalacji proces zostaje przerwany, aby nie oznaczyć niepełnej kopii jako udanej.
- Eksport widoków bazy danych nie jest jeszcze obsługiwany. Jeśli wybierzesz zakres zawierający widok, zobaczysz komunikat o błędzie.
- Wielkie pola bazy danych, ogromne tabele, ograniczenia proxy, niskie pamięci PHP lub bardzo duże listy katalogów mogą nadal blokować zapis kopii, mimo że został zaprojektowany z użyciem fragmentów.
- Podczas zapisywania archiwum ZIP obliczane są sumy kontrolne CRC. Wtyczka **nie** sprawdza automatycznie, czy kopię można przywrócić.
- Brak automatycznych kopii zapasowych, przechowywania w chmurze, kopii częściowych, kopii wielokrotnych lub przywrócenia w jednym kliczku w wersji 2.0.1.
- Do tworzenia, pobierania i usuwania kopii zapasowych potrzebne są uprawnienia administratora (`manage_options`). Wtyczka korzysta także z tokenów nonce WordPressa.
- Po wyłączeniu lub odinstalowaniu wtyczki katalog kopii zapasowych pozostaje na serwerze. **Nie usuwaj kopii zapasowych, jeśli nie masz własnej kopii zewnętrznej.**

## Uwagi techniczne

- Wtyczka zapisuje pliki tymczasowe i stan zadania tylko w prywatnym katalogu kopii zapasowych. Nowa kopia jest dostępna dopiero po pomyślnym zapisaniu całego archiwum. Dopiero wtedy poprzednia kopia jest usuwana.
- Dane archiwum są zapisywane partiami. Po utracie połączenia można wznowić przerwane zadanie, jeśli jego stan na to pozwala. Gdy wtyczka wykryje nieukończony zapis, usuwa częściową kopię.
- Użycie dysku wynosi około rozmiaru niekompresowanych plików WordPress **plus** danych bazy SQL i danych tymczasowych archiwum. Ponieważ treści plików nie są kompresowane wewnątrz archiwum ZIP, powinno być dostateczna ilość wolnego miejsca.
- Powiadomienia o sukcesie i błędzie używają `wp_mail()`. Użyj przycisku **Wyślij e-mail testowy**, aby sprawdzić, czy WordPress akceptuje wiadomość. Pomyślny wynik nie gwarantuje dostarczenia do skrzynki odbiorcy; skonfiguruj zaufany transport SMTP i sprawdź filtry spamu, jeśli wiadomość nie została odbiorona.

## Pomoc prywatna

RESLVD udziela pomocy wyłącznie w języku angielskim i niemieckim.

Kopie zapasowe powstają lokalnie, bez połączenia z pomocą techniczną. Aby skontaktować się z RESLVD przez HTTPS, otwórz **Easy Backup → Pomoc**. Po wysłaniu formularza RESLVD otrzymuje adres URL witryny, pseudonimizowany identyfikator administratora i szczegóły zgłoszenia. Wtyczka nie załącza kopii zapasowych ani dzienników. Nigdy nie podawaj haseł ani innych poufnych informacji w zgłoszeniu.

Dane systemowe są opcjonalne. Otwórz **Moje zgłoszenia**, aby przeczytać odpowiedzi lub zadać kolejne pytanie. Możesz też napisać na adres [hello@reslvd.com](mailto:hello@reslvd.com). Więcej informacji znajdziesz w sekcji [Pomoc i prywatność](https://reslvd.com/support/).

## Wesprzyj Easy Backup

**[Postaw mi kawę. A może dwie?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Bardzo dziękuję ♥

## Licencja

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check i nazwa katalogu wtyczki

Jeśli Plugin Check oczekuje `reslvd-manual-backup`, a domena tekstowa to `reslvd-easy-backup`, upewnij się, że zaznaczyłeś nowy plugin w **Narzędzia → Plugin Check**, a nie wersję z przestarzałym kodem. Plugin powinien znajdować się w `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Deaktywuj stary plugin i zainstaluj nową wersję ZIP z **Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer**. Po potwierdzeniu, że nowa instalacja działa, usunąć katalog nieaktywnego starych wtyczek; nigdy nie usuwać katalogu prywatnego magazynu kopii zapasowych.

Podczas zgłaszania wtyczki do WordPress.org zespół weryfikujący musi przydzielić wnioskowany identyfikator odnośnika `reslvd-easy-backup`. Plik ZIP nie może zmienić odnośnika zarezerwowanego na WordPress.org. Nazwa wtyczki to nadal **RESLVD Easy Backup**, a jej domena tekstowa to `reslvd-easy-backup`.

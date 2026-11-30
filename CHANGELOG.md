# Changelog

## Version 7.4.0 (2026-11-30)
- Neu: Einstellung „Verbindungsoptionen → Hostnamen“ (`proxy_ignore`). Für die dort eingetragenen Hostnamen (kommagetrennt, z. B. `localhost,127.0.0.1`) ignoriert Search it beim Indexieren den in der `config.yml` gesetzten `socket_proxy` und ruft die Seiten direkt ab. Hilfreich bei lokaler Entwicklung hinter einem Pflicht-Proxy. Die Einstellung ist standardmäßig leer, ohne Eintrag ändert sich nichts. thx @KuehhornIT (#491)
- Verständlichere Meldung nach dem kompletten Neuaufbau, wenn einzelne Seiten nicht indexiert werden konnten (z. B. HTTP 404): Statt „Fehler bei der Indexierung“ weist die Meldung darauf hin, dass der Index bis auf diese Seiten aufgebaut wurde.

## Version 7.3.0 (2026-10-04)
- Performance: DB-Spalten werden in Transaktionen indexiert (Commit nach je 100 Zeilen) statt mit einem Commit pro Zeile.
- Performance: Der Such-Cache wird nur noch geleert, wenn er Einträge enthält. Das `TRUNCATE` der beiden Cache-Tabellen kostete bei InnoDB bei jedem Speichern eines Slices spürbar Zeit, auch bei leerem Cache.
- Performance: Beim Hochladen einer Datei in den Medienpool wird nur noch diese Datei als DB-Spalte indexiert, beim Löschen werden nur ihre Einträge entfernt. Bisher wurde in beiden Fällen die komplette Medientabelle neu indexiert.
- Neu: `SearchIt::unindexDeletedColumnRows($table)` entfernt Index-Einträge von Datensätzen, die es in der Tabelle nicht mehr gibt.

## Version 7.2.2 (2026-10-01)
- Fix: Bei aktivierter Indexierung der URL-Addon-URLs und großem Such-Cache dauerte seit 7.2.0 jede Änderung, nach der das URL-Addon URLs neu schreibt (z. B. Speichern einer YRewrite-Domain), extrem lange: `unindexURL()` und `unindexArticle()` löschten den Such-Cache pro Eintrag selektiv. Beide haben jetzt wie `indexArticle()` den Parameter `$clearCache`, die Aufrufer leeren den Cache einmal komplett.
- Performance: Cache-Tabelle `search_it_cacheindex_ids` – `cache_id` ist jetzt `int`, dazu Indizes auf `index_id` und `cache_id`. Die selektive Cache-Löschung dauerte bei großem Such-Cache mehrere Minuten pro Aufruf.

## Version 7.2.1 (2026-10-01)
- Fix: Kompletter Neuaufbau des Index schlug bei InnoDB-Tabellen fehl ("InnoDB presently supports one FULLTEXT index creation at a time"). Die FULLTEXT-Indizes der Schattentabelle werden jetzt einzeln angelegt.

## Version 7.2.0 (2026-09-30)
- Kompletter Neuaufbau des Index läuft in einer Schattentabelle: Die Suche bleibt währenddessen mit dem alten Index verfügbar, die FULLTEXT-Indizes werden erst nach dem Befüllen angelegt statt zeilenweise gepflegt. Bei einem Fehler bleibt der bisherige Index unverändert.
- Performance: Beim Löschen alter Index-Einträge wird der Index auf `fid` genutzt (Vergleich als String statt als Zahl)
- Performance: Keywords werden pro Artikel ohne Dubletten gespeichert, Stoppwort-/Blacklist-Prüfung und Phonetik-Berechnung beschleunigt
- Fix: Such-Cache wird nach Slice-Änderungen und Statuswechseln wieder geleert (`$clearCache` wurde in `indexArticle()` überschrieben)
- Fix: `unindexArticle()` und `unindexURL()` entfernen die betroffenen Einträge wieder aus dem Such-Cache
- Fix: Inkrementelle Indexierung von DB-Spalten blättert stabil nach Primärschlüssel
- Fix: Inkrementelle Indexierung startet erst, nachdem der alte Index gelöscht wurde

## Version 7.1.6 (2026-03-27)
- Fix: PlaintextConverter gibt HTML-Entities im Plaintext aus und fehlende Leerzeichen zwischen Block-Elementen thx @iriswerner (#480)

## Version 7.1.5 (2026-03-26)
- Fix: URL-Addon-Treffer werden bei Category-Tree-Suche nicht mehr ausgefiltert thx @iriswerner (#478)
- Fix: "Class rex_cronjob not found" wenn Cronjob-Addon nicht installiert und deprecated Klassenname referenziert wird thx @V-Simos (#476)

## Version 7.1.4 (2026-03-26)
- Replace class_alias() with deprecated class stubs thx @christophboecker (#463)

## Version 7.1.3 (2026-03-18)
- Fix: Cronjob-Migration in install.php prüft jetzt ob die Cronjob-Tabelle existiert und verwendet die korrekten Klassennamen
- Fix: Autocomplete-Dropdown wird direkt am Eingabefeld positioniert (relative statt absolute Positionierung am Body) thx @rotzek (#470)
- Fix: Native Browser-Autocomplete wird bei aktivem Suggest deaktiviert

## Version 7.1.2 (2026-03-14)
- Fix "Class rex_cronjob not found" wenn Cronjob-Addon nicht installiert ist — class_alias für Cronjob-Klassen wird jetzt nur noch registriert wenn das Cronjob-Addon verfügbar ist

## Version 7.1.1 (2026-03-12)
- Fix TypeError in PHP 8.4: `$urlAddOnTableName` nullable machen, da `UrlAddon::getTableName()` null zurückgibt wenn URL-Addon nicht installiert thx @godsdog (#466)
- Umstellung auf First Class Callable Syntax für Extension Points thx @christophboecker (#464)
- Dateinamen an Klassennamen angepasst thx @christophboecker (#462)

## Version 7.1.0 (2026-03-10)
- searchNotInCategories() und searchNotInCategoryTree() zum Ausschließen von Kategorien pro Suche thx @simonsinus @marcohanke (#299, #315)
- Konfigurierbares Logging für Artikel- und URL-Addon-Indexierung in den Einstellungen thx @bitshiftersgmbh @DanielWeitenauer (#415)
- Fix Deadlock bei gleichzeitiger Keyword-Indexierung thx @TobiasKrais (#328)
- Fix Auto-Increment Overflow in Keywords-Tabelle thx @bitshiftersgmbh (#441)
- Fix leerer highlightedtext wenn Regex-Highlighting nicht matcht thx @tbaddade (#292)

## Version 7.0.1 (2026-03-06)

### UI-Modernisierung
- Einstellungen in separate Tabs aufgeteilt: Indexierung, Suche, Ergebnis, Datenquellen, Blacklist, Autocomplete, Plaintext
- Autocomplete und Plaintext von eigenen Seiten unter Einstellungen verschoben
- Mehrspaltige Layouts für bessere Übersicht (Indexierung, Blacklist)
- Verzeichnisauswahl: Cascading-JS durch einfaches `<select multiple>` ersetzt
- Alte PNG-/GIF-Assets für Verzeichnisauswahl entfernt (~31 Dateien)

### Bugfixes
- Fehlende `use`-Statements in search_it.php: `rex_content_service`, `rex_dir`, `rex_socket_exception`, `rex_sql_exception` — Exceptions wurden im Namespace nicht korrekt gefangen
- `parse_url()`-Probleme mit Index-URL behoben (PHP 8.1+ gibt `false` bei leerem String zurück)
- `tempnam()`-Notice behoben: Cache-Verzeichnis wird jetzt vor Nutzung erstellt
- Cronjob-Migration: DB-Einträge mit alten Klassennamen (`rex_cronjob_reindex`, `rex_cronjob_clearcache`) werden bei Installation auf Namespace-Klassen aktualisiert
- "Spezial"-Box in Indexierung wird ausgeblendet wenn `dont_use_socket` aktiv ist

### Dokumentation
- `dont_use_socket`-Option in FAQ dokumentiert (für Umgebungen ohne HTTP-Loopback)

## Version 7.0.0 (2026-03-06)

### ⚠️ Breaking Changes
- PHP 8.1+ erforderlich (Union Types, Typed Properties)
- Alle Klassen haben jetzt Namespaces unter `FriendsOfRedaxo\SearchIt\*`
- Alte Klassennamen (`search_it`, `pdf2txt`, `search_it_stats`, etc.) funktionieren weiterhin als deprecated Aliase
- Globale Konstanten (`SEARCH_IT_ART_*`, `SEARCH_IT_FILE_*`, etc.) sind deprecated, stattdessen Klassen-Konstanten nutzen (`SearchIt::ART_EXCLUDED`, etc.)
- Globale Funktionen in `functions/` sind deprecated, stattdessen die entsprechenden Klassen-Methoden nutzen

### Neu
- **Namespaces**: Vollständige Namespace-Struktur `FriendsOfRedaxo\SearchIt\*`
- **Automatischer Keyword-Reindex**: Beim Neuaufbau des Index wird automatisch erkannt, ob der Keyword-Index zur aktuellen Ähnlichkeitssuche-Einstellung passt, und ggf. neu aufgebaut
- **CLAUDE.md**: KI-Kontext-Datei für AI-Coding-Assistenten (Claude Code, Cursor, etc.)
- Verbesserte Warnmeldung beim Ändern der Ähnlichkeitssuche-Einstellungen

### Architektur
- Monolith-Klasse aufgeteilt in spezialisierte Klassen
- `simple_html_dom.php` (1268 Zeilen) durch nativen PHP-Code ersetzt (`DOMDocument`/`DOMXPath`)
- `serialize()`/`unserialize()` durch `json_encode()`/`json_decode()` ersetzt (mit Fallback für Altdaten)

### Bugfixes
- **Kölner Phonetik wurde nie gespeichert**: `is_numeric()`-Prüfung schlug immer fehl, da Cologne Phonetic rein numerische Strings zurückgibt (Pre-existing Bug)
- **Ähnlichkeitssuche Bitmask**: `&&` (logisch) statt `&` (bitwise) — alle Phonetik-Modi waren immer aktiv wenn einer eingeschaltet war (Pre-existing Bug)
- Division-by-Zero in Stats-Chart bei `monthcount=0`
- Null-Safety für alle Config-Werte im Konstruktor

## Version 6.14.5 (2026-01-04)
- Fix searchInIds logic thx @thorol
- Delete all plugIns

## Version 6.14.4 (2025-11-11)
- Fix scanurl - remove hashes / fragments in url thx @ynamite

## Version 6.14.3 (2025-11-04)
- Fix index_url to use correct language thx @anveno @tbaddade
- Add js closure
- Index even with no domain entered in yrewrite

## Version 6.14.2 (2025-03-28)
- Fix plaintext function thx @olien

## Version 6.14.1 (2025-03-24)
- add missing simple_html_dom lib
- insert keywords in chunks in keyword table (deadlock prevention)
- Fix backend config Forms for plaintext and stats
- Fix some warnings in former plaintext plugin

## Version 6.13.2 (2025-02-20)
- sort autosuggest results by like if similarity search is used #257 thx @xong
- search highlghter can now use different tag thx @alexwenz
- stats Plugin is deprecated, use the new subpage instead
- Fix default settings for former plugins

## Version 6.12.2 (2025-01-14)
- remove/replace utf8_encode() in statistik PlugIn for PHP 8.2
- cronjob to clear search cache

## Version 6.11.2 (2024-07-29)
- autocomplete Plugin is deprecated, use the new subpage instead
- added autocomplete as function without jquery on subpage 
- documentation plugin removed, turned into subpages thx @alexplusde
- Fix Link to SysLog in Backend thx @godsdog

## Version 6.10.1 (2023-12-18)

- keypress event replaced by keyup
- Change in respect to accessdenied AddOn

## Version 6.9.10 (2023-10-21)

- Security Fix: escape Suchbegriffe

## Version 6.9.9 (2023-09-23)

- Fix indexing wenn hinter Proxy ;-)
- Code Style (CS)

## Version 6.9.8 (2023-04-06)

- Fix incorrect new scanurl in redirect
- Fix Warnings wenn Config noch nicht gespeichert

## Version 6.9.7 (2023-03-02)

- Fixes in indexFile und pdf2txt Klasse

## Version 6.9.6 (2023-03-02)

- Fixes for PHP 8.1
- IndexColumn() indexiert jetzt wirklich nur einen Datensatz, wenn id gesetzt
  #364 thx @tbaddade
- neuen EP hinzugefügt YFORM_SAVED
- Verbesserung Meldung bei schrittweiser Spalten-Indexierung #362 thx @tbaddade
- return types fixed for PHP 7 thx @michael-kreatif
- Fehler in scanurl, wenn kein yrewrite verwendet wird thx Wolfgang Günther
- Eingabefehler bei Limit im BE verhindern #352 thx @staabm
- Verbesserung Cache löschen @tyrant88

## Version 6.9.5 (2022-09-12)

- SQL-Queries besser escapen thx @gharlan
- Optimierung, fixes #346 @tbaddade

## Version 6.9.4 (2022-08-17)

- Fixes for PHP 8.1 thx @skerbis

## Version 6.9.3 (2022-08-16)

- Fix autoreindex on yform change for PHP 8.1 (#337) thx @gharlan

## Version 6.9.2 (2022-08-16)

- Fix stats PlugIn for PHP 8.1

## Version 6.9.1 (2022-07-11)

- remove/replace utf8_encode() for PHP 8.2 #341 @staabm
- Change table fields used in an index to varchar(191) for utf8mb4 thx
  @fietstouring
- Fix changelog headline structure thx @rolandsee
- Fix get clang or clang_id column from yform table in index table #332 thx
  @rolandsee
- Fix documentation plugin when no translation is provided for selected backend
  language thx @isospin

## Version 6.9.0 (2021-12-18)

- NEU: host & port kann für den Indexierungsvorgang angegeben werden
- NEU ab REDAXO 5.13: Die Verifizierung des SSL-Zertifikat kann abgeschaltet
  werden (für lokale Entwicklung & selbst-ausgestellte Zertifikate)

## Version 6.8.1 (2021-11-16)

- Fix für REDAXO 5.13

## Version 6.8.0 (2021-11-15)

- console command search_it:reindex
- dark mode thx @schuer
- diverse Fixes, Warnungen, Verbesserungen @aeberhard, @TobiasKrais, @skerbis,
  @marcohanke

## Version 6.7.3 (2020-10-13)

- update.php now includes install.php @skerbis
- Add index on column "hash" in table rex_tmp_search_it_cache @xong
- Fix syslog error messages
- avoid cascading indexing (#291), Performanceupdate für URL Addon URLs (#277),
  autoupdate urls from url addon 2.x (#289) thx @TobiasKrais
- Escape term output to redeem xss-vulnerability (#290) thx @DanielWeitenauer
- change member variables $tablePrefix and $tempTablePrefix as static functions
  thx @elricco, @xong
- markdown fixes thx @alexplus, @danspringer

## Version 6.7.2 (2020-05-05)

- Fix stats plugin 2

## Version 6.7.1 (2020-05-02)

- Fix stats plugin - kein tmp Präfix nutzen #279

## Version 6.7.0 (2020-04-26)

- URLs aus dem URL Addon (>= 2.0) können indexiert werden. @TobiasKrais
- showTables is deprecated --> getTablesAndViews
- Die Tabellen sind nicht automatisch im Backup enthalten (mit "tmp_"-Präfix
  versehen) thx @alexplus
- bei schrittweiser Indexierung sind die Artikel in der Ausgabe verlinkt
  @alexplusde
- minimale PHP Version ergänzt @staabm
- install.sql -> install.php
- wird eine Tabelle oder Spalte gelöscht, die in "zusätzliche Datenquelle"
  angegeben ist und neuindexiert -> woops #222 thx @alexplusde
- autocomplete: keine Voreinstellung für 'similarwordsmode' erzeugte Fehler #219
  thx @danielellm
- u.U. nichts indexiert, wenn REX_ARTICLE[] mehrfach verwendet wurde #138 thx
  @IngoWinter
- In Blacklist sind auch offline Kategorien auswählbar #215 thx @skerbis

## Version 6.6.6 (2019-08-14)

- Verbesserte, übersetzte Fehlermeldungen, korrekte Verwendung des jeweiligen
  Protokolls bei Weiterleitungen
- FIX: DB Suchindex unvollständig bei schrittweiser Indexierung #208 thx @dtpop
- Fix EP CAT_STATUS deindexiert nicht Kategorie-Startartikel #202 thx @alexwenz
- Fixed "non-numeric value encountered" warning #198 thx @staabm

## Version 6.6.5 (2019-03-04)

- Fix schrittweise Indexierung
- Fix Testsuche #192 @Pixeldaniel

## Version 6.6.4 (2019-02-25)

- Reindexierung überarbeitet, zusätzlicher EP "MEDIA_DELETED"
- highlighter fix #186 thx @alexwenz
- rex_escape statt htmlspecialchars
- Versuch fix PHP 7.3 @rolandsee
- pdf2txt fix for PHP 7.2 @olien
- fix verschachtelte search it tags
- Doku @thielpeter, @alexplusde

## Version 6.6.3 (2018-06-25)

- Fehler in Fehlermeldung bzgl Socketfehler
- Versionsnummer Autocomplete Plugin

## Version 6.6.2 (2018-01-17)

- Bugfix css Datei

## Version 6.6.1 (2018-01-17)

- Aufruf von pdftotext geändert, damit er auf mehr Servern funktioniert thx
  @helpy
- Autocomplete als neues Plugin thx! ! ! @rkemmere ! ! !
- Fehler SEARCH_IT_ART_IDNOTFOUND wurde gar nicht mehr ausgegeben
- Eine eigene Meldung für 404 und Endlos-Redirect
- Code für Meldungen verbessert / bei den Fehlern wurde nicht die Sparache
  angezeigt

## Version 6.5.2 (2018-01-08)

- Einige Meldungen im Backend enthielten nach Update auf REX 5.5 HTML Code ( thx
  helpy (Forum), #142 )

## Version 6.5.1 (2018-01-05)

- Schutz des Passwortfeldes im Backend (thx @tbaddade)
- Überarbeitung/Übersetzungen der Meldungen bei schrittweiser Indexierung (
  #137 )

## Version 6.5.0 (2017-09-24)

- Eingabe eines Basic Auth Login ermöglicht Indexierung trotz '.htaccess'-Schutz
  #100 ( thx @Hirbod )
- Verbesserte Fehlermeldungen beim Indexieren per Backend

## Version 6.4.2 (2017-09-24)

- Error: string als array thx @tbaddade
- Verbesserung an der Doku
- DB-Spalten werden alphabetisch sortiert, nur noch eine Spalte @tbaddade
- beim Erstellen des Standard-Plaintext werden HTML Entities decodiert, damit
  kein ; eine Trennung erzeugt
  (Haupsächlich wegen &shy; vom Hypenator-PlugIn, #130, thx @greatif )
- Test erzeugt keine Änderung bei Statistik und der Test wird auch nicht
  gecached #122 ( thx @greatif )

## Version 6.4.1 (2017-09-18)

- drei Beispielmodule waren anfällig für XSS
- im ersten Fall (Suchergebnisse als Paragraph darstellen) ist das Problem mit
  den diakritsichen Zeichen #106 gelöst

## Version 6.4.0 (2017-09-11)

- Test-Funktion im Backend @alexplusde

## Version 6.3.1 (2017-09-08)

- Spalten Checkboxen nur noch in 2 Spalten #115 ( @tbaddade )
- css und js werden nur noch auf den eigenen Backendseiten geladen #118 (
  @olien )
- extension point "YFORM_DATA_DELETED" wurde nicht beachtet
- search_highlighter lieferte den < body> Tag nicht mit zurück #113 ( thx
  frood )
- doppelte slashes in scanurl entfernt #111 ( thx Gerry, @skerbis )
- yrewrite support added #105 (thx @palber )

## Version 6.3.0 (2017-03-23)

- Indexmodi alle entfernt. Es wird nur noch Frontend indexiert.
- die Tags werden nur noch bei der Indexierung eingefügt

## Version 6.2.0 (2017-03-22)

- PlugIn Permissions @DanielWeitenauer
- Fehlermeldung im SystemLog, wenn HTTP-GET Indexierung scheitert.
- Plaintext PlugIn: Änderung der Einstellungen muss Meldung zum Suchindex
  erneuern bringen #86
- "Frontend mode" entfernt #93 @Web-Work24 , @skerbis , @others
- Leerzeilen aus dem Standard-Plaintext entfernt
- Schrittweise Indexierung indexiert jetzt auch Medienpool Dateien #92 @skerbis
- Notices entfernt beim Speichern von geänderten Einstellungen
- Einstellung "Output Filter anwenden" entfernt ( wird jetzt immer angewendet )
- Darstellung der Einstellungen für Datei-Indexierung verbessert

## Version 6.1.5 (2017-02-17)

- Extensionpoint "SLICE_SHOW" ist wirklich nicht mehr nötig --> entfernt, thx
  @darwin26
- issue #77 Der Search-Highlighter zeichnet auch im <title> Tag aus,
  thx@DanielWeitenauer
- issue #76 Maximale Trefferanzahl prüfen, thx @DanielWeitenauer
- Fixes am "frontend mode" @skerbis

## Version 6.1.4 (2017-01-10)

- PHP 7.1 Anpassung dont [] a ""

## Version 6.1.3 (2016-12-27)

- Ähnlichkeitssuche bei konjunktiver Suche (AND) jetzt korrekt implementiert
- Hinweis dass der Suchindex erneuert werden muss, wenn Ähnlichkeitssuche
  eingeschaltet wird

## Version 6.1.2 (2016-11-21)

- beim Löschen von Tabellen wird jetzt `TRUNCATE` benutzt, damit die
  autoincrementwerte zurückgesetzt werden @Flo
- update.php löscht die alten Plugins "search_highlighter" und "reindex" aus den
  5er Versionen

## Version 6.1.1 (2016-11-17)

- neue Funktion `searchInCategoryTree`, die die Suche auf alle Unterkategorien
  einer Kategorie beschränkt ( nützlich bei multi-domain sites ) Auf Anregung
  von @alex_wenz, thx
- Bezeichnungen im Backend geändert (hoffentlich verbessert)

## Version 6.1.0 (2016-11-16)

- neuer alter "Frontend mode" als Fix für #66
- "indiziern" -> "indexieren"
- PHP Zugriffslevel gesetzt private/public/protected
- **ACHTUNG**: Funktion `doSearchArticles()` deprecated, wird in nächster
  Version entfernt, bitte `setSearchAllArticlesAnyway()` nutzen
- Funktion `excludeArticle()` umbenannt in `unindexArticle()`
- Backend-Message "Suchindex muss erneuert werden" wird jetzt auch bei
  geänderten Werten angezeigt, die ein array sind.
- diverse ungenutze Variablen entfernt (indexUnknownFileExtensions,
  indexMissingFileExtensions)

## Version 6.0.1 (2016-11-05)

- Fehler beim Indexieren per HTTP und Verwendung von YRewrite behoben
- statt `file_get_contents` wird jetzt `rex_socket` verwendet

## Version 6.0.0 (2016-10-21)

- Fehler beim Indexieren von PDFs behoben, Einstellungen umgestellt

## Version 6.0.0-rc1 (2016-10-10)

- Re-indizierung jetzt per cronjob möglich

## Version 5.9.1 (2016-09-24)

- Methode cologne_phon() durch soundex_ger() ersetzt (wegen Lizenz, jetzt BSD)

## Version 5.9.0 (2016-09-24)

- Plugin Search Highlighter und Reindex in das AddOn eingebaut

## Version 5.8.2 (2016-09-18)

- Viele Bugs beseitigt
- Verbesserte Doku (wie yform-docs)

## Version 5.8.1 (2016-09-02)

- Dokumentation als plugin

## Version 5.8.0 (2016-09-01)

- Frontend-Mode ausgebaut

## Version 5.7.9 (2016-08-31)

- Portierung auf R5
- Umbenennung von **"RexSearch"** in **"Search it"**
- die sql->escape Methode umgibt das Ergebnis mit single Quotes, was alle SQL
  Abfragen fehlerhaft machte.
- "Frontend-Mode" und "outputfilter anwenden" ging so nicht - rex::setProperty('
  redaxo')
  haben dann aber geholfen.
- Beim indexieren per HTTP musste ich "rex_url::init(new
  rex_path_default_provider('/', 'redaxo', true))" verwenden
- PDF2TXT funzt nicht
- in "function indexArticle" musste die neue clang-Objektstruktur beachtet
  werden
- den re-index-Link im Backend beim Artikelmenu kann man so nicht mehr setzen,
  weil der EXTENSIONPOINT so nicht mehr existiert

## Version 0.7.9 (2011)

- Speicherung von indexierten Spalten bei der Indexierung von Artikeln
- Verbesserung der getHighlightedText-Methode: Textpassagen kommen nicht mehr
  doppelt vor

## Version 0.7.8 (2011-06-29)

- Plaintext-Plugin um die Möglichkeit erweitert, mit Textile zu parsen

## Version 0.7.7 (2011-06-08)

- Bug bei der automatischen Indexierung behoben

## Version 0.7.6 (2011-06-01)

- Methode cologne_phone() von Fehlern behoben (z. B. ungültige
  Arrayindexzugriffe)
- XSS-Bug im Stats-Plugin beheben
- Löschen des Suchindex bei der schrittweisen Indexierung erst nach dem OK-Klick
- Meldung, wenn bei der schrittweisen Indexierung keine Datensätze indexiert
  werden können/müssen (http://www.redaxo.org/de/forum/post92638.html#p92638)
- jedes Vorkommen der Konstante SEARCH_IT_FILE_XPDFERR_PDFPERM zu
  SEARCH_IT_FILE_XPDFERR_PERM geändert

## Version 0.7.5 (2011-03-30)

- Fehler bei der Indexierung und Suche innerhalb von Datenbankspalten
  behoben
- Sprachabhängigkeit bei der Ähnlichkeitssuche berücksichtigt
- Indexierung der Keywords verbessert
- Plugin "Search Highlighter"

## Version 0.7.4 (2010-12-05)

- Nach jeder automatischen (Neu-)Indexierung wird nun der Suchcache
  gelöscht

## Version 0.7.3 (2010-11-26)

- Fremd-ID (fid) in der Suchindextabelle für Werte aus der Artikel-
  tabelle ist wieder die Artikel-ID
  -> Bug bei der Gruppierung von Suchergebnissen behoben

## Version 0.7.2 (2010-11-12)

- Bug bei Indexierung von Medienpooldateien behoben (Kategorie-ID wurde
  nicht übergeben)
- JS-Nachfrage, ob schrittweise Indexierung wirklich gestartet werden
  soll, verbessert
- Neue Methode RexSearch::searchInFileCategories($_ids):
  Übergabe von Medienpoolkategorie-IDs, in denen gesucht werden soll
- Neue Methode RexSearch::setWhere($_where):
  zusätzliche WHERE-Bedingungen für die SQL-Suchabfrage
- Bug bei der Auflistung der Verzeichnisse auf der Einstellungsseite
  behoben

## Version 0.7.1 (2010-10-20)

- Neue Methode: RexSearch::getMinFID()
- Bug bei Ermittlung der minimalen FID behoben

## Version 0.7 (2010-10-06)

- Name des AddOns in RexSearch geändert
- Ausgabe der schrittweisen Indexierung bei mehrsprachigen REDAXO-
  installationen verbessert

## Version 0.6.1 (2010-10-04)

- Datenbankfeld "values" hinzugfügt,
  indexierte Spalten einer Datenbanktabelle werden in dieses Feld
  ein getragen und stehen bei der Ausgabe der Suchergebnisse zur
  Verfügung
- automatische Indexierung optimiert (rexsearch_handle_extensionpoint)

## Version 0.6 (2010-09-16)

- Datenbankfeld "fid" vom Typ INT zum Typ VARCHAR(255) geändert
- DEFAULT CHARSET der DB-Tabellen in "utf8" geändert
- Funktionen json_encode und json_decode für PHP < 5.2 hinzugefügt
- Bei der Datenbankspalten-Indexierung wird das ID-Feld
  automatisch ermittelt und und der Wert in die DB-Spalte "fid"
  eingetragen
- Unterstützung für Clustered Primary Keys für das Feld fid
  hinzugefügt, bei zusammengesetzten Primary Keys werden diese
  JSON-kodiert abgespeichert
- Es können nicht mehr nur Text-, Char- und Varchar-Spalten,
  sondern DB-Spalten jeden Typs indexiert werden
- Update-Möglichkeit von RexSearch 0.5.4 auf 0.6 durch reinstallieren
  (ohne Datenverlust)
- JS-Nachfrage, ob schrittweise Indexierung wirklich gestartet werden
  soll, hinzugefügt

## Version 0.5.4 (2010-09-14)

- Möglichkeit, bei der Indexierung von Artikelinhalten
  den Extension Point "OUTPUT_FILTER" aufzurufen, implementiert
  (http://forum.redaxo.de/sutra84454.html#84454)

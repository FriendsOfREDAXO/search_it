# Tipps und Tricks

## Mehrsprachigkeit

Search it sucht per Standard in allen Sprachen. Um sprachabhängige Suchen zu
erlauben, muss der `SearchIt`-Klasse die Sprach-ID der Sprache, in der gesucht
werden soll, übergeben werden.

**Such-Formular**

```html
<input type="hidden" name="clang" value="REX_CLANG_ID" />
```

**Suchergebnis-Ausgabe**

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt(REX_CLANG_ID);
```

## Filtern und Sortieren von Suchergebnissen

Das Sortieren von Suchergebnissen ist derzeit noch nicht möglich. Ein passender
PR auf GitHub ist jedoch willkommen! Allerdings lassen sich mit ein paar Kniffen
dennoch bestimmte Inhalte und Daten von der Indexierung ausschließen.

### In bestimmten Kategorien suchen

Der `search_it`-Klasse kann mitgeteilt werden, auf welche Kategorien und Artikel
die Ausgabe der Suchergebnisse beschränkt wird. Diese Artikel und Kategorien
müssen zuvor indexiert worden sein.

**Nur in festgelegten Kategorien suchen**

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt();
$search_it->searchInCategories([5, 6, 13]);
$result = $search_it->search(rex_request('search', 'string'));
```

**Ab einer festgelegten Kategorie rekursiv suchen**

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt();
$search_it->searchInCategoryTree(5); // 5 = ID der Kategorie, sucht rekursiv
$result = $search_it->search(rex_request('search', 'string'));
```

### Bestimmte Kategorien von der Suche ausschließen

Manchmal sollen bestimmte Kategorien nicht in den Suchergebnissen auftauchen, ohne sie komplett vom Index auszuschließen. Die Artikel bleiben indexiert, werden aber bei dieser Suche nicht geliefert.

**Bestimmte Kategorien ausschließen**

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt();
$search_it->searchNotInCategories([5, 12]); // schließt die Kategorien 5 und 12 aus
$result = $search_it->search(rex_request('search', 'string'));
```

**Kategorie inkl. Unterkategorien ausschließen**

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt();
$search_it->searchNotInCategoryTree(5); // schließt Kategorie 5 und alle Unterkategorien aus
$result = $search_it->search(rex_request('search', 'string'));
```

### Multidomains mit YRewrite, Suche auf Domain eingrenzen

> Wie funktioniert Search it in Kombination mit YRewrite mit verschiedenen
> Domains?

Mit YRewrite können verschiedene Domains in einem System vereint werden. Search
it sucht per Standard in allen Domains. Um die Suche auf eine bestimmte Domain
zu begrenzen kann im Ausgabemodul die Funktion `searchInCategoryTree()`
verwendet werden. Das ganze sieht dann so aus:

```php
use FriendsOfRedaxo\SearchIt\SearchIt;

$search_it = new SearchIt();
$search_it->searchInCategoryTree(rex_yrewrite::getCurrentDomain()->getMountId());
$result = $search_it->search($suchbegriff);
```

### Datensätze in Datenbanktabellen filtern

In `Search it` ist es derzeit nicht möglich, eigene Filter-Parameter zu
definieren.

Es ist jedoch möglich, bereits in der MySQL-Tabelle eine `VIEW` zu erstellen,
die nur die gewünschten Datensätze enthält. Diese `VIEW` kann dann
von `Search it` in den Einstellungen unter `Zusätzliche Datenquellen` als
Tabelle indexiert werden.

Mögliche Szenarien für eine solche View sind:

* Nur Dateien aus dem Medienpool auflisten, die die Meta-Info `öffentlich`
  enthalten
* Nur Produkte aus einer Produkt-Tabelle, die den status "online" haben
* Suche in mehreren Datenbanktabellen, die über Relationen mit einander
  verbunden sind.

> **Tipp:** Mit dem REDAXO-AddOn `Adminer` lassen sich die nachfolgenden
> Schritte direkt aus dem REDAXO-Backend erledigen, ohne sich in `PHPMyAdmin` oder
> ein anderes DBMS einzuloggen.

#### 1. SQL-Abfrage formulieren

Zunächst formulieren wir eine `SELECT`-Abfrage, die nur die gewünschten
Datensätze einer Datenbanktabelle übrig lässt. In diesem Beispiel sollen nur
Excel-Dateien aus dem Medienpool gefunden werden.

```sql
SELECT id, filetype, filename, title
FROM rex_media
WHERE filetype = "application/vnd.ms-excel"
```

Das Ergebnis dieser Tabelle könnte bspw. so aussehen:

```text
id  filetype                  filename            title
43  application/vnd.ms-excel	auflistung.xls	    Auflistung aller Aufgaben
44  application/vnd.ms-excel	bestellung.xls      Bestellformular
```

#### 2. VIEW erstellen

Aus der SELECT-Abfrage wird eine `VIEW` erstellt. Die `VIEW` ist eine
Ergebnistabelle und mit den Datensätzen der Original-Tabellen verknüpft. Eine
Änderung in der Original-Tabelle wird sofort in der `VIEW` abgebildet.

Aus dem o.g. Beispiel wird nun in der Datenbank eine `VIEW`
namens `rex_media_excel_view` erstellt.

```sql
CREATE VIEW rex_media_excel_view AS
SELECT id, filetype, filename, title
FROM rex_media
WHERE filetype = "application/vnd.ms-excel"
```

Die `VIEW` `rex_media_excel_view` ist jetzt permanent eingerichtet und
zugriffsbereit für `Search it`

#### 3. Search it konfigurieren

In den `Search it`-Einstellungen des REDAXO-Backends
unter `Zusätzliche Datenquellen` kann jetzt `rex_media_excel_view` als
Datenquelle angegeben werden. Anschließend muss der Index erneuert werden und
ggf. das Suchausgabe-Modul an die Datenbanktabelle angepasst werden, siehe:

* [Aufbau der Suchergebnisse](search_it-result.md)
* [Erweiterte Suche](module-enhanced.md)

### Module, Blöcke, Artikel oder bestimmte Abschnitte filtern

Die Plaintext-Funktion hat die Möglichkeit, anhand bestimmter Selektoren Inhalte
auszuschließen. So werden bspw. `<header>` oder `<footer>` nicht indexiert. Mit
diesem Trick können auch ganze Module von der Suche ausschließen.

```html
<section class="donotsearch">REX_VALUE[1]</section>
```

**Beispiel Plaintext-Selektor:** `section.donotsearch`

Auf dieselbe Weise lassen sich auch Artikel oder Kategorien von der Indexierung
ausschließen, indem eine passende Klasse dem `<body>`-Tag zugewiesen wird.

## Suchergebnisse hervorheben

Search it kann nicht nur Suchergebnisse innerhalb der Suchergebnis-Liste
hervorheben, sondern auch in den betroffnen Artikeln. Dazu muss
der `Search Highlighter` in den Einstellungen aktiviert sein.

Damit die Suche den Suchbegriff an die aufgerufene Seite übergibt, muss der Link
in der Suchergebnis-Liste angepasst werden.

```php
if($hit['type'] == 'article') {
    $article = rex_article::get($hit['fid']);
    $url = rex_getUrl(
        $hit['fid'],
        $hit['clang'],
        array('search_highlighter' => rex_request('search', 'string'))
    )
    echo '<a href="'.$url.'" title="'.$article->getName().'">'.$article->getName().'</a>';
}
```

Dadruch wird der Parameter search_highlighter an die Seite übergeben und kann
dort ausgelesen werden.

## Indexierung ohne HTTP-Verbindung (dont_use_socket)

In manchen Hosting-Umgebungen kann der Server sich selbst nicht per HTTP erreichen (z.B. hinter einem Reverse Proxy, in Docker-Containern oder bei speziellen Firewall-Konfigurationen). In diesen Fällen schlägt die Indexierung fehl, da Search it normalerweise Artikel per HTTP abruft.

Für solche Umgebungen kann die Indexierung auf einen direkten PHP-Modus umgestellt werden, der ohne HTTP-Verbindung arbeitet:

```php
rex_config::set('search_it', 'dont_use_socket', true);
```

Zum Deaktivieren:

```php
rex_config::remove('search_it', 'dont_use_socket');
```

Wenn `dont_use_socket` aktiv ist, haben die Einstellungen für HTTP Auth und Index-URL keine Wirkung.

`dont_use_socket` gilt nur für Artikel. URLs aus dem URL-Addon werden immer per HTTP abgerufen.

## Indexierung hinter einem Proxy (socket_proxy)

Ist in der `config.yml` ein `socket_proxy` gesetzt, gehen auch die Abrufe der eigenen Seiten über den Proxy. Erreicht der Proxy den eigenen Host nicht (z.B. `localhost` in der lokalen Entwicklung), trägt man den Hostnamen in den Einstellungen unter „Verbindungsoptionen“ im Feld „Hostnamen“ ein, z.B. `localhost,127.0.0.1`. Diese Hosts ruft Search it dann direkt ab, alle anderen Verbindungen von REDAXO (Installer usw.) laufen weiter über den Proxy.

# Café zum Feldblick – Startseite mit visuellem Block-Editor

Diese Variante erweitert das bestehende PHP-Theme. Die Startseite lässt sich im
Backend mit ihrem Design anzeigen; ausgewählte Texte und Bilder sind direkt
bearbeitbar. Die eigentlichen Speisekarteneinträge und Beitragskarten werden
weiterhin mit dem vorhandenen PHP-Code ausgegeben.

Diese Anleitung beschreibt den späteren Rollout auf die Live-Website. Sie führt
selbst keine Übertragung aus. Stand: 18. Oktober 2026.

Auch **Impressum und Datenschutz** sind jetzt als Block-Inhalte vorgesehen.
Die zusätzliche Einrichtung auf Live steht unter
[Impressum und Datenschutz umstellen](#9-impressum-und-datenschutz-umstellen).

Im visuellen Block-Editor von Startseite, Über uns, Impressum und Datenschutz ist die
zusätzliche WordPress-Titelzeile ausgeblendet. Die gestalteten Überschriften im
Seiteninhalt bleiben bearbeitbar. Der interne Seitentitel bleibt für die
Seitenverwaltung erhalten und lässt sich bei Bedarf unter **Seiten → Alle Seiten
→ Schnellbearbeitung → Titel** ändern. Dafür ist keine Backend-Einstellung nötig;
die Änderung wird mit `inc/home-editor.php` ausgerollt. Danach den Editor neu laden.

Das Startseiten-Video läuft auch in der Editoransicht stumm in Schleife und bleibt
beim Scrollen mit `position: fixed` im Hintergrund. Dafür werden die vorhandene
Datei `assets/hls_multi/muted.mp4`, `inc/home-editor.php` und beide Dateien
`assets/home-editor.js` / `assets/home-editor.css` benötigt. Bei aktivierter
Systemeinstellung für reduzierte Bewegung pausiert die Editor-Wiedergabe.
Im WP-Admin ist dafür keine zusätzliche Einstellung nötig.

Die Startseiten-Editoransicht endet direkt nach dem Footer; der zusätzliche
WordPress-Leerraum am Dokumentende wird über `assets/home-editor.css` entfernt.

## Was im Editor bearbeitet werden kann

| Bereich auf der Startseite | Pflege |
| --- | --- |
| Begrüßung, Vorstellung und Logo | Direkt im Block-Editor |
| Drei Bildstreifen | Bilder im Block-Editor ersetzen |
| Aktuelles: Überschrift und Einleitung | Direkt im Block-Editor |
| Speisekarte: Vorzeile, Überschrift und Einleitung | Direkt im Block-Editor |
| Kontakt: Überschrift und Einleitung | Direkt im Block-Editor |
| Eigentliche Gerichte, Preise und Speisekartenauszug | Weiterhin über die vorhandenen Pods-Einträge |
| Beitragskarten und ihre Vorschau | Weiterhin über Beiträge, Beitragsbilder und Auszüge |
| Öffnungszeiten | Weiterhin über den vorhandenen Pods-Bereich |
| Video, Navigation, Footer und Kontaktbutton | Bestehende Theme-Ausgabe; gesperrte Vorschau im Editor |

Die folgenden Hauptschritte betreffen die **Startseite**. Die Unterseiten
„Speisekarte“ und „Aktuelles“ werden nicht umgestellt. Die zusätzliche Umstellung
von **Impressum und Datenschutz** steht in Abschnitt 9. Der **Beitragseditor**
erhält die Darstellung des Beitragstemplates; siehe Abschnitt 10.
Die **Über-uns-Seite** wird wie in Abschnitt 11 beschrieben eingerichtet.
Ein neues Block-Theme oder ein zusätzliches Import-Plugin wird nicht benötigt.

## 1. Vor dem Rollout

1. Auf der Live-Website als **Administrator** anmelden.
2. Eine vollständige Sicherung von **Datenbank und Dateien** anlegen und die
   Sicherungsdateien herunterladen. Bei vorhandenem UpdraftPlus geht das unter
   **Einstellungen → UpdraftPlus Backups → Jetzt sichern**. Andernfalls das
   vorhandene Backup-Verfahren des Hosters verwenden.
3. Unter **Einstellungen → Lesen** die bisherigen Startseiten- und
   Beitragsseiteneinstellungen notieren oder einen Screenshot erstellen.
4. Unter **Design → Themes** prüfen, welches Theme aktiv ist. Diese Anleitung
   setzt das bisherige Theme **Cafe zum Feldblick** voraus, nicht eine ältere,
   inzwischen verworfene vollständige Block-Theme-Variante.
5. Unter **Dashboard → Aktualisierungen** die WordPress-Version prüfen. Für diese
   Variante mindestens WordPress 6.7 vorsehen. Die bisherigen Editor- und
   Browserprüfungen liefen in Studio mit WordPress 7.1.3 und PHP 8.4; die konkrete
   Hosting-Umgebung muss vor der Freischaltung geprüft werden.
6. Falls der Hoster eine Staging-Kopie anbietet, den folgenden Ablauf zuerst dort
   durchführen. Dabei auch prüfen, ob die vorhandenen Texte und Preise auf Live
   inzwischen vom lokalen Stand abweichen.

**Keine vollständige Studio-Datenbank auf Live einspielen.** Die Live-Beiträge,
Pods-Daten, Preise, Benutzer, Formular-Einstellungen und sonstigen Inhalte sollen
erhalten bleiben. Die neue Inhaltsseite wird auf dem Zielsystem eingerichtet.

## 2. Theme-Dateien übertragen

Zuerst müssen die Änderungen am bestehenden Theme auf den Server gelangen.
Der Backend-Button zur Einrichtung kann erst danach erscheinen.

Das vorhandene Theme im Ordner `wp-content/themes/Cafe-Zum-Feldblick/`
aktualisieren. Auf einem Linux-Server auf die genaue Groß-/Kleinschreibung achten.
Die zusammengehörenden Änderungen vollständig übertragen:

| Datei / Verzeichnis | Zweck |
| --- | --- |
| `functions.php` | Lädt die beiden neuen Erweiterungen |
| `index.php` | Verbindet bearbeitbare Inhalte mit der bisherigen Startseite |
| `header.php`, `footer.php` | Verwenden die gemeinsamen PHP-Teilvorlagen |
| `style.css`, `style-editor.css` | Darstellung und Editor-Grundlagen |
| `inc/home-content.php` | Einrichtungsseite und Zuordnung der Inhaltsseite |
| `inc/home-editor.php` | Vollständige Editoransicht und gesperrte Vorschauen |
| `assets/home-editor.js`, `assets/home-editor.css` | Vorschau-Blöcke und Editor-CSS |
| `content/home-regions.html` | Vorbereitete Anfangsinhalte für die Einrichtung |
| `page-startseiten-inhalte.php` | Template der Inhaltsquelle mit Weiterleitung zur Homepage |
| `template-parts/home/` vollständig | Gemeinsame Ausgabe für Website und Editor |

Vorhandene Dateien unter `assets/` und `build/` einschließlich Bilder, Fonts aus
den bestehenden Styles und Video-/HLS-Dateien beibehalten. Für diese Erweiterung
ist kein neuer npm-Build nötig. `node_modules/`, `.git/`, `.local/`, `tools/` und
die Rohmaterialien unter `media/` müssen nicht auf den Webserver übertragen werden.

### Bei bestehendem Git-/WP-Pusher-Deployment

Alle geänderten **und neu angelegten** Theme-Dateien in den vorgesehenen
Deployment-Stand aufnehmen und über das bereits eingerichtete Verfahren
ausrollen. Nur die vorher schon versionierten Dateien zu aktualisieren reicht
nicht: Insbesondere `inc/`, die neuen Editor-Assets, `content/` und die neuen
PHP-Teilvorlagen müssen mitkommen.

### Alternativ: Theme-Upload über WP-Admin

Falls dein Deployment per Theme-ZIP erfolgt:

1. Ein vollständiges, installierbares Theme-ZIP erstellen. Im ZIP muss der Ordner
   `Cafe-Zum-Feldblick/` liegen; direkt darin unter anderem `style.css` und
   `functions.php`. Die vorhandenen benötigten Assets müssen enthalten sein.
   Diese README erzeugt kein ZIP-Paket.
2. Auf Live **Design → Themes → Theme hinzufügen → Theme hochladen** öffnen.
3. Das vorbereitete ZIP auswählen und installieren.
4. Wenn WordPress das vorhandene Theme erkennt, die angezeigte Ersetzung des
   installierten Themes anhand von Name und Ordner prüfen und bestätigen.
5. Das bestehende **Cafe zum Feldblick** aktiv lassen. Es soll keine zweite
   Theme-Kopie unter einem anderen Ordnernamen entstehen.

Wenn das Upload-Limit für das vollständige Theme nicht ausreicht, das bestehende
Deployment oder SFTP verwenden beziehungsweise das Limit beim Hoster anpassen
lassen. Dateien nicht einzeln über den WordPress-Theme-Datei-Editor zusammensetzen.
Der reguläre Theme-Upload wird in der
[WordPress-Dokumentation](https://learn.wordpress.org/lesson-plan/choosing-and-installing-themes/)
beschrieben.

## 3. Nötige Einrichtung im Live-Backend

Nach vollständiger Übertragung der Dateien:

1. **Design → Themes:** Kontrollieren, dass weiterhin **Cafe zum Feldblick** aktiv
   ist. Pods und die bisher verwendeten Plugins aktiviert lassen.
2. **Design → Startseiten-Inhalte:** Den neuen Menüpunkt öffnen.
3. Einmal **„Inhaltsseite mit den bisherigen Texten und Bildern anlegen“** anklicken.
   Dadurch wird eine veröffentlichte Seite mit dem Titel **Startseite**, der
   URL-Kennung **startseiten-inhalte** und dem Template **Startseite – Inhaltsbereiche**
   angelegt. Das Theme merkt sich automatisch die neue Seiten-ID der Live-Website.
   Keine lokale Seiten-ID manuell eintragen und die Seite nicht zusätzlich von
   Hand anlegen.
4. Wenn stattdessen bereits **„Startseite bearbeiten“** angezeigt wird, ist eine
   Inhaltsseite zugeordnet. Diese öffnen; eine erneute Einrichtung überschreibt
   ihre vorhandenen Inhalte nicht.
5. **Seiten → Alle Seiten → Startseite → Bearbeiten:** Die gerade angelegte Seite
   öffnen. Bei mehreren Seiten mit diesem Titel die Quelle mit der URL-Kennung
   **startseiten-inhalte** wählen. Alternativ immer den eindeutigen Link unter
   **Design → Startseiten-Inhalte → Startseite bearbeiten** benutzen.
6. Die vollständige Seitenansicht kontrollieren. Begrüßung, Bildstreifen,
   Überschriften und Einleitungen müssen direkt bearbeitbar sein. Gerichte,
   Beitragskarten und die übrigen geschützten Bereiche erscheinen als gesperrte
   Vorschauen. Bei der ersten Einrichtung können die Vorschauen kurz laden.
7. Gewünschte Texte anpassen und Bilder an ihrer Position über **Ersetzen** aus
   der **Live-Mediathek** auswählen oder dort hochladen. Anschließend **Speichern**
   beziehungsweise **Aktualisieren** anklicken.
8. **Einstellungen → Lesen:** Mit den vor dem Rollout notierten Werten vergleichen
   und unverändert lassen. Die Einrichtung ändert diese Einstellungen nicht.
   **Die neue Quelle „Startseite“ mit der Kennung „startseiten-inhalte“ hier nicht
   als statische Homepage oder Beitragsseite auswählen.** Ihre öffentliche URL
   leitet absichtlich zur Homepage weiter; die bisherige PHP-Startseite liest
   lediglich ihre Inhalte aus.
9. **Design → Menüs** beziehungsweise die bestehende Navigation: Keinen neuen Link
   auf `/startseiten-inhalte/` einfügen. Der bisherige Link **Start** führt weiterhin
   zur normalen Homepage. Für diese Umstellung ist keine Menüänderung nötig.
10. **WP Fastest Cache:** Falls vorhanden den gesamten Cache löschen. Zusätzlich
    einen vorhandenen Hoster-/Proxy-Cache leeren. Speichern der Inhaltsseite löst
    auch die vorhandene WP-Fastest-Cache-Löschung aus; für die Freigabe trotzdem
    einmal manuell kontrollieren.
11. Die Live-Website in einem privaten Browserfenster sowie auf einem Handy prüfen.
    Den Editor nach dem Theme-Update neu öffnen, damit neue Editor-Dateien geladen
    werden.

Die Bezeichnung „mit den bisherigen Texten und Bildern“ meint den vorbereiteten
Stand aus **`content/home-regions.html`**. Der Button liest nicht automatisch
abweichende Texte aus einer alten Server-Version des PHP-Themes aus. Deshalb die
Anfangsinhalte mit dem gewünschten Live-Stand vergleichen.

### Falls ein Plugin den klassischen Editor erzwingt

Für die neue Inhaltsseite muss der **Block-Editor** zugelassen sein. Ist das
Plugin **Classic Editor** aktiv, unter **Einstellungen → Schreiben** den Wechsel
zwischen Editoren erlauben und diese Inhaltsseite im Block-Editor öffnen. Die
übrigen Beiträge müssen dafür nicht konvertiert werden. Bei einem anderen
Editor-Deaktivierungsplugin dessen entsprechende Einstellung für diese Seite
prüfen. Die unterstützten Wechselmöglichkeiten beschreibt die
[Classic-Editor-Dokumentation](https://en-gb.wordpress.org/plugins/classic-editor/).

## 4. Abnahme vor der Freigabe

- Im Editor steht die Linie unter „Kontakt“ unter der Überschrift, nicht im Text.
- Begrüßung, Logo, alle drei Bildstreifen sowie Kontakttext sind sichtbar.
- Überschriften und Einleitungen von „Aktuelles“ und „Speisekarte“ lassen sich
  direkt anklicken und bearbeiten.
- Gesperrte Gerichte und Beitragskarten zeigen die **Daten der Live-Website**.
  Insbesondere Preise, Auswahl des Speisekartenauszugs, Beitragstitel und Bilder prüfen.
- Eine kleine Textänderung speichern, auf der öffentlichen Homepage kontrollieren
  und anschließend den gewünschten endgültigen Text speichern.
- Desktop und Handy prüfen: Bildanordnung, Navigation, Kontaktabschnitt und Footer.
- Die Unterseiten „Speisekarte“, „Aktuelles“, „Kontakt“ sowie einen vorhandenen
  Beitrag öffnen. Sie müssen weiter über ihre bisherigen URLs funktionieren.
- Vorhandenes Kontaktformular mit einer Testnachricht auf Zustellung prüfen.
- Nach erfolgreicher Abnahme ein neues vollständiges Backup anlegen.

## 5. Was nicht umgestellt werden muss

- Keine Gerichte, Preise oder Öffnungszeiten aus Studio importieren.
- Keine Beiträge in andere Formate konvertieren.
- Keine synchronisierten Vorlagen importieren oder Referenz-IDs ersetzen.
- Kein neues Import-Plugin installieren und keine früheren Rollout-Pakete verwenden.
- Permalink-Struktur, Website-URL, Beitragsseite und Homepage-Zuordnung nicht ändern.
- Navigation und Footer nicht im Website-Editor neu aufbauen. Das Theme bleibt ein
  PHP-Theme; bearbeitet wird die neue Seite im **Seiteneditor**.

## 6. Spätere Änderungen und weitere Theme-Updates

Nach der Einrichtung liegen Texte und Bildauswahl der bearbeitbaren Bereiche in
der **Datenbank der Live-Website**, nicht in der HTML-Vorlagedatei. Sie werden über
**Seiten → Startseite → Bearbeiten** gepflegt. Ein Theme-Update überschreibt diese
gespeicherten Inhalte nicht; der Einrichtungsbutton überschreibt eine vorhandene
zugeordnete Inhaltsseite ebenfalls nicht.

Umgekehrt überträgt ein späteres Theme-Update keine Text- oder Bildänderungen,
die du danach im lokalen Studio-Editor vorgenommen hast. Solche gewünschten
Änderungen auf Live im Editor nachvollziehen und benötigte Bilder in die
Live-Mediathek übertragen. Nicht ungeprüft kompletten lokalen Block-Code mit
`localhost`-Bildadressen oder lokalen Medien-IDs kopieren.

Gerichte und Preise weiterhin über Pods, Beiträge und deren Bilder über
**Beiträge** pflegen. Die Vorschauen übernehmen diese Inhalte bei der Ausgabe.

## 7. Rückkehr zur bisherigen PHP-Ausgabe

Wenn nur die bearbeitbaren Inhalte zurückgenommen werden sollen und WP-Admin
erreichbar ist:

1. Die zugeordnete Seite **Startseite** mit der Kennung **startseiten-inhalte**
   öffnen oder über **Schnellbearbeitung** ihren Status auf **Entwurf** setzen.
2. Speichern und den Cache leeren.
3. Die Startseite verwendet dann automatisch wieder die im PHP-Theme enthaltenen
   bisherigen Texte und Bilder. Pods-Einträge und Beiträge bleiben bestehen.

Die Inhaltsseite dabei nicht löschen: Ihre gespeicherten Änderungen bleiben als
Entwurf erhalten. Erneutes Veröffentlichen aktiviert sie wieder. Nicht versuchen,
währenddessen eine zweite Inhaltsseite über den Einrichtungsbutton anzulegen.

Soll das gesamte Theme-Update zurückgenommen werden, die zuvor gesicherte
Theme-Fassung wiederherstellen. Bei einem Fehler, durch den WP-Admin nicht mehr
erreichbar ist, die Sicherung über den Hoster beziehungsweise den vorhandenen
Wiederherstellungsweg einspielen lassen.

## 8. Häufige Probleme

| Problem | Prüfen / Vorgehen |
| --- | --- |
| „Startseiten-Inhalte“ fehlt im Menü | Administratorkonto, aktives Theme, vollständige Übertragung von `functions.php` und `inc/` prüfen; eine Menüverwaltungs-Erweiterung kann den Punkt ausblenden. |
| „Die URL-Kennung startseiten-inhalte ist bereits vergeben“ | Die bestehende Seite auch unter Entwürfen prüfen. Eine bereits eingerichtete Inhaltsseite gegebenenfalls wieder veröffentlichen. Nichts blind löschen oder überschreiben. |
| „Die vorbereitete Inhaltsdatei fehlt“ | `content/home-regions.html` im aktiven Theme nachliefern. |
| „Invalid page template“ / ungültiges Seitentemplate | `page-startseiten-inhalte.php` samt Template-Kopf im aktiven Theme prüfen; vorhandene persistente Caches leeren und erneut versuchen. |
| Editor zeigt HTML oder den klassischen Editor | Die neue Inhaltsseite ausdrücklich im Block-Editor öffnen; Plugin-Einstellungen wie oben prüfen. |
| Unbekannter Block „feldblick/home-preview“ | `inc/home-editor.php`, dessen Einbindung in `functions.php` und `assets/home-editor.js` prüfen. Nicht „In HTML umwandeln“ oder die Blöcke löschen. |
| Vorschau lädt nicht | Pods-Aktivierung, vorhandene Live-Daten, REST-API und angemeldete Sitzung prüfen; Sicherheitsplugins dürfen die authentifizierte WordPress-Block-Vorschau nicht sperren. |
| Editor ohne korrektes Design | `style.css`, `build/main.css`, `assets/home-editor.css` und den zugehörigen Theme-Pfad prüfen; Editor neu öffnen und Cache leeren. |
| Speichern funktioniert nicht | Veröffentlichungsrechte, Sitzung/Nonce, REST-API und Sicherheitsplugin prüfen. |
| Öffentliche Homepage unverändert nach einer Textänderung | Richtige Inhaltsseite, Status „Veröffentlicht“, erfolgreiches Speichern und Cache prüfen. |

Für die allgemeine Bedeutung der Homepage-Zuordnung siehe
[WordPress: Einstellungen → Lesen](https://wordpress.org/documentation/article/settings-reading-screen/).
Die Zuordnung der hier verwendeten Inhaltsquelle erledigt dagegen das Theme
über den Einrichtungsbutton.

Weitere Angaben zur Umsetzung und zu den lokalen Prüfungen stehen in
[STARTSEITEN-INHALTE.md](STARTSEITEN-INHALTE.md).

## 9. Impressum und Datenschutz umstellen

Beide bestehenden Seiten behalten Seiten-ID, URL, Veröffentlichungsstatus und
ihre Templates **Impressum** beziehungsweise **Datenschutz**. Überschriften,
Absätze, Links und auch verschachtelte Listen werden im normalen Block-Editor
bearbeitbar. Die Inhaltsübersicht der Datenschutzerklärung verlinkt weiterhin
auf die vorhandenen Sprungmarken. Der bisherige Wortlaut wird technisch
übernommen; es erfolgt keine rechtliche Überarbeitung oder Aktualisierung des
angegebenen Stands der Datenschutzerklärung.

### Zusätzliche Dateien auf den Server übertragen

Zusammen mit den oben genannten Theme-Dateien vollständig übertragen:

| Datei / Verzeichnis | Zweck |
| --- | --- |
| `functions.php` | Lädt zusätzlich die Einrichtung der Rechtstext-Seiten |
| `inc/page-blocks.php` | Gemeinsame sichere Einrichtung aller umgestellten Seiten |
| `inc/legal-content.php` | Einrichtungsseite, Editor-Styles und Ausgabe |
| `impressum.php`, `datenschutz.php` | Bestehende Templates mit Block-Ausgabe nach Einrichtung |
| `content/impressum.html`, `content/datenschutz.html` | Validierte Anfangsinhalte als Blöcke |
| `template-parts/legal/` vollständig | Bisherige PHP-Seiten als Ausgabe vor der Einrichtung |
| `style.css` | Seitenränder und Darstellung im Frontend und Editor |

Vor der Einrichtung die vorbereiteten Texte mit den bisher auf dem Server
angezeigten Rechtstexten vergleichen. Der Button verwendet die mitgelieferten
HTML-Dateien; er liest keine abweichenden Texte aus der alten Server-PHP-Datei.
Bei Abweichungen zuerst die gewünschten Texte abgleichen, damit keine neueren
Live-Texte durch einen älteren Stand ersetzt werden.

### Alle nötigen Schritte im Live-Backend

1. Datenbank und Theme-Dateien sichern, dann die Dateien vollständig übertragen.
2. **Seiten → Alle Seiten** öffnen. Die vorhandenen Seiten **Impressum** und
   **Datenschutz** müssen bestehen bleiben; keine Ersatzseiten anlegen.
3. Bei beiden Seiten in den Seiteneinstellungen unter **Template** prüfen:
   Impressum verwendet **Impressum**, Datenschutz verwendet **Datenschutz**.
   Diese Zuordnung beibehalten. Nicht auf „Standard-Template“ wechseln.
4. **Design → Rechtstexte als Blöcke** öffnen. Die vorhandenen Seiten werden
   mit Titel und ihrer jeweiligen Seiten-ID aufgelistet. Fehlt eine Seite,
   ihre Template-Zuordnung in Schritt 3 prüfen.
5. Beim **Impressum** einmal **„Bisherigen Text als Blöcke übernehmen“** anklicken.
6. Bei **Datenschutz** ebenfalls einmal **„Bisherigen Text als Blöcke übernehmen“**
   anklicken. Die Einrichtung füllt jeweils die bestehende Seite und aktiviert
   deren Block-Ausgabe. Sie veröffentlicht keine neuen Seiten und ändert keine URLs.
7. Jeweils über **„Seite bearbeiten“** den Block-Editor öffnen. Alternativ
   **Seiten → Impressum / Datenschutz → Bearbeiten** verwenden. Erzwingt ein
   Plugin den klassischen Editor, den oben beschriebenen Editorwechsel zulassen.
8. Überschriften, Texte und Listen direkt bearbeiten. Die erste Überschrift
   ist bereits im Inhalt enthalten; keine zweite Seitenüberschrift hinzufügen.
   Die Sprungmarken der Datenschutz-Überschriften unter **Erweitert → HTML-Anker**
   erhalten. Bei einer Änderung dieser Anker auch die Links in der
   Inhaltsübersicht entsprechend anpassen.
9. **Speichern / Aktualisieren** anklicken. Den WP-Fastest-Cache und gegebenenfalls
   Hoster-Cache leeren.
10. `/impressum/` und `/datenschutz/` abgemeldet auf Desktop und Handy öffnen.
    Texte, Schrift, Seitenränder, Footer-Links und die Sprünge aus der
    Datenschutz-Inhaltsübersicht kontrollieren. Anschließend den Editor erneut
    öffnen und die gespeicherten Inhalte prüfen.
11. **Einstellungen → Datenschutz:** Falls bereits eine Datenschutzseite
    zugeordnet ist, diese Zuordnung beibehalten. Da dieselbe Seite weiterverwendet
    wird, ist keine neue Auswahl erforderlich. Auch **Einstellungen → Lesen**,
    Permalinks und Navigation bleiben unverändert.

**Schutz vorhandener Inhalte:** Enthält eine noch nicht umgestellte Seite bereits
Editor-Inhalte, verweigert der Button die Übernahme und meldet, dass nichts
geändert wurde. Diese Inhalte nicht einfach löschen: zuerst sichern und mit
dem bisherigen PHP-Text abgleichen. Eine bereits eingerichtete Seite zeigt
statt des Einrichtungsbuttons **„Seite bearbeiten“**; ihre Bearbeitungen werden
bei erneuter Einrichtung nicht überschrieben.

Die Einrichtung wurde lokal in Studio auf den vorhandenen Seiten durchgeführt.
Auf Live müssen die Schritte separat erfolgen; lokale Seiten-IDs nicht übernehmen.
Spätere Textänderungen liegen in der Datenbank und werden durch Theme-Updates
weder übertragen noch überschrieben. Weitere Textpflege erfolgt direkt unter
**Seiten**. Wird der ganze Rollout zurückgenommen, die gesicherte frühere
Theme-Version wiederherstellen: Sie zeigt wieder ihre bisherigen PHP-Rechtstexte.
Die gespeicherten Block-Inhalte bleiben dabei in der Datenbank erhalten.

## 10. Beiträge direkt im Theme-Design schreiben

Der normale Block-Editor für **Beiträge** lädt jetzt die vorhandenen Theme-Styles
und zeigt den Rahmen des Beitragstemplates: Kopfbild, Navigation, Zurück-Link,
Datum und Footer. Der native WordPress-Beitragstitel erscheint an der Position
der gestalteten Überschrift und bleibt direkt bearbeitbar. Texte, Bilder,
Überschriften und Listen werden im Inhaltsbereich mit der Schrift, den Farben,
Abständen und der responsiven Inhaltsbreite des Themes bearbeitet.

### Zusätzliche Dateien für Live

- `functions.php` mit der Einbindung von `inc/post-editor.php`.
- `inc/post-editor.php` und `assets/post-editor.js` vollständig übertragen.
- Die aktuelle `style.css` übertragen; `build/main.css` weiter bereitstellen.
- Die bereits verwendeten `page-header.php`, `template-parts/home/navigation.php`,
  `template-parts/home/footer.php` und ihre Assets beibehalten.

Es gibt keinen zusätzlichen Einrichtungsbutton und keine Datenmigration.
Bestehende Beiträge, Titel, URLs, Veröffentlichungstermine, Kategorien und
Beitragsbilder bleiben erhalten. Die neue Darstellung gilt für bestehende und
neu angelegte Beiträge. Das öffentliche `single.php` und die PHP-Beitragskarten
auf der Startseite und unter „Aktuelles“ werden dadurch nicht geändert.

### Schritte im Backend

1. Nach dem Theme-Update den Browser-Tab des Editors neu laden.
2. **Beiträge → Alle Beiträge → Bearbeiten** oder **Beiträge → Erstellen** öffnen.
3. Falls Classic Editor aktiv ist, den Beitrag ausdrücklich im **Block-Editor**
   öffnen; gegebenenfalls unter **Einstellungen → Schreiben** den Editorwechsel
   erlauben. Bestehende klassische Inhalte nicht pauschal konvertieren.
4. Die gestaltete Titelzeile direkt anklicken und den Beitragstitel bearbeiten.
   Im Text keine zusätzliche erste Überschrift als Kopie dieses Titels einfügen.
5. Den Text darunter direkt bearbeiten und weitere Absätze, Überschriften, Listen
   oder Bilder über die normalen Block-Werkzeuge hinzufügen. Bilder im Beitrag
   über Bildblöcke auswählen oder ersetzen. Das **Beitragsbild** in der Seitenleiste
   steuert weiterhin die bisherigen Beitragskarten; es ersetzt kein Bild im Text.
6. Datum, Status, Kategorien, Auszug und Beitragsbild wie gewohnt in der
   Beitrags-Seitenleiste pflegen. Die Datumsanzeige im Seitenrahmen folgt dem
   ausgewählten Datum.
7. **Entwurf speichern**, **Speichern** oder **Veröffentlichen** entsprechend dem
   gewünschten Beitragsstatus verwenden. Über die WordPress-Vorschau auch die
   öffentliche Darstellung auf Desktop und Handy kontrollieren.

Kopfbild, Navigation, Zurück-Link, Datum und Footer dienen im Editor als Vorschau.
Sie werden nicht als zusätzliche Blöcke in den Beitrag geschrieben und lassen
sich beim Schreiben nicht versehentlich verändern. Der Beitragstitel bleibt
das normale WordPress-Titelfeld. Für Beiträge ist er ausdrücklich sichtbar;
das Ausblenden der zusätzlichen Titelzeile auf den drei umgestellten Seiten
gilt weiterhin nur für diese Seiten.

## 11. Über-uns-Seite als Blöcke einrichten

Die bestehende Seite behält ihre ID, URL `/ueber-uns/`, ihren Status und das
Template **Über Uns**. Vorstellungstexte, beide Fotos mit Polaroid-Rahmen und
Bildunterschriften sowie die Überschriften und Texte für Unterstützung und
Stellenangebote sind im vorhandenen Design direkt bearbeitbar. Kopfbereich,
Footer und die bestehende GoFundMe-Spendenaktion erscheinen als geschützte
Vorschauen. Die GoFundMe-Kampagne wird weiterhin über ihre bestehende Einbindung
geladen; deren Zieladresse steht in `template-parts/about/donation.php`.

### Zusätzliche Dateien übertragen

- `functions.php` mit der Einbindung von `inc/page-blocks.php` und `inc/about-content.php`.
- `inc/about-content.php` und die aktuelle `inc/home-editor.php` vollständig.
- `ueber-uns.php`, `assets/about-editor.js` und die aktuelle `style.css`.
- `content/ueber-uns.html` mit den validierten Anfangsinhalten.
- `template-parts/about/` vollständig: `legacy.php` und `donation.php`.
- Die vorhandenen gemeinsamen Kopf-/Fußbereiche, `build/main.css`,
  `assets/gofundme.js`, `assets/img/riss.svg` und beide vorhandenen Fotos behalten.

### Schritte im Live-Backend

1. Datenbank und Theme-Dateien sichern; die oben genannten Dateien vollständig
   übertragen. Bis zur Einrichtung zeigt die Seite weiterhin ihre bisherigen
   PHP-Inhalte aus der mitgelieferten `template-parts/about/legacy.php`.
2. Die mitgelieferten Anfangsinhalte mit dem gewünschten Live-Stand vergleichen.
   Wie bei den anderen Seiten stammt der vorbereitete Text aus dem Theme und
   wird nicht aus abweichenden alten Server-Dateien ausgelesen.
3. Unter **Seiten → Alle Seiten** die vorhandene **Über Uns** prüfen. Das
   Seitentemplate muss **Über Uns** bleiben. Keine neue Ersatzseite anlegen.
4. **Design → Über uns – Inhalte** öffnen. Bei der vorhandenen Seite einmal
   **„Bisherige Inhalte als Blöcke übernehmen“** anklicken. Die Einrichtung
   übernimmt Inhalte in diese Seite und aktiviert ihre Block-Ausgabe; ihre URL
   und der Veröffentlichungsstatus bleiben bestehen.
5. Über **„Über uns bearbeiten“** oder **Seiten → Über Uns → Bearbeiten** öffnen.
   Falls erforderlich den bereits beschriebenen Wechsel zum Block-Editor erlauben.
6. Texte und Überschriften an ihrer Position anklicken und bearbeiten. Ein Foto
   über **Ersetzen** mit einem Bild aus der Live-Mediathek austauschen. Die
   Bildunterschrift direkt unter dem jeweiligen Foto bearbeiten; den Bildblock
   mit seiner Polaroid-Gestaltung beibehalten.
7. Auch **„Ihr möchtet uns unterstützen?“**, **„Du möchtest mit uns arbeiten?“**
   und die Bewerbungstexte einschließlich E-Mail-Link können direkt bearbeitet
   werden. Das GoFundMe-Widget sowie Kopf- und Fußbereich bleiben geschützt.
8. **Speichern / Aktualisieren**, anschließend WordPress- und Hoster-Cache leeren.
9. Die öffentliche Seite auf Desktop und Handy prüfen: beide Fotos und
   Bildunterschriften, Bild-/Text-Reihenfolge, Texte, Spendenaktion, E-Mail-Link,
   Überschriften und Papierkanten. Den Editor erneut öffnen und die gespeicherten
   Änderungen kontrollieren. Eine zusätzliche erste Seitenüberschrift ist nicht nötig.
10. **Einstellungen → Lesen**, Permalinks und Navigation unverändert lassen.

Eine erneut aufgerufene Einrichtung überschreibt keine schon eingerichtete
Seite. Bei vorhandenen Editor-Inhalten auf einer noch nicht umgestellten Seite
meldet der Button stattdessen, dass nichts geändert wurde. Solche Inhalte vor
der Umstellung sichern und abgleichen, statt sie ungeprüft zu löschen.

Die Einrichtung ist lokal in Studio erfolgt; sie muss auf Live separat ausgeführt
werden. Spätere Bearbeitungen liegen in der Live-Datenbank und werden nicht mit
einem Theme-Update übertragen. Für eine vollständige Rücknahme die gesicherte
Theme-Version wiederherstellen; gespeicherte Block-Inhalte bleiben dabei erhalten.

## 12. Kontaktseite als Blöcke einrichten

Die bestehende Seite behält ID, URL `/kontakt/` und das Template **Kontakt**.
Überschrift, Einleitungstexte, Reservierungshinweise sowie Telefonnummer,
Adresse und E-Mail (Text und Link) sind direkt bearbeitbar. Kopfbereich,
Footer und das Kontaktformular erscheinen als geschützte Vorschau; das Formular
wird weiterhin in **Contact Form 7** gepflegt. Die Icons vor den Kontaktdaten
kommen aus dem CSS und bleiben beim Bearbeiten erhalten.

### Zusätzliche Dateien übertragen

- `functions.php`, `inc/page-blocks.php`, `inc/contact-content.php`, die aktuelle `inc/about-content.php`
  und `inc/home-editor.php`.
- `kontakt.php`, `assets/about-editor.js` und die aktuelle `style.css`.
- `content/kontakt.html` und `template-parts/contact/` vollständig.

### Schritte im Live-Backend

1. Datenbank sichern, Dateien ausrollen. Bis zur Einrichtung zeigt die Seite
   ihre bisherige Ausgabe aus `template-parts/contact/legacy.php`.
2. **Design → Kontakt – Inhalte** öffnen und bei der vorhandenen Seite einmal
   **„Bisherige Inhalte als Blöcke übernehmen“** anklicken.
3. Über **„Kontakt bearbeiten“** Texte ändern, **Aktualisieren**, Cache leeren.
4. Öffentliche Seite auf Desktop und Handy prüfen: Texte, drei Kontaktdaten mit
   Icons und Links, Formular absenden.

Wie bei den anderen Seiten überschreibt eine erneute Einrichtung nichts, und
Seiten mit vorhandenen Editor-Inhalten werden nicht angetastet.

## 13. Wartung: Änderungen aus dem Code-Audit

- **Seiten werden nicht mehr automatisch angelegt.** Früher hat das Theme bei
  jedem Aufruf Impressum, Aktuelles, Kontakt, Über uns, Datenschutz und
  Speisekarte angelegt, falls eine Seite mit diesem Titel fehlte. Neue Seiten
  bitte unter **Seiten → Erstellen** anlegen und das passende Template zuweisen.
- **Aktuelles** zeigt 12 Beiträge pro Seite, neueste zuerst, mit Seitenzahlen
  darunter (`/aktuelles/page/2/` usw.).
- **Öffnungszeiten:** Es gilt der zuletzt angelegte Eintrag unter
  Öffnungszeiten. Für neue Zeiten einen neuen Eintrag anlegen oder den
  vorhandenen bearbeiten.
- **Speisekarte:** alle Einträge pro Kategorie (vorher höchstens 15).
- **Selbsttest der Einrichtung** (nur lokal, legt Testseiten an und löscht sie):
  `studio wp eval-file wp-content/themes/Cafe-Zum-Feldblick/tools/check-page-blocks.php`
- Das Theme fügt keine eigenen Widget-Bereiche, Menüpositionen,
  Customizer-Einstellungen oder Profilfelder mehr hinzu; keiner davon wurde
  auf der Website ausgegeben.

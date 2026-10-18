# Café zum Feldblick – Startseite mit visuellem Block-Editor

Diese Variante erweitert das bestehende PHP-Theme. Die Startseite lässt sich im
Backend mit ihrem Design anzeigen; ausgewählte Texte und Bilder sind direkt
bearbeitbar. Die eigentlichen Speisekarteneinträge und Beitragskarten werden
weiterhin mit dem vorhandenen PHP-Code ausgegeben.

Diese Anleitung beschreibt den späteren Rollout auf die Live-Website. Sie führt
selbst keine Übertragung aus. Stand: 18. Oktober 2026.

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

Die Änderungen betreffen die **Startseite**. Die Unterseiten „Speisekarte“ und
„Aktuelles“ sowie der Editor vorhandener Beiträge werden nicht umgestellt.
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

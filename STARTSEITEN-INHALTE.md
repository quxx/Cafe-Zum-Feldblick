# Vollständige Startseite im Block-Editor bearbeiten

Das bestehende PHP-Theme bleibt aktiv. Sieben statische Inhaltsbereiche
werden aus dem Block-Editor gelesen:

1. Begrüßungstext mit Logo
2. Erster Bildstreifen
3. Zweiter Bildstreifen
4. Dritter Bildstreifen
5. Kontaktüberschrift und Kontakttext
6. Aktuelles: Überschrift und Einleitung
7. Speisekarte: Vorzeile, Überschrift und Einleitung

## In WordPress bearbeiten

Unter **Seiten → Startseite → Bearbeiten** öffnest du die vollständige Seite im
Block-Editor. Alternativ unter **Design → Startseiten-Inhalte → Startseite
bearbeiten**. Das vorhandene CSS mit Schriften, Farben, Abständen und
Dekorationen wird in der Editorfläche geladen. Den gewünschten Text direkt
anklicken und ändern; ein Bild an seiner Position über **Ersetzen** austauschen.
Anschließend speichern. Die Änderungen erscheinen auf der öffentlichen Startseite.

Die sieben bearbeitbaren Bereiche stehen an ihrer tatsächlichen Position.
Video, Navigation, Öffnungszeiten, Beitragskarten, Speisekartenauszug,
Kontaktbutton und Footer erscheinen als gesperrte Vorschauen. Ihre Ausgabe
stammt aus denselben PHP-Teilvorlagen wie auf der öffentlichen Website. Der
öffentliche Link der Inhaltsseite führt zur Startseite; die Quelle wird nicht
zusätzlich als separate öffentliche Seite ausgegeben. Das vorhandene Video läuft
im Editor stumm in Schleife und bleibt mit `position: fixed` im Hintergrund des
Editorfensters stehen, während die Inhalte darüber scrollen. Bei aktivierter
Systemeinstellung für reduzierte Bewegung pausiert es. Navigation und sonstige
Website-Interaktionen bleiben in der geschützten Vorschau deaktiviert.

Die eigentlichen Speisekarteneinträge und Beitragskarten werden weiterhin vom
bisherigen PHP-Code erzeugt. Beiträge behalten Inhalt, Editor und Ausgabe.
Auch Video, Öffnungszeiten aus Pods, Navigation, Footer und Unterseiten bleiben
in diesem Schritt bestehen. Die Beschriftung des Kontaktbuttons wird noch im
PHP-Template gepflegt.

## Einrichtung auf einer weiteren Installation

Die vollständige Anleitung für den Live-Rollout mit Dateiliste, allen Schritten
im WP-Admin, Abnahme und Rücknahme steht in der [README.md](README.md).
Die folgenden Angaben sind eine Kurzfassung.

Die geänderten Theme-Dateien einschließlich `inc/home-content.php`,
`inc/home-editor.php`, `assets/home-editor.js`, `assets/home-editor.css`,
`template-parts/home/`, `page-startseiten-inhalte.php` und
`content/home-regions.html` übertragen.
Danach unter **Design → Startseiten-Inhalte** einmal **Inhaltsseite mit den
bisherigen Texten und Bildern anlegen** anklicken. Dabei werden keine bestehenden
Seiten oder Pods-Daten überschrieben. Eine erneute Einrichtung überschreibt
keine bereits bearbeitete Inhaltsseite. Die Startseiteneinstellung unter
**Einstellungen → Lesen** unverändert lassen.

Die Seite enthält die Inhalte; das Theme allein überträgt spätere Änderungen
aus dem Editor nicht auf einen anderen Server. Dieser Schritt wurde nur in der
lokalen Studio-Website ausgeführt.

## Verhalten ohne Inhaltsseite

Fehlt die eingerichtete Seite oder ist sie nicht veröffentlicht, zeigt die
Startseite automatisch ihre bisherigen PHP-Inhalte. Fehlt eine einzelne benannte
Gruppe, wird nur für diesen Bereich der bisherige PHP-Inhalt ausgegeben.

## Prüfung

Die statischen Blöcke wurden im laufenden WordPress-Editor validiert. Sechs
gesperrte Vorschau-Blöcke ergänzen die vollständige Editoransicht. Der Browservergleich
prüft auf Desktop und Handy die unveränderte PHP-Ausgabe für Speisekartenauszug,
Beitragsvorschau, Video und Öffnungszeiten sowie die Größen der statischen Bereiche.
Ein zusätzlicher Editor-Test speichert vorübergehend einen Testtext, kontrolliert
die Ausgabe auf der Startseite und stellt den Originaltext wieder her.

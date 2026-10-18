# Selektive Bearbeitung der bestehenden Startseite

Das bestehende PHP-Theme und seine Gestaltung bleiben erhalten. Creme, Grün,
Jost, Bildstreifen mit Papierkanten, Bootstrap-Abstände und alle Originalbilder
bleiben maßgeblich. Keine neue Seitenstruktur oder neue Texte.

Die Seite „Startseite“ öffnet im Gutenberg-Editor eine vollständige Ansicht mit
dem vorhandenen CSS. Begrüßung samt Logo, drei Bildstreifen, Kontakttext sowie
Überschriften und Einleitungen von Aktuelles und Speisekarte sind direkt
bearbeitbar. Gesperrte, nur im Editor gerenderte Vorschauen zeigen Video,
Navigation, Öffnungszeiten, Beitragskarten, Speisekartenauszug, Kontaktbutton und
Footer an ihrer Position. Sie verwenden dieselben PHP-Teilvorlagen wie die
öffentliche Website. Das PHP-Template rendert nur die bearbeitbaren Kinder der
sieben Gruppen; Vorschau-Blöcke liefern auf der öffentlichen Startseite kein HTML.

Das Video läuft auch im Startseiten-Editor stumm in Schleife. Seine feste
Positionierung und Höhe von `100svh` beziehen sich auf das Editorfenster; die
Seiteninhalte scrollen darüber. Eine eigene Stapelebene hält es hinter den
bearbeitbaren Inhalten. Bei reduzierter Bewegung bleibt die Wiedergabe pausiert.

Die eigentlichen Speisekarteneinträge bleiben in Pods/PHP. Die öffentliche
Beitragsausgabe, Beitragsübersicht und Vorschauen bleiben unverändert. Video, Öffnungszeiten,
Navigation und Footer bleiben PHP-Ausgabe. Impressum und Datenschutz sind
zusätzlich als vollständige Textseiten mit bearbeitbaren Überschriften,
Absätzen und Listen verfügbar. Ihre bisherigen Templates, URLs, Texte,
Sprungmarken und die cremefarbene Gestaltung mit grünen Überschriften bleiben
erhalten. Vor der ausdrücklichen Einrichtung zeigen sie die bisherigen
PHP-Inhalte. Andere Unterseiten gehören nicht zu dieser Umstellung.

Fehlt die Inhaltsseite oder eine Gruppe, erscheint der bisherige PHP-Inhalt als
Fallback. Die Inhaltsseite wird nicht als statische Homepage eingestellt.

Auf Startseite, Impressum und Datenschutz blendet der visuelle Block-Editor die
zusätzliche WordPress-Titelzeile aus. Die gestalteten Inhaltsüberschriften bleiben
sichtbar und bearbeitbar; der Seitentitel bleibt als Verwaltungsangabe erhalten.

Die Startseiten-Vorschau endet direkt nach dem Footer. Der zusätzliche
Gutenberg-Schreibraum von `40vh` nach dem Dokument wird dort ausgeblendet.

Der Beitragseditor übernimmt das bestehende `single.php`-Layout: Kopfbild,
Navigation, Zurück-Link, Datum, grüne Titelüberschrift mit Linie, cremefarbener
Hintergrund, Jost und die responsive Bootstrap-Inhaltsbreite. Der native
WordPress-Titel und die normalen Inhaltsblöcke bleiben direkt bearbeitbar.
Kopfbereich, Datumsanzeige und Footer werden als geschützte Editor-Vorschau
außerhalb des gespeicherten Inhalts eingefügt. Es erfolgt keine Umwandlung
bestehender Beiträge; die öffentliche PHP-Ausgabe bleibt bestehen.

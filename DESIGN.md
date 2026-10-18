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

Die eigentlichen Speisekarteneinträge bleiben in Pods/PHP. Beiträge,
Beitragsübersicht und Vorschauen bleiben unverändert. Video, Öffnungszeiten,
Navigation, Footer und Unterseiten gehören nicht zu diesem ersten Schritt.

Fehlt die Inhaltsseite oder eine Gruppe, erscheint der bisherige PHP-Inhalt als
Fallback. Die Inhaltsseite wird nicht als statische Homepage eingestellt.

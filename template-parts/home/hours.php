		<br>
		<p class="text-uppercase h1 h-small">
			Öffnungszeiten
		</p>



		<?php
		// Pods-Instanz für den benutzerdefinierten Post-Typ 'oeffnungszeit' abrufen
		$mypod = pods('oeffnungszeit');

		// Überprüfen, ob $mypod erfolgreich initialisiert wurde
		if ($mypod && $mypod->find(array('orderby' => 't.post_date DESC', 'limit' => 1))) {
			$opening_hours = '';
			$info = '';

			// Es gilt der zuletzt angelegte Öffnungszeiten-Eintrag.
			if ($mypod->fetch()) {
				$opening_hours = $mypod->display('text');
				$info = $mypod->display('info');
			}

			if (!empty($info)) {
				echo '<p class="h2 h-small">';
				echo str_replace(['<p>', '</p>'], '', $info);
				echo '</p>';
			}

			// Gruppierte Öffnungszeiten anzeigen
			if (!empty($opening_hours)) {
				echo '<p class="lead">';
				// Öffnungszeiten in HTML formatieren
				echo str_replace(['<p>', '</p>'], '', $opening_hours);
				echo '</p>';
				echo '<p class="text-center irrtum"><br>Öffnungszeiten ohne Gewähr. Änderungen siehe ';
				echo '<a target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query=Fahrradcafé+Zum+Feldblick">Google Maps</a>';
				echo '.</p>';
			} else {
				// Fallback-Text für leere Ergebnisse
				echo '<p class="lead">Keine Öffnungszeiten verfügbar.</p>';
			}
		} else {
			// Fehler-Handling, wenn Pods-Instanz nicht verfügbar ist
			echo '<p class="lead">Fehler: Öffnungszeiten konnten nicht geladen werden.</p>';
		}
		?>
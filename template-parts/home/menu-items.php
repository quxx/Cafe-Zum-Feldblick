		<div class="row pe-0 ps-0 me-0 text-start">
			<?php
			if ( ! function_exists( 'zeige_speisekarte_auszug' ) ) {
			function zeige_speisekarte_auszug($pods_instance, &$counter, $max = 8)
			{
				// Ohne limit liefert Pods nur die ersten 15 Einträge.
				if ($pods_instance && $pods_instance->find(array('limit' => -1))) {
					while ($pods_instance->fetch() && $counter < $max) {
						$auszug = $pods_instance->display('in_auszug_aus_der_speisekarte_zeigen');
						if ($auszug == 'Ja') {
							$bezeichnung = useNonBreakingSpace($pods_instance->display('bezeichnung'));
							$preis1 = $pods_instance->display('preis1');
							$preis2 = $pods_instance->display('preis2');
							$beschreibung = useNonBreakingSpace($pods_instance->display('beschreibung'));
							$beschreibung2 = useNonBreakingSpace($pods_instance->display('beschreibung2'));

							if (!empty($bezeichnung)) {
								echo '<div class="eintrag col-lg-6 col-md-6 col-sm-12 col-xs-12">
									<div class="d-flex flex-column align-items-start">
									<div class="d-flex justify-content-between align-items-end w-100">
									<div class="dots-container">';
								echo '<h5 class="entry-title m-0"><span>' . esc_html($bezeichnung) . '</span></h5>';
								echo '<div class="mkd-pli-dots" style="border-color: rgba(71,71,71,0.2);border-style: dashed"></div>
									</div>';
								echo '<h5 class="mkd-pli-price m-0">' . esc_html($preis1) . '';
								if (!empty($preis2)) {
									echo ' / ' . esc_html($preis2) . '</h5>';
								} else {
									echo '</h5>';
								}
								echo '</div>
									<div>
									<div class="mkd-pli-desc clearfix">';
								echo '<p>' . esc_html($beschreibung) . '';
								if (!empty($beschreibung2)) {
									echo '<br>' . esc_html($beschreibung2) . '</p>';
								} else {
									echo '</p>';
								}
								echo '</div>
									</div>
									</div>
									</div>';
								$counter++; // Eintrag zählt mit
							}
						}
					}
				} else {
					// Fehler-Handling, wenn Pods-Instanz nicht verfügbar ist
					echo '<p class="lead">Fehler: Speisekarte konnte nicht geladen werden.</p>';
				}
			}

			}

			// Zähler-Variable initialisieren
			$eintrags_zaehler = 0;
			$max_eintraege = 8;

			// Pods-Instanzen
			$heiss = pods('heissgetranke');
			$nonalk = pods('alkoholfreie_getraen');
			$alk = pods('alkoholische_getrank');
			$kuchen = pods('kuchen_und_susses');
			$herzhaft = pods('herzhaftes');
			$spezi = pods('spezialitaten_aus_de');

			// Auszug anzeigen – in Reihenfolge prüfen, bis 8 erreicht sind
			zeige_speisekarte_auszug($herzhaft, $eintrags_zaehler, $max_eintraege);
			zeige_speisekarte_auszug($kuchen, $eintrags_zaehler, $max_eintraege);
			zeige_speisekarte_auszug($heiss, $eintrags_zaehler, $max_eintraege);
			zeige_speisekarte_auszug($nonalk, $eintrags_zaehler, $max_eintraege);
			zeige_speisekarte_auszug($alk, $eintrags_zaehler, $max_eintraege);
			zeige_speisekarte_auszug($spezi, $eintrags_zaehler, $max_eintraege);
			?>
		</div>
		<div class="row justify-content-center">
			<a href="<?php echo site_url('/speisekarte'); ?>" class="btn btn-outline-primary btn-block col-lg-4 col-md-4 col-sm-6 col-xs-6">Zur Speisekarte</a>
		</div>
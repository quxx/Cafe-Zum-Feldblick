<?php
/* Template Name: Speisekarte */

/** Gibt alle Einträge eines Pods-Beitragstyps als Speisekarten-Zeilen aus. */
$zeige_kategorie = function ($pod_name, $item_class = 'col-12', $title_class = 'entry-title') {
	$pods = pods($pod_name);
	if (! $pods) {
		echo '<p class="lead">Fehler: Speisekarte konnte nicht geladen werden.</p>';
		return;
	}
	// Ohne limit liefert Pods nur die ersten 15 Einträge.
	$pods->find(array('limit' => -1));
	$anzahl = 0;
	while ($pods->fetch()) {
		$bezeichnung = useNonBreakingSpace($pods->display('bezeichnung'));
		if (empty($bezeichnung)) {
			continue;
		}
		$preis1 = $pods->display('preis1');
		$preis2 = $pods->display('preis2');
		$beschreibung = useNonBreakingSpace($pods->display('beschreibung'));
		$beschreibung2 = useNonBreakingSpace($pods->display('beschreibung2'));
		echo '<div class="' . esc_attr($item_class) . '">
			<div class="mkd-pli-content-holder d-flex flex-column align-items-start">
			<div class="mkd-pli-title-holder d-flex justify-content-between align-items-end w-100">
			<div class="dots-container">';
		echo '<h5 class="' . esc_attr($title_class) . ' m-0"><span>' . esc_html($bezeichnung) . '</span></h5>';
		echo '<div class="mkd-pli-dots" style="border-color: rgba(71,71,71,0.2);border-style: dashed"></div>
			</div>';
		echo '<h5 class="mkd-pli-price m-0">' . esc_html($preis1) . (empty($preis2) ? '' : ' / ' . esc_html($preis2)) . '</h5>';
		echo '</div>
			<div class="mkd-pli-bottom-content">
			<div class="mkd-pli-desc clearfix">';
		echo '<p>' . esc_html($beschreibung) . (empty($beschreibung2) ? '' : '<br>' . esc_html($beschreibung2)) . '</p>';
		echo '</div>
			</div>
			</div>
			</div>';
		$anzahl++;
	}
	if (0 === $anzahl) {
		echo '<p class="lead">Keine Speisekarte verfügbar.</p>';
	}
};

get_header();
include_once("page-header.php");
?>
<section id="speisekarte" class="container-fluid pe-0 ps-0 ms-0 me-0 block">
	<div class="container px-4">
		<div id="speisen" class="row gx-3 row1 pb-5">
			<div class="text-center mb-5">
				<h1 class="title text-uppercase">Speisekarte</h1>
				<p class="subtitle text-center ps-md-5 pe-md-5">
					Unsere Speisen werden mit viel Liebe und frischen Zutaten zubereitet.
				</p>
			</div>
			<div class="col-12 col-md-6 align-content-top pe-md-4">
				<h2>KUCHEN UND SÜßES</h2>
				<?php $zeige_kategorie('kuchen_und_susses'); ?>
			</div>
			<div class="col-12 col-md-6 align-content-top ps-md-4">
				<h2 class="text-uppercase pt-3 pt-md-0">Herzhaftes</h2>
				<?php $zeige_kategorie('herzhaftes'); ?>
			</div>
		</div>
		<div class="linie"></div>
		<div id="getraenke" class="row gx-3 row2 pb-5">
			<div class="text-center mb-5">
				<h1 class="title text-uppercase">Getränke</h1>
				<p class="subtitle text-center ps-md-5 pe-md-5">
					Genussvolle Vielfalt - ob heiß, kalt oder prickelnd
				</p>
			</div>
			<div class="col-12 col-md-6 align-content-top pe-md-4">
				<h2>HEIßGETRÄNKE</h2>
				<?php $zeige_kategorie('heissgetranke'); ?>
				<h2 class="text-uppercase pt-3">Alkoholfreie Getränke</h2>
				<?php $zeige_kategorie('alkoholfreie_getraen'); ?>
			</div>
			<div class="col-12 col-md-6 align-content-top ps-md-4">
				<h2 class="text-uppercase pt-3 pt-md-0">Alkoholische Getränke</h2>
				<?php $zeige_kategorie('alkoholische_getrank'); ?>
			</div>
		</div>
		<div class="linie"></div>
		<div id="spezi" class="row gx-3 row3 pb-5">
			<div class="text-center mb-5">
				<h1 class="title text-uppercase">Spezialitäten aus der Region</h1>
				<p class="subtitle text-center ps-md-5 pe-md-5">
					Lausitzer Qualitätsweine für Kenner und Genießer
					<br>Leinöl, Gewürzgurken und Honig
				</p>
			</div>
			<?php $zeige_kategorie('spezialitaten_aus_de', 'eintrag col-lg-6 col-md-6 col-sm-12 col-xs-12', 'mkd-pli-title entry-title'); ?>
		</div>
		<p class="text-center irrtum">Preisangaben ohne Gewähr. Änderungen und Irrtümer vorbehalten.</p>
	</div>
</section>
<?php
get_footer();

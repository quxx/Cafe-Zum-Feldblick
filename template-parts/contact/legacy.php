<?php
/* Legacy output until the Kontakt page is switched to blocks. */

get_header();

get_template_part( 'page-header' );
?>

<section id="kontakt" class="container-fluid pe-0 ps-0 ms-0 me-0 block block-padding page-height">
  <div class="text-center">
    <h1 class="title text-uppercase">Kontakt</h1>
    <p class="text-center ps-5 pe-5">
      Schreibt uns gerne oder ruft direkt an – wir freuen uns auf euch!
    </p>
    <p class="text-center ps-5 pe-5">
      Reservierungen bitte nur telefonisch – so können wir gleich alles persönlich mit euch abstimmen.
    </p>
    <p class="text-center ps-5 pe-5 pb-3">
      Für Gruppen ab 10 Personen bitten wir um Reservierung.
    </p>
    <div class="container">
      <div class="row justify-content-center">
        <p class="ps-3 pe-3 col-12 col-md-4 col-lg-3"><i class="fa-solid fa-phone"></i><a href="tel:+491624578244"> 0162 4578244</a></p>
        <p class="ps-3 pe-3 col-12 col-md-4 col-lg-3"><i class="fa-solid fa-location-dot"></i><a target="_blank" rel="noopener noreferrer" href='https://www.google.com/maps/search/?api=1&query=Fahrradcafé+"Zum+Feldblick"'> Säritzer Hauptstraße 10, 03205 Calau</a></p>
        <p class=" ps-3 pe-3 col-12 col-md-4 col-lg-3"><i class="fa-solid fa-envelope"></i><a href="mailto:info@fahrradcafe-zumfeldblick.de"> info@fahrradcafe-zumfeldblick.de</a></p>
      </div>
    </div>
  </div>
  <div class="container pt-3">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10">
        <?php
        echo do_shortcode(
          '[contact-form-7 title="Kontakt"]'
        );
        ?>
      </div>
    </div>
  </div>

</section>


<?php
get_footer();
?>

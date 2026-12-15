  <nav class="navbar navbar-expand-sm navbar-absolute <?php if (is_front_page()) echo 'isFront' ?>">
    <div class="container-fluid flex">
      <!-- <a id="nav-brand" class="navbar-brand" href="#">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo_original.svg" width="200" height="50" class="d-inline-block align-center" alt="">
      </a> -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <button class="navbar-toggler fullscreen-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <i class="fa-solid fa-xmark"></i>
        </button>
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url(''); ?>">Start</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('/ueber-uns'); ?>">Über uns</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('/aktuelles'); ?>">Aktuelles</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('/speisekarte'); ?>">Speisekarte</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo site_url('/kontakt'); ?>">Kontakt</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
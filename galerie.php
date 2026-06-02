<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Galerie – Collège Saint Joseph Elikia</title>
  
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet" />
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="global_style.css"/>
  <link rel="stylesheet" href="gallery_styles.css"/>
</head>
<body>
   <nav class="navbar navbar-expand-lg sticky-top">
   <div class="container">
    <a class="navbar-brand" href="index.php">
  <img src="logo.png" alt="Logo College saint joseph Elikia" class="logo-navbar" />
  College Saint joseph Elikia
</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-center" id="navMenu">
      <ul class="navbar-nav gap-1">
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Accueil</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'apropos.php') ? 'active' : ''; ?>" href="apropos.php">À Propos</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'actualites.php') ? 'active' : ''; ?>" href="actualites.php">Actualités</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'galerie.php') ? 'active' : ''; ?>" href="galerie.php">Galleries</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'paiement.php') ? 'active' : ''; ?>" href="paiement.php">Paiement</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
  </li>
</ul>
    </div>
    <a href="https://wa.me/243844699375" target="_blank" class="btn-whatsapp ms-3">
      <i class="bi bi-whatsapp"></i> WhatsApp
    </a>
  </div>
</nav>

  <!--  HERO  -->
  <section class="hero-galerie">
    <div class="deco deco-1"></div>
    <div class="deco deco-2"></div>
    <div class="hero-content">
      <div class="hero-camera-icon">
        <i class="bi bi-camera-fill"></i>
      </div>
      <h1 class="hero-title">Galerie <span>Photo</span></h1>
      <p class="hero-subtitle">Découvrez les moments forts et les espaces de notre établissement d'excellence</p>
    </div>
  </section>

  <!--  BARRE RECHERCHE + FILTRES  -->
  <div class="search-bar-wrap">
    <div class="container">
      <div class="search-bar-inner">
        <div class="search-input-wrap">
          <i class="bi bi-search search-icon"></i>
          <input type="text" id="searchInput" class="search-input" placeholder="Rechercher des photos..."/>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button class="btn-filtres" id="btnFiltres" onclick="toggleFiltres()">
            <i class="bi bi-funnel-fill"></i> Filtres
          </button>
          <button class="btn-view active" id="btnGrid" onclick="setView('grid')" title="Grille">
            <i class="bi bi-grid-3x3-gap-fill"></i>
          </button>
          <button class="btn-view" id="btnList" onclick="setView('list')" title="Liste">
            <i class="bi bi-list-ul"></i>
          </button>
        </div>
      </div>

      <!-- Filtres catégories -->
      <div class="filtres-panel" id="filtresPanel">
        <span class="filtre-label">Catégorie :</span>
        <button class="btn-cat active" onclick="filtrer('tous', this)">Tous</button>
        <button class="btn-cat" onclick="filtrer('evenement', this)">Événement</button>
        <button class="btn-cat" onclick="filtrer('laboratoire', this)">Laboratoire</button>
        <button class="btn-cat" onclick="filtrer('classe', this)">Classe</button>
        <button class="btn-cat" onclick="filtrer('ceremonie', this)">Cérémonie</button>
      </div>
    </div>
  </div>

  <!--  GALERIE  -->
  <section class="galerie-section">
    <div class="container">
      <div class="galerie-grid" id="galerieGrid">

        <!-- Carte 1 -->
        <div class="photo-card fade-up" data-cat="laboratoire" data-title="Abbé">
          <div class="photo-img" style="background:linear-gradient(135deg,#3a86ff,#1a3a8f)">
            <i class="bi bi-person-fill"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Abbé</h6>
            <span class="badge-cat">Laboratoire</span>
          </div>
        </div>

        <!-- Carte 3 -->
        <div class="photo-card fade-up" data-cat="evenement" data-title="Pères lors d'une messe">
          <div class="photo-img" style="background:linear-gradient(135deg,#9b59b6,#6c3483)">
            <i class="bi bi-star-fill"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Pères lors d'une messe</h6>
            <span class="badge-cat">Événement</span>
          </div>
        </div>

        <!-- Carte 4 -->
        <div class="photo-card fade-up" data-cat="laboratoire" data-title="Salle d'Informatique">
          <div class="photo-img" style="background:linear-gradient(135deg,#2ec4b6,#1a9e8f)">
            <i class="bi bi-pc-display"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Salle d'Informatique</h6>
            <span class="badge-cat">Laboratoire</span>
          </div>
        </div>

        <!-- Carte 5 -->
        <div class="photo-card fade-up" data-cat="ceremonie" data-title="Remise des diplômes">
          <div class="photo-img" style="background:linear-gradient(135deg,#e63946,#c0392b)">
            <i class="bi bi-mortarboard-fill"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Remise des diplômes</h6>
            <span class="badge-cat">Cérémonie</span>
          </div>
        </div>

        <!-- Carte 6 -->
        <div class="photo-card fade-up" data-cat="classe" data-title="Cours de Sciences">
          <div class="photo-img" style="background:linear-gradient(135deg,#1a3a8f,#3a86ff)">
            <i class="bi bi-journal-text"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Cours de Sciences</h6>
            <span class="badge-cat">Classe</span>
          </div>
        </div>

        <!-- Carte 7 -->
        <div class="photo-card fade-up" data-cat="evenement" data-title="Fête de l'école">
          <div class="photo-img" style="background:linear-gradient(135deg,#f5a623,#c77dff)">
            <i class="bi bi-balloon-fill"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Fête de l'école</h6>
            <span class="badge-cat">Événement</span>
          </div>
        </div>

        <!-- Carte 8 -->
        <div class="photo-card fade-up" data-cat="classe" data-title="Bibliothèque">
          <div class="photo-img" style="background:linear-gradient(135deg,#0d1b4b,#1a3a8f)">
            <i class="bi bi-book-fill"></i>
            <div class="photo-overlay">
              <div class="overlay-btn"><i class="bi bi-zoom-in"></i> Voir</div>
            </div>
          </div>
          <div class="photo-body">
            <h6>Bibliothèque</h6>
            <span class="badge-cat">Classe</span>
          </div>
        </div>

      </div>

      <!-- Aucun résultat -->
      <div class="no-result" id="noResult">
        <i class="bi bi-search" style="font-size:3rem;color:#ccc;"></i>
        <p>Aucune photo trouvée.</p>
      </div>
    </div>
  </section>

  <!--  FOOTER  -->
  <footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
      <div class="row g-4">

        <!-- Brand -->
        <div class="col-lg-3">
          <div class="footer-brand mb-3">
            <div class="footer-logo-placeholder p-2 mb-2 bg-secondary text-center rounded fw-bold" style="font-size: 0.85rem; line-height: 1.2;">Collège<br>Saint Elikia</div>
            <h5 class="fw-bold text-white mb-0">Collège Saint Elikia</h5>
          </div>
          <p class="footer-tagline small text-warning font-monospace">Discipline-Travail-Réussite</p>
          <p class="footer-desc small text-secondary" style="text-align: justify;">École conventionnée catholique offrant une formation complète de la maternelle au secondaire, dirigée par l'Abbé KOYANGBA BOMA Blaise sous l'Archidiocèse de Kinshasa.</p>
        </div>

        <!-- Liens rapides -->
        <div class="col-lg-2 col-6">
          <h6 class="text-white fw-bold mb-3">Liens Rapides</h6>
          <ul class="footer-nav list-unstyled small">
            <li class="mb-2"><a href="index.php" class="text-secondary text-decoration-none">Accueil</a></li>
            <li class="mb-2"><a href="apropos.php" class="text-secondary text-decoration-none">À Propos</a></li>
            <li class="mb-2"><a href="actualites.php" class="text-secondary text-decoration-none">Actualités</a></li>
            <li class="mb-2"><a href="paiement.php" class="text-secondary text-decoration-none">Paiement</a></li>
            <li class="mb-2"><a href="contact.php" class="text-secondary text-decoration-none">Contact</a></li>
          </ul>
        </div>

        <!-- Formations -->
        <div class="col-lg-3 col-6">
          <h6 class="text-white fw-bold mb-3">Nos Formations</h6>
          <ul class="list-unstyled small text-secondary">
            <li class="mb-2">Secondaire Général</li>
            <li class="mb-2">Scientifique (maths-physique & biologie-chimie)</li>
            <li class="mb-2">Littéraire (Latin-Philo)</li>
          </ul>
        </div>

        <!-- Contact footer -->
        <div class="col-lg-4">
          <h6 class="text-white fw-bold mb-3">Contact</h6>
          <div class="footer-contact-item small text-secondary mb-2">
            <i class="bi bi-telephone-fill text-primary me-2"></i><span>+243 898 235 125</span>
          </div>
          <div class="footer-contact-item small text-secondary mb-2">
            <i class="bi bi-envelope-fill text-danger me-2"></i><span>ecoleelikia@gmail.com</span>
          </div>
          <div class="footer-contact-item small text-secondary mb-3">
            <i class="bi bi-geo-alt-fill text-success me-2"></i><span>Av. Isiro n° 1 bis, Commune de Gombe. Kinshasa, RDC</span>
          </div>
          <a href="https://wa.me/243898235125" class="btn btn-success btn-sm w-100" target="_blank">
            <i class="bi bi-whatsapp me-2"></i>Contactez-nous sur WhatsApp
          </a>
        </div>

      </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom mt-4 pt-3 border-top border-secondary">
      <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2 small text-secondary">
        <p class="mb-0">© 2026 College Saint Elikia. Tous droits réservés.</p>
        <div class="footer-social fs-5">
          <a href="#" class="text-secondary me-3"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-secondary me-3"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-secondary"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- WhatsApp floating -->
  <a href="https://wa.me/243898235125" class="wa-float position-fixed bottom-0 end-0 m-4 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg" target="_blank" style="width: 60px; height: 60px; font-size: 2rem; z-index: 9999;">
    <i class="bi bi-whatsapp"></i>
  </a>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  <script src="global_scripts.js"></script>
  <script src="gallery_scripts.js"></script>
</body>
</html>
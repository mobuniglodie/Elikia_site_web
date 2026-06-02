<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php 
// Inclusion du fichier de connexion à la base de données
require_once 'db.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Actualités – Collège Saint Joseph Elikia</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="global_style.css"/>
  <link rel="stylesheet" href="gallery_style.css"/>
  <link rel="stylesheet" href="actualites.css"/>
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

  <section class="hero-actu">
    <div class="deco deco-1"></div>
    <div class="deco deco-2"></div>
    <div class="hero-content">
      <div class="hero-icon"><i class="bi bi-graph-up-arrow"></i></div>
      <h1 class="hero-title">Actualités & <span>Événements</span></h1>
      <p class="hero-subtitle">Suivez la vie du Collège saint joseph Elikia et découvrez nos dernières réalisations.</p>
    </div>
  </section>

  <div class="search-bar-wrap">
    <div class="container">
      <div class="search-bar-inner">
        <div class="search-input-wrap">
          <i class="bi bi-search search-icon"></i>
          <input type="text" id="searchInput" class="search-input" placeholder="Rechercher des actualités..."/>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button class="btn-filtres" onclick="toggleFiltres()">
            <i class="bi bi-funnel-fill"></i> Filtres
          </button>
          <button class="btn-view active" id="btnGrid" onclick="setView('grid')">
            <i class="bi bi-grid-3x3-gap-fill"></i>
          </button>
          <button class="btn-view" id="btnList" onclick="setView('list')">
            <i class="bi bi-list-ul"></i>
          </button>
        </div>
      </div>
      <div class="filtres-panel" id="filtresPanel">
        <span class="filtre-label">Catégorie :</span>
        <button class="btn-cat active" onclick="filtrer('tous', this)">Tous</button>
        <button class="btn-cat" onclick="filtrer('enseignement', this)">Enseignement</button>
        <button class="btn-cat" onclick="filtrer('infrastructure', this)">Infrastructure</button>
        <button class="btn-cat" onclick="filtrer('evenement', this)">Événement</button>
        <button class="btn-cat" onclick="filtrer('sport', this)">Sport</button>
      </div>
    </div>
  </div>

  <section class="actu-section">
    <div class="container">

      <?php
      try {
          $stmtFeatured = $pdo->query("SELECT * FROM articles WHERE is_featured = 1 LIMIT 1");
          $featured = $stmtFeatured->fetch();

          if ($featured): 
              $dateF = date('d-m-Y', strtotime($featured['date_publish']));
          ?>
              <h2 class="section-heading">À la Une</h2>
              <div class="featured-card fade-up">
                <div class="featured-img" style="background: url('<?php echo htmlspecialchars($featured['image_path']); ?>') center/cover;">
                  <?php if(empty($featured['image_path'])): ?>
                    <i class="bi bi-building" style="font-size: 4rem; color: #fff;"></i>
                  <?php endif; ?>
                </div>
                <div class="featured-body">
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge-une">À la Une</span>
                    <span class="featured-date"><?php echo htmlspecialchars($dateF); ?></span>
                  </div>
                  <h3><?php echo htmlspecialchars($featured['title']); ?></h3>
                  <p><?php echo htmlspecialchars($featured['summary']); ?></p>
                  <a href="article-single.php?id=<?php echo $featured['id']; ?>" class="btn-lire">Lire plus <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
          <?php 
          endif;
      } catch (PDOException $e) {
          // En cas d'erreur, on peut l'afficher temporairement pour debugger si besoin :
          // echo "Erreur : " . $e->getMessage();
      } 
      ?>

    </div>
  </section>

</body>
</html>
      <!-- Message si la recherche JS ne retourne rien -->
      <div class="no-result" id="noResult">
        <i class="bi bi-search" style="font-size:3rem;color:#ccc;"></i>
        <p>Aucune actualité trouvée.</p>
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
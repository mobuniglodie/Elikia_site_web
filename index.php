<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Accueil – College Saint joseph Elikia</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="global_style.css" />
  <link rel="stylesheet" href="gallery_styles.css" />
  <link rel="stylesheet" href="accueil.css" /> 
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
  <section class="hero-section" style="background-image:url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1400&q=80'); background-size:cover; background-position:center;">
    <div class="hero-overlay"></div>
    <div class="hero-body">
      <div class="container text-center">
        <!-- Logo circle -->
<div class="hero-logo-circle">
  <img src="logo.png" alt="Blason Elikya N'djili" class="logo-hero-img" />
</div>

        <!-- Title -->
        <h1 class="hero-title">College saint joseph Elikia</h1>

        <!-- Subtitle -->
        <p class="hero-subtitle">
          École conventionnée diocésaine catholique de l'Archidiocèse de Kinshasa, Du secondaire à l'humanite, nous formons les élites de demain avec excellence et valeurs.
        </p>

        <!-- Stats -->
        <div class="row g-3 justify-content-center mt-2">
          <div class="col-6 col-md-3">
            <div class="stat-box">
              <div class="stat-icon mx-auto" style="background:#3498db;"><i class="bi bi-people-fill"></i></div>
              <div class="stat-num" data-counter="2000" data-suffix="+">0+</div>
              <div class="stat-label">Élèves</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-box">
              <div class="stat-icon mx-auto" style="background:#22c55e;"><i class="bi bi-book-fill"></i></div>
              <div class="stat-num" data-counter="30" data-suffix="">0</div>
              <div class="stat-label">Classes</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-box">
              <div class="stat-icon mx-auto" style="background:#F5A623;"><i class="bi bi-award-fill"></i></div>
              <div class="stat-num" data-counter="3" data-suffix="">0</div>
              <div class="stat-label">Options</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-box">
              <div class="stat-icon mx-auto" style="background:#a855f7;"><i class="bi bi-star-fill"></i></div>
              <div class="stat-num" data-counter="2" data-suffix="">0</div>
              <div class="stat-label">Sections</div>
            </div>
          </div>
        </div>

        <!-- Carousel dots -->
        <div class="hero-dots mt-4">
          <span class="hero-dot active"></span>
          <span class="hero-dot"></span>
          <span class="hero-dot"></span>
        </div>
      </div>
    </div>
  </section>

  <!--  ABOUT MINI  -->
  <section class="about-mini" id="apropos">
    <div class="container">

      <!-- Badge -->
      <div class="text-center mb-2 fade-up">
        <span class="badge-pill"><i class="bi bi-shield-check"></i> Institution Catholique d'Excellence</span>
      </div>

      <div class="row align-items-center g-5">
        <!-- Text side -->
        <div class="col-lg-6">
          <h2 class="section-title mb-4 fade-up delay-1">
            Une École conventionnée Diocésaine<br>
            <span class="gradient-text">Catholique d'Excellence</span>
          </h2>
          <p class="about-text fade-up delay-2">
            Elikya est une institution privée d'obédience catholique, administrée par les prélats catholiques de l'Archidiocèse de Kinshasa.
          </p>
          <p class="about-text mt-3 fade-up delay-2">
            La genèse du College ELIKIA débute par suite d'un projet initialement baptisé <strong>«&nbsp;Centre Féminin Elikia&nbsp;»</strong> en 1986 par l'Abbé Christophe BITULU BINESHALA SALVATOR, Prêtre de l'Archidiocèse de Kinshasa, par l'entremise de son Éminence Joseph Albert Cardinal MALULA, alors Archevêque de Kinshasa et soutenu par son Excellence Monseigneur Eugène MOKE.
          </p>

          <!-- Mission card -->
          <div class="mission-card mt-4 fade-up delay-3">
            <h5><i class="bi bi-globe2"></i> Notre Mission</h5>
            <p>
              Elikia est dirigé de manière plus équilibrée par des diocésains, pour en assurer la mission. Ladite, chapotée par <strong style="color:#F5A623;">l'Abbé KOYANGBA BOMA Blaise</strong>, de grâce, qui ne cesse de frayer d'autres voies afin de former des citoyens responsables, compétents, engagés et enracinés dans les valeurs chrétiennes et prêts à contribuer au développement de leur communauté.
            </p>
          </div>

          <div class="mt-4 fade-up delay-4">
            <a href="index.html" class="btn-en-savoir">En savoir plus <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>

        <!-- Image side -->
        <div class="col-lg-6">
          <div class="school-img fade-up delay-2">
            <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800&q=80" alt="Élèves Elikya" />
            <div class="img-badge-top"><i class="bi bi-star-fill"></i> École d'Excellence</div>
            <div class="img-badge">
              <div style="font-size:.75rem;color:#888;font-weight:600;">Excellence Éducative</div>
              <div style="font-size:.8rem;font-weight:700;color:#333;"><i class="bi bi-star text-warning"></i> Depuis plus de 0 ans à Kinshasa</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--  VALUES  -->
  <section class="values-section" id="valeurs">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <h2 class="section-title mb-2">Nos Valeurs Fondamentales</h2>
        <p class="text-muted">Les piliers qui guident notre mission éducative et spirituelle</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 fade-up delay-1">
          <div class="value-card">
            <div class="value-icon" style="background:#e74c3c;"><i class="bi bi-heart-fill"></i></div>
            <h5>Valeurs Catholiques</h5>
            <p>Formation spirituelle et morale selon les enseignements de l'Église Catholique</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-2">
          <div class="value-card">
            <div class="value-icon" style="background:#F5A623;"><i class="bi bi-star-fill"></i></div>
            <h5>Excellence Académique</h5>
            <p>Programmes rigoureux et méthodes pédagogiques innovantes pour la réussite</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-3">
          <div class="value-card">
            <div class="value-icon" style="background:#3498db;"><i class="bi bi-people-fill"></i></div>
            <h5>Encadrement Personnalisé</h5>
            <p>Suivi individuel de chaque élève pour révéler son plein potentiel</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-4">
          <div class="value-card">
            <div class="value-icon" style="background:#22c55e;"><i class="bi bi-book-fill"></i></div>
            <h5>Formation Complète</h5>
            <p>Du secondaire à l'humanite avec options générales </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--  ADMINISTRATION  -->
  <section class="admin-section">
    <div class="container">
      <div class="admin-banner fade-up">
        <div class="admin-title-row">
          <i class="bi bi-award-fill"></i>
          <h3>Administration</h3>
        </div>
        <div class="row g-4">
          <!-- Admin card -->
          <div class="col-lg-6">
            <div class="admin-card">
              <div class="admin-card-icon"><i class="bi bi-award-fill"></i></div>
              <h6>Abbé KOYANGBA BOMA Blaise</h6>
              <div class="sub">Administrateur Gestionnaire</div>
              <p>
                Sous la direction spirituelle et administrative de l'Abbé KOYANGBA BOMA Blaise, Elikia maintient ses standards d'excellence tout en modernisant ses approches pédagogiques.
              </p>
            </div>
          </div>
          <!-- Affiliation -->
          <div class="col-lg-6">
            <div class="affil-box">
              <h6><i class="bi bi-plus-circle-fill me-2"></i>Affiliation Religieuse</h6>
              <div class="affil-item"><span class="affil-dot"></span>Archidiocèse de Kinshasa</div>
              <div class="affil-item"><span class="affil-dot"></span>École conventionnée Diocésaine Catholique</div>
              <div class="affil-item"><span class="affil-dot"></span>Gestion par les Prêtres Catholiques</div>
              <div class="affil-item"><span class="affil-dot"></span>Formation Spirituelle Intégrée</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--  NOS DIRECTIONS  -->
  <section class="directions-section" id="directions">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <div class="dir-title-icon" style="background:#22c55e; margin-bottom:20px;">
          <i class="bi bi-stars"></i>
        </div>
        <h2 class="section-title mb-2">
          Nos <span class="gradient-text">Directions</span>
        </h2>
        <p class="text-muted">Du secondaire à l'humanite, découvrez toutes nos directions</p>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- secondaire -->
        <div class="col-md-6 col-lg-3 fade-up delay-1">
          <div class="dir-card">
            <div class="dir-avatar" style="background:#fce4ec;">
              <i class="bi bi-emoji-smile-fill" style="color:#e91e63;font-size:2.5rem;"></i>
            </div>
            <div class="dir-name">École secondaire</div>
            <div class="dir-role" style="color:#e91e63;">Section secondaire</div>
            <div class="dir-dept">education de base</div>
          </div>
        </div>
        <!-- Primaire -->
        <div class="col-md-6 col-lg-3 fade-up delay-2">
          <div class="dir-card">
            <div class="dir-avatar" style="background:#e8f5e9;">
              <i class="bi bi-book-fill" style="color:#22c55e;font-size:2.5rem;"></i>
            </div>
            <div class="dir-name">formations</div>
            <div class="dir-role" style="color:#22c55e;">Section Primaire</div>
            <div class="dir-dept">Coordination des formations anglais et français</div>
          </div>
        </div>
        <!-- Secondaire Général -->
        <div class="col-md-6 col-lg-3 fade-up delay-3">
          <div class="dir-card">
            <div class="dir-avatar" style="background:#e3f2fd;">
              <i class="bi bi-mortarboard-fill" style="color:#3498db;font-size:2.5rem;"></i>
            </div>
            <div class="dir-name">Secondaire Général</div>
            <div class="dir-role" style="color:#3498db;">Elikia 1</div>
            <div class="dir-dept"> Latin-Philo</div>
          </div>
        </div>
        <!-- Secondaire Technique -->
        <div class="col-md-6 col-lg-3 fade-up delay-4">
          <div class="dir-card">
            <div class="dir-avatar" style="background:#fff3e0;">
              <i class="bi bi-tools" style="color:#F5A623;font-size:2.5rem;"></i>
            </div>
            <div class="dir-name">Secondaire </div>
            <div class="dir-role" style="color:#F5A623;">Elikia 2 </div>
            <div class="dir-dept"> math-physique</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--  ATELIERS  -->
  <section class="ateliers-section">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <h2 class="mb-2" style="font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:900;">
          🔧 Ateliers Pratiques
        </h2>
        <p style="opacity:.85;max-width:540px;margin:0 auto;">
          Équipements modernes et environnement d'apprentissage optimal pour une formation pratique de qualité
        </p>
      </div>
      <div class="row g-4 mb-5">
        <div class="col-md-6 fade-up delay-1">
          <div class="atelier-card">
            <div class="atelier-icon"><i class="bi bi-display-fill"></i></div>
            <div>
              <h5>Laboratoire Informatique</h5>
              <p>Ateliers pratiques en informatique et nouvelles technologies</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 fade-up delay-2">
          <div class="atelier-card">
            <div class="atelier-icon"><i class="bi bi-flask-fill"></i></div>
            <div>
              <h5>Laboratoire Sciences</h5>
              <p>Expériences scientifiques et recherche appliquée</p>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center fade-up delay-3">
        <a href="#" class="btn-decouvrir">Découvrir nos équipements <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!--  CHIFFRES CLES  -->
  <section class="chiffres-section" id="chiffres">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <div class="dir-title-icon" style="background:#7B2FF7; margin-bottom:20px;">
          <i class="bi bi-graph-up-arrow"></i>
        </div>
        <h2 class="section-title mb-2">
          Nos <span class="gradient-text">Chiffres Clés</span>
        </h2>
        <p class="text-muted">Découvrez l'impact et la diversité de notre établissement d'excellence</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4 fade-up delay-1">
          <div class="chiffre-card">
            <div class="chiffre-icon" style="background:#3498db;"><i class="bi bi-people-fill"></i></div>
            <div class="chiffre-num" data-counter="2000" data-suffix="+">0+</div>
            <div class="chiffre-label">Élèves</div>
            <div class="chiffre-desc">Élèves actifs dans toutes les sections</div>
          </div>
        </div>
        <div class="col-md-4 fade-up delay-2">
          <div class="chiffre-card">
            <div class="chiffre-icon" style="background:#e74c3c;"><i class="bi bi-book-fill"></i></div>
            <div class="chiffre-num" data-counter="30" data-suffix="">0</div>
            <div class="chiffre-label">Classes</div>
            <div class="chiffre-desc">Salles de classes modernes et équipées</div>
          </div>
        </div>
        <div class="col-md-4 fade-up delay-3">
          <div class="chiffre-card">
            <div class="chiffre-icon" style="background:#F5A623;"><i class="bi bi-award-fill"></i></div>
            <div class="chiffre-num" data-counter="3" data-suffix="">0</div>
            <div class="chiffre-label">Options</div>
            <div class="chiffre-desc">Options d'excellence disponibles</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--  ACTUALITES  -->
  <section class="actu-section" id="actualites">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <div class="dir-title-icon" style="background:#7B2FF7; margin-bottom:20px;">
          <i class="bi bi-graph-up-arrow"></i>
        </div>
        <h2 class="section-title mb-2">
          Actualités &amp; <span class="gradient-text">Événements</span>
        </h2>
        <p class="text-muted">Suivez la vie de notre école et découvrez nos dernières réalisations et événements marquants</p>
      </div>

      <!-- Featured article -->
      <div class="actu-hero fade-up delay-1">
        <img class="actu-img" src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=700&q=80" alt="Messe du Saint Esprit" />
        <div class="actu-content">
          <span class="badge-une">À la Une</span>
          <div class="actu-date">18/06/2025</div>
          <h4>Messe du Saint Esprit pour cette rentrée Scolaire 2025 - 2026</h4>
          <p>Ce vendredi 26 fevrier 2026, le College saint joseph Elikia/Gombe s'est rassemblée dans la joie et la ferveur pour célébrer la messe du Saint Esprit.</p>
          <a href="#" class="btn-lire">Lire l'article complet <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>

      <!-- CTA -->
      <div class="text-center mt-5 fade-up delay-2">
        <a href="#" class="btn-voir-actu">Voir toutes les actualités <i class="bi bi-arrow-right"></i></a>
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
            <li class="mb-2"><a href="gallery.php" class="text-secondary text-decoration-none">Galeries</a></li>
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
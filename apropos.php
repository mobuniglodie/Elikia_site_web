<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php

require_once 'db.php'; 

$db = isset($connexion) ? $connexion : $pdo;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>À Propos – Collège saint joseph Elikia</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="global_style.css" />
  <link rel="stylesheet" href="gallery_styles.css" /> 
  <link rel="stylesheet" href="apropos.css" /> 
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

  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <div class="hero-icon">
        <i class="bi bi-stars"></i>
      </div>
      <h1 class="hero-title">À propos<span>À propos</span></h1>
      <p class="hero-subtitle">Une institution d'excellence au service de l'éducation depuis plus de 30 ans</p>
      <span class="badge-since"><i class="bi bi-globe2"></i> Depuis 1987</span>
    </div>
  </section>

  <section class="about-section">
    <div class="container">
      <div class="row align-items-center g-5">

        <div class="col-lg-6">
          <p class="section-label fade-up">Notre Histoire</p>
          <h2 class="section-title mb-4 fade-up delay-1">
            Une École Privée Diocésaine<br>
            <span>Catholique d'Excellence</span>
          </h2>
          <p class="about-text fade-up delay-2">
            Elikya est une institution conventionnée d'obédience catholique, administrée par les prélats catholiques de l'Archidiocèse de Kinshasa.
          </p>
          <p class="about-text mt-3 fade-up delay-2">
            La genèse du Collège saint joseph Elikia débute par suite d'un projet initialement baptisé <strong>«&nbsp;Centre Féminin Elikia&nbsp;»</strong> en 1986 par l'Abbé Christophe BITULU BINESHALA SALVATOR, Prêtre de l'Archidiocèse de Kinshasa, par l'entremise de son Éminence Joseph Albert Cardinal MALULA, alors Archevêque de Kinshasa et soutenu par son Excellence Monseigneur Eugène MOKE.
          </p>
          <p class="about-text mt-3 fade-up delay-3">
            Il a ouvert ses portes en <strong>1987</strong>, d'abord comme centre de formation des filles mères, d'où son prénom de naissance&nbsp;: le <strong style="color:#1B2A6B;">« COMPLEXE SCOLAIRE FÉMININ ELIKYA »</strong>.
          </p>
          <p class="about-text mt-3 fade-up delay-3">
            En fin 2021, son Promoteur l'aurait confié à l'archidiocèse de Kinshasa, lui octroyant un nouveau statut juridique, puis rebaptisé <strong style="color:#1B2A6B;">« Complexe Scolaire ELIKYA »</strong> — aujourd'hui un grand établissement scolaire de prestige et une référence de l'excellence pédagogique en Afrique francophone.
          </p>

          <ul class="feature-list mt-4 fade-up delay-4" style="list-style: none; padding-left: 0;">
            <li class="mb-2"><span class="check-icon me-2" style="color: #22c55e;"><i class="bi bi-check-lg"></i></span> Formation complète de la maternelle au secondaire</li>
            <li class="mb-2"><span class="check-icon me-2" style="color: #22c55e;"><i class="bi bi-check-lg"></i></span> Options générales (Sciences, Latin-Philo, Pédagogie)</li>
            <li class="mb-2"><span class="check-icon me-2" style="color: #22c55e;"><i class="bi bi-check-lg"></i></span> Options techniques (Commerciale, Coupe et Couture, Hôtellerie, Électricité)</li>
            <li class="mb-2"><span class="check-icon me-2" style="color: #22c55e;"><i class="bi bi-check-lg"></i></span> Laboratoires modernes et ateliers équipés</li>
            <li class="mb-2"><span class="check-icon me-2" style="color: #22c55e;"><i class="bi bi-check-lg"></i></span> Corps enseignant qualifié et expérimenté</li>
          </ul>
        </div>

        <div class="col-lg-6">
          <div class="school-img-wrap fade-up delay-2 mb-4">
            <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&q=80" alt="École Elikya" class="img-fluid rounded-3 shadow" />
            <span class="badge-excellence"><i class="bi bi-star-fill"></i> École d'Excellence</span>
          </div>

          <div class="row g-3 mb-4 fade-up delay-3">
            <div class="col-4">
              <div class="text-center p-3 rounded-3 bg-white shadow-sm border">
                <div class="fw-900 text-navy" style="font-family:'Playfair Display',serif;font-size:2rem;color:#1B2A6B;" data-counter="38" data-suffix="+">38+</div>
                <div class="text-muted" style="font-size:.78rem;">Années d'expérience</div>
              </div>
            </div>
            <div class="col-4">
              <div class="text-center p-3 rounded-3 bg-white shadow-sm border">
                <div style="font-family:'Playfair Display',serif;font-size:2rem;color:#F5A623;font-weight: 900;" data-counter="5" data-suffix="">5</div>
                <div class="text-muted" style="font-size:.78rem;">Directions pédagogiques</div>
              </div>
            </div>
            <div class="col-4">
              <div class="text-center p-3 rounded-3 bg-white shadow-sm border">
                <div style="font-family:'Playfair Display',serif;font-size:2rem;color:#22c55e;font-weight: 900;" data-counter="8" data-suffix="">8</div>
                <div class="text-muted" style="font-size:.78rem;">Filières de formation</div>
              </div>
            </div>
          </div>

          <div class="mission-card fade-up delay-4 p-4 rounded-3 shadow-sm" style="background-color: #f8f9fa; border-left: 5px solid #1B2A6B;">
            <h4><i class="bi bi-heart-fill text-danger me-2"></i> Notre Mission</h4>
            <p class="mb-0" style="text-align: justify;">
              Elikya est dirigé de manière plus équilibrée par des diocésains, pour en assurer la mission. Ladite mission est chapeautée par l'Abbé KOYANGBA BOMA Blaise, qui ne cesse de frayer d'autres voies afin de former des citoyens responsables, compétents, engagés et enracinés dans les valeurs chrétiennes et prêts à contribuer au développement de leur communauté.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="directions-section py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <p class="section-label">Notre Équipe</p>
        <h2 class="section-title">Nos Directions <span style="color:#1B2A6B;">Pédagogiques</span></h2>
      </div>

      <div class="row g-4 justify-content-center">

        <div class="col-md-6 col-lg-4 fade-up delay-1">
          <div class="staff-card text-center p-4 bg-white rounded-3 shadow-sm border h-100">
            <div class="staff-avatar-placeholder mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle" style="width: 100px; height: 100px; background-color: #e9ecef; font-size: 3rem; color: #6c757d;"><i class="bi bi-person-fill"></i></div>
            <h5 class="staff-name fw-bold">Abbé Benjamin AKUNDA</h5>
            <p class="staff-role text-muted">Préfet des études, Chef d'établissement</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 fade-up delay-2">
          <div class="staff-card text-center p-4 bg-white rounded-3 shadow-sm border h-100">
            <div class="staff-avatar-placeholder mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle" style="width: 100px; height: 100px; background-color: #e9ecef; font-size: 3rem; color: #6c757d;"><i class="bi bi-person-fill"></i></div>
            <h5 class="staff-name fw-bold">Abbé Victor KUENGANA</h5>
            <p class="staff-role text-muted">Directeur de Discipline</p>
            <p class="staff-dept small text-secondary">Encadrement et discipline scolaire</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 fade-up delay-3">
          <div class="staff-card text-center p-4 bg-white rounded-3 shadow-sm border h-100">
            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=300&q=80" alt="Madame Gisèle" class="staff-avatar mb-3 rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" />
            <h5 class="staff-name fw-bold">Madame Gisèle MASAKA</h5>
            <p class="staff-role text-muted">Directrice, Chef d'établissement/École Primaire</p>
            <p class="staff-dept small text-secondary">Coordination pédagogique primaire</p>
          </div>
        </div>

      </div>

      <div class="admin-banner mt-5 fade-up p-4 bg-white rounded-3 shadow-sm border">
        <div class="row align-items-center g-4">
          <div class="col-md-auto text-center">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&q=80" alt="Abbé Blaise" class="admin-photo rounded-circle border border-3 border-primary" style="width: 120px; height: 120px; object-fit: cover;" />
          </div>
          <div class="col-md">
            <h4 class="admin-name fw-bold text-dark">Abbé Blaise KOYANGBA BOMA</h4>
            <p class="admin-title text-primary fw-semibold">Administrateur Gestionnaire</p>
            <p class="text-secondary" style="font-size:.95rem; line-height:1.7; text-align: justify;">
              Dirige notre institution avec une vision moderniste tout en préservant nos valeurs catholiques fondamentales. Sous sa direction, l'école Elikya est devenue une référence de l'excellence pédagogique et éducative en Afrique francophone.
            </p>
          </div>
          <div class="col-md-5">
            <h6 class="mb-3 fw-bold" style="color:#F5A623;">
              <i class="bi bi-plus-circle-fill me-2"></i>Affiliation Religieuse
            </h6>
            <ul class="affiliation-list" style="list-style: none; padding-left: 0;">
              <li class="d-flex align-items-center mb-2 p-2 bg-light rounded">
                <span class="affil-icon me-2"><i class="bi bi-building" style="color:#1B2A6B;"></i></span>
                <span class="small fw-semibold text-secondary">Archidiocèse de Kinshasa</span>
                <i class="bi bi-check-circle-fill ms-auto" style="color:#22c55e;"></i>
              </li>
              <li class="d-flex align-items-center mb-2 p-2 bg-light rounded">
                <span class="affil-icon me-2"><i class="bi bi-mortarboard" style="color:#1B2A6B;"></i></span>
                <span class="small fw-semibold text-secondary">École Privée Diocésaine Catholique</span>
                <i class="bi bi-check-circle-fill ms-auto" style="color:#22c55e;"></i>
              </li>
              <li class="d-flex align-items-center mb-2 p-2 bg-light rounded">
                <span class="affil-icon me-2"><i class="bi bi-shield-check" style="color:#1B2A6B;"></i></span>
                <span class="small fw-semibold text-secondary">Gestion par les Prêtres Catholiques</span>
              </li>
              <li class="d-flex align-items-center p-2 bg-light rounded">
                <span class="affil-icon me-2"><i class="bi bi-book" style="color:#1B2A6B;"></i></span>
                <span class="small fw-semibold text-secondary">Formation Spirituelle Intégrée</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="values-section py-5">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <p class="section-label">Ce qui nous définit</p>
        <h2 class="section-title mb-2">Nos Valeurs <span style="color:#1B2A6B;">Fondamentales</span></h2>
        <p class="text-muted">Les piliers qui guident notre mission éducative et spirituelle</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 fade-up delay-1">
          <div class="value-card text-center p-4 border rounded-3 h-100 shadow-sm">
            <div class="value-icon mb-3 d-inline-flex align-items-center justify-content-center text-white rounded-circle" style="background:#e74c3c; width: 60px; height: 60px; font-size: 1.5rem;"><i class="bi bi-plus-lg"></i></div>
            <h5 class="fw-bold">Valeurs Catholiques</h5>
            <p class="small text-muted mb-0">Formation spirituelle et morale selon les enseignements de l'Église Catholique</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-2">
          <div class="value-card text-center p-4 border rounded-3 h-100 shadow-sm">
            <div class="value-icon mb-3 d-inline-flex align-items-center justify-content-center text-white rounded-circle" style="background:#F5A623; width: 60px; height: 60px; font-size: 1.5rem;"><i class="bi bi-star-fill"></i></div>
            <h5 class="fw-bold">Excellence Académique</h5>
            <p class="small text-muted mb-0">Programmes rigoureux et méthodes pédagogiques innovantes pour la réussite</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-3">
          <div class="value-card text-center p-4 border rounded-3 h-100 shadow-sm">
            <div class="value-icon mb-3 d-inline-flex align-items-center justify-content-center text-white rounded-circle" style="background:#3498db; width: 60px; height: 60px; font-size: 1.5rem;"><i class="bi bi-people-fill"></i></div>
            <h5 class="fw-bold">Encadrement Personnalisé</h5>
            <p class="small text-muted mb-0">Suivi individuel de chaque élève pour révéler son plein potentiel</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up delay-4">
          <div class="value-card text-center p-4 border rounded-3 h-100 shadow-sm">
            <div class="value-icon mb-3 d-inline-flex align-items-center justify-content-center text-white rounded-circle" style="background:#22c55e; width: 60px; height: 60px; font-size: 1.5rem;"><i class="bi bi-book-fill"></i></div>
            <h5 class="fw-bold">Formation Complète</h5>
            <p class="small text-muted mb-0">De la maternelle au secondaire avec options générales et techniques</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
      <div class="row g-4">

        <div class="col-lg-3">
          <div class="footer-brand mb-3">
            <div class="footer-logo-placeholder p-2 mb-2 bg-secondary text-center rounded fw-bold" style="font-size: 0.85rem; line-height: 1.2;">Collège<br>Saint Elikia</div>
            <h5 class="fw-bold text-white mb-0">Collège Saint Elikia</h5>
          </div>
          <p class="footer-tagline small text-warning font-monospace">Discipline-Travail-Réussite</p>
          <p class="footer-desc small text-secondary" style="text-align: justify;">École conventionnée catholique offrant une formation complète de la maternelle au secondaire, dirigée par l'Abbé KOYANGBA BOMA Blaise sous l'Archidiocèse de Kinshasa.</p>
        </div>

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

        <div class="col-lg-3 col-6">
          <h6 class="text-white fw-bold mb-3">Nos Formations</h6>
          <ul class="list-unstyled small text-secondary">
            <li class="mb-2">Secondaire Général</li>
            <li class="mb-2">Scientifique (maths-physique & biologie-chimie)</li>
            <li class="mb-2">Littéraire (Latin-Philo)</li>
          </ul>
        </div>

        <div class="col-lg-4">
          <h6 class="text-white fw-bold mb-3">Contact</h6>
          <div class="footer-contact-item small text-secondary mb-2">
            <i class="bi bi-telephone-fill text-primary me-2"></i><span>+243 898 235 125</span>
          </div>
          <div class="footer-contact-item small text-secondary mb-2">
            <i class="bi bi-envelope-fill text-danger me-2"></i><span>ecoleelikya@gmail.com</span>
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

  <a href="https://wa.me/243898235125" class="wa-float position-fixed bottom-0 end-0 m-4 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg" target="_blank" style="width: 60px; height: 60px; font-size: 2rem; z-index: 9999;">
    <i class="bi bi-whatsapp"></i>
  </a>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  <script src="global_scripts.js"></script>
  <script src="gallery_scripts.js"></script>
</body>
</html>
<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php
// 1. APPEL DE TA CONFIGURATION EXISTANTE
//  Remplace 'db.php' par le vrai nom de ton fichier (ex: 'connexion.php' ou 'config.php')
require_once 'db.php'; 

$status = "";
$message_retour = "";

// 2. TRAITEMENT DU FORMULAIRE DE CONTACT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = strip_tags(trim($_POST['nom']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $sujet = strip_tags(trim($_POST['sujet']));
    $message = strip_tags(trim($_POST['message']));

    if (empty($nom) || !$email || empty($sujet) || empty($message)) {
        $status = "error";
        $message_retour = "❌ Veuillez remplir tous les champs obligatoires (*).";
    } else {
        try {
            // ⚠️ Attention : Si dans ton fichier de config tu as écrit $connexion = new PDO(...),
            // remplace ci-dessous $pdo par $connexion
            $sql = "INSERT INTO messages_contact (nom, email, sujet, message) VALUES (:nom, :email, :sujet, :message)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':sujet' => $sujet,
                ':message' => $message
            ]);

            $status = "success";
            $message_retour = "✅ Message envoyé avec succès ! Nous vous répondrons bientôt.";
            
            // On vide les champs après un envoi réussi
            $_POST = array();
        } catch (PDOException $e) {
            $status = "error";
            $message_retour = "❌ Une erreur est survenue lors de l'envoi du message.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact – College saint joseph Elikia</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="contact.css"/>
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

  <!-- HERO  -->
  <section class="hero-contact">
    <div class="deco deco-1"></div>
    <div class="deco deco-2"></div>
    <div class="hero-content">
      <div class="hero-phone-icon">
        <i class="bi bi-telephone-fill"></i>
      </div>
      <h1 class="hero-title">Contactez- <span>nous</span></h1>
      <p class="hero-subtitle">Nous sommes là pour répondre à toutes vos questions.</p>
    </div>
  </section>

  <!--  CONTACT SECTION  -->
  <section class="contact-section">
    <div class="container">
      <div class="row g-4">

        <!-- Cartes info -->
        <div class="col-lg-5">

          <!-- Téléphone -->
          <div class="info-card fade-up">
            <div class="info-icon icon-blue"><i class="bi bi-telephone-fill"></i></div>
            <div>
              <h5>Téléphone</h5>
              <a href="tel:+243844699375" class="info-value">+243 844 699 375</a>
              <p>Appelez-nous du lundi au vendredi</p>
            </div>
          </div>

          <!-- Email -->
          <div class="info-card fade-up">
            <div class="info-icon icon-red"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <h5>Email</h5>
              <a href="mailto:ecoleelikya@gmail.com" class="info-value">ecoleelikya@gmail.com</a>
              <p>Écrivez-nous à tout moment</p>
            </div>
          </div>

          <!-- Localisation -->
          <div class="info-card fade-up">
            <div class="info-icon icon-green"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <h5>Localisation</h5>
              <span class="info-value">1 bis, Av: Kamina, Quartier 7</span>
              <p>Commune de N'djili, Kinshasa</p>
            </div>
          </div>

          <!-- Horaires -->
          <div class="info-card fade-up">
            <div class="info-icon icon-purple"><i class="bi bi-clock-fill"></i></div>
            <div>
              <h5>Horaires</h5>
              <p class="info-sub" style="font-weight:700;color:#1a1a2e;font-size:0.95rem;">Lun - Ven: 7h00 - 17h00</p>
              <p class="info-sub">Sam: 8h00 - 12h00</p>
            </div>
          </div>

        </div>

        <!-- Formulaire -->
        <div class="col-lg-7 fade-up">
          <div class="form-card">
            <h4><i class="bi bi-person-circle"></i> Envoyez-nous un message</h4>
            
            <!-- Affichage de l'alerte -->
            <?php if (!empty($message_retour)): ?>
                <div class="alert <?php echo ($status == 'success') ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message_retour; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nom complet *</label>
                <input type="text" class="form-control" name="nom" placeholder="Votre nom complet" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" required/>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" placeholder="votre@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required/>
              </div>
              <div class="col-12">
                <label class="form-label">Sujet *</label>
                <input type="text" class="form-control" name="sujet" placeholder="Objet du message" value="<?php echo isset($_POST['sujet']) ? htmlspecialchars($_POST['sujet']) : ''; ?>" required/>
              </div>
              <div class="col-12">
                <label class="form-label">Message *</label>
                <textarea class="form-control" name="message" rows="6" placeholder="Votre message..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-send border-0 w-100 py-3 text-white fw-bold">
                  <i class="bi bi-send-fill"></i> Envoyer le message
                </button>
              </div>
            </form>
          </div>
        </div>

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
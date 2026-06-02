<?php
// Permet de récupérer le nom du fichier actuel (ex: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php
// CONFIGURATION ET REQUÊTES DE STATISTIQUES GLOBALEs (BACKEND)

// 1. Inclusion de votre fichier de configuration unique
require_once 'db.php'; 

// 2. Gestion de l'alias pour être compatible avec tout votre projet
$pdo = $connexion ?? $pdo;

// Initialisation des variables par défaut en cas de table vide ou d'erreur
$nbEleves = 0;
$totalEncaisse = 0;
$nbPayes = 0;
$nbImpayes = 0;

if ($pdo) {
    try {
        // A. Nombre total d'élèves inscrits
        $nbEleves = $pdo->query("SELECT COUNT(*) FROM eleves")->fetchColumn();

        // B. Total Général Encaissé par l'établissement
        $totalEncaisse = $pdo->query("SELECT SUM(montant_paye) FROM paiements")->fetchColumn() ?? 0;

        // C. Nombre d'élèves considérés "En règle" (Exemple : ayant payé au moins 50 000 FC au total)
        $nbPayes = $pdo->query("SELECT COUNT(DISTINCT matricule_eleve) FROM paiements WHERE matricule_eleve IN (SELECT matricule_eleve FROM paiements GROUP BY matricule_eleve HAVING SUM(montant_paye) >= 50000)")->fetchColumn();
        
        // D. Calcul des élèves en retard ou sans paiement
        $nbImpayes = $nbEleves - $nbPayes;

    } catch (Exception $e) {
        // En cas de problème de structure, les compteurs restent à 0
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Paiement – Collège Saint Joseph Elikia</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="global_style.css" />
  <link rel="stylesheet" href="gallery_styles.css" /> 
  <link rel="stylesheet" href="paiement.css" /> 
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
      <<ul class="navbar-nav gap-1">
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

  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-icon" style="background:#EAF2FA">
        <i class="bi bi-people-fill" style="color:var(--primary)"></i>
      </div>
      <div>
        <div class="stat-label">Élèves inscrits</div>
        <div class="stat-val" id="nb-eleves"><?= number_format($nbEleves, 0, '.', ' ') ?></div>
      </div>
    </div>
    <div class="stat-item">
      <div class="stat-icon" style="background:#D5F5E3">
        <i class="bi bi-check-circle-fill" style="color:var(--success)"></i>
      </div>
      <div>
        <div class="stat-label">Paiements en règle</div>
        <div class="stat-val" id="nb-payes"><?= number_format($nbPayes, 0, '.', ' ') ?></div>
      </div>
    </div>
    <div class="stat-item">
      <div class="stat-icon" style="background:#FADBD8">
        <i class="bi bi-exclamation-circle-fill" style="color:var(--danger)"></i>
      </div>
      <div>
        <div class="stat-label">Incomplets/Impayés</div>
        <div class="stat-val" id="nb-impayes"><?= number_format($nbImpayes, 0, '.', ' ') ?></div>
      </div>
    </div>
    <div class="stat-item">
      <div class="stat-icon" style="background:#FEF9E7">
        <i class="bi bi-cash-coin" style="color:#B7770D"></i>
      </div>
      <div>
        <div class="stat-label">Total encaissé</div>
        <div class="stat-val" id="total-encaisse"><?= number_format($totalEncaisse, 0, '.', ' ') ?> FC</div>
      </div>
    </div>
  </div>

  <div class="main-wrap">

    <div class="page-title">Paiement des Frais Scolaires</div>
    <div class="page-sub">Enregistrez, consultez et gérez les paiements des élèves</div>

    <div class="tabs-elikia">
      <button class="tab-btn active" data-tab="paiement">
        <i class="bi bi-credit-card"></i> Nouveau Paiement
      </button>
      <button class="tab-btn" data-tab="historique">
        <i class="bi bi-clock-history"></i> Historique
      </button>
      <button class="tab-btn" data-tab="eleves">
        <i class="bi bi-person-lines-fill"></i> Gestion Élèves
      </button>
    </div>

    <div id="sec-paiement">
      <div class="row g-4">

        <div class="col-lg-7">

          <div class="card-elikia mb-4">
            <div class="card-header-elikia">
              <span class="badge-step">01</span>
              <h5>Identification de l'élève</h5>
            </div>
            <div class="card-body-elikia">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label-elikia">Matricule</label>
                  <div class="input-group-elikia">
                    <i class="bi bi-search input-icon"></i>
                    <input type="text" class="form-control-elikia" id="matricule" placeholder="Ex: EL-2025-001"/>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label-elikia">Nom & Prénom</label>
                  <input type="text" class="form-control-elikia" id="nom-eleve" placeholder="Nom de l'élève" readonly/>
                </div>
                <div class="col-md-4">
                  <label class="form-label-elikia">Classe</label>
                  <input type="text" class="form-control-elikia" id="classe-eleve" placeholder="—" readonly/>
                </div>
                <div class="col-md-4">
                  <label class="form-label-elikia">Section</label>
                  <input type="text" class="form-control-elikia" id="section-eleve" placeholder="—" readonly/>
                </div>
                <div class="col-md-4">
                  <label class="form-label-elikia">Tuteur</label>
                  <input type="text" class="form-control-elikia" id="tuteur-eleve" placeholder="—" readonly/>
                </div>
              </div>
            </div>
          </div>

          <div class="card-elikia mb-4">
            <div class="card-header-elikia">
              <span class="badge-step">02</span>
              <h5>Sélection des frais à payer</h5>
            </div>
            <div class="card-body-elikia">
              <div class="table-responsive">
                <table class="frais-table">
                  <thead>
                    <tr>
                      <th style="width:40px"><input type="checkbox" class="checkbox-elikia" id="chk-all"/></th>
                      <th>Nature des frais</th>
                      <th>Montant Total (FC)</th>
                      <th>Reste à payer</th>
                      <th>Statut</th>
                    </tr>
                  </thead>
                  <tbody id="frais-tbody">
                    <tr>
                      <td colspan="5" class="text-center text-muted py-3">
                        Veuillez saisir un matricule élève valide pour charger la situation financière.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card-elikia">
            <div class="card-header-elikia">
              <span class="badge-step">03</span>
              <h5>Mode de paiement</h5>
            </div>
            <div class="card-body-elikia">
              <div class="mode-cards mb-3" id="mode-cards">
                <div class="mode-card active" data-mode="Espèces">
                  <div class="mc-icon">💵</div>
                  <div class="mc-label">Espèces</div>
                </div>
                <div class="mode-card" data-mode="Mobile Money">
                  <div class="mc-icon">📱</div>
                  <div class="mc-label">Mobile Money</div>
                </div>
                <div class="mode-card" data-mode="Virement bancaire">
                  <div class="mc-icon">🏦</div>
                  <div class="mc-label">Virement</div>
                </div>
                <div class="mode-card" data-mode="Chèque">
                  <div class="mc-icon">📝</div>
                  <div class="mc-label">Chèque</div>
                </div>
              </div>
              <input type="hidden" id="selected-mode" value="Espèces">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label-elikia">Référence de transaction / Bordereau</label>
                  <input type="text" class="form-control-elikia" id="ref-trans" placeholder="Ex: BORD-2026-99"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label-elikia">Observations</label>
                  <input type="text" class="form-control-elikia" id="obs" placeholder="Remarque éventuelle (Ex: 1ère tranche)"/>
                </div>
              </div>
            </div>
          </div>

        </div>

        <div class="col-lg-5">
          <div class="card-elikia mb-4">
            <div class="card-header-elikia">
              <span class="badge-step" style="background:var(--accent)">04</span>
              <h5>Récapitulatif du paiement</h5>
            </div>
            <div class="card-body-elikia">
              <div class="summary-box mb-3">
                <div class="d-flex justify-content-between mb-2">
                  <span class="s-label">Élève</span>
                  <span id="sum-eleve" style="font-size:.9rem; font-weight: bold;">—</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="s-label">Classe</span>
                  <span id="sum-classe" style="font-size:.9rem; font-weight: bold;">—</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="s-label">Mode</span>
                  <span id="sum-mode" style="font-size:.9rem; font-weight: bold;">Espèces</span>
                </div>
                <hr/>
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div class="s-label">Montant sélectionné</div>
                    <div class="s-val" id="sum-montant">0 FC</div>
                  </div>
                  <i class="bi bi-cash-stack" style="font-size:2.2rem;opacity:.5"></i>
                </div>
              </div>

              <div id="detail-items" style="margin-bottom:14px;font-size:.85rem;color:var(--text-muted)">
                Aucun frais sélectionné.
              </div>

              <div class="mb-3">
                <label class="form-label-elikia">Ajuster montant à percevoir (FC)</label>
                <div class="input-group-elikia">
                  <i class="bi bi-cash input-icon"></i>
                  <input type="number" class="form-control-elikia" id="montant-partiel" placeholder="Laisser vide pour le total du frais"/>
                </div>
                <div style="font-size:.75rem;color:var(--text-muted);margin-top:4px">
                  Paiement partiel autorisé si le montant saisi est inférieur au total.
                </div>
              </div>

              <div class="d-grid gap-2">
                <button class="btn-elikia-accent" id="btn-valider">
                  <i class="bi bi-check-lg"></i> Valider le paiement
                </button>
                <button class="btn-outline" id="btn-reset">
                  <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </button>
              </div>
            </div>
          </div>

          <div class="card-elikia">
            <div class="card-header-elikia">
              <h5><i class="bi bi-bar-chart-line me-2"></i>Progression de l'élève</h5>
            </div>
            <div class="card-body-elikia">
              <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:6px">
                <span style="color:var(--text-muted)">Frais scolaires globaux payés</span>
                <span id="prog-pct" style="font-weight:600;color:var(--primary)">0%</span>
              </div>
              <div style="background:var(--border);border-radius:8px;height:10px;overflow:hidden">
                <div id="prog-bar" style="height:100%;width:0%;background:var(--primary);border-radius:8px;transition:width .5s"></div>
              </div>
              <div style="display:flex;justify-content:space-between;margin-top:12px;font-size:.8rem">
                <span style="color:var(--success)"><i class="bi bi-check-circle"></i> Payé: <strong id="prog-paye">0 FC</strong></span>
                <span style="color:var(--danger)"><i class="bi bi-x-circle"></i> Restant: <strong id="prog-restant">0 FC</strong></span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div id="sec-historique" class="section-hidden">
      <div class="card-elikia">
        <div class="card-header-elikia">
          <h5><i class="bi bi-clock-history me-2"></i>Historique des paiements</h5>
        </div>
        <div class="card-body-elikia">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="search-wrap">
              <i class="bi bi-search"></i>
              <input type="text" id="search-histo" placeholder="Rechercher élève, matricule…"/>
            </div>
            <div class="d-flex gap-2">
              <select class="form-select-elikia" style="width:auto;font-size:.85rem" id="filtre-classe">
                <option value="">Toutes classes</option>
                <option>1ère A</option>
                <option>2ème B</option>
                <option>Terminale C</option>
              </select>
              <button class="btn-elikia-primary" id="btn-export">
                <i class="bi bi-download"></i> Exporter
              </button>
            </div>
          </div>
          <div class="table-responsive">
            <table class="histo-table" id="histo-table">
              <thead>
                <tr>
                  <th>Réf.</th>
                  <th>Date</th>
                  <th>Matricule</th>
                  <th>Élève</th>
                  <th>Classe</th>
                  <th>Nature</th>
                  <th>Montant Payé</th>
                  <th>Mode</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody id="histo-tbody">
                 </tbody>
            </table>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;font-size:.82rem;color:var(--text-muted)">
            <span id="histo-count">0 enregistrement(s)</span>
          </div>
        </div>
      </div>
    </div>

    <div id="sec-eleves" class="section-hidden">
      <div class="row g-4">
        <div class="col-lg-6 mx-auto">
          <div class="card-elikia">
            <div class="card-header-elikia">
              <h5><i class="bi bi-person-plus me-2"></i>Ajouter un élève</h5>
            </div>
            <div class="card-body-elikia">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label-elikia">Nom</label>
                  <input type="text" class="form-control-elikia" id="new-nom" placeholder="Nom de famille"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label-elikia">Prénom</label>
                  <input type="text" class="form-control-elikia" id="new-prenom" placeholder="Prénom"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label-elikia">Classe</label>
                  <select class="form-select-elikia" id="new-classe">
                    <option>1ère A</option>
                    <option>2ème B</option>
                    <option>4ème Littéraire</option>
                    <option>Terminale C</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label-elikia">Section</label>
                  <input type="text" class="form-control-elikia" id="new-section" placeholder="Ex: Latin-Philo, Scientifique"/>
                </div>
                <div class="col-md-12">
                  <label class="form-label-elikia">Nom du Tuteur</label>
                  <input type="text" class="form-control-elikia" id="new-tuteur" placeholder="Ex: M. Mobuni"/>
                </div>
              </div>
              <div class="text-end mt-4">
                 <button class="btn-elikia-accent px-4" id="btn-save-eleve">Enregistrer l'élève</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="recu-overlay" id="recu-modal">
    <div class="recu-modal">
      <button class="recu-close" id="btn-close-modal">&times;</button>
      <div class="recu-header">
        <div class="recu-check"><i class="bi bi-check-lg"></i></div>
        <div class="recu-title">Reçu de Paiement</div>
        <div class="recu-ref" id="modal-ref">Réf: #--</div>
      </div>
      <div class="recu-row"><span class="r-label">Élève</span><span class="r-val" id="modal-eleve">--</span></div>
      <div class="recu-row"><span class="r-label">Classe</span><span class="r-val" id="modal-classe">--</span></div>
      <div class="recu-row"><span class="r-label">Mode</span><span class="r-val" id="modal-mode">--</span></div>
      <div class="recu-row"><span class="r-label">Date</span><span class="r-val" id="modal-date">--</span></div>
      <div class="recu-total"><span class="rt-label">Total Payé</span><span class="rt-val" id="modal-total">0 FC</span></div>
    </div>
  </div>

  <!-- ===================== FOOTER ===================== -->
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
  <script src="paiement.js"></script>
</body>
</html>
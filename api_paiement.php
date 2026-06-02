<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Inclure d'abord votre fichier de connexion
require_once 'db.php'; 

// Utilisez le bon nom de variable
$query = $pdo->prepare("INSERT INTO eleves (nom, prenom, classe, section, tuteur) VALUES (?, ?, ?, ?, ?)");
// Fonction utilitaire pour renvoyer une erreur JSON
function json_with_error($message) {
    return json_encode(['success' => false, 'message' => $message]);
}

// Vérification que la connexion existe bien
if (!$pdo) {
    echo json_with_error("La variable de connexion à la base de données n'est pas accessible.");
    exit;
}

// Récupération de l'action demandée
$action = $_GET['action'] ?? '';

// --- ACTION 1 : RECHERCHE ÉLÈVE & SES FRAIS ---
if ($action === 'get_eleve') {
    $matricule = $_GET['matricule'] ?? '';
    if (empty($matricule)) {
        echo json_with_error("Matricule manquant");
        exit;
    }

    try {
        // Récupérer les détails de l'élève
        $stmt = $pdo->prepare("SELECT * FROM eleves WHERE matricule = ?");
        $stmt->execute([$matricule]);
        $eleve = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$eleve) {
            echo json_encode(['success' => false, 'message' => 'Élève non trouvé']);
            exit;
        }

        // Récupérer la configuration générale de tous les frais obligatoires
        $stmtFrais = $pdo->query("SELECT * FROM frais_config");
        $allFrais = $stmtFrais->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer la somme déjà payée par cet élève pour chaque type de frais
        $stmtPaye = $pdo->prepare("SELECT nature_frais, SUM(montant_paye) as total_paye FROM paiements WHERE matricule_eleve = ? GROUP BY nature_frais");
        $stmtPaye->execute([$matricule]);
        
        $paiementsEffectues = [];
        while ($row = $stmtPaye->fetch(PDO::FETCH_ASSOC)) {
            $paiementsEffectues[$row['nature_frais']] = (int)$row['total_paye'];
        }

        // Calculer dynamiquement le statut de chaque frais pour cet élève précis
        $fraisCalcules = [];
        $totalDu = 0;
        $totalPayeGenerale = 0;

        foreach ($allFrais as $f) {
            $nature = $f['nature'];
            $montantMax = (int)$f['montant_total'];
            $dejaPaye = $paiementsEffectues[$nature] ?? 0;
            
            $totalDu += $montantMax;
            $totalPayeGenerale += $dejaPaye;

            $statut = 'Impayé';
            if ($dejaPaye >= $montantMax) {
                $statut = 'Payé';
            } elseif ($dejaPaye > 0) {
                $statut = 'Partiel';
            }

            $fraisCalcules[] = [
                'nature' => $nature,
                'montant_total' => $montantMax,
                'deja_paye' => $dejaPaye,
                'restant' => $montantMax - $dejaPaye,
                'echeance' => $f['echeance'],
                'icon_class' => $f['icon_class'],
                'statut' => $statut
            ];
        }

        echo json_encode([
            'success' => true,
            'eleve' => $eleve,
            'frais' => $fraisCalcules,
            'global' => [
                'total_du' => $totalDu,
                'total_paye' => $totalPayeGenerale,
                'total_restant' => $totalDu - $totalPayeGenerale,
                'pourcentage' => $totalDu > 0 ? round(($totalPayeGenerale / $totalDu) * 100) : 0
            ]
        ]);
    } catch (Exception $e) {
        echo json_with_error("Erreur lors de la récupération : " . $e->getMessage());
    }
}

// --- ACTION 2 : ENREGISTRER UN PAIEMENT ---
elseif ($action === 'valider_paiement' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $matricule = $input['matricule'] ?? '';
    $fraisSelectionnes = $input['frais'] ?? []; 
    $mode = $input['mode_paiement'] ?? 'Espèces';
    $ref_trans = $input['ref_transaction'] ?? null;
    $obs = $input['observations'] ?? null;

    if (empty($matricule) || empty($fraisSelectionnes)) {
        echo json_with_error("Données incomplètes pour valider le paiement.");
        exit;
    }

    try {
        $pdo->beginTransaction();

        $date_now = date('Y-m-d H:i:s');
        $paiements_enregistres = [];

        foreach ($fraisSelectionnes as $fraisItem) {
            $nature = $fraisItem['nature'];
            $montant = (int)$fraisItem['montant'];

            if ($montant <= 0) continue;

            // Générer une référence unique propre à Elikia : ELK-2026-XXXXXX
            $ref_unique = "ELK-" . date('Y') . "-" . strtoupper(bin2hex(random_bytes(3)));

            $stmt = $pdo->prepare("INSERT INTO paiements (reference, matricule_eleve, nature_frais, montant_paye, mode_paiement, ref_transaction, observations, date_paiement) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$ref_unique, $matricule, $nature, $montant, $mode, $ref_trans, $obs, $date_now]);

            $paiements_enregistres[] = [
                'ref' => $ref_unique,
                'nature' => $nature,
                'montant' => $montant
            ];
        }

        $pdo->commit();
        echo json_encode([
            'success' => true, 
            'message' => 'Paiement enregistré avec succès !',
            'data' => [
                'ref' => $paiements_enregistres[0]['ref'] ?? 'ELK-PROD',
                'date' => date('d/m/Y H:i'),
                'total_paye' => array_sum(array_column($paiements_enregistres, 'montant'))
            ]
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_with_error("Erreur d'insertion du paiement : " . $e->getMessage());
    }
}

// --- ACTION 3 : CHARGER L'HISTORIQUE GLOBAL DES PAIEMENTS ---
elseif ($action === 'get_historique') {
    try {
        $search = $_GET['search'] ?? '';
        $classe = $_GET['classe'] ?? '';

        $query = "SELECT p.*, e.nom, e.prenom, e.classe FROM paiements p 
                  JOIN eleves e ON p.matricule_eleve = e.matricule WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (e.nom LIKE ? OR e.prenom LIKE ? OR p.matricule_eleve LIKE ? OR p.reference LIKE ?)";
            $bindSearch = "%$search%";
            array_push($params, $bindSearch, $bindSearch, $bindSearch, $bindSearch);
        }

        if (!empty($classe)) {
            $query .= " AND e.classe = ?";
            $params[] = $classe;
        }

        $query .= " ORDER BY p.date_paiement DESC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $liste = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'liste' => $liste]);
    } catch (Exception $e) {
        echo json_with_error("Erreur historique : " . $e->getMessage());
    }
}

// --- ACTION 4 : CRÉER UN NOUVEL ÉLÈVE ---
elseif ($action === 'ajouter_eleve' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $nom = strtoupper($input['nom'] ?? '');
    $prenom = ucfirst($input['prenom'] ?? '');
    $classe = $input['classe'] ?? '';

    if (empty($nom) || empty($prenom) || empty($classe)) {
        echo json_with_error("Veuillez remplir tous les champs requis.");
        exit;
    }

    try {
        // Génération automatique du matricule unique : EL-2026-0X
        $stmtCount = $pdo->query("SELECT COUNT(*) FROM eleves");
        $count = $stmtCount->fetchColumn() + 1;
        $matricule = "EL-" . date('Y') . "-" . str_pad($count, 3, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("INSERT INTO eleves (matricule, nom, prenom, classe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$matricule, $nom, $prenom, $classe]);

        echo json_encode(['success' => true, 'message' => "Élève créé !", 'matricule' => $matricule]);
    } catch (Exception $e) {
        echo json_with_error("Erreur création élève : " . $e->getMessage());
    }
}
else {
    echo json_with_error("Action inconnue ou non autorisée.");
}
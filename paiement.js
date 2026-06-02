document.addEventListener("DOMContentLoaded", () => {
    // Variables d'état
    let currentEleveData = null;
    let selectedMode = "Espèces";

    // Éléments du DOM - Identification
    const matriculeInput = document.getElementById("matricule");
    const nomInput = document.getElementById("nom-eleve");
    const classeInput = document.getElementById("classe-eleve");
    const sectionInput = document.getElementById("section-eleve");
    const tuteurInput = document.getElementById("tuteur-eleve");
    const fraisTbody = document.getElementById("frais-tbody");
    
    // Récapitulatif
    const sumEleve = document.getElementById("sum-eleve");
    const sumClasse = document.getElementById("sum-classe");
    const sumMode = document.getElementById("sum-mode");
    const sumMontant = document.getElementById("sum-montant");
    const detailItems = document.getElementById("detail-items");
    const montantPartielInput = document.getElementById("montant-partiel");
    
    // Barre de Progression élève
    const progPct = document.getElementById("prog-pct");
    const progBar = document.getElementById("prog-bar");
    const progPaye = document.getElementById("prog-paye");
    const progRestant = document.getElementById("prog-restant");

    // Éléments du DOM - Nouvel Élève
    const btnSaveEleve = document.getElementById("btn-save-eleve");
    const newNom = document.getElementById("new-nom");
    const newPrenom = document.getElementById("new-prenom");
    const newClasse = document.getElementById("new-classe");
    const newSection = document.getElementById("new-section");
    const newTuteur = document.getElementById("new-tuteur");

    // 1. Détecter la saisie du Matricule (Déclenchement intelligent)
matriculeInput.addEventListener("input", (e) => {
    let val = e.target.value.trim();
    
    // Si le matricule atteint ou dépasse 10 caractères (ex: EL-2025-001)
    if (val.length >= 10) {
        chargerDonniesEleve(val);
    } 
    // Si l'utilisateur vide le champ de recherche, on réinitialise l'affichage instantanément
    else if (val.length === 0) {
        resetFormulaire();
    }
});

    // 2. Fonction de chargement AJAX de l'élève
    async function chargerDonniesEleve(matricule) {
        try {
            let res = await fetch(`api_paiement.php?action=get_eleve&matricule=${encodeURIComponent(matricule)}`);
            let data = await res.json();
            
            if (!data.success) {
                // On ne vide pas pendant que l'utilisateur tape, seulement s'il a fini sa saisie
                if (matricule.length >= 11) {
                    afficherToast(data.message || "Matricule introuvable", "danger");
                    resetFormulaire();
                }
                return;
            }

            currentEleveData = data;
            
            // Remplissage des champs d'identité
            nomInput.value = `${data.eleve.nom} ${data.eleve.prenom}`;
            classeInput.value = data.eleve.classe;
            sectionInput.value = data.eleve.section || "—";
            tuteurInput.value = data.eleve.tuteur || "—";

            sumEleve.innerText = `${data.eleve.nom} ${data.eleve.prenom}`;
            sumClasse.innerText = data.eleve.classe;

            // Remplissage dynamique de la progression
            let pourcent = parseInt(data.global.pourcentage) || 0;
            progPct.innerText = pourcent + "%";
            progBar.style.width = pourcent + "%";
            if (progPaye) progPaye.innerText = parseInt(data.global.total_paye).toLocaleString('fr-FR') + " FC";
            if (progRestant) progRestant.innerText = parseInt(data.global.total_restant).toLocaleString('fr-FR') + " FC";

            // Génération dynamique du tableau des frais
            fraisTbody.innerHTML = "";
            
            if (!data.frais || data.frais.length === 0) {
                fraisTbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">Aucun frais paramétré pour cet élève.</td></tr>`;
                return;
            }

            data.frais.forEach((f, index) => {
                let badgeClass = f.statut === "Payé" ? "badge-payé" : (f.statut === "Partiel" ? "badge-partiel" : "badge-impayé");
                let isDisabled = f.statut === "Payé" ? "disabled" : "";

                // Ajout d'une icône par défaut si non fournie par le serveur
                let icon = f.icon_class ? f.icon_class : "bi-book text-primary";

                let tr = document.createElement("tr");
                tr.innerHTML = `
                    <td><input type="checkbox" class="checkbox-elikia frais-chk" ${isDisabled} value="${f.restant}" data-id="${f.id}" data-name="${f.nature}" data-index="${index}"/></td>
                    <td><i class="bi ${icon} me-1"></i>${f.nature}</td>
                    <td class="montant">${parseInt(f.montant_total).toLocaleString('fr-FR')}</td>
                    <td class="text-danger fw-bold">${parseInt(f.restant).toLocaleString('fr-FR')}</td>
                    <td><span class="statut-badge ${badgeClass}">${f.statut}</span></td>
                `;
                fraisTbody.appendChild(tr);
            });

            // Gérer la case à cocher globale de l'entête "Tout cocher"
            const chkAll = document.getElementById("chk-all");
            if (chkAll) {
                chkAll.checked = false;
                chkAll.addEventListener("change", function() {
                    document.querySelectorAll(".frais-chk:not([disabled])").forEach(chk => {
                        chk.checked = this.checked;
                    });
                    calculerRecapitulatif();
                });
            }

            // Ré-attacher les écouteurs sur les nouvelles cases à cocher générées
            document.querySelectorAll(".frais-chk").forEach(chk => {
                chk.addEventListener("change", calculerRecapitulatif);
            });

            calculerRecapitulatif();

        } catch (err) {
            console.error("Erreur lors de la récupération:", err);
        }
    }

    // 3. Calcul dynamique de la somme sélectionnée
    function calculerRecapitulatif() {
        let totalSelectionne = 0;
        let detailsHtml = [];

        document.querySelectorAll(".frais-chk:checked").forEach(chk => {
            let restantFrais = parseInt(chk.value);
            let nomFrais = chk.getAttribute("data-name");
            totalSelectionne += restantFrais;
            detailsHtml.push(`<div>• ${nomFrais} (${restantFrais.toLocaleString('fr-FR')} FC restant)</div>`);
        });

        sumMontant.innerText = totalSelectionne.toLocaleString('fr-FR') + " FC";
        detailItems.innerHTML = detailsHtml.length > 0 ? detailsHtml.join("") : "Aucun frais sélectionné.";
        
        // Ajuster l'input montant partiel par défaut
        montantPartielInput.value = totalSelectionne > 0 ? totalSelectionne : "";
    }

    // 4. Gestion de la sélection visuelle des modes de paiement
    document.querySelectorAll(".mode-card").forEach(card => {
        card.addEventListener("click", function() {
            document.querySelectorAll(".mode-card").forEach(c => c.classList.remove("active"));
            this.classList.add("active");
            selectedMode = this.getAttribute("data-mode");
            sumMode.innerText = selectedMode;
        });
    });

    // 5. Validation finale et envoi du paiement à l'API PHP (POST AJAX JSON)
    document.getElementById("btn-valider").addEventListener("click", async () => {
        if (!currentEleveData) {
            afficherToast("Veuillez d'abord identifier un élève.", "warning");
            return;
        }

        let chks = document.querySelectorAll(".frais-chk:checked");
        if (chks.length === 0) {
            afficherToast("Sélectionnez au moins un type de frais à payer.", "warning");
            return;
        }

        let montantSaisi = parseInt(montantPartielInput.value) || 0;
        if (montantSaisi <= 0) {
            afficherToast("Le montant à payer doit être supérieur à 0 FC.", "warning");
            return;
        }

        // Imputation intelligente en cascade du montant saisi sur les frais cochés
        let fraisAPayer = [];
        let resteAImputer = montantSaisi;

        chks.forEach(chk => {
            if (resteAImputer <= 0) return;
            let restantMaximumCeFrais = parseInt(chk.value);
            let imputation = Math.min(resteAImputer, restantMaximumCeFrais);
            
            fraisAPayer.push({
                frais_id: chk.getAttribute("data-id"), // ID unique de liaison en BDD
                nature: chk.getAttribute("data-name"),
                montant: imputation
            });
            resteAImputer -= imputation;
        });

        let payload = {
            matricule: currentEleveData.eleve.matricule,
            mode_paiement: selectedMode,
            ref_transaction: document.getElementById("ref-trans").value.trim(),
            observations: document.getElementById("obs").value.trim(),
            frais: fraisAPayer
        };

        try {
            let response = await fetch("api_paiement.php?action=valider_paiement", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            
            let result = await response.json();

            if (result.success) {
                // Remplissage du reçu de paiement modal
                document.getElementById("modal-ref").innerText = "Réf: #" + result.data.ref;
                document.getElementById("modal-eleve").innerText = nomInput.value;
                document.getElementById("modal-classe").innerText = classeInput.value;
                document.getElementById("modal-mode").innerText = selectedMode;
                document.getElementById("modal-date").innerText = result.data.date;
                document.getElementById("modal-total").innerText = result.data.total_paye.toLocaleString('fr-FR') + " FC";
                
                document.getElementById("recu-modal").classList.add("active");
                
                // Nettoyage des options optionnelles
                document.getElementById("ref-trans").value = "";
                document.getElementById("obs").value = "";

                // Recharger les données actualisées de l'élève et rafraîchir l'interface
                chargerDonniesEleve(currentEleveData.eleve.matricule);
            } else {
                afficherToast(result.message, "danger");
            }
        } catch (err) {
            console.error("Erreur d'envoi du paiement:", err);
            afficherToast("Erreur de connexion avec le serveur.", "danger");
        }
    });

    // Fermeture de la fenêtre Modale Reçu
    document.getElementById("btn-close-modal").addEventListener("click", () => {
        document.getElementById("recu-modal").classList.remove("active");
    });

    // 6. Chargement et rendu dynamique de l'onglet Historique des paiements
    async function chargerHistoriqueGlobal() {
        let search = document.getElementById("search-histo").value.trim();
        let classe = document.getElementById("filtre-classe").value;

        try {
            let res = await fetch(`api_paiement.php?action=get_historique&search=${encodeURIComponent(search)}&classe=${encodeURIComponent(classe)}`);
            let data = await res.json();

            if (data.success) {
                const tbody = document.getElementById("histo-tbody");
                tbody.innerHTML = "";
                document.getElementById("histo-count").innerText = `${data.liste.length} enregistrement(s)`;

                if (data.liste.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="9" class="text-center text-muted">Aucun historique trouvé.</td></tr>`;
                    return;
                }

                data.liste.forEach(p => {
                    let tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td><strong>#${p.reference}</strong></td>
                        <td>${p.date_paiement}</td>
                        <td>${p.matricule_eleve}</td>
                        <td>${p.nom} ${p.prenom}</td>
                        <td><span class="badge bg-secondary">${p.classe}</span></td>
                        <td>${p.nature_frais}</td>
                        <td><span class="fw-bold text-success">${parseInt(p.montant_paye).toLocaleString('fr-FR')} FC</span></td>
                        <td>${p.mode_paiement}</td>
                        <td><span class="badge bg-success">Validé</span></td>
                    `;
                    tbody.appendChild(tr);
                });
            }
        } catch (err) {
            console.error("Erreur d'historique:", err);
        }
    }

    // Écouteurs sur les filtres de recherche d'historique
    document.getElementById("search-histo").addEventListener("input", chargerHistoriqueGlobal);
    document.getElementById("filtre-classe").addEventListener("change", chargerHistoriqueGlobal);

    // 7. Sauvegarde d'un nouvel élève en BDD (Post AJAX)
    if (btnSaveEleve) {
        btnSaveEleve.addEventListener("click", async () => {
            let nom = newNom.value.trim();
            let prenom = newPrenom.value.trim();
            let classe = newClasse.value;
            let section = newSection.value.trim();
            let tuteur = newTuteur.value.trim();

            if (!nom || !prenom) {
                afficherToast("Le nom et le prénom de l'élève sont obligatoires.", "warning");
                return;
            }

            let payloadEleve = { nom, prenom, classe, section, tuteur };

            try {
                let response = await fetch("api_paiement.php?action=ajouter_eleve", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payloadEleve)
                });
                let result = await response.json();

                if (result.success) {
                    afficherToast(`Élève ajouté avec succès ! Matricule généré : ${result.matricule}`, "success");
                    // Pré-remplir le module de paiement avec ce nouvel élève
                    matriculeInput.value = result.matricule;
                    
                    // Reset des inputs du formulaire d'ajout
                    newNom.value = ""; newPrenom.value = ""; newSection.value = ""; newTuteur.value = "";
                    
                    // Basculer directement sur l'onglet de paiement pour encaisser ses frais
                    document.querySelector('[data-tab="paiement"]').click();
                    chargerDonniesEleve(result.matricule);
                } else {
                    afficherToast(result.message || "Erreur lors de l'enregistrement", "danger");
                }
            } catch (err) {
                console.error("Erreur d'ajout élève:", err);
                afficherToast("Impossible de joindre le serveur.", "danger");
            }
        });
    }

    // 8. Système de navigation par Onglets (Tabs)
    document.querySelectorAll(".tab-btn").forEach(btn => {
        btn.addEventListener("click", function() {
            document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
            this.classList.add("active");
            
            let tab = this.getAttribute("data-tab");
            
            // Affichage alterné des sections correspondantes
            document.getElementById("sec-paiement").style.setProperty("display", tab === "paiement" ? "block" : "none", tab === "paiement" ? "" : "important");
            document.getElementById("sec-historique").style.setProperty("display", tab === "historique" ? "block" : "none", tab === "historique" ? "" : "important");
            document.getElementById("sec-eleves").style.setProperty("display", tab === "eleves" ? "block" : "none", tab === "eleves" ? "" : "important");

            // Classes d'affichage Bootstrap complémentaires (.section-hidden)
            toggleSectionVisibility("sec-paiement", tab === "paiement");
            toggleSectionVisibility("sec-historique", tab === "historique");
            toggleSectionVisibility("sec-eleves", tab === "eleves");

            if (tab === "historique") {
                chargerHistoriqueGlobal();
            }
        });
    });

    function toggleSectionVisibility(id, shouldShow) {
        const el = document.getElementById(id);
        if (shouldShow) {
            el.classList.remove("section-hidden");
        } else {
            el.classList.add("section-hidden");
        }
    }

    // Fonction utilitaire pour vider l'écran de caisse
    function resetFormulaire() {
        currentEleveData = null;
        matriculeInput.value = ""; nomInput.value = ""; classeInput.value = "—"; sectionInput.value = "—"; tuteurInput.value = "—";
        fraisTbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">Veuillez saisir un matricule élève valide pour charger la situation financière.</td></tr>`; 
        sumEleve.innerText = "—"; sumClasse.innerText = "—";
        sumMontant.innerText = "0 FC"; detailItems.innerText = "Aucun frais sélectionné.";
        progPct.innerText = "0%"; progBar.style.width = "0%";
        if (progPaye) progPaye.innerText = "0 FC";
        if (progRestant) progRestant.innerText = "0 FC";
        montantPartielInput.value = "";
    }
    document.getElementById("btn-reset").addEventListener("click", resetFormulaire);

    // Notification Pop-up Toast native stylisée
    function afficherToast(message, type = "success") {
        const container = document.getElementById("toast-container");
        if (!container) return;
        let toast = document.createElement("div");
        toast.className = `alert alert-${type} shadow position-fixed top-0 end-0 m-4 fw-bold`;
        toast.style.zIndex = "99999";
        toast.style.minWidth = "280px";
        toast.innerHTML = `<i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} me-2"></i> ${message}`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = "0";
            toast.style.transition = "opacity 0.5s ease";
            setTimeout(() => toast.remove(), 500);
        }, 3500);
    }
});
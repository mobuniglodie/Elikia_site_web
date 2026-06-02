<?php
    $nomserveur = "localhost";
    $basedonnees = "college_elikia";
    $utilisateur = "root";
    $motpasse = "";

    $pdo = new PDO ("mysql:host=$nomserveur; dbname=$basedonnees",$utilisateur,$motpasse);
    if(!$pdo){
        echo "
        <script>
         alert('erreur de connexion à la base de donnees');
        </script>
        ";
    }

?>



<?php include 'composants/bdd.php'; ?>
<?php include 'composants/entete.php'; ?>




<h2>Vous y êtes, vous avez fait le premier pas pour devenir le GOAT du lancer de boules</h2>
<p> Ici vous pouvez retrouver tout l'équipement dont vous avez besoin, boules, cochonnet, sacoche, ramasse boule, mètre boule et vêtements</p>
<br>


<h3>Nos meilleures ventes:</h3>


<?php
$requete = "SELECT
    p.id AS produit_id,
    p.nom,
    p.prix,
    p.photo,
    p.categorie_id,
    AVG(a.note) AS note_moyenne,
    COUNT(a.id) AS nb_avis
FROM produits p
LEFT JOIN avis a ON p.id = a.produit_id
GROUP BY p.id
ORDER BY nb_avis DESC
liMIT 5

";

$resultat = $conn->query($requete);
if ($resultat === false) {
    die("Erreur SQL : " . $conn->error);
}

if ($resultat->num_rows > 0) {
    echo "<div class='produits-container'>";
    while($ligne = $resultat->fetch_assoc()) {
        echo "<a href='/produit.php?id=" . $ligne['produit_id'] . "' class='produit'>";
            echo "<img src='/medias/" . $ligne['photo'] . "' alt='" . $ligne['nom'] . "' />";
            echo "<h2>" . $ligne['nom'] . "</h2>";
            echo "<h3 class='prix'>" . $ligne['prix'] . "€</h3>";

            $note_moyenne = round($ligne['note_moyenne'], 1);
            $etoile_millieu = ($note_moyenne - floor($note_moyenne)) >= 0.5 ? true : false;
            $stars = str_repeat("★", floor($note_moyenne)) . ($etoile_millieu ? "⯪" : "" ). str_repeat("☆", 5 -($etoile_millieu ? 1 : 0) - floor($note_moyenne));
            echo "<p>" . $stars . " (" . $note_moyenne."/5)</p>";
        
        echo "</a>";
    }
    echo "</div>";
} else {
    echo "Aucun produit disponible.";
}

?>


<?php include 'composants/pieddepage.php'; ?>
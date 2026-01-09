<?php include 'composants/entete.php'; ?>

<?php
include 'composants/bdd.php'; ?>

<h2>Voici notre catalogue de produits</h2> <form method="GET"> <label for="ordre">Trier par :</label> <select id="ordre" name="ordre"> <option value="">Par défaut</option> <option value="prix-asc">Prix croissant</option> <option value="prix-desc">Prix décroissant</option> <option value="nom-asc">Nom A-Z</option> <option value="nom-desc">Nom Z-A</option> </select> <label for="filtre-prix">Filtrer par prix :</label> <select id="filtre-prix" name="filtre-prix"> <option value="">Tous</option> <option value="0-50">0€ - 50€</option> <option value="51-100">51€ - 100€</option> <option value="101-200">101€ - 200€</option> <option value="200+">200€ et plus</option> </select> <label for="filtre-categorie">Filtrer par catégorie :</label> <select id="filtre-categorie" name="filtre-categorie" > <option value="">Tous</option> <?php $requete = "SELECT * FROM categories"; $resultat = $conn->query($requete); if ($resultat === false) { die("Erreur SQL : " . $conn->error); } if ($resultat->num_rows > 0) { while($ligne = $resultat->fetch_assoc()) { echo " <option value='" . $ligne['id'] . "'>" . $ligne['nom'] . "</option>"; } } ?> </select> <label for="recherche">Recherche :</label> <input type="text" id="recherche" name="recherche" placeholder="Rechercher un produit..."> <input type="submit" value="Appliquer"> </form> <br> <hr> <br>

<?php
$ordreGet = isset($_GET['ordre']) ? $_GET['ordre'] : '';
$categorie = isset($_GET['filtre-categorie']) ? $_GET['filtre-categorie'] : '';
$prix = isset($_GET['filtre-prix']) ? $_GET['filtre-prix'] : '';
$recherche = isset($_GET['recherche']) ? $_GET['recherche'] : '';

$conditions = [];
$orderSQL = '';

if (!empty($categorie)) {
    $conditions[] = "produits.categorie_id = " . intval($categorie);
}

if (!empty($prix)) {
    if ($prix == '0-50') {
        $conditions[] = "produits.prix BETWEEN 0 AND 50";
    } elseif ($prix == '51-100') {
        $conditions[] = "produits.prix BETWEEN 51 AND 100";
    } elseif ($prix == '101-200') {
        $conditions[] = "produits.prix BETWEEN 101 AND 200";
    } elseif ($prix == '200+') {
        $conditions[] = "produits.prix >= 200";
    }
}

if (!empty($recherche)) {
    $conditions[] = "produits.nom LIKE '%" . $conn->real_escape_string($recherche) . "%'";
}

if (!empty($ordreGet)) {
    if ($ordreGet == 'prix-asc') {
        $orderSQL = " ORDER BY produits.prix ASC";
    } elseif ($ordreGet == 'prix-desc') {
        $orderSQL = " ORDER BY produits.prix DESC";
    } elseif ($ordreGet == 'nom-asc') {
        $orderSQL = " ORDER BY produits.nom ASC";
    } elseif ($ordreGet == 'nom-desc') {
        $orderSQL = " ORDER BY produits.nom DESC";
    }
}

$requete = "
SELECT 
    produits.id AS produit_id,
    produits.nom,
    produits.prix,
    produits.photo,
    produits.categorie_id,
    COALESCE(AVG(avis.note), 0) AS note_moyenne
FROM produits
LEFT JOIN avis ON produits.id = avis.produit_id
";

if (!empty($conditions)) {
    $requete .= " WHERE " . implode(" AND ", $conditions);
}

$requete .= " GROUP BY produits.id";
$requete .= $orderSQL;

$resultat = $conn->query($requete);

if ($resultat === false) {
    echo "<h3>Erreur lors du chargement des produits.</h3>";
} else {
    if ($resultat->num_rows > 0) {
        echo "<div class='produits-container'>";
        while($ligne = $resultat->fetch_assoc()) {

            echo "<a href='/produit.php?id=" . $ligne['produit_id'] . "' class='produit'>";
            echo "<img src='/medias/" . $ligne['photo'] . "' alt='" . $ligne['nom'] . "' />";
            echo "<h2>" . $ligne['nom'] . "</h2>";
            echo "<h3 class='prix'>" . $ligne['prix'] . "€</h3>";

            $note_moyenne = round($ligne['note_moyenne'], 1);
            $etoile_milieu = ($note_moyenne - floor($note_moyenne)) >= 0.5;
            $stars =
                str_repeat("★", floor($note_moyenne)) .
                ($etoile_milieu ? "⯪" : "") .
                str_repeat("☆", 5 - floor($note_moyenne) - ($etoile_milieu ? 1 : 0));

            echo "<p>$stars ($note_moyenne/5)</p>";
            echo "</a>";
        }
        echo "</div>";
    } else {
        echo "<h3>Nous n'avons rien dans notre stock correspondant à votre recherche...</h3>";
        echo "<img src='medias/erreur.webp' id='erreur' alt='Erreur'>";
    }
}
?>




<?php include 'composants/pieddepage.php'; ?>



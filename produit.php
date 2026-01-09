<?php include 'composants/entete.php'; ?>

<?php include 'composants/bdd.php'; ?>


<?php


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    echo "<img src='medias/erreur.webp' id='erreur' alt='Erreur'>";
    echo "<p id='erreur-text'>Aucun produit sélectionné. Veuillez revenir à la page des produits.</p>";
    include 'composants/pieddepage.php';
    die();
}

$requete = "
SELECT produits.*, categories.nom AS categorie_nom, categories.description AS categorie_description, categories.photo AS categorie_photo
FROM produits
LEFT JOIN categories ON produits.categorie_id = categories.id
WHERE produits.id = $id
";
$resultat = $conn->query($requete);

if ($resultat === false) {
    die("Erreur SQL : " . $conn->error);
}

if ($resultat->num_rows > 0) {

    while ($ligne = $resultat->fetch_assoc()) {
        echo "<div class='produit'>";
        echo "<h3 class='categorie'><img class='catphoto' src='medias/" . $ligne['categorie_photo'] . "' />" . $ligne['categorie_nom'] . " (" . $ligne['categorie_description'] . ")</h3>";
        echo "<br><hr><br>";
        echo "<img src='/medias/" . $ligne['photo'] . "' alt='" . $ligne['nom'] . "' />";
        echo "<h2>" . $ligne['nom'] . "</h2>";
        echo "<p>" . $ligne['description'] . "</h2>";
        if (isset($_POST['code_promo'])) {
            if ($_POST['code_promo'] == "NSI") {
                $promo_active = true;
                echo "<h3 class='prix'>" . round($ligne['prix'] * 0.85, 2) . "€</h3>";
            } else {
                $promo_active = false;
                echo "<h3 class='prix'>" . $ligne['prix'] . "€</h3>";
            }
        } else {
            $promo_active = false;
            echo "<h3 class='prix'>" . $ligne['prix'] . "€</h3>";
        }
        echo "</div>";
    }
} else {
    echo "<img src='medias/erreur.webp' id='erreur' alt='Erreur'>";
    echo "<p id='erreur-text'>Aucun produit sélectionné. Veuillez revenir à la page des produits.</p>";
    die();
}

?>
<br>
<hr>
<br>
<h3>Avis des clients</h3>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['produit_id']) && isset($_POST['auteur']) && isset($_POST['note']) && isset($_POST['message'])) {
    $produit_id = intval($_POST['produit_id']);
    $auteur = $conn->real_escape_string($_POST['auteur']);
    $note = intval($_POST['note']);
    $message = $conn->real_escape_string($_POST['message']);

    if ($note < 0 || $note > 5) {
        echo "Erreur : la note doit être entre 0 et 5.";
    } else {
        $insertRequete = "
        INSERT INTO avis (produit_id, auteur, note, message)
        VALUES (?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($insertRequete);
        $stmt->bind_param("isis", $produit_id, $auteur, $note, $message); // 'isis' c'est les tpe de variable

        if ($stmt->execute()) {
            header("Refresh:0");
        } else {
            echo "Erreur : " . $insertRequete . "<br>" . $conn->error;
        }
    }
}

$requete = "SELECT AVG(note) FROM avis WHERE produit_id = " . $id;
$resultat = $conn->query($requete);
if ($resultat === false) {
    die("Erreur SQL : " . $conn->error);
}
if ($resultat->num_rows > 0) {
    $ligne = $resultat->fetch_assoc();
    $note_moyenne = round($ligne['AVG(note)'], 1);
    $etoile_millieu = ($note_moyenne - floor($note_moyenne)) >= 0.5 ? true : false;
    $stars = str_repeat("★", floor($note_moyenne)) . ($etoile_millieu ? "⯪" : "") . str_repeat("☆", 5 - ($etoile_millieu ? 1 : 0) - floor($note_moyenne));
    echo "<p>Évaluation : " . $stars . $note_moyenne . "/5</p>";

}


$requete = "SELECT * FROM avis WHERE produit_id = " . $id;
$resultat = $conn->query($requete);
if ($resultat === false) {
    die("Erreur SQL : " . $conn->error);
}

if ($resultat->num_rows > 0) {

    while ($ligne = $resultat->fetch_assoc()) {
        echo "<div class='avis-client'>";
        echo "<h4>Note : " . htmlspecialchars($ligne['note']) . "/5</h4>";
        echo "<p>" . htmlspecialchars($ligne['message']) . "</p>";
        echo "<p><b>- " . htmlspecialchars($ligne['auteur']) . "</b></p>";
        echo "</div>";

    }
} else {
    echo "<p>Aucun avis disponible.</p>";
}



?>
<form method="POST">
    <input type="hidden" name="produit_id" value="<?php echo intval($id); ?>">
    <label for="auteur">Votre nom :</label>
    <input type="text" id="auteur" name="auteur" required>
    <label for="note">Votre note (0-5) :</label>
    <input type="number" id="note" name="note" min="0" max="5" required>
    <label for="message">Votre avis :</label>
    <textarea id="message" name="message" required></textarea>
    <button type="submit">Soumettre l'avis</button>
</form>



<br>
<hr>
<br>

<form method="POST">
    <h3>Vous avez un code promo ?</h3>
    <label for="code_promo">Entrer votre code</label>
    <?php if (isset($promo_active) && $promo_active) {
        echo '<p style="color: green;">Code promo appliqué ! Vous bénéficiez de 15% de réduction.</p>';
    }
    ?>

    <input type="text" name="code_promo" required>


    <button type="submit" onclick="">Envoyer</button>
</form>

<form method="post">
    <button type="submit" name="afficher_indice">Indice</button>
</form>

<?php

if (isset($_POST['afficher_indice'])) {
    echo "<p>Indice: le code correspond à la meilleure matière scolaire 😉</strong></p>";
}

if (isset($promo_active) && $promo_active) {
    ?>
    <div class="rain"></div>
    <style>
        .rain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;

        }

        .drop {
            position: absolute;
            top: -100px;
            animation: fall linear infinite;
        }

        @keyframes fall {
            to {
                transform: translateY(110vh) rotate(360deg);
            }
        }
    </style>
    <script>
        const container = document.querySelector('.rain');
        const imageSrc = 'medias/favicon.ico';

        function createDrop() {
            const img = document.createElement('img');
            img.src = imageSrc;
            img.classList.add('drop');

            const size = Math.random() * 40 + 20;
            const duration = Math.random() * 3 + 3;
            const x = Math.random() * window.innerWidth;

            img.style.width = size + 'px';
            img.style.left = x + 'px';
            img.style.animationDuration = duration + 's';

            container.appendChild(img);

            setTimeout(() => {
                img.remove();
            }, duration * 1000);
        }


        const interval = setInterval(createDrop, 200);

        setTimeout(() => {
            clearInterval(interval);
        }, 5000);
    </script>
    <?php
}





?>

<?php include 'composants/pieddepage.php'; ?>
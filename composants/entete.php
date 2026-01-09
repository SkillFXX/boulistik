<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boulistik</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="medias/favicon.ico" type="image/x-icon">



</head>

<body>
    <div id="tktfrr">
        <a href="index.php">
            <h1>Boulistik</h1>
        </a>
        <p>Artisants de boules de père en fils depuis tah l'époque</p>
    </div>

    <header class="header-bleu">
        <a class="logo" href="index.php"><img src="medias/favicon.ico" alt="Logo"></a>

        <form method="GET" action="/produits.php" class="search-container">
            <input type="text" name="recherche" placeholder="Chercher ce qui vous ferais plaisir">
            <button type="submit" class="search-btn">🔍</button>
        </form>

        <nav>
            <ul>
                <li><a href="produits.php">
                        <div class="nav-txt">Produits</div>
                    </a></li>
                <li><a href="contact-faq.php">
                        <div class="nav-txt">Questions récurentes</div>
                    </a></li>
                <li><a href="Tutoriel.php">
                        <div class="nav-txt">Tutoriel</div>
                    </a></li>
                <li><a href="Conseille.php">
                        <div class="nav-txt">Conseilles</div>
                    </a></li>

            </ul>
        </nav>
    </header>
    <main class="conteneur">
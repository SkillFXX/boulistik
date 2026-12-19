<?php
// Identifiants lus depuis les variables d'environnement (définies dans Dokploy).
// Valeurs par défaut pour le développement en local.
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'rootroot';
$dbname = getenv('DB_NAME') ?: 'boulistik';

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die('Erreur connexion serveur : ' . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

$conn->select_db($dbname);
$conn->set_charset("utf8mb4"); 


$conn->query("
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description TEXT,
  photo VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
");

$conn->query("
CREATE TABLE IF NOT EXISTS produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  description TEXT,
  photo VARCHAR(255) DEFAULT NULL,
  prix DECIMAL(10,2) NOT NULL,
  categorie_id INT NOT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
");

$conn->query("
CREATE TABLE IF NOT EXISTS avis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produit_id INT NOT NULL,
  auteur VARCHAR(100) NOT NULL,
  note TINYINT NOT NULL,
  message TEXT,
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
");

$res = $conn->query("SELECT COUNT(*) as total FROM categories");
$row = $res->fetch_assoc();

if ($row['total'] == 0) {

    // INSERT CATEGORIES
    $conn->query("INSERT INTO categories (id, nom, description, photo) VALUES
    (1, 'Boules de compétition', 'Boules homologuées pour la compétition officielle', 'petanque_pro.jpg'),
    (2, 'Boules loisir', 'Boules idéales pour jouer entre amis ou en famille', 'petanque_trkl.webp'),
    (3, 'Accessoires', 'Cochonnets, sacs, cercles et autres accessoires', 'gadgetglas.jpg'),
    (4, 'Vêtements', 'Le textile qu\'il vous faut pour pratiquer votre loisir en détente', 'branding.jpg')
    ");

    $conn->query("INSERT INTO produits (id, nom, description, photo, prix, categorie_id) VALUES
    (1, 'Boule OBUT Match 115', 'Boule de compétition en acier carbone, excellente accroche et précision.', 'obut_match_115.png', 189.90, 1),
    (2, 'Boule MS Pétanque Inox', 'Boule inox polyvalente, idéale pour tireurs et pointeurs.', 'ms-inox.jpg', 210.00, 1),
    (3, 'Boule Loisir Acier', 'Jeu de boules robuste pour les parties occasionnelles.', 'boules-loisir.jpg', 39.90, 2),
    (4, 'Sacoche 3 boules', 'Sacoche en toile résistante pour transporter 3 boules.', 'sac-reporter-3-boules-noir-gris.jpg', 14.90, 3),
    (5, 'Cochonnet en bois', 'Cochonnet en bois homologué compétition.', 'but-boulobutus.jpg', 2.50, 3),
    (6, 'Boxer OBUT suspicieux', 'Avec imprimé original.', 'boxer_boules.webp', 18.99, 4),
    (7, 'Ramasse boules', 'Outil pratique pour ramasser les boules.', 'ramasse_boules.png', 27.85, 3),
    (8, 'Cerceau délimiteur', 'Délimite la zone de tir.', 'cerceau_limiteur.png', 13.99, 3),
    (9, 'Boule plastique', 'Set loisir en plastique.', 'boule_eau.webp', 12.67, 2),
    (10, 'Spray nettoyant', 'Nettoyage et protection des boules.', 'spray_boules.webp', 11.24, 3),
    (11, 'T-Shirt macabre', 'T-shirt style pétanque.', 'MC5qcGc.png', 30.00, 4)
    ");

    $conn->query("INSERT INTO `avis` (`id`, `produit_id`, `auteur`, `note`, `message`, `date_creation`) VALUES
    (1, 3, 'SkillFX', 4, 'Pas mal', '2026-01-07 22:10:18'),
    (2, 5, 'onbute', 5, 'le meilleur ptit cochonnet', '2026-01-07 22:11:32'),
    (12, 5, 'Homme_de_qualité', 5, 'J\'ai rien dit, il était banger', '2026-01-07 22:21:43'),
    (13, 4, 'Homme_de_qualité', 4, 'De mon expérience, cette sacoche est superbe et pratique', '2026-01-07 22:24:36'),
    (14, 4, 'Oussama', 4, 'Pratique mais ne tient pas dans le temps, au bout de 3 mois d\'utilisation j\'ai fait glisser mes boules par terre', '2026-01-07 22:24:39'),
    (15, 2, 'Homme_de_qualité', 2, '210 balles, ça fait mal, mais il faut bien acheter de la qualité', '2026-01-07 22:30:42'),
    (16, 1, 'le goat des boules', 4, 'Avec ces boules, c’est carreau ou rien', '2026-01-08 16:16:53'),
    (17, 1, 'Théodore', 5, 'Même le cochonnet a peur !', '2026-01-08 16:17:36'),
    (18, 7, 'Olympe de Gouges', 5, 'Grâce au ramasse-boule, mon mari ne me demande plus rien', '2026-01-08 17:50:23'),
    (22, 2, 'Oussama', 5, 'Étant un pointeur assez perfectionniste, j\'étais assez sceptique concernant cette boule, mais finalement j\'en ai acheté une paire et je ne regrette clairement pas mon achat, je recommande cette paire de boules à tous les pointeurs.', '2026-01-08 19:09:24'),
    (23, 6, 'J\'eméléboules', 5, 'Très confortable et la matière est vraiment superbe', '2026-01-08 19:37:21'),
    (24, 6, 'ErreurDeDébutant', 2, 'J\'ai confondu mes boules avec celles de mon adversaire', '2026-01-08 19:41:06'),
    (26, 5, 'lilian', 5, 'de la qualité', '2026-01-08 20:05:53'),
    (27, 11, 'lilian', 5, '+ 100 auras au tournoi des boules', '2026-01-08 20:10:15'),
    (32, 5, 'Chevalier des grieux', 4, 'Très jolie mais toutefois fragile', '2026-01-08 21:09:51'),
    (33, 4, 'Manon Lescaut', 2, 'Pratique mais le zip se casse rapidement', '2026-01-08 21:11:22'),
    (34, 1, 'Mickael Bonetto', 5, 'Ces boules sont tellement belles qu\'elles éblouissent mon adversaire et grâce à ça je gagne tous mes matchs', '2026-01-08 21:13:46'),
    (35, 1, 'LeMarteauFonce', 5, 'Ces boules sont tellement précises que même mon chien arrête de courir quand je les lance. Verdict : champion de la sieste canine.', '2026-01-08 21:14:01'),
    (36, 1, 'LaBouleEnFeu', 4, 'Ça va vite, ça fait du bruit, ça impressionne les voisins… mais ça fait exploser l’ego aussi vite que mes lancers 😅.', '2026-01-08 21:14:35'),
    (37, 3, 'PlageEtPétanque', 3, 'Elles roulent bien, mais pas comme ma tranche de jambon qui glisse de l’assiette… donc un chouia déçu', '2026-01-08 21:15:30'),
    (38, 8, 'Maxime Lim', 5, 'Très résistant et ne bouge pas même en temps de pluie. Merci Boulistik !', '2026-01-08 21:16:01'),
    (39, 8, 'Maxime Lim', 5, 'Très résistant et ne bouge pas même en temps de pluie. Merci Boulistik !', '2026-01-08 21:16:01'),
    (40, 11, 'Philippe Quintais', 1, 'Manque de style je me fais vanner depuis le jour où je l\'ai mis à un tournoi', '2026-01-08 21:18:46'),
    (41, 1, 'Rimbaud', 5, 'Depuis que j\'ai ces boules, mon chien ne veut plus me rapporter la balle, il préfère pointer', '2026-01-08 21:30:30')
    ");
}

?>

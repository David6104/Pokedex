<?php
// Inclusion du fichier de navigation pour un contenu réutilisable
include('assets/nav.php');

// Bloc try-catch pour établir la connexion avec la base de données MySQL
try {
    $dns = 'mysql:host=localhost;dbname=pokedex;charset=utf8'; // Informations de connexion
    $utilisateur = 'root'; // Nom d'utilisateur
    $motDePasse = ''; // Mot de passe
    // Création d'une instance PDO avec les options pour gérer les erreurs et le mode de récupération
    $connection = new PDO($dns, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ]);
} catch (Exception $e) {
    // En cas d'erreur de connexion, un message s'affiche et le script est arrêté
    die("<p style='color: red;'>Connexion à MySQL impossible : " . htmlspecialchars($e->getMessage()) . "</p>");
}

// Fonction pour nettoyer les entrées utilisateur afin de prévenir les injections XSS
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

// Variable pour stocker les données d'un Pokémon spécifique
$pokemon = null;

// Vérification du chargement d'un Pokémon via un formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pokemon'])) {
    $id_pokemon = sanitizeInput($_POST['id_pokemon']); // Nettoyage de l'identifiant
    $sqlSelect = "SELECT * FROM pokemon WHERE id_pokemon = :id_pokemon"; // Requête SQL
    $stmtSelect = $connection->prepare($sqlSelect); // Préparation de la requête
    $stmtSelect->execute(['id_pokemon' => $id_pokemon]); // Exécution avec des paramètres sécurisés
    $pokemon = $stmtSelect->fetch(); // Récupération du résultat
}

// Traitement du formulaire pour éditer un Pokémon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pokemon'])) {
    // Récupération et nettoyage des données du formulaire
    $id_pokemon = sanitizeInput($_POST['id_pokemon']);
    $Nom = sanitizeInput($_POST['Nom']);
    $Images = filter_var($_POST['Images'], FILTER_SANITIZE_URL); // Vérification du format URL
    $Description = sanitizeInput($_POST['Description']);
    $Taille = (float) sanitizeInput($_POST['Taille']); // Conversion en nombre flottant
    $Poids = (float) sanitizeInput($_POST['Poids']);

    // Validation pour s'assurer que Taille et Poids sont positifs
    if ($Taille < 0 || $Poids < 0) {
        echo "<p style='color: red;'>La taille et le poids doivent être positifs.</p>";
    } else {
        // Requête SQL pour mettre à jour les données du Pokémon
        $sqlUpdate = "UPDATE pokemon SET Nom = :Nom, Images = :Images, Description = :Description, Taille = :Taille, Poids = :Poids WHERE id_pokemon = :id_pokemon";
        $stmtUpdate = $connection->prepare($sqlUpdate);
        try {
            // Exécution de la mise à jour avec des paramètres sécurisés
            $stmtUpdate->execute([
                'id_pokemon' => $id_pokemon,
                'Nom' => $Nom,
                'Images' => $Images,
                'Description' => $Description,
                'Taille' => $Taille,
                'Poids' => $Poids
            ]);
            echo "<p style='color: green;'>Le Pokémon a été modifié avec succès !</p>";
        } catch (Exception $e) {
            // En cas d'erreur SQL, un message est affiché
            echo "<p style='color: red;'>Erreur lors de la modification : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}

// Requête SQL pour récupérer la liste des Pokémon
$sqlSelectAll = "SELECT id_pokemon, Nom FROM pokemon ORDER BY id_pokemon";
$pokemonList = $connection->query($sqlSelectAll)->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Pokémon</title>
    <link rel="stylesheet" href="assets/style.css"> <!-- Lien vers un fichier de style -->
</head>
<body>
    <h1>Modifier un Pokémon</h1>
    <!-- Formulaire pour sélectionner un Pokémon -->
    <form action="modifier_pokemon.php" method="POST">
        <label for="id_pokemon">Sélectionnez un Pokémon :</label>
        <select id="id_pokemon" name="id_pokemon" required>
            <option value="">-- Choisissez un Pokémon --</option>
            <!-- Boucle PHP pour afficher la liste des Pokémon dans un menu déroulant -->
            <?php foreach ($pokemonList as $p): ?>
                <option value="<?= htmlspecialchars($p->id_pokemon) ?>">
                    <?= htmlspecialchars($p->id_pokemon . ' - ' . $p->Nom) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Charger</button>
    </form>
    
    <?php if ($pokemon): ?>
    <hr>
    <h2>Modifier le Pokémon : <?= htmlspecialchars($pokemon->Nom) ?></h2>
    <!-- Formulaire pour éditer les détails du Pokémon -->
    <form action="modifier_pokemon.php" method="POST">
        <input type="hidden" name="id_pokemon" value="<?= htmlspecialchars($pokemon->id_pokemon) ?>">
        <label for="Nom">Nom :</label>
        <input type="text" id="Nom" name="Nom" value="<?= htmlspecialchars($pokemon->Nom) ?>" required><br>

        <label for="Images">Image (URL) :</label>
        <input type="text" id="Images" name="Images" value="<?= htmlspecialchars($pokemon->Images) ?>"><br>

        <label for="Description">Description :</label>
        <textarea id="Description" name="Description" required><?= htmlspecialchars($pokemon->Description) ?></textarea><br>

        <label for="Taille">Taille (en mètre) :</label>
        <input type="number" step="0.01" id="Taille" name="Taille" value="<?= htmlspecialchars($pokemon->Taille) ?>" required><br>

        <label for="Poids">Poids (en kg) :</label>
        <input type="number" step="0.01" id="Poids" name="Poids" value="<?= htmlspecialchars($pokemon->Poids) ?>" required><br>

        <button type="submit" name="edit_pokemon">Modifier</button>
    </form>
    <?php endif; ?>
</body>
</html>

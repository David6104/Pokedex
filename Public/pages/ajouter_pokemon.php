<?php
include('assets/nav.php');


// Connexion à la base de données
try {
    $dns = 'mysql:host=localhost;dbname=pokedex;charset=utf8';
    $utilisateur = 'root';
    $motDePasse = '';
    $connection = new PDO($dns, $utilisateur, $motDePasse);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activer les exceptions pour les erreurs
} catch (Exception $e) {
    echo "<p style='color: red;'>Connexion à MySQL impossible : " . htmlspecialchars($e->getMessage()) . "</p>";
    die();
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation et assainissement des données du formulaire
    $id_pokemon = filter_input(INPUT_POST, 'id_pokemon', FILTER_VALIDATE_INT);
    $Nom = htmlspecialchars($_POST['Nom']);
    $Images = filter_var($_POST['Images'], FILTER_SANITIZE_URL);
    $Description = htmlspecialchars($_POST['Description']);
    $Taille = filter_input(INPUT_POST, 'Taille', FILTER_VALIDATE_FLOAT);
    $Poids = filter_input(INPUT_POST, 'Poids', FILTER_VALIDATE_FLOAT);

    if ($id_pokemon && $Taille && $Poids) {
        // Insérer les données dans la base de données
        $sql = "INSERT INTO pokemon (id_pokemon, Nom, Images, Description, Taille, Poids) 
                VALUES (:id_pokemon, :Nom, :Images, :Description, :Taille, :Poids)";
        $stmt = $connection->prepare($sql);

        try {
            $stmt->execute([
                'id_pokemon' => $id_pokemon,
                'Nom' => $Nom,
                'Images' => $Images,
                'Description' => $Description,
                'Taille' => $Taille,
                'Poids' => $Poids
            ]);
            echo "<p style='color: green;'>Le Pokémon a été ajouté avec succès !</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>Erreur lors de l'ajout du Pokémon : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>Erreur : Veuillez vérifier les champs saisis.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Pokémon</title>
    <link rel="stylesheet" href="assets/style.css"> <!-- Ajout du style -->
</head>
<body>
    <h1>Ajouter un Pokémon</h1>
    <form action="ajouter_pokemon.php" method="POST">
        <label for="id_pokemon">ID :</label>
        <input type="number" id="id_pokemon" name="id_pokemon" required><br>

        <label for="Nom">Nom :</label>
        <input type="text" id="Nom" name="Nom" required><br>

        <label for="Images">Image (URL) :</label>
        <input type="text" id="Images" name="Images" required><br>

        <label for="Description">Description :</label>
        <textarea id="Description" name="Description" required></textarea><br>

        <label for="Taille">Taille (en mètre) :</label>
        <input type="number" step="0.01" id="Taille" name="Taille" required><br>

        <label for="Poids">Poids (en kg) :</label>
        <input type="number" step="0.01" id="Poids" name="Poids" required><br>

        <button type="submit">Ajouter le Pokémon</button>
    </form>
</body>
</html>

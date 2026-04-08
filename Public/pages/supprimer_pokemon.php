<?php
include('assets/nav.php');



try {
    $dns = 'mysql:host=localhost;dbname=pokedex;charset=utf8';
    $utilisateur = 'root';
    $motDePasse = '';
    $connection = new PDO($dns, $utilisateur, $motDePasse,);
} catch (Exception $e) {
    echo "Connexion à MySQL impossible : " . $e->getMessage();
    die();
}

// Vérifier si le formulaire de suppression a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pokemon'])) {
    $id_pokemon = htmlspecialchars($_POST['id_pokemon']);

    // Supprimer le Pokémon de la base de données
    $sql = "DELETE FROM pokemon WHERE id_pokemon = :id_pokemon";
    $stmt = $connection->prepare($sql);

    try {
        $stmt->execute(['id_pokemon' => $id_pokemon]);
        echo "<p style='color: green;'>Le Pokémon avec l'ID $id_pokemon a été supprimé avec succès.</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>Erreur lors de la suppression du Pokémon : " . $e->getMessage() . "</p>";
    }
}

// Récupérer tous les Pokémon pour le menu déroulant
$sqlSelect = "SELECT id_pokemon, Nom FROM pokemon ORDER BY id_pokemon";
$stmtSelect = $connection->query($sqlSelect);
$pokemonList = $stmtSelect->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Pokémon</title>
    <link rel="stylesheet" href="assets/style.css"> <!-- Lien vers votre CSS -->
</head>
<body>
    <h1>Supprimer un Pokémon</h1>
    <form action="supprimer_pokemon.php" method="POST">
        <label for="id_pokemon">Sélectionnez le Pokémon à supprimer :</label>
        <select id="id_pokemon" name="id_pokemon" required>
            <option value="">-- Choisissez un Pokémon --</option>
            <?php foreach ($pokemonList as $pokemon): ?>
                <option value="<?= htmlspecialchars($pokemon->id_pokemon) ?>">
                    <?= htmlspecialchars($pokemon->id_pokemon . ' - ' . $pokemon->Nom) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" style="background-color: #ef5350; color: white; padding: 10px 15px; border: none; border-radius: 5px;">Supprimer</button>
    </form>
</body>
</html>

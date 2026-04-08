<link rel="stylesheet" href="assets/style.css">

<?php
include('assets/nav.php');


try {
    $dns = 'mysql:host=localhost;dbname=pokedex;charset=utf8';
    $utilisateur = 'root';
    $motDePasse = '';
    $connection = new PDO($dns, $utilisateur, $motDePasse);
} catch (Exception $e) {
    echo "Connexion à MySQL impossible : ", $e->getMessage();
    die();
}



// Récupérer l'ID depuis l'URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Vérifier si un ID valide est passé
if ($id > 0) {
    // Préparer la requête pour éviter les injections SQL
    $stmt = $connection->prepare("SELECT * FROM pokemon WHERE id_pokemon = :id");
    $stmt->execute(['id' => $id]);

    // Récupérer les résultats
    $pokemon = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier si le Pokémon existe
    if ($pokemon) {
        echo '<h1>' . htmlspecialchars($pokemon['Nom']) . '</h1>';
        echo '<p>Poids : ' . htmlspecialchars($pokemon['Poids']) . ' kg</p>';
        echo '<p>Taille : ' . htmlspecialchars($pokemon['Taille']) . ' m</p>';
        echo '<p>Description : ' . htmlspecialchars($pokemon['Description']) . '</p>';
        echo '<img src="' . htmlspecialchars($pokemon['Images']) . '" alt="' . htmlspecialchars($pokemon['Nom']) . '">';
    } else {
        echo '<p>Aucun Pokémon trouvé pour cet ID.</p>';
    }
} 

include('config/common/footer.php');

?>

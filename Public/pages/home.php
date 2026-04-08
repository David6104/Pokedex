<html>
<link rel="stylesheet" href="assets/style.css">

</html>

<?php


include('assets/nav.php');


// Connexion au serveur
try {
    $dns = 'mysql:host=localhost;dbname=pokedex;charset=utf8';
    $utilisateur = 'root';
    $motDePasse = '';
    $connection = new PDO($dns, $utilisateur, $motDePasse);
} catch (Exception $e) {
    echo "Connexion à MySQL impossible : ", $e->getMessage();
    die();
}


// Requête pour récupérer les Pokémon
$select = $connection->query("SELECT * FROM pokemon");

// On définit le mode de récupération des résultats en tant qu'objet
$select->setFetchMode(PDO::FETCH_OBJ);

echo '<h2>Liste des Pokémon</h2>';
echo '<ul>';

// Boucle pour afficher les résultats
while ($enregistrement = $select->fetch()) {
    // Affichage de chaque Pokémon avec un lien vers sa page de détail
    echo '<li>';
    echo '<a href="detail.php?id=' . htmlspecialchars($enregistrement->id_pokemon) . '">' 
         . htmlspecialchars($enregistrement->id_pokemon) . ' ' . htmlspecialchars($enregistrement->Nom) . '</a>';
    echo '<img src="' . htmlspecialchars($enregistrement->Images) . '" alt="' . htmlspecialchars($enregistrement->Nom) . '" style="width:70px;height:70px;">';
    echo '</li>';
    
}

echo '</ul>';



include('config/common/footer.php');
?>
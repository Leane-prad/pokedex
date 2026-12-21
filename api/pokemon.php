<?php
// Étape 5 ★★★ (bonus) : GET api/pokemon.php?id=25 donne un seul Pokémon propre, en JSON.
//   Réponses : 400 si l'id manque ou n'est pas un nombre entier, 404 si aucun Pokémon n'a cet id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

// récupérer l'identifiant
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

// si l'id est invalide, afficher une erreur 400 
if ($id === false) {
    sendJson(['error' => 'Identifiant manquant ou invalide.'], 400);
}

// trouver le pokemon avec cet id
$pokemon = findPokemon(getDb(), $id);

// si pas de pokemon trouvé , afficher une erreur 404
if ($pokemon === null) {
    sendJson(['error' => 'Pokémon introuvable.'], 404);
}

// sinon on retourne le pokémon
sendJson($pokemon);

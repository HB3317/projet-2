<?php 
require 'bdd.php' ;

$isValid = true;
$errors = [];

if (empty($_POST['titre'])){
    $errors[] = 'Un titre doit être saisi.';
    $isValid = false;
}
if (empty($_POST['artiste'])){
    $errors[] = 'Un artiste doit être saisi.';
    $isValid = false;
}
if (strlen(trim($_POST['description'])) < 3){
    $errors[] = 'La description doit contenir au moins 3 caractères.';
    $isValid = false;
}
if (empty($_POST['image'])){
    $errors[] = 'Une image doit être ajoutée.';
    $isValid = false;
}
elseif (!filter_var($_POST['image'], FILTER_VALIDATE_URL)){
    $errors[] = "L'URL n'est pas valide.";
    $isValid = false;
}
elseif (!str_starts_with($_POST['image'], 'https://')){
    $errors[] = "L'URL doit commencer par https://";
    $isValid = false;
}


if ($isValid){
    $titre = htmlspecialchars($_POST['titre']);
    $artiste = htmlspecialchars($_POST['artiste']);
    $image = htmlspecialchars($_POST['image']);
    $description = htmlspecialchars($_POST['description']);

    $pdo = connexion();

    $sql = 'INSERT INTO oeuvres (titre, artiste, image, description) VALUES (:titre, :artiste, :image, :description)';
    
    $statement = $pdo->prepare($sql);
    
    $statement->execute([
        'titre' => $titre,
        'artiste'=>$artiste,
        'image'=>$image,
        'description'=>$description
    ]);
    
    header('Location: index.php');
    exit;
}

require 'header.php';

foreach ($errors as $error) {
    echo '<p>' . $error . '</p>';
}

require 'footer.php'; 
?>
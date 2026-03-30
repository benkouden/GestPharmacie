<?php
include('connexion.php');
$nom_medicament = $_POST['nom_medicament'];
$id_categorie = $_POST['id_categorie'];
$prix_unitaire = $_POST['prix_unitaire'];
$quantite_stock = $_POST['quantite_stock'];
$date_expiration = $_POST['date_expiration'];
$fabricant = $_POST['fabricant'];

// Gestion de l'upload de photo
$photo = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $nouveau_nom = uniqid() . '.' . $extension;    //11111111455FFF.jpg'
    $destination = "uploads/" . $nouveau_nom;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
        $photo = $nouveau_nom;
    }
}

$requete="INSERT INTO `medicament`(`nom_medicament`, `id_categorie`, `prix_unitaire`, `quantite_stock`, `date_expiration`, `fabricant`, `photo`) 
VALUES ('$nom_medicament','$id_categorie','$prix_unitaire','$quantite_stock','$date_expiration','$fabricant','$photo')";

$execution = mysqli_query($conn, $requete);

echo mysqli_error($conn);

if ($execution) {
    header("location: index.php");
} else {
    header("location: create.php");
}
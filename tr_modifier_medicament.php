<?php
include('connexion.php');
$id_medicament = $_POST['id_medicament'];
$nom_medicament = $_POST['nom_medicament'];
$id_categorie = $_POST['id_categorie'];
$prix_unitaire = $_POST['prix_unitaire'];
$quantite_stock = $_POST['quantite_stock'];
$date_expiration = $_POST['date_expiration'];
$fabricant = $_POST['fabricant'];

$ancienne_photo = $_POST['ancienne_photo'];


// Gestion de l'upload de nouvelle photo
$photo = $ancienne_photo;
if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $nouveau_nom = uniqid() . '.' . $extension;
    $destination = "uploads/" . $nouveau_nom;
    if(move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        // Supprimer l'ancienne photo si elle existe
        if($ancienne_photo && file_exists("uploads/" . $ancienne_photo)) {
            unlink("uploads/" . $ancienne_photo);
        }
        $photo = $nouveau_nom;
    }
}

$requete="UPDATE `medicament`
 SET `nom_medicament`='$nom_medicament',
 `id_categorie`='$id_categorie',
 `prix_unitaire`='$prix_unitaire',
 `quantite_stock`='$quantite_stock',
 `date_expiration`='$date_expiration',
 `fabricant`='$fabricant',
 `photo`='$photo' 
 WHERE `id_medicament`='$id_medicament'";
$execution = mysqli_query($conn, $requete);

echo mysqli_error($conn);

if ($execution) {
    header("location: index.php");
} else {
    header("location: modifier_medicament.php?id_medicament=" . $id_medicament);
}
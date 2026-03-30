<?php
require('connexion.php');
$sql = "SELECT medicament.*, categorie.nomcategorie FROM medicament LEFT JOIN categorie
 ON medicament.id_categorie = categorie.idcategorie ORDER BY medicament.id_medicament DESC";
$medicaments = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Pharmacie</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <div class="container" style="margin-top: 80px;">









        <h2 class="mb-4">Liste des Medicaments</h2>



        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Nom médicament</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Date expiration</th>
                    <th>Fabricant</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($medicament = mysqli_fetch_assoc($medicaments)): ?>
                    <tr>

                        <td><?= htmlspecialchars($medicament['nom_medicament']) ?></td>
                        <td><?= htmlspecialchars($medicament['nomcategorie']) ?></td>
                        <td><?= $medicament['prix_unitaire'] ?></td>
                        <td><?= $medicament['quantite_stock'] ?></td>
                        <td><?= $medicament['date_expiration'] ?></td>
                        <td><?= htmlspecialchars($medicament['fabricant']) ?></td>
                        <td>
                            <?php if ($medicament['photo']): ?>
                                <img src="uploads/<?= htmlspecialchars($medicament['photo']) ?>" alt="photo" width="60" height="45" style="object-fit:cover;">
                            <?php else: ?>
                                <span class="text-muted">Aucune photo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="modifier_medicament.php?id_medicament=<?= $medicament['id_medicament'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="supprimerMedicament.php?id_medicament=<?= $medicament['id_medicament'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce médicament ?')">Supprimer</a>
                        </td>


                    </tr>
                <?php endwhile; ?>
            </tbody>

        </table>
    </div>

</body>

</html>
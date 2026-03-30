<?php

$id_medicament = $_GET['id_medicament'];
require('connexion.php');

$sql = "SELECT * FROM medicament WHERE id_medicament = $id_medicament";
$result = mysqli_query($conn, $sql);
$medicament = mysqli_fetch_assoc($result);

$requete = "SELECT * FROM categorie ";
$categories = mysqli_query($conn, $requete);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

</head>

<body>

    <div class="container" style="margin-top: 80px;">



        <h2 class="mb-4">Modifier
            un Medicament</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form action="tr_modifier_medicament.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <input type="hidden" name="id_medicament" value="<?= $medicament['id_medicament'] ?>">
                        <input type="hidden" name="ancienne_photo" value="<?= htmlspecialchars($medicament['photo'] ?? '') ?>">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du médicament</label>
                            <input type="text" name="nom_medicament" value="<?= htmlspecialchars($medicament['nom_medicament']) ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Categorie</label>
                            <select name="id_categorie" class="form-select" required>
                                <option value="">-- Choisir une categorie --</option>
                                <?php

                                while ($categorie = mysqli_fetch_assoc($categories)):
                                ?>
                                    <option value="<?= $categorie['idcategorie'] ?>" <?= ($medicament['id_categorie'] == $categorie['idcategorie']) ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nomcategorie']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix unitaire</label>
                            <input type="number" name="prix_unitaire" value="<?= htmlspecialchars($medicament['prix_unitaire']) ?>" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantité en stock</label>
                            <input type="number" name="quantite_stock" value="<?= htmlspecialchars($medicament['quantite_stock']) ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Expiration</label>
                            <input type="date" name="date_expiration" value="<?= htmlspecialchars($medicament['date_expiration']) ?>" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fabricant</label>
                            <input type="text" name="fabricant" value="<?= htmlspecialchars($medicament['fabricant']) ?>" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo actuelle</label><br>
                            <?php if ($medicament['photo']): ?>
                                <img src="uploads/<?= htmlspecialchars($medicament['photo']) ?>" width="80" height="60"
                                    style="object-fit:cover;" class="mb-2"><br>
                            <?php else: ?>
                                <span class="text-muted">Aucune photo</span><br>
                            <?php endif; ?>

                            <label class="form-label mt-1">Nouvelle photo (optionnel)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Modifier le médicament</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>


    </div>

</body>

</html>
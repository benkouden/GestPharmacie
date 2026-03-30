<?php
include('connexion.php');
$req = "SELECT * FROM categorie ";
$categories = mysqli_query($conn, $req);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacie</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
        <div class="container" style="margin-top: 80px;">



        <h2 class="mb-4">Ajouter un Medicament</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form action="tr_ajout_medicament.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du médicament</label>
                            <input type="text" name="nom_medicament" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Categorie</label>
                            <select name="id_categorie" class="form-select" required>
                                <option value="">-- Choisir une categorie --</option>
                                <?php

                                while ($categorie = mysqli_fetch_assoc($categories)):
                                ?>
                                    <option value="<?= $categorie['idcategorie'] ?>"><?= htmlspecialchars($categorie['nomcategorie']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix unitaire</label>
                            <input type="number" name="prix_unitaire" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantité en stock</label>
                            <input type="number" name="quantite_stock" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Expiration</label>
                            <input type="date" name="date_expiration" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fabricant</label>
                            <input type="text" name="fabricant" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Ajouter le médicament</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>


    </div>
    
</body>
</html>
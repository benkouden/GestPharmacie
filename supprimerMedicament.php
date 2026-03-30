<?php
require('connexion.php');
$id_medicament = $_GET['id_medicament'];
$sql = "DELETE FROM medicament WHERE id_medicament = $id_medicament";
$execution = mysqli_query($conn, $sql);

echo mysqli_error($conn);


if ($execution) {
    header("location: index.php");
} else {
    header("location: index.php");
}

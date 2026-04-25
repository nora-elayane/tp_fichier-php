<?php
//check informations
if (empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['ville']) || empty($_POST['date']) || empty($_POST['cin']) || empty($_POST['tele'])) {
    header("location:index.php?msg=valeur vide");
    exit();
}
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$cin = $_POST['cin'];
$dateN = $_POST['date'];
$ville = $_POST['ville'];
$tele = $_POST['tele'];
//verification du fichier uploadé
$img = $_FILES['img'];
if ($img['error'] !== 0) {
    header("location:index.php?msg=erreur du fichier uploadé");
    exit();
}
// calcule age : 
$dateAc = new DateTime();
$daten = new datetime(date($dateN));
$age = $dateAc->diff($daten);
$age = $age->y;
// verifier l'image : 
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($img['tmp_name']);
$types = ["image/jpeg" => ".jpeg", "image/png" => ".png"];
if (!array_key_exists($mime, $types)) {
    header("location:index.php?msg=extention invalid");
    exit();
}
//verifier la taille de l'image ; 
if ($img['size'] > 2 * 1024 * 1024) {
    header("location:index.php?msg=SIZE trop grand");
    exit();
}

// creer dossier si nexiste pas
if (!is_dir("dossier")) {
    mkdir("dossier");
}
// generer nom unique : 
$imageNom = uniqid() . $types[$mime];
$destination = __DIR__ . "/dossier/" . $imageNom;
// deplacement de l'image: 
if (!move_uploaded_file($img['tmp_name'], $destination)) {
    header("location:index.php?msg=erreur upload");
    exit();
}
//preparer balise image :
$image = "<img src='dossier/$imageNom' width='80px'>";
//preparer string a ajouter au fichier  : 
$string = $nom . ';' . $prenom . ';' . $cin . ';' . $ville . ';' . $tele . ';' . $dateN . ';' . $age . ';' . $image . "\n";
file_put_contents("stageaire.txt", $string, FILE_APPEND);
// afficher le tableau : 
$contenu = file_get_contents("stageaire.txt");
echo "<table border>";
echo '<tr>
    <td>Nom</td>
    <td>Prenom</td>
    <td>Cin</td>
    <td>Ville</td>
    <td>tele</td>
    <td>date de naissance</td>
    <td>Age</td>
    <td>image</td>
    </tr>';
$n = explode("\n", $contenu);
foreach ($n as $value) {
    $l = explode(";", $value);
    echo "<tr>";
    foreach ($l as  $v) {
        echo  "<td>$v</td>";
    }
    echo  "</tr>";
}
echo "</table>";

echo '<a href="index.php"  >Ajouter un nouveau stageair</a>';

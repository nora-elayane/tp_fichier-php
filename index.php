<!DOCTYPE html>
<html>

<head>
    <title>Doc</title>
    <meta charset="UTF-8">
</head>

<body>
    <h1>Ajouter un stageaire</h1>
    <form method="post" action="donnée.php" enctype="multipart/form-data">
        <label>nom:</label>
        <input type="text" required name="nom"> <br> <br>
        <label>prenom:</label>
        <input type="text" required name="prenom"> <br> <br>
        <label>ville:</label>
        <input type="text" required name="ville"> <br> <br>
        <label>CIN:</label>
        <input type="text" required name="cin"> <br> <br>
        <label>date de naissance:</label>
        <input type="date" required name="date"> <br> <br>
        <label>phone:</label>
        <input type="tel" required name="tele"> <br> <br>
        <label>image:</label>
        <input type="file" name="img" required accept="image/*"> <br> <br>
        <button type="submit">Ajouter</button>

    </form>
</body>

</html>

<?php
if (isset($_GET['msg'])) {
    echo $_GET['msg'];
}
?>
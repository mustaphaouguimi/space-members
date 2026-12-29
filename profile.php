<?php
require 'config/database.php';
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}
$membres_id=$_SESSION['user']['id'];
$members=$pdo->query("SELECT members.nom AS name,members.prenom AS prenom,members.email AS email,formations.nom AS formation_nom
 from members join formations on formations_id=formations.id where members.id=$membres_id;")->fetchAll(PDO::FETCH_ASSOC);
 $formations=$pdo->query("SELECT * FROM formations");

$last_log = $pdo->query("SELECT date_logs FROM logs WHERE members_id=$membres_id ORDER BY date_logs DESC LIMIT 1")->fetchColumn();$date=new DateTime($last_log);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mon profile</h1>
    <form action="modifier.php" method="POST">
        <?php foreach($members as $member):?>
        <label for="nom" >nom</label>
        <input type="text" name='nom' require value="<?=$member['name']?>">
        <label for="prenom">prénom</label>
        <input type="text" name='prenom' value='<?=$member['prenom']?>'>
        <label for="email">email</label>
        <input type="text" type="email" name='email' value='<?=$member['email']?>'>
        <label for="formation">formation</label>
        <select name="formations_id">
       <?php foreach($formations as $formation): ?>

        <option 
            value="<?= $formation['id'] ?>"
            <?= $member['formation_nom'] == $formation['nom'] ? 'selected' : '' ?>
        >
            <?= htmlspecialchars($formation['nom']) ?>
        </option>

      <?php endforeach; ?>

</select>
        <?php endforeach;?>
        <p>Dernière connexion : <span><?=$date->format('d/m/Y à H:i');?></span></p>
           <button type="submit" name="action" value="modifier">modifier</button>
           <button type="submit" name="action" value="supprimer" onclick="return confirm('êtes vous sûre?')">supprimer</button>

    </form>
    

    <form action="logout.php" method="POST">
        <button type="submit">logout</button>
    </form>

</body>
</html>
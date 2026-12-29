<?php
require 'config/database.php';
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}
$membres_id=$_SESSION['user']['id'];
var_dump($membres_id);
$members=$pdo->query("SELECT members.nom AS name,members.prenom AS prenom,members.email AS email,formations.nom AS formation_nom
 from members join formations on formations_id=formations.id where members.id=$membres_id;")->fetchAll(PDO::FETCH_ASSOC);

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
    <form action="">
        <?php foreach($members as $member):?>
        <label for="nom">nom</label>
        <input type="text" value="<?=$member['name']?>">
        <label for="prenom">prénom</label>
        <input type="text" value='<?=$member['prenom']?>'>
        <label for="email">email</label>
        <input type="text" type="email" value='<?=$member['email']?>'>
        <label for="formation">formation</label>
        <input type="text" value='<?=$member['formation_nom']?>'>
        <?php endforeach;?>
        <button type="submit">modifier</button>
        <button type="submit">supprimer</button>
    </form>

</body>
</html>
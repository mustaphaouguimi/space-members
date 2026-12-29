<?php
session_start();
$errors=$_SESSION['erreur_register']??'';
unset($_SESSION['erreur_register']);
require 'config/database.php';
$formations=$pdo->query("SELECT * FROM formations");
$centres=$pdo->query("SELECT * FROM centres")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST" action="traitement.php">
<input type="text" id="nom" name="nom" placeholder="nom">
<input type="text" id="prenom" name="prenom" placeholder="prenom">
<input type="email" id="email"  name="email" placeholder="email">
<input type="password" id="password" name="password" placeholder="password">
<select name="formations_id" id="">
    <option value="">Choisir une formation</option>
    <?php foreach($formations as $formation):?>
    <option value="<?=$formation['id']?>"><?=$formation['nom']?></option>
    <?php endforeach ;?>
</select>
<select name="centres_id" id="">
    <option value="">Choisir center</option>
    <?php foreach($centres as $centre):?>
    <option value="<?=$centre['id']?>"><?=$centre['ville']?></option>
    <?php endforeach ;?>
</select>
<button type="submit">send</button>
<a href="login.php">
    <button type="button">Login</button>
</a>
 </form>
 <?php if ($errors !== ''): ?>
    <p style="color: red;"><?= htmlspecialchars($errors) ?></p>
<?php endif; ?>
</body>
</html>
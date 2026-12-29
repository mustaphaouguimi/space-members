<?php
session_start();

$erreurs = $_SESSION['erreus'] ?? '';

unset($_SESSION['erreus']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST" action="logtraitement.php">
<input type="text" id="email" name="email" placeholder="email">
<input type="password" id="password" name="password" placeholder="password">
<?php if(!empty($erreurs)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreurs) ?>
        </p>
    <?php endif; ?>

<button type="submit">Se connecter</button>
<a href="register.php">
    <button type="button">register</button>
</a>
 </form>
</body>
</html>
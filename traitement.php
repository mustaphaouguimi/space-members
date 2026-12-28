<?php 
require 'config/database.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $formations_id = $_POST['formations_id'];
    $centres_id=$_POST['centres_id'];

    $hashedPassword=password_hash($password,PASSWORD_DEFAULT);
    $stmt=$pdo->prepare('SELECT id from members WHERE email=:email');
    $stmt->execute([':email'=>$email]);
     if($stmt->fetch()){
        header('Location: register.php?error=' . urlencode('Cet email existe déjà'));
        exit;
     }else{
    $stmt=$pdo->prepare('INSERT INTO members (nom ,prenom,email,password,formations_id,centres_id) VALUES(:nom,:prenom,:email,:password,:formations_id,:centres_id)');
   if($stmt->execute([
        ':nom'=>$nom,
        ':prenom'=>$prenom,
        ':email'=>$email,
        ':password'=>$hashedPassword,
        ':formations_id'=>$formations_id,
        ':centres_id'=>$centres_id
    ])) {
        header('Location: login.php');
        exit;
    }
    }
}
<?php 
require 'config/database.php';
session_start();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $formations_id = $_POST['formations_id'];
    $centres_id=$_POST['centres_id'];
        $hashedPassword=password_hash($password,PASSWORD_DEFAULT);

   $errors='';
   if($nom==='' || $prnom===''||$email==='' ||$password==='' || $formations_id===''||$centres_id===''){
    $errors='Remplissez tous les champs';
   }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
   $errors='email invalid';

   }elseif(!strlen($password)<8){
    $errors='le mot de passe doit contenir au moins 8 caractères';
   }else{
    $stmt=$pdo->prepare('SELECT id from members WHERE email=:email');
    $stmt->execute([':email'=>$email]);
     if($stmt->fetch()){
        $errors='cet email existe déja';
     }else{
    $stmt=$pdo->prepare('INSERT INTO members (nom ,prenom,email,password,formations_id,centres_id) VALUES(:nom,:prenom,:email,:password,:formations_id,:centres_id)');
   $stmt->execute([
        ':nom'=>$nom,
        ':prenom'=>$prenom,
        ':email'=>$email,
        ':password'=>$hashedPassword,
        ':formations_id'=>$formations_id,
        ':centres_id'=>$centres_id
    ]); 
        header('Location: login.php');
        exit;
    }
    }
    if($errors!==''){
        $_SESSION['erreur_register']=$errors;
        header('Location: index.php');
        exit;
    }
}
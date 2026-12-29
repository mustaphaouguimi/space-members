<?php
require 'config/database.php';
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}

$members_id=$_SESSION['user']['id'];
if($_SERVER['REQUEST_METHOD']=='POST'){
    if($_POST["action"]=="modifier"){
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $email=$_POST['email'];
    $formation_id=$_POST['formations_id'];
    $stmt= $pdo->prepare('UPDATE members SET nom=:nom, prenom=:prenom, email=:email,formations_id=:formation_id WHERE id=:id' );
    $stmt->execute([
        'nom'=>$nom,
        'prenom'=>$prenom,
        'email'=>$email,
        'formation_id' => $formation_id,
        'id'=>$members_id
    ]);
    header('Location: profile.php');
    exit;
    }elseif($_POST["action"]=="supprimer"){
        $stmt=$pdo->prepare("DELETE FROM members where id=:id");
        $stmt->execute([
            "id"=>$members_id
        ]);
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
    }


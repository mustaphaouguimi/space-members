<?php 
session_start();
require 'config/database.php';
$erreus='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $stmt=$pdo->prepare("SELECT * FROM members WHERE email=:email");
    $stmt->execute([':email'=>$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password,$user['password'])){
        
        $_SESSION['user']=$user;
        header('Location: profile.php');
        exit;
    }else{
        $_SESSION['erreus']= 'email or password incorrect';
        header('Location: login.php');
        exit;
    }

}
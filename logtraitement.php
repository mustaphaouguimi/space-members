<?php 
require 'config/database.php';
$erreus='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $stmt=$pdo->prepare("SELECT * FROM members WHERE email=:email");
    $stmt->execute([':email'=>$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password,$user['password'])){
        session_start();
        $_SESSION['user']=$user;
        header('Location: profile.php');
        exit;
    }else{
        $erreus= 'email or password incorrect';
    }

}
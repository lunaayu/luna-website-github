<?php
session_start();
$pdo=new PDO("mysql:host=localhost;dbname=webkreatif;charset=utf8mb4","root","",[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
]);
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp'.number_format((int)$n,0,',','.');}
function admin(){if(empty($_SESSION['admin'])){header('Location: login.php');exit;}}
function token(){if(empty($_SESSION['token']))$_SESSION['token']=bin2hex(random_bytes(24));return $_SESSION['token'];}
function verify(){if(!hash_equals($_SESSION['token']??'',$_POST['token']??''))exit('Token tidak valid. Muat ulang halaman.');}

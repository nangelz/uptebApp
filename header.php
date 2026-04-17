<?php
require_once('db/conect.php');
require_once('class/session.php');

$session =  new SessionManager();

if(!isset($_SESSION)){
  $validar = $_SESSION['usename'];

  if( $validar == null || $validar = ''){
    header("Location: index.php");
    die();
  }elseif ($_SESSION['role_id']==1){
      header('Location: view/dashboard.php');
  }elseif ($_SESSION['role_id']==2) {
      header('Location: view/iu.php');
  }else{
      header('Location: index.php');
  }
  
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uptebApp</title>

      <link rel="stylesheet" href="assets/css/style.css">
    
      <link rel="stylesheet" href="../assets/css/style2.css">   
      <link rel="stylesheet" href="../assets/css/switch.css"> 

    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    ></script>

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
  
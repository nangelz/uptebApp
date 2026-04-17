<?php

require_once("controller/metodos.php");
require_once("db/conexion.php");
require_once("db/conect.php");
require_once("functions/security.php");
require_once("class/User.php");
require_once("class/security.php");
require_once("class/session.php");
require_once("functions/logout.php");

$conexion = new Conect();
$session =  new SessionManager();
$sanity = new Security();
$users = new User();
$security = new security_us();
$logout = new logout();
$obj = new metodo();
$conn = new conectar();



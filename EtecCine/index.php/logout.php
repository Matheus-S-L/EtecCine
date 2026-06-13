<?php
session_start();


$_SESSION = array();


session_destroy();

// VOLTAR PARA A TELA DE LOGIN
header('Location: login.php');
exit();
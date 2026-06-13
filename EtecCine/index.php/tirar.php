<?php
session_start();


$_SESSION = array();


session_destroy();

// MANDA LÁ PRO LOGINN
header('Location: login.php');
exit();
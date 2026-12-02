<?php
//logout.php : cerrar sesion
session_start();
session_destroy();   //borra todos los datos de la sesion
header('Location: index.php');
exit;

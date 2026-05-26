<?php
session_start();
session_destroy();
header('Location: login.php'); // Mudado de index.php para login.php
exit();
?>
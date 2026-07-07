<?php
session_start();
session_unset();
session_destroy();
// Normally also clear remember me cookie here if implemented
header("Location: ../index.php");
exit;
?>

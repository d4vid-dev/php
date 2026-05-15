<?php
/**
 * PROJETO BIBLIOTECH - LOGOUT
 */

session_start();
session_destroy();
header("Location: index.php");
exit();
?>
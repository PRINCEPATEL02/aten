<?php
require_once 'auth.php';

session_destroy();
 header("Location: pages/login.php");
exit;
?>
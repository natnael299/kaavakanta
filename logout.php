<?php
$timeout = 900;
if (isset($_SESSION["last_activity"])) {
  if (time() - $_SESSION["last_activity"] > $timeout) {
    session_unset();
    session_destroy();
    header("Location: ./auth/login.php");
    exit();
  }
}
$_SESSION["last_activity"] = time();

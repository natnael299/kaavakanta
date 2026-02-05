<?php
session_start();
if ($_SERVER["HTTP_HOST"] == "localhost") {
  $dbserver = "localhost";
  $dbusername = "root";
  $dbpassword = "localhost";
  $dbname = "localhost";
} else {
  $dbserver = "taikukkula.fi";
  $dbusername = "25p_1735";
  $dbpassword = "jEk_BcvQ57/IAU)4";
  $dbname = "25p_1735";
}

$conn = new mysqli($dbserver, $dbusername, $dbpassword, $dbname);

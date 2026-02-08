<?php
require_once("./config.php"); //stores the conn and starts a session
require_once("./table_info.php");

$id = (int)$_GET["id"] ?? "";
$statusId =  (int)$_GET["statusId"] ?? "";

$stmt = $conn->prepare("UPDATE plans SET status_id=? WHERE id=?");
$stmt->bind_param("ii", $statusId, $id);
$stmt->execute();

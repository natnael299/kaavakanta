<?php
require_once("./config.php");
$stmt = $conn->prepare("SELECT * FROM plans"); //fetch plans form db 
$stmt->execute();
$result = $stmt->get_result();
$count = $result->num_rows;
$row_per_page = 5;
$total_pages = ceil($count / $row_per_page);

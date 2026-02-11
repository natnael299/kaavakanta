<?php
require_once("./config.php");
$stmt = $conn->prepare("SELECT * FROM plans"); //fetch plans form db 
$stmt->execute();
$result = $stmt->get_result();
$count = $result->num_rows;
$row_per_page = 5;
$total_pages = ceil($count / $row_per_page);


function get_table_infos($conn, $rpg, $sql_query)
{
  $stmt = $conn->prepare($sql_query); //fetch plans form db 
  $stmt->execute();
  $result = $stmt->get_result();
  $count = $result->num_rows;
  $total_pages = ceil($count / $rpg);
  return $total_pages;
}

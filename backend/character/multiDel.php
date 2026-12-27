<?php
session_start();
require_once("connect.php");
$sql = "DELETE FROM multi WHERE multiID = ".$_POST["multiID"];

$con->query($sql);
header("Location: ../index.php?p=protagonists");
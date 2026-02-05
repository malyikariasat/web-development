<?php
include("admin_auth.php");
include("../config/db.php");

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM menu WHERE id=$id");

header("Location: menu_manage.php");

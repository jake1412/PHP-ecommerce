<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index');
    exit;
}

  include_once '../db.php';

if (isset($_GET['id'])) {
   $id=(int)$_GET['id'];

   $query_delete = "DELETE FROM product WHERE id = '$id'";
   $result_delete = $connection->query($query_delete);


header('Location: ' . $_SERVER['HTTP_REFERER']);
}

else {
  header('Location: ../sign');
}
?>

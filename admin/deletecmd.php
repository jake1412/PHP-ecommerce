<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index');
    exit;
}

  include_once '../db.php';

if (isset($_GET['id']) && isset($_GET['userid'])) {
   $id=(int)$_GET['id'];
   $iduser = (int)$_GET['userid'];

   $query_delete = "DELETE FROM command WHERE id_product = '$id' AND id_user = '$iduser'";
   $result_delete = $connection->query($query_delete);


header('Location: ' . $_SERVER['HTTP_REFERER']);
}

else {
  header('Location: ../sign');
}
?>

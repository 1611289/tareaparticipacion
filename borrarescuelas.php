<?php
    require_once 'conexion.php';
    $ides=$_GET['ides'];
    $sql='delete from escuelas where escuela_id=:ides';
    $ps=$cn->prepare($sql);
    $ps->bindParam(':ides', $ides);
    $ps->execute();
    header('Location: cargarescuelas.php');
?>
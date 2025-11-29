<?php
    require_once 'conexion.php';
    $idesp=$_GET['idesp'];
    $sql='delete from especialidades where idespecialidad=:idesp';
    $ps=$cn->prepare($sql);
    $ps->bindParam(':idesp', $idesp);
    $ps->execute();
    header('Location: cargarespecialidades.php');
?>
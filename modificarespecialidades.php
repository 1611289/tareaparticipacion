<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once 'conexion.php';
        $idesp=$_GET['idesp'];
        $sql='select * from especialidades where idespecialidad=:idesp';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':idesp', $idesp);
        $ps->execute();
        $fila=$ps->fetch();
    ?>
    <div>
        <h1>Modificación de Especialidades</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="txtId" value="<?=$fila[0]?>">
            <input type="text" name="txtNom" value="<?=$fila[1]?>">
            <input type="text" name="txtDes" value="<?=$fila[2]?>">
            <br>
            <input type="submit" value="Modificar">
        </form>
    </div>
</body>
</html>

<?php
    if($_POST){
        $id=$_POST['txtId'];
        $nom=$_POST['txtNom'];
        $des=$_POST['txtDes'];
        $sql='update especialidades set nombre=:nom, descripcion=:des where idespecialidad=:id';
        $ps=$cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':des', $des);
        $ps->bindParam(':id', $id);
        $ps->execute();
        header('Location: cargarespecialidades.php');
    }
?>
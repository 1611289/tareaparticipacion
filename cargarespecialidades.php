<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Módulo de Especialidades</h1>
        <hr>
        <a href="guardarespecialidades.php">Crear Nuevo</a>
        <?php
            require_once 'conexion.php';
            $sql='select * from especialidades';
            $ps= $cn->prepare($sql);
            $ps->execute();
            $filas= $ps->fetchAll();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($filas as $f){
                ?> 
                <tr>
                    <td><?=$f[0]?></td>
                    <td><?=$f[1]?></td>
                    <td><?=$f[2]?></td>
                    <td><a href="modificarespecialidades.php?idesp=<?=$f[0]?>">Modificar</a></td>
                    <td><a href="borrarespecialidades.php?idesp=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
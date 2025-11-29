<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div>
        <h1>Módulo de escuelas</h1>
        <hr>
        <a href="guardarescuelas.php">Crear Nuevo</a>
        <?php
            require_once 'conexion.php';
            $sql='select * from escuelas';
            $ps= $cn->prepare($sql);
            $ps->execute();
            $filas= $ps->fetchAll();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Direccion</th>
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
                    <td><a href="modificarescuelas.php?ides=<?=$f[0]?>">Modificar</a></td>
                    <td><a href="borrarescuelas.php?ides=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
    <button id="btnCargar">Cargar Escuelas</button>
<div id="res"></div>
<script>
$('#btnCargar').click(function(){
    $.ajax({
        url: 'guardarescuelas.php',
        type: 'get',
        success: function(res){
            $('#res').html(res);
        }
    });
});
</script>

</body>
</html>
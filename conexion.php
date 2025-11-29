<?php
    #COMPONENTE REUTILIZABLE PARA NUESTROS MÓDULOS PHP
    $url='pgsql:host=localhost; dbname=tareaparticipacion';
    $user='postgres';
    $password='matias';
    $cn=new PDO($url, $user, $password);
?>
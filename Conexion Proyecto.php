<?php
$conexion = mysqli_connect("localhost", "root", "", "dulce mujer");

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

if(isset($_POST['guardar'])){
    // Como `id` es AUTO_INCREMENT, NO lo insertamos.
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';

    if($nombre === '' || $correo === '' || $telefono === ''){
        echo "<script>alert('Todos los campos son obligatorios');</script>";
        exit;
    }

    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $correo = mysqli_real_escape_string($conexion, $correo);
    $telefono = mysqli_real_escape_string($conexion, $telefono);

    $sql = "INSERT INTO `datos del cliente` (`nombre`, `correo`, `telefono`) 
            VALUES ('$nombre','$correo','$telefono')";

    $resultado = mysqli_query($conexion, $sql);

    if($resultado){
        echo "<script>alert('Datos guardados correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar: " . mysqli_error($conexion) . "');</script>";
    }
}
?>
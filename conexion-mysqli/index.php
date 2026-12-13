<?php

// conexión con mysqli

$servidor = "localhost";
$usuario = "root";
$password = "1234";
$bd = "plataforma";

$conexion = mysqli_connect($servidor, $usuario, $password, $bd);

// LEER DATOS 

$consulta1 = $conexion->query("SELECT id, nombre, correo, telefono FROM usuarios");
while ($fila = $consulta1->fetch_assoc()) {
    echo $fila["id"] . " - " . $fila["nombre"] . " - " . $fila["correo"] . " - " . $fila["telefono"] . "<br>";
}

//INSERTAR DATOS

// $nombre = "Oscar";
// $correo = "oscar23@gmail.com";
// $telefono = "3123456789";

// $sql = "INSERT INTO usuarios (nombre, correo, telefono) VALUES ('$nombre', '$correo', '$telefono')";

// if (mysqli_query($conexion, $sql)) {
//     echo "Usuario agregado con exito";
// } else {
//     echo "El usuario no se agregó";
// }


// ACTUALIZAR DATOS

// $nombre = "Camila Andrea";
// $id = 1;

// $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ? WHERE id = ?");

// // Vincula las variables en orden: "s" = string ($nombre), "i" = integer ($id)
// $stmt->bind_param("si", $nombre, $id);

// // Ejecuta la consulta preparada en la base de datos
// $stmt->execute();

// // Muestra cuántas filas fueron modificadas (0 si no hubo cambios o no existe ese ID)
// echo "Filas actualizadas: " . $stmt->affected_rows . PHP_EOL;
// $stmt->close();


// ELIMINAR DATOS 

// $id = 1;

// $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
// $stmt->bind_param("i", $id);
// $stmt->execute();
// echo "Filas eliminadas: " . $stmt->affected_rows . PHP_EOL;
// $stmt->close(); 
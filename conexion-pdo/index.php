<?php

$connexion = new PDO('mysql:host=localhost:3306;dbname=plataforma', 'root', '1234');

// LEER DATOS

$consulta1=$connexion->query('SELECT * FROM usuarios');

while ($fila1 = $consulta1->fetch(PDO::FETCH_ASSOC)){
    echo $fila1["id"] . " - " . $fila1["nombre"] . " - " . $fila1["correo"] . " - " . $fila1["telefono"] . "<br>";
}
    // ? = parametros posicionales (Anónimos)
    // :nombre = parámetros nombrados
    // $stmt = Sentencia o o declaración (una sentencia SQL preparada)

// INSERTAR DATOS

// FORMA 1

// $nombre = "Miguel";
// $correo = "miguel274.gmail.com";
// $telefono = "3105216318";

// $consulta2 = "INSERT INTO usuarios(nombre, correo, telefono) values (:nombre, :correo, :telefono)";

// $stmt = $connexion->prepare($consulta2);

// $stmt->execute(["nombre" => $nombre, "correo" => $correo, "telefono" => $telefono]);
// echo "<br>";
// echo "Usuario creado correctamente";

//FORMA 2

// $nombre = "Javier";
// $correo = "javier44@gmail.com";
// $telefono = "3201234567";

// $consulta3 = "INSERT INTO usuarios(nombre, correo, telefono) values (:nombre, :correo, :telefono)"; // ():nombre2...) = un comodín, algo tempral

// $stmt = $connexion->prepare($consulta3);

// // bind params o vinculación de parámetros

// $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
// $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);
// $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR); //(PDO::PARAM_STR) = es para el tipo de dato, en este caso STR que es string

// $stmt->execute();
// echo "<br>";
// echo "Usuario creado correctamente";


//ACTUALIZAR DATOS CON PDO

// PRÁCTICA 1 

// $id = 4;
// $nombre = "Manuel";
// $correo = "manuel13@gmail.com";
// $telefono = "3123214323";

// $consulta4 = "UPDATE usuarios set nombre=:nombre, correo=:correo, telefono=:telefono WHERE id=:id"; 

// $stmt = $connexion->prepare($consulta4);


// $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
// $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);
// $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);   
// $stmt->bindParam(":id", $id, PDO::PARAM_INT);  

// $stmt->execute();
// echo "<br>";
// echo "Usuario actualizado correctamente";


// PRÁCTICA 2 

// $id = 3;
// $correo = "angel147@gmail.com";

// $consulta5 = "UPDATE usuarios SET correo = :correo WHERE id = :id";
// $stmt = $connexion->prepare($consulta5);

// $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);
// $stmt->bindParam(":id", $id, PDO::PARAM_INT);

// $stmt->execute();

// echo "<br>";
// echo "Filas actualizadas";



//PRÁCTICA 3 CON PARÁMETROS ANÓNIMOS

// $id = 4;
// $nombre = "Daniela";
// $correo = "daniela16@gmail.com";
// $telefono = "3434545454";

// $consulta5 = "UPDATE usuarios set nombre=?, correo=?, telefono=? WHERE id=?"; 

// $stmt = $connexion->prepare($consulta5);


// $stmt->bindParam(1, $nombre, PDO::PARAM_STR);
// $stmt->bindParam(2, $correo, PDO::PARAM_STR);
// $stmt->bindParam(3, $telefono, PDO::PARAM_STR);  
// $stmt->bindParam(4, $id, PDO::PARAM_INT);  

// $stmt->execute();
// echo "<br>";
// echo "Usuario actualizado correctamente";



// ELIMINAR DATOS

// $id = 4;

// $consulta6 = "DELETE FROM usuarios WHERE id=:id"; 

// $stmt = $connexion->prepare($consulta6);

// $stmt->bindParam(":id", $id, PDO::PARAM_INT);  

// $stmt->execute();
// echo "<br>";
// echo "Usuario borrado correctamente";



// BUSCAR DATOS

// $textoABuscar = "%lui%";

// $consulta7 = "SELECT * FROM usuarios WHERE nombre like :nombre; "; 

// $stmt = $connexion->prepare($consulta7);

// $stmt->bindParam(":nombre", $textoABuscar, PDO::PARAM_STR);  

// $stmt->execute();
// $usuarios = $stmt->fetchAll();
// foreach ($usuarios as $u) {
//     echo $u["id"] . " - " . $u["nombre"] . " - " . $u["correo"] . " - " . $u["telefono"] . PHP_EOL;
// }
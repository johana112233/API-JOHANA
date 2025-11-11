<?php
include(__DIR__ . "/conexion.php");

header("Content-Type:application/json");
$metodo = $_SERVER['REQUEST_METHOD'];
//print_r($metodo);

switch ($metodo) {
    //SELECT
    case 'GET' :
        //ECHO " Consulta registros con le metodo - GET";   
        consulta($conexion);
        break;
    //INSERT
    case 'POST' :
        //ECHO " Agrega registros con le metodo - POST";
        insertar($conexion);
        break;
    //UPDATE
    case 'PUT' :
        actualizar($conexion);
        break;
    //DELETE
    case 'DELETE' :
        eliminar($conexion);
        break;
    default:
        ECHO " Metodo no permitido";
        break;
}

function consulta($conexion)
{
    $sql = "SELECT * FROM alumnos";
    $resultado = $conexion->query($sql);

    $datos = [];
    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila;
    }
    echo json_encode($datos);
}

function insertar($conexion)
{
    $dato = json_decode(file_get_contents("php://input"), true);

    $matricula = $dato['Matricula'];
    $nombre = $dato['Nombre'];
    $apaterno = $dato['Apaterno'];
    $amaterno = $dato['Amaterno'];
    $email = $dato['Email'];
    $celular = $dato['Celular'];
    $cp = $dato['CP'];
    $sexo = $dato['Sexo'];

    $sql = "INSERT INTO alumnos (Matricula, Nombre, Apaterno, Amaterno, Email, Celular, CP, Sexo)
            VALUES ('$matricula', '$nombre', '$apaterno', '$amaterno', '$email', '$celular', '$cp', '$sexo')";
    $resultado = $conexion->query($sql);

    echo json_encode(["mensaje" => "Registro agregado"]);
}

function actualizar($conexion)
{
    $dato = json_decode(file_get_contents("php://input"), true);

    $id = $dato['id'];
    $matricula = $dato['Matricula'];
    $nombre = $dato['Nombre'];
    $apaterno = $dato['Apaterno'];
    $amaterno = $dato['Amaterno'];
    $email = $dato['Email'];
    $celular = $dato['Celular'];
    $cp = $dato['CP'];
    $sexo = $dato['Sexo'];

    $sql = "UPDATE alumnos SET 
            Matricula='$matricula', Nombre='$nombre', Apaterno='$apaterno', Amaterno='$amaterno', 
            Email='$email', Celular='$celular', CP='$cp', Sexo='$sexo'
            WHERE id=$id";
    $conexion->query($sql);

    echo json_encode(["mensaje" => "Registro actualizado"]);
}

function eliminar($conexion)
{
    if (!isset($_GET['id'])) {
        echo json_encode(["error" => "Falta el ID"]);
        return;
    }

    $id = intval($_GET['id']);
    $conexion->query("DELETE FROM alumnos WHERE id=$id");

    echo json_encode(["mensaje" => "Registro eliminado"]);
}
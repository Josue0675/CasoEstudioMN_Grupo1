<?php

function OpenDB()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $servidor = "127.0.0.1";
    $usuario = "root";
    $contrasenna = "";
    $baseDatos = "CasoEstudioMN";
    $puertos = [3307, 3306];
    $ultimoError = null;

    foreach ($puertos as $puerto) {
        try {
            $conn = new mysqli($servidor, $usuario, $contrasenna, $baseDatos, $puerto);
            $conn->set_charset("utf8mb4");
            return $conn;
        } catch (Exception $e) {
            $ultimoError = $e;
        }
    }

    throw $ultimoError;
}

function CloseDB($conn)
{
    if ($conn) {
        $conn->close();
    }
}

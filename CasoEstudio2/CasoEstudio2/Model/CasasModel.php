<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/Config/Database.php';

    function ConsultarCasasModel()
    {
        try
        {
            $conn = OpenDB();
            $sql = "CALL spConsultarCasas()";
            $response = $conn->query($sql);

            $datos = [];
            while($fila = $response->fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            return [];
        }
    }

    function ConsultarCasasDisponiblesModel()
    {
        try
        {
            $conn = OpenDB();
            $sql = "CALL spConsultarCasasDisponibles()";
            $response = $conn->query($sql);

            $datos = [];
            while($fila = $response->fetch_assoc())
            {
                $datos[] = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            return [];
        }
    }

    function ConsultarPrecioCasaModel($idCasa)
    {
        try
        {
            $conn = OpenDB();
            $idCasa = (int)$idCasa;
            $sql = "CALL spConsultarCasaPrecio('$idCasa')";
            $response = $conn->query($sql);

            $datos = null;
            while($fila = $response->fetch_assoc())
            {
                $datos = $fila;
            }

            CloseDB($conn);
            return $datos;
        }
        catch(Exception $e)
        {
            return null;
        }
    }

    function AlquilarCasaModel($idCasa, $usuarioAlquiler)
    {
        try
        {
            $conn = OpenDB();
            $idCasa = (int)$idCasa;
            $usuarioAlquiler = $conn->real_escape_string($usuarioAlquiler);
            $sql = "CALL spAlquilarCasa('$idCasa', '$usuarioAlquiler')";
            $response = $conn->query($sql);

            $datos = null;
            while($fila = $response->fetch_assoc())
            {
                $datos = $fila;
            }

            CloseDB($conn);
            return $datos != null && (int)$datos["Resultado"] === 1;
        }
        catch(Exception $e)
        {
            return false;
        }
    }

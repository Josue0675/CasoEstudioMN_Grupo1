<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/Model/CasasModel.php';

    function ConsultarCasas()
    {
        return ConsultarCasasModel();
    }

    function ConsultarCasasDisponibles()
    {
        return ConsultarCasasDisponiblesModel();
    }

    function ConsultarPrecioCasa($idCasa)
    {
        return ConsultarPrecioCasaModel($idCasa);
    }

    if(isset($_POST["btnAlquilar"]))
    {
        $idCasa = isset($_POST["idCasa"]) ? (int)$_POST["idCasa"] : 0;
        $usuarioAlquiler = isset($_POST["usuarioAlquiler"]) ? trim($_POST["usuarioAlquiler"]) : "";

        if($idCasa <= 0)
        {
            $_POST["Mensaje"] = "Debe seleccionar una casa disponible.";
        }
        else if($usuarioAlquiler === "")
        {
            $_POST["Mensaje"] = "Debe indicar el usuario que realiza el alquiler.";
        }
        else if(strlen($usuarioAlquiler) > 30)
        {
            $_POST["Mensaje"] = "El usuario de alquiler no puede superar 30 caracteres.";
        }
        else
        {
            $resultado = AlquilarCasaModel($idCasa, $usuarioAlquiler);

            if($resultado)
            {
                header("Location: ConsultaCasas.php");
                exit();
            }

            $_POST["Mensaje"] = "No se pudo alquilar la casa seleccionada. Verifique que siga disponible.";
        }
    }

<?php

function ImportCSS()
{
    echo '
        <head>
            <meta charset="UTF-8" />
            <title>Caso Estudio 2</title>
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
            <link rel="stylesheet" href="../css/main.css" />
        </head>
    ';
}

function ImportJS()
{
    echo '
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
    ';
}

function Navbar($paginaActiva)
{
    $consultaActiva = $paginaActiva === "consulta" ? "active" : "";
    $alquilerActiva = $paginaActiva === "alquiler" ? "active" : "";

    echo '
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="ConsultaCasas.php">
                    <i class="fa-solid fa-house-chimney me-2"></i>Caso Estudio 2
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link ' . $consultaActiva . '" href="ConsultaCasas.php">Consulta de casas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ' . $alquilerActiva . '" href="AlquilerCasas.php">Alquiler de casas</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <section class="hero py-4 mb-4">
            <div class="container">
                <h1 class="h3 mb-1">Bienvenido al sistema de alquiler de casas</h1>
                <p class="mb-0 text-muted">Seleccione una opción del menú para consultar o alquilar casas disponibles.</p>
            </div>
        </section>
    ';
}

function Footer()
{
    echo '
        <footer class="text-center text-muted py-4 mt-5">
            <p class="mb-0">Universidad Fidélitas - Ambiente Web Cliente Servidor</p>
        </footer>
    ';
}

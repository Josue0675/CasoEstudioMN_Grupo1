<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/Controller/CasasController.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/View/Layout.php';

    $casas = ConsultarCasas();
?>
<!DOCTYPE html>
<html lang="es">
<?php ImportCSS(); ?>
<body>
    <?php Navbar("consulta"); ?>

    <main class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="h5 mb-0">Consulta de casas</h2>
                    <small class="text-muted">Casas con precio mensual entre ₡115.000 y ₡180.000</small>
                </div>
                <a href="AlquilerCasas.php" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-key me-1"></i>Alquilar casa
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Descripción</th>
                                <th>Precio mensual</th>
                                <th>Usuario</th>
                                <th>Estado</th>
                                <th>Fecha alquiler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($casas)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay casas para mostrar.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($casas as $casa): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($casa["DescripcionCasa"]); ?></td>
                                        <td>₡<?php echo number_format((float)$casa["PrecioCasa"], 2, ',', '.'); ?></td>
                                        <td><?php echo $casa["UsuarioAlquiler"] !== "" ? htmlspecialchars($casa["UsuarioAlquiler"]) : "Sin usuario"; ?></td>
                                        <td>
                                            <?php if($casa["Estado"] === "Disponible"): ?>
                                                <span class="badge text-bg-success">Disponible</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-warning">Reservada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $casa["FechaAlquiler"] !== "" ? htmlspecialchars($casa["FechaAlquiler"]) : "Sin fecha"; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php Footer(); ?>
    <?php ImportJS(); ?>
</body>
</html>

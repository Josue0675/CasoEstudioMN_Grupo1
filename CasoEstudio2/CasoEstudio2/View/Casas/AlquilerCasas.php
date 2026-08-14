<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/Controller/CasasController.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/CasoEstudio2/View/Layout.php';

    $casasDisponibles = ConsultarCasasDisponibles();
?>
<!DOCTYPE html>
<html lang="es">
<?php ImportCSS(); ?>
<body>
    <?php Navbar("alquiler"); ?>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Alquiler de casas</h2>
                        <small class="text-muted">Seleccione una casa disponible y registre el usuario de alquiler.</small>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_POST["Mensaje"])): ?>
                            <div class="alert alert-danger text-center">
                                <?php echo htmlspecialchars($_POST["Mensaje"]); ?>
                            </div>
                        <?php endif; ?>

                        <?php if(empty($casasDisponibles)): ?>
                            <div class="alert alert-info text-center mb-0">
                                No hay casas disponibles para alquilar.
                            </div>
                        <?php else: ?>
                            <form id="formAlquiler" action="" method="POST">
                                <div class="mb-3">
                                    <label for="idCasa" class="form-label">Casa</label>
                                    <select class="form-select" id="idCasa" name="idCasa" required>
                                        <option value="">Seleccione una casa</option>
                                        <?php foreach($casasDisponibles as $casa): ?>
                                            <option value="<?php echo (int)$casa["IdCasa"]; ?>" data-precio="<?php echo htmlspecialchars($casa["PrecioCasa"]); ?>">
                                                <?php echo htmlspecialchars($casa["DescripcionCasa"]); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="precioCasa" class="form-label">Precio mensual</label>
                                    <input type="text" class="form-control" id="precioCasa" name="precioCasa" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="usuarioAlquiler" class="form-label">Usuario alquiler</label>
                                    <input type="text" class="form-control" id="usuarioAlquiler" name="usuarioAlquiler" maxlength="30" required>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" id="btnAlquilar" name="btnAlquilar" class="btn btn-primary">
                                        <i class="fa-solid fa-key me-1"></i>Alquilar
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php Footer(); ?>
    <?php ImportJS(); ?>
    <script src="../js/alquilerCasas.js"></script>
</body>
</html>

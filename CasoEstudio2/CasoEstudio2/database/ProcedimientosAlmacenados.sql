USE `CasoEstudioMN`;

DELIMITER $$

DROP PROCEDURE IF EXISTS `spConsultarCasas` $$
CREATE PROCEDURE `spConsultarCasas`()
BEGIN
    SELECT
        DescripcionCasa,
        PrecioCasa,
        IFNULL(UsuarioAlquiler, '') AS UsuarioAlquiler,
        CASE
            WHEN UsuarioAlquiler IS NULL OR UsuarioAlquiler = '' THEN 'Disponible'
            ELSE 'Reservada'
        END AS Estado,
        CASE
            WHEN FechaAlquiler IS NULL THEN ''
            ELSE DATE_FORMAT(FechaAlquiler, '%d/%m/%Y')
        END AS FechaAlquiler
    FROM CasasSistema
    WHERE PrecioCasa BETWEEN 115000 AND 180000
    ORDER BY
        CASE
            WHEN UsuarioAlquiler IS NULL OR UsuarioAlquiler = '' THEN 0
            ELSE 1
        END,
        DescripcionCasa ASC;
END $$

DROP PROCEDURE IF EXISTS `spConsultarCasasDisponibles` $$
CREATE PROCEDURE `spConsultarCasasDisponibles`()
BEGIN
    SELECT
        IdCasa,
        DescripcionCasa,
        PrecioCasa
    FROM CasasSistema
    WHERE UsuarioAlquiler IS NULL
    ORDER BY DescripcionCasa ASC;
END $$

DROP PROCEDURE IF EXISTS `spConsultarCasaPrecio` $$
CREATE PROCEDURE `spConsultarCasaPrecio`(
    pIdCasa BIGINT
)
BEGIN
    SELECT
        IdCasa,
        DescripcionCasa,
        PrecioCasa
    FROM CasasSistema
    WHERE IdCasa = pIdCasa
      AND UsuarioAlquiler IS NULL;
END $$

DROP PROCEDURE IF EXISTS `spAlquilarCasa` $$
CREATE PROCEDURE `spAlquilarCasa`(
    pIdCasa BIGINT,
    pUsuarioAlquiler VARCHAR(30)
)
BEGIN
    UPDATE CasasSistema
    SET UsuarioAlquiler = pUsuarioAlquiler,
        FechaAlquiler = NOW()
    WHERE IdCasa = pIdCasa
      AND UsuarioAlquiler IS NULL;

    SELECT ROW_COUNT() AS Resultado;
END $$

DELIMITER ;

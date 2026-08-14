CREATE DATABASE  IF NOT EXISTS `CasoEstudioMN` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `CasoEstudioMN`;

DROP TABLE IF EXISTS `CasasSistema`;
CREATE TABLE `CasasSistema` (
  `IdCasa` bigint NOT NULL AUTO_INCREMENT,
  `DescripcionCasa` varchar(30) NOT NULL,
  `PrecioCasa` decimal(10,2) NOT NULL,
  `UsuarioAlquiler` varchar(30) DEFAULT NULL,
  `FechaAlquiler` datetime DEFAULT NULL,
  PRIMARY KEY (`IdCasa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO CasasSistema (DescripcionCasa,PrecioCasa,UsuarioAlquiler,FechaAlquiler)
VALUES ('Casa en San José',190000,null,null);

INSERT INTO CasasSistema (DescripcionCasa,PrecioCasa,UsuarioAlquiler,FechaAlquiler)
VALUES ('Casa en Alajuela',145000,null,null);

INSERT INTO CasasSistema (DescripcionCasa,PrecioCasa,UsuarioAlquiler,FechaAlquiler)
VALUES ('Casa en Cartago',115000,null,null);

INSERT INTO CasasSistema (DescripcionCasa,PrecioCasa,UsuarioAlquiler,FechaAlquiler)
VALUES ('Casa en Heredia',122000,null,null);

INSERT INTO CasasSistema (DescripcionCasa,PrecioCasa,UsuarioAlquiler,FechaAlquiler)
VALUES ('Casa en Guanacaste',105000,null,null);

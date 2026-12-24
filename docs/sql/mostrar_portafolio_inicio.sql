-- Agrega en Configuracion > Home la opcion "Mostrar Portafolio" (Si / No).
-- Si ya existe, no cambia nada: se puede importar mas de una vez.

INSERT INTO `configuraciones` (`categoria`, `clave`, `valor`, `descripcion`, `tipo`, `orden`)
SELECT 'home', 'home_mostrar_portafolio', '1', 'Mostrar Portafolio', 'boolean', 2
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `configuraciones` WHERE `clave` = 'home_mostrar_portafolio');

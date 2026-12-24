-- Opciones de Portafolio en Configuracion:
--   Home: "Mostrar Portafolio" (Si / No)
--   Secciones inicio: titulo, descripcion y "Mostrar encabezado de Portafolio"
-- Las que ya existen no cambian: se puede importar mas de una vez.

SET NAMES utf8mb4;

INSERT INTO `configuraciones` (`categoria`, `clave`, `valor`, `descripcion`, `tipo`, `orden`)
SELECT 'home', 'home_mostrar_portafolio', '1', 'Mostrar Portafolio', 'boolean', 2
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `configuraciones` WHERE `clave` = 'home_mostrar_portafolio');

INSERT INTO `configuraciones` (`categoria`, `clave`, `valor`, `descripcion`, `tipo`, `orden`)
SELECT 'secciones_inicio', 'seccion_portafolio_titulo', 'Proyectos desarrollados para clientes y empresas', 'Título de la sección Portafolio', 'text', 21
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `configuraciones` WHERE `clave` = 'seccion_portafolio_titulo');

INSERT INTO `configuraciones` (`categoria`, `clave`, `valor`, `descripcion`, `tipo`, `orden`)
SELECT 'secciones_inicio', 'seccion_portafolio_descripcion', '', 'Descripción de la sección Portafolio', 'textarea', 22
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `configuraciones` WHERE `clave` = 'seccion_portafolio_descripcion');

INSERT INTO `configuraciones` (`categoria`, `clave`, `valor`, `descripcion`, `tipo`, `orden`)
SELECT 'secciones_inicio', 'seccion_portafolio_mostrar_encabezado', '1', 'Mostrar encabezado de Portafolio', 'boolean', 42
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `configuraciones` WHERE `clave` = 'seccion_portafolio_mostrar_encabezado');

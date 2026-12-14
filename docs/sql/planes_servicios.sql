-- =========================================================
-- PLANES PARA LOS 4 SERVICIOS (3 planes cada uno)
-- Busca cada servicio por su nombre, así no dependes del ID.
-- Si un servicio no existe con ese nombre, sus planes se omiten.
--
-- Convenciones de las características:
--   '#Texto'        → chip destacado bajo el precio
--   '-Texto'        → no incluido (se muestra tachado)
--   '**Texto**'     → todo en negrita
--   'Etiqueta: x'   → la etiqueta va en negrita
-- En la descripción del plan: 'Pago mensual.' → AL MES; sin indicarlo → PAGO ÚNICO.
-- =========================================================

-- ---------------------------------------------------------
-- 1. PÁGINAS WEB CORPORATIVAS
-- ---------------------------------------------------------
SET @srv := (SELECT id_service FROM services WHERE nombre LIKE '%ginas web%' AND deleted_at IS NULL LIMIT 1);

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Básico', 690.00, 'Ideal para emprendedores que necesitan presencia en internet. Pago único.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Hasta 4 secciones' AS f UNION ALL
    SELECT 'Diseño adaptable a celulares' UNION ALL
    SELECT 'Formulario de contacto' UNION ALL
    SELECT 'Botón de WhatsApp' UNION ALL
    SELECT '**Dominio y hosting por 1 año**' UNION ALL
    SELECT '-Panel administrable' UNION ALL
    SELECT '-SEO para Google'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Profesional', 1290.00, 'Para empresas que quieren una web completa y administrable. Pago único.', 1, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Hasta 8 secciones' AS f UNION ALL
    SELECT '**Panel administrable**' UNION ALL
    SELECT 'Blog y galería de proyectos' UNION ALL
    SELECT 'SEO: optimización básica para Google' UNION ALL
    SELECT 'Correos corporativos' UNION ALL
    SELECT 'Dominio y hosting por 1 año' UNION ALL
    SELECT '-Integraciones a medida'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Premium', 2190.00, 'Web a medida con funciones avanzadas y soporte prioritario. Pago único.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Secciones ilimitadas' AS f UNION ALL
    SELECT 'Todo lo del plan Profesional' UNION ALL
    SELECT 'Diseño 100% personalizado' UNION ALL
    SELECT 'SEO avanzado y Google Analytics' UNION ALL
    SELECT 'Integraciones a medida' UNION ALL
    SELECT 'Soporte prioritario por 6 meses' UNION ALL
    SELECT 'Dominio y hosting por 1 año'
) t WHERE @srv IS NOT NULL;

-- ---------------------------------------------------------
-- 2. FACTURACIÓN ELECTRÓNICA
-- ---------------------------------------------------------
SET @srv := (SELECT id_service FROM services WHERE nombre LIKE '%Facturaci%' AND deleted_at IS NULL LIMIT 1);

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Emprendedor', 49.00, 'Para negocios que recién empiezan a facturar. Pago mensual.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Hasta 300 comprobantes al mes' AS f UNION ALL
    SELECT 'Boletas y facturas electrónicas' UNION ALL
    SELECT '1 usuario' UNION ALL
    SELECT 'Envío automático a SUNAT' UNION ALL
    SELECT 'Soporte por WhatsApp' UNION ALL
    SELECT '-Control de inventario' UNION ALL
    SELECT '-Punto de venta (POS)'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Negocio', 89.00, 'Facturación, inventario y reportes en un solo sistema. Pago mensual.', 1, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Comprobantes ilimitados' AS f UNION ALL
    SELECT 'Notas de crédito y guías de remisión' UNION ALL
    SELECT 'Inventario: stock en tiempo real' UNION ALL
    SELECT 'Hasta 3 usuarios' UNION ALL
    SELECT 'Reportes de ventas' UNION ALL
    SELECT 'Soporte por WhatsApp' UNION ALL
    SELECT '-Punto de venta (POS)'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Empresarial', 149.00, 'Para empresas con varias sedes y mayor volumen de ventas. Pago mensual.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Usuarios ilimitados' AS f UNION ALL
    SELECT 'Todo lo del plan Negocio' UNION ALL
    SELECT 'Multisede y multialmacén' UNION ALL
    SELECT 'Ventas: punto de venta (POS)' UNION ALL
    SELECT 'Capacitación al personal' UNION ALL
    SELECT 'Soporte prioritario'
) t WHERE @srv IS NOT NULL;

-- ---------------------------------------------------------
-- 3. MANEJO DE REDES SOCIALES
-- ---------------------------------------------------------
SET @srv := (SELECT id_service FROM services WHERE nombre LIKE '%redes sociales%' AND deleted_at IS NULL LIMIT 1);

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Inicial', 450.00, 'Mantén tus redes activas con contenido constante. Pago mensual.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#2 redes sociales' AS f UNION ALL
    SELECT '8 publicaciones al mes' UNION ALL
    SELECT '4 historias al mes' UNION ALL
    SELECT 'Diseño de piezas gráficas' UNION ALL
    SELECT 'Reporte mensual' UNION ALL
    SELECT '-Reels' UNION ALL
    SELECT '-Campañas publicitarias'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Crecimiento', 790.00, 'Contenido, reels y publicidad para hacer crecer tu marca. Pago mensual.', 1, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#3 redes sociales' AS f UNION ALL
    SELECT '12 publicaciones al mes' UNION ALL
    SELECT '4 reels al mes' UNION ALL
    SELECT 'Publicidad: gestión de 1 campaña' UNION ALL
    SELECT 'Respuesta a mensajes y comentarios' UNION ALL
    SELECT 'Reporte mensual' UNION ALL
    SELECT '-Sesión de fotos y video'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Pro', 1290.00, 'Estrategia completa con sesión de fotos y video incluida. Pago mensual.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#4 redes sociales' AS f UNION ALL
    SELECT 'Todo lo del plan Crecimiento' UNION ALL
    SELECT '20 publicaciones al mes' UNION ALL
    SELECT '8 reels al mes' UNION ALL
    SELECT '**Sesión de fotos y video mensual**' UNION ALL
    SELECT 'Gestión de campañas ilimitadas' UNION ALL
    SELECT 'Reunión mensual de resultados'
) t WHERE @srv IS NOT NULL;

-- ---------------------------------------------------------
-- 4. TIENDAS VIRTUALES
-- ---------------------------------------------------------
SET @srv := (SELECT id_service FROM services WHERE nombre LIKE '%Tiendas virtuales%' AND deleted_at IS NULL LIMIT 1);

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Starter', 1490.00, 'Tu primera tienda online lista para vender. Pago único.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Hasta 100 productos' AS f UNION ALL
    SELECT 'Carrito de compras' UNION ALL
    SELECT 'Pedidos por WhatsApp' UNION ALL
    SELECT 'Panel administrable' UNION ALL
    SELECT 'Dominio y hosting por 1 año' UNION ALL
    SELECT '-Pagos en línea' UNION ALL
    SELECT '-Ventas e inventario'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Business', 2490.00, 'Tienda completa con pagos en línea e inventario. Pago único.', 1, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Productos ilimitados' AS f UNION ALL
    SELECT 'Todo lo del plan Starter' UNION ALL
    SELECT '**Pagos con tarjeta y Yape**' UNION ALL
    SELECT 'Inventario: stock por talla, color y variante' UNION ALL
    SELECT 'Cupones y descuentos' UNION ALL
    SELECT 'Opciones de envío y recojo' UNION ALL
    SELECT 'Dominio y hosting por 1 año' UNION ALL
    SELECT '-Punto de venta (POS)'
) t WHERE @srv IS NOT NULL;

INSERT INTO service_plans (service_id, nombre, precio, descripcion, destacado, created_at, updated_at)
SELECT @srv, 'Omnicanal', 3990.00, 'Tienda virtual + inventario + punto de venta conectados. Pago único.', 0, NOW(), NOW() FROM DUAL WHERE @srv IS NOT NULL;
SET @plan := LAST_INSERT_ID();
INSERT INTO service_plan_features (plan_id, descripcion, created_at, updated_at)
SELECT @plan, f, NOW(), NOW() FROM (
    SELECT '#Multitienda y multialmacén' AS f UNION ALL
    SELECT 'Todo lo del plan Business' UNION ALL
    SELECT 'Ventas: punto de venta (POS) para tienda física' UNION ALL
    SELECT 'Facturación electrónica integrada' UNION ALL
    SELECT 'Reportes avanzados de ventas' UNION ALL
    SELECT 'Soporte prioritario por 6 meses'
) t WHERE @srv IS NOT NULL;

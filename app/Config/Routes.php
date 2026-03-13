
<?php
use CodeIgniter\Router\RouteCollection;
//namespace Config;
/**
 * @var RouteCollection $routes
 */
//$routes = Services::routes();
// Cargar las rutas del sistema si existen
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}
// 👉 Configuración mínima necesaria
$routes->setDefaultController('Login'); // Controlador por defecto
$routes->setDefaultMethod('index');     // Método por defecto
$routes->setTranslateURIDashes(false);  // No convierte guiones
$routes->set404Override();              // Error 404 por defecto
//$routes->setAutoRoute(true);            // Rutas automáticas

// 🌐 Ruta principal
$routes->get('/', 'Login::Index'); // Muestra el login al entrar a la raíz
$routes->get('desk','Principal::Index'); // Muestra el escritorio principal
$routes->get('registrar-producto', 'ProductoController::NuevoProducto'); //Carga Formulario Nuevo Producto
$routes->get('registrar-proveedor', 'ProveedorController::NuevoProveedor');
$routes->get('Tabla-Producto', 'ProductoController::TablaProducto'); //Carga la tabla producto
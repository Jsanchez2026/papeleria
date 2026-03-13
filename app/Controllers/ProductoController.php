<?php
namespace App\Controllers;
class ProductoController extends BaseController
{
    
    public function NuevoProducto()
    {
        return view('Producto/Modulo_producto');
    }

    public function TablaProducto()
    {
        return view('Producto/Tabla_Producto');
    }

}
<?php

namespace App\Controllers;


class Principal extends BaseController
{
    public function Index()
    {
     return View('Dashboard/Escritorio');
    }
}
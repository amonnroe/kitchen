<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;

class Home extends BaseController
{
    public function index(): string
    {
        return $this->render('pages/beranda', [
            'title' => 'KIT/CHEN - Peralatan Dapur Komersial & Restoran',
            'active_menu' => 'beranda',
            'products' => KitchenCatalog::products(),
        ]);
    }
}

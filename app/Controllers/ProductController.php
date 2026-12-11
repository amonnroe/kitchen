<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function catalog(): string
    {
        $category = $this->request->getGet('kategori') ?: $this->request->getGet('cat');
        $query = $this->request->getGet('q');
        $sort = $this->request->getGet('urut');

        return $this->render('pages/katalog', [
            'title' => 'Katalog Produk - KIT/CHEN',
            'active_menu' => 'katalog',
            'products' => KitchenCatalog::filterProducts($category, $query, $sort),
            'activeCategory' => (string) ($category ?? ''),
            'activeSort' => (string) ($sort ?? ''),
        ]);
    }

    public function detail(string $sku): string
    {
        $product = KitchenCatalog::findProduct($sku);
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $related = array_values(array_filter(
            KitchenCatalog::products(),
            static fn(array $p): bool => $p['sku'] !== $product['sku']
        ));

        return $this->render('pages/detail_produk', [
            'title' => $product['name'] . ' - KIT/CHEN',
            'active_menu' => 'katalog',
            'product' => $product,
            'relatedProducts' => array_slice($related, 0, 3),
        ]);
    }
}
